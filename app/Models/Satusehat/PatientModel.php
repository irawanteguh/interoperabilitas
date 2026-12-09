<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;
use RuntimeException;

class PatientModel extends Model
{
    public function datapasien(): array
    {
        $query = "
            WITH RANAP AS (
                SELECT
                    B.PASIEN_ID,
                    MAX(B.TGL_KELUAR) AS TGL_KELUAR
                FROM SR01_KEU_EPISODE B
                WHERE B.LOKASI_ID = '001'
                AND B.AKTIF = '1'
                AND B.JENIS_EPISODE = 'I'
                AND B.STATUS_EPISODE = '55'
                GROUP BY B.PASIEN_ID
            ),
            PASIEN AS (
                SELECT
                    A.PASIEN_ID,
                    A.NO_IDENTITAS,
                    A.NAMA,
                    TO_CHAR(
                        A.SATUSEHAT_DATE,
                        'DD.MM.YYYY HH24:MI:SS'
                    ) AS SATUSEHAT_DATE,
                    A.SATUSEHAT_ID,
                    R.TGL_KELUAR,
                    CASE
                        WHEN A.SATUSEHAT_ID IS NULL
                            AND R.PASIEN_ID IS NOT NULL THEN 1
                        WHEN A.SATUSEHAT_ID IS NULL THEN 2
                        ELSE 3
                    END AS PRIORITY,
                    CASE
                        WHEN A.SATUSEHAT_ID IN ('X', 'NOT FOUND')
                        THEN DBMS_RANDOM.VALUE
                        ELSE 1
                    END AS SORT_ORDER
                FROM SR01_GEN_PASIEN_MS A
                LEFT JOIN RANAP R
                    ON R.PASIEN_ID = A.PASIEN_ID
                WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND (
                    A.SATUSEHAT_ID IS NULL
                    OR A.SATUSEHAT_ID IN ('X', 'NOT FOUND')
                )
                AND A.NO_IDENTITAS IS NOT NULL
                AND A.NO_IDENTITAS NOT IN ('\\', '-', '`')
                AND LENGTH(A.NO_IDENTITAS) = 16
            )
            SELECT *
            FROM PASIEN
            ORDER BY
                PRIORITY,
                CASE WHEN PRIORITY = 1 THEN TGL_KELUAR END DESC NULLS LAST,
                SORT_ORDER,
                PASIEN_ID
            FETCH FIRST 50 ROWS ONLY
        ";

        $recordset = $this->db->query($query);
        if ($recordset === false) {
            throw new RuntimeException('Query daftar pasien gagal dijalankan.');
        }

        $recordset = $recordset->getResult();

        return $recordset;
    }

    public function updatedatapatient($pasienid, array $data): bool
    {
        $sql = $this->db->table('SR01_GEN_PASIEN_MS')->update($data, [
            'PASIEN_ID' => $pasienid,
            'LOKASI_ID' => '001',
            'AKTIF'     => '1',
        ]);

        return $sql;
    }
}
