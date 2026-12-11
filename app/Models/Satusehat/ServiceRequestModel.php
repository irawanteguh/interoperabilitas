<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class ServiceRequestModel extends Model
{
    public function orderradiologi(string $env = 'development'): array
    {
        $query = <<<'SQL'
            SELECT
                B.PASIEN_ID,
                B.EPISODE_ID,
                B.TRANS_CO,
                B.TEST_ID,
                B.CATATAN,

                TO_CHAR(
                    B.CREATED_DATE - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS TGLORDER,

                -- Encounter
                A.IHS_ID,
                A.NAME,
                A.RESOURCE_ID AS ENCOUNTER_ID,
                A.POLI_ID,
                A.DOKTER_ID,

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

            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN WEB_CO_RAD_DT B
                ON B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID

            JOIN SR01_GEN_USER_DATA U
                ON U.LOKASI_ID = '001'
            AND U.DOKTER_ID = B.CREATED_BY
            AND U.AKTIF = '1'
            AND U.IHS_ID NOT IN ('NOT FOUND', 'X')

            JOIN SR01_SATUSEHAT_MAPPING_RAD M
                ON M.LOKASI_ID = '001'
            AND M.AKTIF = '1'
            AND M.LAYAN_ID = B.TEST_ID

            JOIN SR01_SATUSEHAT_LOINC L
                ON L.LOKASI_ID = '001'
            AND L.AKTIF = '1'
            AND L.RS_ID = M.LOINC_ID

            JOIN SR01_KEU_LAYAN_MS K
                ON K.LOKASI_ID = '001'
            AND K.AKTIF = '1'
            AND K.LAYAN_ID = B.TEST_ID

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
                AND A.EPISODE_ID='126113389781'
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

            AND NOT EXISTS (
                SELECT 1
                FROM SR01_SATUSEHAT_TRANS_SERVICEREQUEST E
                WHERE E.LOKASI_ID = '001'
                AND E.PASIEN_ID = B.PASIEN_ID
                AND E.EPISODE_ID = B.EPISODE_ID
                AND E.IDENTIFIER = B.TRANS_CO || '-' || B.TEST_ID
                AND E.AKTIF = '1'
                AND E.JENIS = '1'
                AND E.ENVIRONMENT = ?
            )

            ORDER BY B.CREATED_DATE DESC, B.TRANS_CO ASC, B.TEST_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$env, $env])->getResult();
    }

    public function orderlab(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.LOKASI_ID,
                B.PASIEN_ID,
                B.EPISODE_ID,
                B.TRANS_CO,
                B.TEST_ID,
                B.CATATAN,
                TO_CHAR(
                    B.CREATED_DATE - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS TGLORDER,
                A.IHS_ID,
                A.NAME,
                A.RESOURCE_ID AS ENCOUNTER_ID,
                A.POLI_ID,
                A.DOKTER_ID,
                M.LOINC_ID AS LOINCIDRS,
                L.LOINC_ID AS LOINCCODE,
                L.LONG_NAME AS LOINCDESC,
                K.NAMA_LAYAN1 AS NAMAPELAYANAN,
                U.IHS_ID AS PRACTITIONERID,
                UPPER(U.NAMA) AS PRACTITIONERNAME
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN WEB_CO_LAB_DT B
                ON B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID

            JOIN SR01_GEN_USER_DATA U
                ON U.LOKASI_ID = '001'
                AND U.DOKTER_ID = B.CREATED_BY
                AND U.AKTIF = '1'
                AND U.IHS_ID NOT IN ('NOT FOUND', 'X')

            JOIN SR01_SATUSEHAT_MAPPING_LAB M
                ON M.LOKASI_ID = '001'
                AND M.AKTIF = '1'
                AND M.LAYAN_ID = B.TEST_ID

            JOIN SR01_SATUSEHAT_LOINC L
                ON L.LOKASI_ID = '001'
                AND L.AKTIF = '1'
                AND L.RS_ID = M.LOINC_ID

            JOIN SR01_KEU_LAYAN_MS K
                ON K.LOKASI_ID = '001'
                AND K.AKTIF = '1'
                AND K.LAYAN_ID = B.TEST_ID

            WHERE B.SHOW_ITEM = '1'
                AND A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.ENVIRONMENT = ?
                AND A.RESOURCE_ID IS NOT NULL
                AND EXISTS (
                    SELECT 1
                    FROM SR01_WORKLIST_LAB WR
                    WHERE WR.LOKASI_ID = A.LOKASI_ID
                        AND WR.AKTIF = '1'
                        AND WR.STATUS = '1'
                        AND WR.PASIEN_ID = B.PASIEN_ID
                        AND WR.EPISODE_ID = B.EPISODE_ID
                        AND WR.TRANS_CO = B.TRANS_CO
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_SERVICEREQUEST E
                    WHERE E.LOKASI_ID = A.LOKASI_ID
                        AND E.PASIEN_ID = B.PASIEN_ID
                        AND E.EPISODE_ID = B.EPISODE_ID
                        AND E.IDENTIFIER = B.TRANS_CO || '-' || B.TEST_ID
                        AND E.AKTIF = '1'
                        AND E.JENIS = '2'
                        AND E.ENVIRONMENT = A.ENVIRONMENT
                )

            ORDER BY B.CREATED_DATE DESC, B.TRANS_CO ASC, B.TEST_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment, $environment])->getResult();
    }

}
