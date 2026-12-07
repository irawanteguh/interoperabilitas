<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class QuestionnaireResponseModel extends Model
{
    public function rawatjalan(string $environment): array
    {
        $query = <<<'SQL'
            SELECT LOKASI_ID, PASIEN_ID, EPISODE_ID, DOKTER_ID, ENCOUNTER_ID, MASALAH_NUTRISI, IHS_ID, NAMA, AUTHORED
            FROM (
                SELECT
                    A.LOKASI_ID,
                    A.PASIEN_ID,
                    A.EPISODE_ID,
                    A.DOKTER_ID,
                    A.RESOURCE_ID AS ENCOUNTER_ID,
                    B.MASALAH_NUTRISI,
                    C.IHS_ID,
                    C.NAMA,
                    TO_CHAR(B.CREATED_DATE - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS AUTHORED,
                    A.CREATED_DATE,
                    ROW_NUMBER() OVER (
                        PARTITION BY A.LOKASI_ID, A.PASIEN_ID, A.EPISODE_ID, A.RESOURCE_ID
                        ORDER BY B.CREATED_DATE DESC NULLS LAST, B.ROWID DESC, C.USER_ID ASC
                    ) AS ASSESSMENT_RANK
                FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

                JOIN SR01_MED_ASSESMEN_AWAL B
                    ON B.AKTIF = '1'
                    AND B.MASALAH_NUTRISI IN ('1', '2')
                    AND B.PASIEN_ID = A.PASIEN_ID
                    AND B.EPISODE_ID = A.EPISODE_ID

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
                        FROM SR01_SATUSEHAT_TRANS_QUESTIONNAIRE L
                        WHERE L.LOKASI_ID = A.LOKASI_ID
                            AND L.PASIEN_ID = A.PASIEN_ID
                            AND L.EPISODE_ID = A.EPISODE_ID
                            AND L.ENCOUNTER_ID = A.RESOURCE_ID
                            AND L.JENIS = A.JENIS
                            AND L.ENVIRONMENT = A.ENVIRONMENT
                            AND L.IDENTIFIER = 'Q0014-' || A.EPISODE_ID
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
