<?php
$dir = __DIR__;
function sheetRows($file) {
    $zip = new ZipArchive();
    if ($zip->open($file) !== true) throw new RuntimeException('XLSX tidak valid');
    $strings = [];
    $raw = $zip->getFromName('xl/sharedStrings.xml');
    if ($raw !== false) {
        $xml = simplexml_load_string($raw);
        foreach ($xml->si as $si) {
            $text = '';
            foreach ($si->xpath('.//*[local-name()="t"]') as $t) $text .= (string) $t;
            $strings[] = $text;
        }
    }
    $out = [];
    for ($i = 1; $i <= 20; $i++) {
        $raw = $zip->getFromName('xl/worksheets/sheet' . $i . '.xml');
        if ($raw === false) continue;
        $xml = simplexml_load_string($raw);
        foreach ($xml->sheetData->row as $r) {
            $row = [];
            foreach ($r->c as $c) {
                $column = preg_replace('/[0-9]/', '', (string) $c['r']);
                $type = (string) $c['t'];
                $value = $type === 's' ? ($strings[(int) $c->v] ?? '') : ($type === 'inlineStr' ? (string) $c->is->t : (string) $c->v);
                $row[$column] = trim($value);
            }
            $out[$i][] = ['row' => (int) $r['r'], 'cells' => $row];
        }
    }
    $zip->close();
    return $out;
}
if (defined('LOINC_READER_ONLY')) return;
$official=[];$sources=[];
foreach (glob($dir . '/*.xlsx') as $file) {
    $count=0;
    foreach (sheetRows($file) as $sheet=>$rows) {
        $codeColumn=null;$displayColumn=null;$systemColumn=null;
        foreach ($rows as $record) {
            $row=$record['cells'];
            if ($codeColumn===null) {
                foreach($row as $col=>$value) {
                    if(in_array(strtolower($value),['code','kode loinc','kode'],true)) $codeColumn=$col;
                    if(in_array(strtolower($value),['display','loinc long common name'],true)) $displayColumn=$col;
                    if(strtolower($value)==='code system') $systemColumn=$col;
                }
                if($codeColumn!==null && $displayColumn===null) {
                    $keys=array_keys($row);$idx=array_search($codeColumn,$keys,true);$displayColumn=$keys[$idx+1]??null;
                }
                continue;
            }
            $code=trim($row[$codeColumn]??'');
            if(!preg_match('/^(?:[0-9]+-[0-9]|[A-Z]+[0-9]+)$/D',$code)) continue;
            $official[]=['SOURCE'=>basename($file),'SHEET'=>$sheet,'ROW'=>$record['row'],'CODE'=>$code,'DISPLAY'=>$row[$displayColumn]??'','SYSTEM'=>$row[$systemColumn]??''];$count++;
        }
    }
    $sources[basename($file)]=['rows'=>$count,'sha256'=>hash_file('sha256',$file)];
}
file_put_contents($dir.'/official.json',json_encode($official,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
file_put_contents($dir.'/sources.json',json_encode($sources,JSON_PRETTY_PRINT));
echo json_encode($sources),PHP_EOL;
require getcwd() . '/vendor/codeigniter4/framework/system/Config/DotEnv.php';
$parser=new CodeIgniter\Config\DotEnv(getcwd());$config=[];
foreach(file('.env',FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES) as $line){
    if(strpos(trim($line),'#')===0||strpos($line,'=')===false)continue;
    list($name,$value)=$parser->normaliseVariable($line);$config[$name]=$value;
    if(!getenv($name,true))putenv($name.'='.$value);
}
$conn=@oci_connect($config['database.default.username'],$config['database.default.password'],$config['database.default.DSN'],$config['database.default.charset']);
if(!$conn){echo json_encode(['oracle_error'=>oci_error()['code']]),PHP_EOL;exit(1);}
$stmt=oci_parse($conn,"SELECT LOKASI_ID, RS_ID, LOINC_ID, LONG_NAME, AKTIF FROM SR01_SATUSEHAT_LOINC ORDER BY LOKASI_ID, RS_ID");
if(!@oci_execute($stmt,OCI_NO_AUTO_COMMIT)){echo json_encode(['oracle_error'=>oci_error($stmt)['code']]),PHP_EOL;exit(1);}
$local=[];while(($row=oci_fetch_assoc($stmt))!==false)$local[]=$row;
oci_free_statement($stmt);oci_close($conn);
file_put_contents($dir.'/application-master.json',json_encode($local,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
function norm($value){return mb_strtolower(preg_replace('/\s+/u',' ',trim($value??'')),'UTF-8');}
function csvFile($path,$rows,$headers){$f=fopen($path,'w');fwrite($f,"\xEF\xBB\xBF");fputcsv($f,$headers);foreach($rows as $row){$values=[];foreach($headers as $key){$v=(string)($row[$key]??'');if(preg_match('/^[=+@\-]/',$v))$v="'".$v;$values[]=$v;}fputcsv($f,$values);}fclose($f);}
$index=[];$officialIndex=[];
foreach($local as $r){if($r['LOKASI_ID']==='001')$index[trim($r['LOINC_ID']??'')][]=$r;}
foreach($official as $r)$officialIndex[$r['CODE']][]=$r;
$matched=[];$missing=[];$differences=[];$inactive=[];$extra=[];$summary=['source_rows'=>count($official),'source_unique_codes'=>count($officialIndex),'application_rows_all_locations'=>count($local),'application_unique_codes_location_001'=>count($index),'matched_codes'=>0,'missing_codes'=>0,'different_display_codes'=>0,'inactive_only_codes'=>0,'local_codes_not_in_appendices'=>0];
foreach($officialIndex as $code=>$refs){
    $displays=array_values(array_unique(array_column($refs,'DISPLAY')));
    $systems=array_values(array_unique(array_column($refs,'SYSTEM')));
    $entry=['CODE'=>$code,'SYSTEM'=>implode(' | ',$systems),'OFFICIAL_DISPLAY'=>implode(' | ',$displays),'SOURCE'=>implode(' | ',array_unique(array_column($refs,'SOURCE')))];
    if(!isset($index[$code])){$missing[]=$entry;$summary['missing_codes']++;continue;}
    $locals=$index[$code];$entry['LOCAL_IDS']=implode(' | ',array_column($locals,'RS_ID'));$entry['LOCAL_DISPLAY']=implode(' | ',array_unique(array_column($locals,'LONG_NAME')));
    $active=array_filter($locals,function($r){return $r['AKTIF']==='1';});$entry['ACTIVE_ROWS']=count($active);
    $matched[]=$entry;$summary['matched_codes']++;
    if(!$active){$inactive[]=$entry;$summary['inactive_only_codes']++;}
    $names=array_map('norm',$displays);$diff=false;
    foreach($locals as $r){if(!in_array(norm($r['LONG_NAME']),$names,true))$diff=true;}
    if($diff){$differences[]=$entry;$summary['different_display_codes']++;}
}
foreach($index as $code=>$locals){if(!isset($officialIndex[$code])){$summary['local_codes_not_in_appendices']++;foreach($locals as $r)$extra[]=$r;}}
$headers=['CODE','SYSTEM','OFFICIAL_DISPLAY','SOURCE','LOCAL_IDS','LOCAL_DISPLAY','ACTIVE_ROWS'];
csvFile($dir.'/master-satusehat.csv',$official,['SOURCE','SHEET','ROW','CODE','DISPLAY','SYSTEM']);
foreach(['cocok'=>$matched,'belum-ada'=>$missing,'beda-nama'=>$differences,'hanya-nonaktif'=>$inactive] as $name=>$data)csvFile($dir.'/'.$name.'.csv',$data,$headers);
csvFile($dir.'/lokal-di-luar-lampiran.csv',$extra,['LOKASI_ID','RS_ID','LOINC_ID','LONG_NAME','AKTIF']);
$cholesterol=[];foreach(['2093-3','2085-9','2089-1','18262-6','13457-7'] as $code){$cholesterol[$code]=['official_rows'=>count($officialIndex[$code]??[]),'local_rows'=>count($index[$code]??[]),'active_local_rows'=>count(array_filter($index[$code]??[],function($r){return $r['AKTIF']==='1';}))];}
$summary['cholesterol']=$cholesterol;$summary['checked_at']=date('c');
file_put_contents($dir.'/summary.json',json_encode($summary,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));echo json_encode($summary),PHP_EOL;

