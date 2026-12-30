<?php

namespace App\Modules\Mapping\Models;

use CodeIgniter\Model;

class ModelLab extends Model
{
    public function createSnomed(string $code, string $display, string $user): array
    {
        $existing = $this->db->table('SR01_SATUSEHAT_SNOMED_CT')->where('SNOMED_ID', $code)->get()->getResultArray();
        if ($existing !== []) {
            throw new \DomainException('Kode SNOMED sudah tersedia. Cari kembali kode tersebut atau periksa status aktifnya.');
        }
        $saved = $this->db->table('SR01_SATUSEHAT_SNOMED_CT')->set('CREATED_DATE', 'SYSDATE', false)->insert([
            'LOKASI_ID' => '001',
            'SNOMED_ID' => $code,
            'SNOMED_DISPLAY' => $display,
            'AKTIF' => '1',
            'VERIFICATION' => '0',
            'CREATED_BY' => $user,
        ]);
        if (! $saved) {
            throw new \RuntimeException('Penyimpanan master gagal.');
        }
        return ['ID' => $code, 'CODE' => $code, 'NAME' => $display];
    }

    public function getDatamaster(string $master, string $search): array
    {
        if ($master === 'layanan') {
            $query = <<<'SQL'
                SELECT
                    A.LAYAN_ID AS ID,
                    A.LAYAN_ID AS CODE,
                    A.NAMA_LAYAN1 AS NAME
                FROM SR01_KEU_LAYAN_MS A
                WHERE A.LOKASI_ID = ?
                    AND A.AKTIF = '1'
                    AND A.KATEGORI_ID IN ('JKL-LAB', 'PG26-LAB')
                    AND NOT EXISTS (
                        SELECT 1
                        FROM SR01_SATUSEHAT_MAPPING_LAB M
                        WHERE M.LOKASI_ID = A.LOKASI_ID
                            AND M.LAYAN_ID = A.LAYAN_ID
                    )
                    AND (INSTR(UPPER(A.LAYAN_ID), UPPER(?)) > 0 OR INSTR(UPPER(A.NAMA_LAYAN1), UPPER(?)) > 0 OR ? IS NULL)
                ORDER BY A.NAMA_LAYAN1, A.LAYAN_ID
                FETCH FIRST 51 ROWS ONLY
            SQL;
            $recordset = $this->db->query($query, ['001', $search, $search, $search]);
        } elseif ($master === 'loinc') {
            $query = <<<'SQL'
                SELECT
                    RS_ID AS ID,
                    LOINC_ID AS CODE,
                    LONG_NAME AS NAME
                FROM SR01_SATUSEHAT_LOINC
                WHERE LOKASI_ID = ?
                    AND AKTIF = '1'
                    AND (INSTR(UPPER(LOINC_ID), UPPER(?)) > 0 OR INSTR(UPPER(LONG_NAME), UPPER(?)) > 0 OR INSTR(UPPER(RS_ID), UPPER(?)) > 0 OR ? IS NULL)
                ORDER BY LONG_NAME, RS_ID
                FETCH FIRST 51 ROWS ONLY
            SQL;
            $recordset = $this->db->query($query, ['001', $search, $search, $search, $search]);
        } else {
            $query = <<<'SQL'
                SELECT DISTINCT
                    SNOMED_ID AS ID,
                    SNOMED_ID AS CODE,
                    SNOMED_DISPLAY AS NAME
                FROM SR01_SATUSEHAT_SNOMED_CT
                WHERE AKTIF = '1'
                    AND (INSTR(UPPER(SNOMED_ID), UPPER(?)) > 0 OR INSTR(UPPER(SNOMED_DISPLAY), UPPER(?)) > 0 OR ? IS NULL)
                ORDER BY NAME, ID
                FETCH FIRST 51 ROWS ONLY
            SQL;
            $recordset = $this->db->query($query, [$search, $search, $search]);
        }
        return $recordset->getResultArray();
    }

    public function getDatalab(): array
    {
        $query = <<<'SQL'
            SELECT
                M.LAYAN_ID,
                K.NAMA_LAYAN1 AS NAMA_LAYANAN,
                M.TEST_ID,
                M.LOINC_ID,
                M.TYPE_ID,
                M.COLLECTION_ID,
                L.LOINC_ID AS LOINC_CODE,
                L.LONG_NAME AS LOINC_NAME,
                T.SNOMED_DISPLAY AS TYPE_NAME,
                C.SNOMED_DISPLAY AS COLLECTION_NAME,
                M.AKTIF
            FROM SR01_SATUSEHAT_MAPPING_LAB M
            LEFT JOIN SR01_KEU_LAYAN_MS K
                ON K.LOKASI_ID = M.LOKASI_ID
                AND K.LAYAN_ID = M.LAYAN_ID
            LEFT JOIN SR01_SATUSEHAT_LOINC L
                ON L.LOKASI_ID = M.LOKASI_ID
                AND L.RS_ID = M.LOINC_ID
            LEFT JOIN SR01_SATUSEHAT_SNOMED_CT T
                ON T.SNOMED_ID = M.TYPE_ID
            LEFT JOIN SR01_SATUSEHAT_SNOMED_CT C
                ON C.SNOMED_ID = M.COLLECTION_ID
            WHERE M.LOKASI_ID = ?
            ORDER BY M.LAYAN_ID
        SQL;
        $recordset = $this->db->query($query, ['001']);
        return $recordset->getResultArray();
    }

    public function validReferences(array $data): bool
    {
        $query = <<<'SQL'
            SELECT
                COUNT(*) AS JUMLAH
            FROM DUAL
            WHERE EXISTS (SELECT 1 FROM SR01_KEU_LAYAN_MS WHERE LOKASI_ID = ? AND LAYAN_ID = ? AND AKTIF = '1' AND KATEGORI_ID IN ('JKL-LAB', 'PG26-LAB'))
                AND EXISTS (SELECT 1 FROM SR01_SATUSEHAT_LOINC WHERE LOKASI_ID = ? AND RS_ID = ? AND AKTIF = '1')
                AND EXISTS (SELECT 1 FROM SR01_SATUSEHAT_SNOMED_CT WHERE SNOMED_ID = ? AND AKTIF = '1')
                AND EXISTS (SELECT 1 FROM SR01_SATUSEHAT_SNOMED_CT WHERE SNOMED_ID = ? AND AKTIF = '1')
        SQL;
        $recordset = $this->db->query($query, ['001', $data['LAYAN_ID'], '001', $data['LOINC_ID'], $data['TYPE_ID'], $data['COLLECTION_ID']]);
        return (int) $recordset->getRow()->JUMLAH === 1;
    }

    public function saveMapping(array $data, string $user): bool
    {
        $key = ['LOKASI_ID' => '001', 'LAYAN_ID' => $data['LAYAN_ID']];
        $count = $this->db->table('SR01_SATUSEHAT_MAPPING_LAB')->where($key)->countAllResults();
        if ($count > 1) {
            throw new \DomainException('Terdapat mapping ganda untuk layanan ini. Hubungi administrator.');
        }
        if ($count === 1) {
            unset($data['LAYAN_ID']);
            $data['UPDATED_BY'] = $user;
            return $this->db->table('SR01_SATUSEHAT_MAPPING_LAB')->where($key)->set('UPDATED_DATE', 'SYSDATE', false)->update($data);
        }
        $data['CREATED_BY'] = $user;
        return $this->db->table('SR01_SATUSEHAT_MAPPING_LAB')->set('CREATED_DATE', 'SYSDATE', false)->insert(array_merge($key, $data));
    }
}

