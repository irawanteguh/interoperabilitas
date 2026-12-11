<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class SpecimenModel extends Model
{
    public function specimenlab(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                S.LOKASI_ID,
                S.PASIEN_ID,
                S.EPISODE_ID,
                S.DOKTER_ID,
                A.IHS_ID,
                A.NAME,
                A.RESOURCE_ID AS ENCOUNTER_ID,
                S.RESOURCE_ID AS SERVICE_REQUEST_ID,
                S.IDENTIFIER,
                T.SNOMED_ID AS TYPE_CODE,
                C.SNOMED_ID AS COLLECTION_CODE
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN SR01_SATUSEHAT_TRANS_SERVICEREQUEST S
                ON S.LOKASI_ID = A.LOKASI_ID
                AND S.PASIEN_ID = A.PASIEN_ID
                AND S.EPISODE_ID = A.EPISODE_ID
                AND S.ENCOUNTER_ID = A.RESOURCE_ID
                AND S.ENVIRONMENT = A.ENVIRONMENT

            JOIN SR01_SATUSEHAT_MAPPING_LAB M
                ON M.LOKASI_ID = S.LOKASI_ID
                AND M.AKTIF = '1'
                AND EXISTS (
                    SELECT 1
                    FROM WEB_CO_LAB_DT B
                    WHERE B.PASIEN_ID = S.PASIEN_ID
                        AND B.EPISODE_ID = S.EPISODE_ID
                        AND B.TEST_ID = M.LAYAN_ID
                        AND S.IDENTIFIER = B.TRANS_CO || '-' || B.TEST_ID
                )

            JOIN SR01_SATUSEHAT_SNOMED_CT T
                ON T.SNOMED_ID = M.TYPE_ID

            JOIN SR01_SATUSEHAT_SNOMED_CT C
                ON C.SNOMED_ID = M.COLLECTION_ID

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.STATUS = 'Success'
                AND A.ENVIRONMENT = ?
                AND S.AKTIF = '1'
                AND S.STATUS = 'Success'
                AND S.JENIS = '2'
                AND S.RESOURCE_ID IS NOT NULL
                AND S.IDENTIFIER IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_SPECIMEN L
                    WHERE L.LOKASI_ID = S.LOKASI_ID
                        AND L.PASIEN_ID = S.PASIEN_ID
                        AND L.EPISODE_ID = S.EPISODE_ID
                        AND L.ENCOUNTER_ID = S.ENCOUNTER_ID
                        AND L.IDENTIFIER = S.IDENTIFIER
                        AND L.STATUS = 'Success'
                        AND L.JENIS = '1'
                        AND L.ENVIRONMENT = S.ENVIRONMENT
                )

            ORDER BY S.CREATED_DATE DESC, S.RESOURCE_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
