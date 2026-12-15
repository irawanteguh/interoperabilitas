<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class ClinicalImpressionModel extends Model
{
    public function rawatjalan(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.LOKASI_ID,
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.DOKTER_ID,
                A.IHS_ID,
                A.NAME,
                A.RESOURCE_ID AS ENCOUNTER_ID,
                MAX(A.CREATED_DATE) AS CREATED_DATE,
                LISTAGG(DISTINCT TRIM(B.A), CHR(10) || CHR(10))
                    WITHIN GROUP (ORDER BY TRIM(B.A)) AS ASSESSMENT
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN WEB_CO_DIAGNOSA_DT B
                ON B.SHOW_ITEM = '1'
                AND B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS = '1'
                AND A.ENVIRONMENT = ?
                AND A.RESOURCE_ID IS NOT NULL
                AND TRIM(B.A) IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_CLINICALIMP C
                    WHERE C.LOKASI_ID = A.LOKASI_ID
                        AND C.PASIEN_ID = A.PASIEN_ID
                        AND C.EPISODE_ID = A.EPISODE_ID
                        AND C.ENCOUNTER_ID = A.RESOURCE_ID
                        AND C.JENIS = '1'
                        AND C.ENVIRONMENT = A.ENVIRONMENT
                        AND C.STATUS = 'Success'
                )

            GROUP BY A.LOKASI_ID, A.PASIEN_ID, A.EPISODE_ID, A.DOKTER_ID, A.RESOURCE_ID, A.IHS_ID, A.NAME
            ORDER BY CREATED_DATE DESC, ENCOUNTER_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
