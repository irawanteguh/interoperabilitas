<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class ObservationModel extends Model
{
    public function observasiradiologi(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                W.LOKASI_ID,
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.TRANS_CO,
                A.TEST_ID,
                S.ENCOUNTER_ID,
                S.RESOURCE_ID AS SERVICE_REQUEST_ID,
                PR.RESOURCE_ID AS PROCEDURE_ID,
                U.DOKTER_ID,
                U.IHS_ID AS PRACTITIONER_ID,
                L.LOINC_ID AS LOINC_CODE,
                L.LONG_NAME AS LOINC_DISPLAY,
                TO_CHAR(
                    R.RADIOLOG_DATETIME_START - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS EFFECTIVE_DATETIME,
                TO_CHAR(
                    R.RADIOLOG_DATETIME_END - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS ISSUED,
                R.EXPERTISE_TEXT_CONCLUSION AS CONCLUSION
            FROM WEB_CO_RAD_DT A

            JOIN SR01_WORKLIST_RAD_DT W
                ON W.LOKASI_ID = '001'
                AND W.AKTIF = '1'
                AND W.EPISODE_ID = A.EPISODE_ID
                AND W.TRANS_CO = A.TRANS_CO
                AND W.TEST_ID = A.TEST_ID

            JOIN RAD_MANAGER.RIS_OUT R
                ON R.NO_RONTGEN = W.TRANS_RAD

            JOIN SR01_MED_DOKTER_MS D
                ON D.DOKTER_ID = R.KODE_RADIOLOG

            JOIN SR01_GEN_USER_DATA U
                ON U.LOKASI_ID = W.LOKASI_ID
                AND U.DOKTER_ID = D.DOKTER_ID_RAD
                AND U.IHS_ID NOT IN ('NOT FOUND', 'X')

            JOIN SR01_SATUSEHAT_MAPPING_RAD M
                ON M.LOKASI_ID = W.LOKASI_ID
                AND M.AKTIF = '1'
                AND M.LAYAN_ID = A.TEST_ID

            JOIN SR01_SATUSEHAT_LOINC L
                ON L.LOKASI_ID = W.LOKASI_ID
                AND L.AKTIF = '1'
                AND L.RS_ID = M.LOINC_ID

            JOIN SR01_SATUSEHAT_TRANS_SERVICEREQUEST S
                ON S.LOKASI_ID = W.LOKASI_ID
                AND S.PASIEN_ID = A.PASIEN_ID
                AND S.EPISODE_ID = A.EPISODE_ID
                AND S.LAYAN_ID = A.TEST_ID
                AND S.IDENTIFIER = A.TRANS_CO || '-' || A.TEST_ID
                AND S.AKTIF = '1'
                AND S.JENIS = '1'
                AND S.ENVIRONMENT = ?
                AND S.ENCOUNTER_ID IS NOT NULL
                AND S.RESOURCE_ID IS NOT NULL

            JOIN SR01_SATUSEHAT_TRANS_PROCEDURE PR
                ON PR.LOKASI_ID = S.LOKASI_ID
                AND PR.PASIEN_ID = S.PASIEN_ID
                AND PR.EPISODE_ID = S.EPISODE_ID
                AND PR.ENCOUNTER_ID = S.ENCOUNTER_ID
                AND PR.LAYAN_ID = S.LAYAN_ID
                AND PR.IDENTIFIER = S.IDENTIFIER
                AND PR.AKTIF = '1'
                AND PR.JENIS = S.JENIS
                AND PR.ENVIRONMENT = S.ENVIRONMENT
                AND PR.RESOURCE_ID IS NOT NULL

            WHERE A.SHOW_ITEM = '1'
                AND R.RADIOLOG_DATETIME_START IS NOT NULL
                AND R.RADIOLOG_DATETIME_END >= R.RADIOLOG_DATETIME_START
                AND R.EXPERTISE_TEXT_CONCLUSION IS NOT NULL
                AND EXISTS (
                    SELECT 1
                    FROM SR01_GEN_PASIEN_MS P
                    WHERE P.LOKASI_ID = S.LOKASI_ID
                        AND P.PASIEN_ID = S.PASIEN_ID
                        AND P.AKTIF = '1'
                        AND P.ACC_SATUSEHAT = 'Y'
                        AND P.ACC_SATUSEHAT_FASKES IS NOT NULL
                )
                AND EXISTS (
                    SELECT 1
                    FROM SR01_WORKLIST_RAD WR
                    WHERE WR.LOKASI_ID = W.LOKASI_ID
                        AND WR.AKTIF = '1'
                        AND WR.STATUS = '1'
                        AND WR.PASIEN_ID = A.PASIEN_ID
                        AND WR.EPISODE_ID = A.EPISODE_ID
                        AND WR.TRANS_CO = A.TRANS_CO
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_OBSERVATION E
                    WHERE E.LOKASI_ID = S.LOKASI_ID
                        AND E.IDENTIFIER = S.IDENTIFIER
                        AND E.JENIS = '1'
                        AND E.ENVIRONMENT = S.ENVIRONMENT
                )
            ORDER BY R.RADIOLOG_DATETIME_END DESC, A.TRANS_CO, A.TEST_ID
            FETCH FIRST 1 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
