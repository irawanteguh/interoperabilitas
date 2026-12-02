<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;
use RuntimeException;

class EocModel extends Model
{
    public function dataanc(string $env = 'development'): array
    {
        $query = <<<'SQL'
            SELECT DISTINCT A.IBU_PASIEN_ID, B.SATUSEHAT_ID
            FROM SR01_MED_LOGIN_BAYI A
            JOIN SR01_GEN_PASIEN_MS B
            ON   B.AKTIF='1'
            AND  B.ACC_SATUSEHAT='Y'
            AND  B.SATUSEHAT_ID NOT IN ('NOT FOUND', 'X')
            AND  B.PASIEN_ID=A.IBU_PASIEN_ID
            AND  B.LOKASI_ID=A.LOKASI_ID
            WHERE A.LOKASI_ID='001'
            AND   A.AKTIF='1'
            AND NOT EXISTS (
                SELECT 1
                FROM SR01_SATUSEHAT_EOC E
                WHERE E.LOKASI_ID = A.LOKASI_ID
                    AND E.PASIEN_ID = A.IBU_PASIEN_ID
                    AND E.TYPE = 'ANC'
                    AND E.AKTIF = '1'
                    AND E.STATUS = 'active'
                    AND E.ENVIRONMENT = ?
            )
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$env])->getResult();
    }

    public function saveEoc(string $patientId, string $resourceId, string $status, string $type, string $environment): bool
    {
        $where = [
            'LOKASI_ID' => '001',
            'PASIEN_ID' => $patientId,
            'RESOURCE_ID' => $resourceId,
            'ENVIRONMENT' => $environment,
        ];
        $data = ['STATUS' => $status, 'TYPE' => $type, 'AKTIF' => '1'];
        $existing = $this->db->table('SR01_SATUSEHAT_EOC')->where($where)->countAllResults();
        $builder = $this->db->table('SR01_SATUSEHAT_EOC')->set('LAST_UPDATE_DATE', 'SYSDATE', false);
        if ($existing > 0) {
            return $builder->where($where)->update($data);
        }

        return $builder->insert(array_merge($where, $data));
    }

}
