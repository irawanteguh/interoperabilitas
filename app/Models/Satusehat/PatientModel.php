<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;
use RuntimeException;

class PatientModel extends Model
{
    public function datapasien(): array
    {
        $query = "
            SELECT
                A.PASIEN_ID,
                A.NO_IDENTITAS,
                A.NAMA,
                A.SATUSEHAT_ID,
                B.JENIS_EPISODE,
                MAX(B.TGL_KELUAR) AS TGLKELUAR,

                CASE
                    WHEN A.SATUSEHAT_ID IN ('X', 'NOT FOUND')
                    THEN DBMS_RANDOM.VALUE
                    ELSE 1
                END AS SORT_ORDER

            FROM SR01_GEN_PASIEN_MS A

            JOIN SR01_KEU_EPISODE B
                ON B.LOKASI_ID = A.LOKASI_ID
                AND B.PASIEN_ID = A.PASIEN_ID
                AND B.STATUS_EPISODE = '55'

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND (
                    A.SATUSEHAT_ID IS NULL
                    OR A.SATUSEHAT_ID IN ('X', 'NOT FOUND')
                )
                AND A.NO_IDENTITAS IS NOT NULL
                AND REGEXP_LIKE(A.NO_IDENTITAS, '^[0-9]{16}$')

            GROUP BY
                A.PASIEN_ID,
                A.NO_IDENTITAS,
                A.NAMA,
                A.SATUSEHAT_ID,
                B.JENIS_EPISODE

            ORDER BY
                JENIS_EPISODE ASC,
                SORT_ORDER DESC,
                TGLKELUAR DESC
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
