<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class ProcedureModel extends Model
{
    public function prosedurradiologi(string $env = 'development'): array
    {
        $query = <<<'SQL'
            SELECT
                B.PASIEN_ID,
                B.EPISODE_ID,
                B.TRANS_CO,
                B.TEST_ID,
                B.CATATAN,

                TO_CHAR(
                    R.RADIOGRAFER_DATETIME_START - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS PERFORMEDSTART,

                TO_CHAR(
                    R.RADIOGRAFER_DATETIME_END - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS PERFORMEDEND,

                TO_CHAR(
                    B.CREATED_DATE - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS TGLORDER,

                -- Encounter
                A.RESOURCE_ID AS ENCOUNTER_ID,
                A.POLI_ID,
                A.DOKTER_ID,

                -- ICD IX
                M.ICD_IX_ID AS ICDIXID,
                ICD9.KODE_ICD AS ICD9CODE,
                ICD9.LONG_DESCRIPTION AS ICD9DISPLAY,

                -- Practitioner Radiology
                UR.IHS_ID AS PRACTITIONERRADID,
                UPPER(UR.NAMA) AS PRACTITIONERRADNAME

            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN WEB_CO_RAD_DT B
                ON B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID

            JOIN SR01_SATUSEHAT_MAPPING_RAD M
                ON M.LOKASI_ID = '001'
                AND M.AKTIF = '1'
                AND M.LAYAN_ID = B.TEST_ID

            JOIN SR01_MED_ICD9_MS ICD9
                ON ICD9.KODE = M.ICD_IX_ID

            JOIN SR01_WORKLIST_RAD_DT W
                ON W.LOKASI_ID = '001'
                AND W.AKTIF = '1'
                AND W.EPISODE_ID = B.EPISODE_ID
                AND W.TRANS_CO = B.TRANS_CO
                AND W.TEST_ID = B.TEST_ID

            JOIN RAD_MANAGER.RIS_OUT R
                ON R.NO_RONTGEN = W.TRANS_RAD

            JOIN SR01_MED_DOKTER_MS D
                ON D.DOKTER_ID = R.KODE_RADIOLOG

            JOIN SR01_GEN_USER_DATA UR
                ON UR.LOKASI_ID = '001'
                AND UR.DOKTER_ID = D.DOKTER_ID_RAD

            WHERE B.SHOW_ITEM = '1'
                AND A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.ENVIRONMENT = ?
                AND A.RESOURCE_ID IS NOT NULL

            AND EXISTS (
                SELECT 1
                FROM SR01_WORKLIST_RAD WR
                WHERE WR.LOKASI_ID = '001'
                AND WR.AKTIF = '1'
                AND WR.STATUS = '1'
                AND WR.PASIEN_ID = B.PASIEN_ID
                AND WR.EPISODE_ID = B.EPISODE_ID
                AND WR.TRANS_CO = B.TRANS_CO
            )

            AND EXISTS (
                SELECT 1
                FROM SR01_SATUSEHAT_TRANS_SERVICEREQUEST E
                WHERE E.LOKASI_ID = '001'
                AND E.PASIEN_ID = B.PASIEN_ID
                AND E.EPISODE_ID = B.EPISODE_ID
                AND E.LAYAN_ID = B.TEST_ID
                AND E.IDENTIFIER = B.TRANS_CO || '-' || B.TEST_ID
                AND E.AKTIF = '1'
                AND E.JENIS = '1'
                AND E.ENVIRONMENT = ?
            )

            AND NOT EXISTS (
                SELECT 1
                FROM SR01_SATUSEHAT_TRANS_PROCEDURE E
                WHERE E.LOKASI_ID = '001'
                AND E.PASIEN_ID = B.PASIEN_ID
                AND E.EPISODE_ID = B.EPISODE_ID
                AND E.LAYAN_ID = B.TEST_ID
                AND E.IDENTIFIER = B.TRANS_CO || '-' || B.TEST_ID
                AND E.AKTIF = '1'
                AND E.JENIS = '1'
                AND E.ENVIRONMENT = ?
            )

            ORDER BY B.CREATED_DATE DESC, B.TRANS_CO ASC, B.TEST_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$env, $env, $env])->getResult();
    }

}
