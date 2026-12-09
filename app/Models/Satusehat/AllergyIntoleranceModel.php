<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class AllergyIntoleranceModel extends Model
{
    public function alergiudangrawatjalan(string $environment): array
    {
        $query = <<<'SQL'
            SELECT E.LOKASI_ID, E.PASIEN_ID, E.EPISODE_ID, E.DOKTER_ID, E.ENCOUNTER_ID, U.IHS_ID AS PRACTITIONER_ID
            FROM (
                SELECT
                    A.LOKASI_ID,
                    A.PASIEN_ID,
                    A.EPISODE_ID,
                    A.DOKTER_ID,
                    A.RESOURCE_ID AS ENCOUNTER_ID,
                    A.CREATED_DATE,
                    ROW_NUMBER() OVER (
                        PARTITION BY A.LOKASI_ID, A.PASIEN_ID
                        ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID ASC
                    ) AS ENCOUNTER_RANK
                FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A
                WHERE A.LOKASI_ID = '001'
                    AND A.AKTIF = '1'
                    AND A.JENIS = '1'
                    AND A.ENVIRONMENT = ?
                    AND A.RESOURCE_ID IS NOT NULL
                    AND EXISTS (
                        SELECT 1
                        FROM WEB_CO_ALERGI_DT B
                        WHERE B.PASIEN_ID = A.PASIEN_ID
                            AND UPPER(B.ALERGI) LIKE '%UDANG%'
                    )
                    AND NOT EXISTS (
                        SELECT 1
                        FROM SR01_SATUSEHAT_TRANS_ALLERGY L
                        WHERE L.LOKASI_ID = A.LOKASI_ID
                            AND L.PASIEN_ID = A.PASIEN_ID
                            AND L.ENVIRONMENT = A.ENVIRONMENT
                            AND L.JENIS = '1'
                            AND L.IDENTIFIER = 'UDANG-' || A.PASIEN_ID
                            AND L.STATUS = 'Success'
                    )
            ) E
            JOIN (
                SELECT LOKASI_ID, DOKTER_ID, MAX(IHS_ID) AS IHS_ID
                FROM SR01_GEN_USER_DATA
                WHERE AKTIF = '1'
                    AND IHS_ID NOT IN ('NOT FOUND', 'X')
                GROUP BY LOKASI_ID, DOKTER_ID
                HAVING COUNT(DISTINCT IHS_ID) = 1
            ) U
                ON U.LOKASI_ID = E.LOKASI_ID
                AND U.DOKTER_ID = E.DOKTER_ID
            WHERE E.ENCOUNTER_RANK = 1
            ORDER BY E.CREATED_DATE DESC NULLS LAST, E.ENCOUNTER_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
