<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class AllergyIntoleranceModel extends Model
{
    public function alergiudangrawatjalan(string $environment): array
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
                U.IHS_ID AS PRACTITIONER_ID
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN SR01_GEN_USER_DATA U
                ON U.DOKTER_ID = A.DOKTER_ID
                AND U.LOKASI_ID = A.LOKASI_ID
                AND U.AKTIF = '1'
                AND U.IHS_ID NOT IN ('NOT FOUND', 'X')

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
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
            ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
