<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class ImmunizationModel extends Model
{
    public function vaksinpertama(string $environment): array
    {
        $query = <<<'SQL'
            SELECT LOKASI_ID, PASIEN_ID, EPISODE_ID, DOKTER_ID, ENCOUNTER_ID, VAKSIN_PERTAMA, RECORDED, PRACTITIONER_ID
            FROM (
                SELECT
                    A.LOKASI_ID,
                    A.PASIEN_ID,
                    A.EPISODE_ID,
                    A.DOKTER_ID,
                    A.IHS_ID,
                A.NAME,
                A.RESOURCE_ID AS ENCOUNTER_ID,
                    UPPER(TRIM(B.VAKSIN_PERTAMA)) AS VAKSIN_PERTAMA,
                    TO_CHAR(B.CREATED_DATE - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS RECORDED,
                    C.IHS_ID AS PRACTITIONER_ID,
                    A.CREATED_DATE,
                    ROW_NUMBER() OVER (
                        PARTITION BY A.LOKASI_ID, A.PASIEN_ID
                        ORDER BY B.CREATED_DATE DESC NULLS LAST, A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID, B.ROWID, C.USER_ID
                    ) AS ASSESSMENT_RANK
                FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

                JOIN SR01_MED_ASSESMEN_AWAL B
                    ON B.AKTIF = '1'
                    AND B.PASIEN_ID = A.PASIEN_ID
                    AND B.EPISODE_ID = A.EPISODE_ID
                    AND UPPER(TRIM(B.VAKSIN_PERTAMA)) IN ('SINOVAC', 'PFIZER', 'ASTRAZANECA', 'ASTRAZENECA')

                JOIN SR01_GEN_USER_DATA C
                    ON C.AKTIF = '1'
                    AND C.LOKASI_ID = A.LOKASI_ID
                    AND 'SIRS01_' || UPPER(C.USER_ID) = UPPER(B.CREATED_BY)

                WHERE A.LOKASI_ID = '001'
                    AND A.AKTIF = '1'
                    AND A.JENIS = '1'
                    AND A.ENVIRONMENT = ?
                    AND A.RESOURCE_ID IS NOT NULL
                    AND NOT EXISTS (
                        SELECT 1
                        FROM SR01_SATUSEHAT_TRANS_IMMUNIZATION L
                        WHERE L.LOKASI_ID = A.LOKASI_ID
                            AND L.PASIEN_ID = A.PASIEN_ID
                            AND L.ENVIRONMENT = A.ENVIRONMENT
                            AND L.JENIS = '1'
                            AND L.STATUS = 'Success'
                    )
            )
            WHERE ASSESSMENT_RANK = 1
            ORDER BY CREATED_DATE DESC NULLS LAST, ENCOUNTER_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
