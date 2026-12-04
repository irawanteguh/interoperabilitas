<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class ProcedureModel extends Model
{
    public function prosedurradiologi(string $env = 'development'): array
    {
        $query = <<<'SQL'
            SELECT
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.TRANS_CO,
                A.TEST_ID,
                A.CATATAN,

                TO_CHAR(
                    R.RADIOGRAFER_DATETIME_START - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS PERFORMEDSTART,

                TO_CHAR(
                    R.RADIOGRAFER_DATETIME_END - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS PERFORMEDEND,

                TO_CHAR(
                    A.CREATED_DATE - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS TGLORDER,

                -- Encounter
                S.RESOURCE_ID AS ENCOUNTER_ID,
                S.POLI_ID,
                S.DOKTER_ID,

                -- ICD IX
                M.ICD_IX_ID AS ICDIXID,
                ICD9.KODE_ICD AS ICD9CODE,
                ICD9.LONG_DESCRIPTION AS ICD9DISPLAY,

                -- Practitioner Radiology
                UR.IHS_ID AS PRACTITIONERRADID,
                UPPER(UR.NAMA) AS PRACTITIONERRADNAME

            FROM WEB_CO_RAD_DT A

            JOIN SR01_SATUSEHAT_TRANS_ENCOUNTER S
                ON S.LOKASI_ID = '001'
                AND S.PASIEN_ID = A.PASIEN_ID
                AND S.EPISODE_ID = A.EPISODE_ID
                AND S.AKTIF = '1'
                AND S.ENVIRONMENT = ?
                AND S.RESOURCE_ID IS NOT NULL

            JOIN SR01_SATUSEHAT_MAPPING_RAD M
                ON M.LOKASI_ID = '001'
                AND M.AKTIF = '1'
                AND M.LAYAN_ID = A.TEST_ID

            JOIN SR01_MED_ICD9_MS ICD9
                ON ICD9.KODE = M.ICD_IX_ID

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

            JOIN SR01_GEN_USER_DATA UR
                ON UR.LOKASI_ID = '001'
                AND UR.DOKTER_ID = D.DOKTER_ID_RAD

            WHERE A.SHOW_ITEM = '1'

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
                WHERE WR.LOKASI_ID = '001'
                AND WR.AKTIF = '1'
                AND WR.STATUS = '1'
                AND WR.PASIEN_ID = A.PASIEN_ID
                AND WR.EPISODE_ID = A.EPISODE_ID
                AND WR.TRANS_CO = A.TRANS_CO
            )

            AND EXISTS (
                SELECT 1
                FROM SR01_SATUSEHAT_TRANS_SERVICEREQUEST E
                WHERE E.LOKASI_ID = '001'
                AND E.PASIEN_ID = A.PASIEN_ID
                AND E.EPISODE_ID = A.EPISODE_ID
                AND E.LAYAN_ID = A.TEST_ID
                AND E.IDENTIFIER = A.TRANS_CO || '-' || A.TEST_ID
                AND E.AKTIF = '1'
                AND E.JENIS = '1'
                AND E.ENVIRONMENT = ?
            )

            AND NOT EXISTS (
                SELECT 1
                FROM SR01_SATUSEHAT_TRANS_PROCEDURE E
                WHERE E.LOKASI_ID = '001'
                AND E.PASIEN_ID = A.PASIEN_ID
                AND E.EPISODE_ID = A.EPISODE_ID
                AND E.LAYAN_ID = A.TEST_ID
                AND E.IDENTIFIER = A.TRANS_CO || '-' || A.TEST_ID
                AND E.AKTIF = '1'
                AND E.JENIS = '1'
                AND E.ENVIRONMENT = ?
            )

            ORDER BY A.CREATED_DATE DESC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$env, $env, $env])->getResult();
    }

}
