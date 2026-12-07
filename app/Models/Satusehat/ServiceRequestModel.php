<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;
use RuntimeException;

class ServiceRequestModel extends Model
{
    public function orderradiologi(string $env = 'development'): array
    {
        $query = <<<'SQL'
            SELECT
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.TRANS_CO,
                A.TEST_ID,
                A.CATATAN,

                TO_CHAR(
                    A.CREATED_DATE - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS TGLORDER,

                -- Encounter
                S.RESOURCE_ID AS ENCOUNTER_ID,
                S.POLI_ID,
                S.DOKTER_ID,

                -- LOINC
                M.LOINC_ID AS LOINCIDRS,
                L.LOINC_ID AS LOINCCODE,
                L.LONG_NAME AS LOINCDESC,

                -- Pelayanan
                K.NAMA_LAYAN1 AS NAMAPELAYANAN,
                W.TRANS_RAD,

                -- Practitioner Index
                U.IHS_ID AS PRACTITIONERID,
                UPPER(U.NAMA) AS PRACTITIONERNAME,

                -- Practitioner Radiology
                UR.IHS_ID AS PRACTITIONERRADID,
                UPPER(UR.NAMA) AS PRACTITIONERRADNAME

            FROM WEB_CO_RAD_DT A

            JOIN SR01_GEN_USER_DATA U
                ON U.LOKASI_ID = '001'
            AND U.DOKTER_ID = A.CREATED_BY
            AND U.AKTIF = '1'
            AND U.IHS_ID <> 'NOT FOUND'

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

            JOIN SR01_SATUSEHAT_LOINC L
                ON L.LOKASI_ID = '001'
            AND L.AKTIF = '1'
            AND L.RS_ID = M.LOINC_ID

            JOIN SR01_KEU_LAYAN_MS K
                ON K.LOKASI_ID = '001'
            AND K.AKTIF = '1'
            AND K.LAYAN_ID = A.TEST_ID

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
                FROM SR01_WORKLIST_RAD WR
                WHERE WR.LOKASI_ID = '001'
                AND WR.AKTIF = '1'
                AND WR.STATUS = '1'
                AND WR.PASIEN_ID = A.PASIEN_ID
                AND WR.EPISODE_ID = A.EPISODE_ID
                AND WR.TRANS_CO = A.TRANS_CO
            )

            AND NOT EXISTS (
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

            ORDER BY A.CREATED_DATE DESC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$env, $env])->getResult();
    }

    public function orderlab(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                S.LOKASI_ID,
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.TRANS_CO,
                A.TEST_ID,
                A.CATATAN,
                TO_CHAR(
                    A.CREATED_DATE - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS TGLORDER,
                S.RESOURCE_ID AS ENCOUNTER_ID,
                S.POLI_ID,
                S.DOKTER_ID,
                M.LOINC_ID AS LOINCIDRS,
                L.LOINC_ID AS LOINCCODE,
                L.LONG_NAME AS LOINCDESC,
                K.NAMA_LAYAN1 AS NAMAPELAYANAN,
                U.IHS_ID AS PRACTITIONERID,
                UPPER(U.NAMA) AS PRACTITIONERNAME
            FROM WEB_CO_LAB_DT A

            JOIN SR01_GEN_USER_DATA U
                ON U.LOKASI_ID = '001'
                AND U.DOKTER_ID = A.CREATED_BY
                AND U.AKTIF = '1'
                AND U.IHS_ID NOT IN ('NOT FOUND', 'X')

            JOIN SR01_SATUSEHAT_TRANS_ENCOUNTER S
                ON S.LOKASI_ID = '001'
                AND S.PASIEN_ID = A.PASIEN_ID
                AND S.EPISODE_ID = A.EPISODE_ID
                AND S.AKTIF = '1'
                AND S.ENVIRONMENT = ?
                AND S.RESOURCE_ID IS NOT NULL

            JOIN SR01_SATUSEHAT_MAPPING_LAB M
                ON M.LOKASI_ID = '001'
                AND M.AKTIF = '1'
                AND M.LAYAN_ID = A.TEST_ID

            JOIN SR01_SATUSEHAT_LOINC L
                ON L.LOKASI_ID = '001'
                AND L.AKTIF = '1'
                AND L.RS_ID = M.LOINC_ID

            JOIN SR01_KEU_LAYAN_MS K
                ON K.LOKASI_ID = '001'
                AND K.AKTIF = '1'
                AND K.LAYAN_ID = A.TEST_ID

            WHERE A.SHOW_ITEM = '1'
                AND EXISTS (
                    SELECT 1
                    FROM SR01_WORKLIST_LAB WR
                    WHERE WR.LOKASI_ID = S.LOKASI_ID
                        AND WR.AKTIF = '1'
                        AND WR.STATUS = '1'
                        AND WR.PASIEN_ID = A.PASIEN_ID
                        AND WR.EPISODE_ID = A.EPISODE_ID
                        AND WR.TRANS_CO = A.TRANS_CO
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_SERVICEREQUEST E
                    WHERE E.LOKASI_ID = S.LOKASI_ID
                        AND E.PASIEN_ID = A.PASIEN_ID
                        AND E.EPISODE_ID = A.EPISODE_ID
                        AND E.LAYAN_ID = A.TEST_ID
                        AND E.IDENTIFIER = A.TRANS_CO || '-' || A.TEST_ID
                        AND E.AKTIF = '1'
                        AND E.JENIS = '2'
                        AND E.ENVIRONMENT = ?
                )

            ORDER BY A.CREATED_DATE DESC, A.TRANS_CO ASC, A.TEST_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment, $environment])->getResult();
    }

}

