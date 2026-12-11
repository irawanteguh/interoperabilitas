<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class ImagingStudyModel extends Model
{
    public function studiradiologi(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.LOKASI_ID,
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.RESOURCE_ID AS ENCOUNTER_ID,
                A.IHS_ID,
                A.NAME,
                W.TRANS_RAD AS ACCESSION_NUMBER,
                MAX(S.RESOURCE_ID) KEEP (DENSE_RANK FIRST ORDER BY S.CREATED_DATE DESC NULLS LAST, S.RESOURCE_ID DESC) AS SERVICE_REQUEST_ID,
                MAX(M.MODALITY_CODE) AS MODALITY_CODE,
                TO_CHAR(MAX(R.RADIOLOG_DATETIME_START) - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS STARTED
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A
            JOIN WEB_CO_RAD_DT B
                ON B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID
            JOIN SR01_WORKLIST_RAD_DT W
                ON W.LOKASI_ID = A.LOKASI_ID
                AND W.EPISODE_ID = A.EPISODE_ID
                AND W.TRANS_CO = B.TRANS_CO
                AND W.TEST_ID = B.TEST_ID
                AND W.AKTIF = '1'
            JOIN SR01_SATUSEHAT_MAPPING_RAD M
                ON M.LOKASI_ID = A.LOKASI_ID
                AND M.LAYAN_ID = B.TEST_ID
                AND M.AKTIF = '1'
            JOIN RAD_MANAGER.RIS_OUT R
                ON R.NO_RONTGEN = W.TRANS_RAD
            JOIN SR01_SATUSEHAT_TRANS_SERVICEREQUEST S
                ON S.LOKASI_ID = A.LOKASI_ID
                AND S.PASIEN_ID = A.PASIEN_ID
                AND S.EPISODE_ID = A.EPISODE_ID
                AND S.ENCOUNTER_ID = A.RESOURCE_ID
                AND S.IDENTIFIER = B.TRANS_CO || '-' || B.TEST_ID
                AND S.JENIS = '1'
                AND S.ENVIRONMENT = A.ENVIRONMENT
                AND S.AKTIF = '1'
                AND S.STATUS = 'Success'
                AND S.RESOURCE_ID IS NOT NULL
            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.STATUS = 'Success'
                AND A.RESOURCE_ID IS NOT NULL
                AND A.ENVIRONMENT = ?
                AND B.SHOW_ITEM = '1'
                AND W.TRANS_RAD IS NOT NULL
                AND R.RADIOLOG_DATETIME_START IS NOT NULL
                AND EXISTS (
                    SELECT 1
                    FROM SR01_WORKLIST_RAD WR
                    WHERE WR.LOKASI_ID = A.LOKASI_ID
                        AND WR.PASIEN_ID = A.PASIEN_ID
                        AND WR.EPISODE_ID = A.EPISODE_ID
                        AND WR.TRANS_CO = B.TRANS_CO
                        AND WR.AKTIF = '1'
                        AND WR.STATUS = '1'
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_IMAGINGSTUDY E
                    WHERE E.LOKASI_ID = A.LOKASI_ID
                        AND E.PASIEN_ID = A.PASIEN_ID
                        AND E.EPISODE_ID = A.EPISODE_ID
                        AND E.IDENTIFIER = W.TRANS_RAD
                        AND E.ENVIRONMENT = A.ENVIRONMENT
                        AND E.JENIS = '1'
                        AND E.STATUS = 'Success'
                )
            GROUP BY A.LOKASI_ID, A.PASIEN_ID, A.EPISODE_ID, A.RESOURCE_ID, A.IHS_ID, A.NAME, W.TRANS_RAD
            HAVING COUNT(DISTINCT M.MODALITY_CODE) = 1
            ORDER BY MAX(A.CREATED_DATE) DESC NULLS LAST, A.EPISODE_ID, W.TRANS_RAD
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
