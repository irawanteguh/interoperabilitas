<?php

namespace App\Modules\Dashboard\Models;

use CodeIgniter\Model;

class ModelDashboard extends Model
{
    public function getDataPatientMapping(): array
    {
        $query = "
            SELECT
                COUNT(CASE WHEN A.SATUSEHAT_ID IS NULL THEN 1 END) AS BELUM,
                COUNT(CASE WHEN A.SATUSEHAT_ID IS NOT NULL AND A.SATUSEHAT_ID NOT IN ('X', 'NOT FOUND') THEN 1 END) AS SUDAH,
                COUNT(CASE WHEN A.SATUSEHAT_ID IN ('X', 'NOT FOUND') THEN 1 END) AS NOTFOUND
            FROM SR01_GEN_PASIEN_MS A
            WHERE A.LOKASI_ID = ?
                AND A.AKTIF = '1'
        ";
        $recordset = $this->db->query($query, ['001']);
        return $recordset->getResultArray();
    }

    public function getDataEncounter(): array
    {
        $query = "
            SELECT
                TO_CHAR(E.BULAN, 'YYYY-MM') AS PERIODE,
                SUM(CASE WHEN E.JENIS = '2' THEN 1 ELSE 0 END) AS IGD,
                SUM(CASE WHEN E.JENIS = '1' THEN 1 ELSE 0 END) AS RJ,
                SUM(CASE WHEN E.JENIS = '3' THEN 1 ELSE 0 END) AS RI
            FROM (
                SELECT DISTINCT
                    A.PASIEN_ID,
                    A.EPISODE_ID,
                    A.JENIS,
                    TRUNC(B.TGL_MASUK, 'MM') AS BULAN
                FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A
                JOIN SR01_KEU_EPISODE B
                    ON B.PASIEN_ID = A.PASIEN_ID
                    AND B.EPISODE_ID = A.EPISODE_ID
                    AND B.LOKASI_ID = A.LOKASI_ID
                WHERE A.LOKASI_ID = ?
                    AND A.AKTIF = '1'
                    AND A.ENVIRONMENT = ?
                    AND A.JENIS IN ('1', '2', '3')
                    AND B.TGL_MASUK IS NOT NULL
            ) E
            GROUP BY E.BULAN
            ORDER BY E.BULAN
        ";
        $recordset = $this->db->query($query, ['001', 'production']);
        return $recordset->getResultArray();
    }
}
