<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class ObservationModel extends Model
{
    public function nadiRawatJalan(string $environment): array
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
                B.NADI,
                TO_CHAR(B.CREATED_DATE - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS EFFECTIVE_DATETIME,
                C.IHS_ID AS PRACTITIONER_ID
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN (
                SELECT
                    M.LOKASI_ID,
                    M.PASIEN_ID,
                    M.EPISODE_ID,
                    MAX(M.CREATED_DATE) AS CREATED_DATE,
                    MIN(M.CREATED_BY) KEEP (DENSE_RANK FIRST ORDER BY M.CREATED_DATE DESC, M.CREATED_BY ASC NULLS LAST, M.NADI DESC) AS CREATED_BY,
                    MIN(M.NADI) KEEP (DENSE_RANK FIRST ORDER BY M.CREATED_DATE DESC, M.CREATED_BY ASC NULLS LAST, M.NADI DESC) AS NADI
                FROM SR01_MED_ASSESMEN_AWAL M
                WHERE M.LOKASI_ID = '001'
                    AND M.AKTIF = '1'
                    AND (M.CREATED_BY IS NULL OR UPPER(TRIM(M.CREATED_BY)) <> 'SIMRS_MANAGER')
                    AND M.CREATED_DATE IS NOT NULL
                    AND REGEXP_LIKE(TRIM(M.NADI), '^[0-9]+([.][0-9]+)?$')
                    AND REGEXP_LIKE(TRIM(M.NADI), '[1-9]')
                GROUP BY M.LOKASI_ID, M.PASIEN_ID, M.EPISODE_ID
            ) B
                ON B.LOKASI_ID = A.LOKASI_ID
                AND B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID

            JOIN (
                SELECT
                    U.LOKASI_ID,
                    'SIRS01_' || UPPER(U.USER_ID) AS CREATED_BY,
                    MIN(U.IHS_ID) KEEP (DENSE_RANK FIRST ORDER BY U.USER_ID, U.IHS_ID) AS IHS_ID
                FROM SR01_GEN_USER_DATA U
                WHERE U.AKTIF = '1'
                    AND U.IHS_ID NOT IN ('NOT FOUND', 'X')
                GROUP BY U.LOKASI_ID, UPPER(U.USER_ID)
            ) C
                ON C.LOKASI_ID = A.LOKASI_ID
                AND C.CREATED_BY = UPPER(B.CREATED_BY)

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.STATUS = 'Success'
                AND A.JENIS = '1'
                AND A.ENVIRONMENT = ?
                AND A.RESOURCE_ID IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_OBSERVATION L
                    WHERE L.LOKASI_ID = A.LOKASI_ID
                        AND L.PASIEN_ID = A.PASIEN_ID
                        AND L.EPISODE_ID = A.EPISODE_ID
                        AND L.ENCOUNTER_ID = A.RESOURCE_ID
                        AND L.IDENTIFIER = 'RJ_TTV_NADI-' || A.EPISODE_ID
                        AND L.JENIS = '2'
                        AND L.ENVIRONMENT = A.ENVIRONMENT
                        AND L.STATUS = 'Success'
                )
            ORDER BY A.CREATED_DATE DESC, A.EPISODE_ID ASC, A.RESOURCE_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function pernapasanRawatJalan(string $environment): array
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
                B.PERNAPASAN,
                TO_CHAR(B.CREATED_DATE - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS EFFECTIVE_DATETIME,
                C.IHS_ID AS PRACTITIONER_ID
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN (
                SELECT
                    M.LOKASI_ID,
                    M.PASIEN_ID,
                    M.EPISODE_ID,
                    MAX(M.CREATED_DATE) AS CREATED_DATE,
                    MIN(M.CREATED_BY) KEEP (DENSE_RANK FIRST ORDER BY M.CREATED_DATE DESC, M.CREATED_BY ASC NULLS LAST, M.PERNAPASAN DESC) AS CREATED_BY,
                    MIN(M.PERNAPASAN) KEEP (DENSE_RANK FIRST ORDER BY M.CREATED_DATE DESC, M.CREATED_BY ASC NULLS LAST, M.PERNAPASAN DESC) AS PERNAPASAN
                FROM SR01_MED_ASSESMEN_AWAL M
                WHERE M.LOKASI_ID = '001'
                    AND M.AKTIF = '1'
                    AND (M.CREATED_BY IS NULL OR UPPER(TRIM(M.CREATED_BY)) <> 'SIMRS_MANAGER')
                    AND M.CREATED_DATE IS NOT NULL
                    AND REGEXP_LIKE(TRIM(M.PERNAPASAN), '^[0-9]+([.][0-9]+)?$')
                    AND REGEXP_LIKE(TRIM(M.PERNAPASAN), '[1-9]')
                GROUP BY M.LOKASI_ID, M.PASIEN_ID, M.EPISODE_ID
            ) B
                ON B.LOKASI_ID = A.LOKASI_ID
                AND B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID

            JOIN (
                SELECT
                    U.LOKASI_ID,
                    'SIRS01_' || UPPER(U.USER_ID) AS CREATED_BY,
                    MIN(U.IHS_ID) KEEP (DENSE_RANK FIRST ORDER BY U.USER_ID, U.IHS_ID) AS IHS_ID
                FROM SR01_GEN_USER_DATA U
                WHERE U.AKTIF = '1'
                    AND U.IHS_ID NOT IN ('NOT FOUND', 'X')
                GROUP BY U.LOKASI_ID, UPPER(U.USER_ID)
            ) C
                ON C.LOKASI_ID = A.LOKASI_ID
                AND C.CREATED_BY = UPPER(B.CREATED_BY)

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.STATUS = 'Success'
                AND A.JENIS = '1'
                AND A.ENVIRONMENT = ?
                AND A.RESOURCE_ID IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_OBSERVATION L
                    WHERE L.LOKASI_ID = A.LOKASI_ID
                        AND L.PASIEN_ID = A.PASIEN_ID
                        AND L.EPISODE_ID = A.EPISODE_ID
                        AND L.ENCOUNTER_ID = A.RESOURCE_ID
                        AND L.IDENTIFIER = 'RJ_TTV_PERNAPASAN-' || A.EPISODE_ID
                        AND L.JENIS = '3'
                        AND L.ENVIRONMENT = A.ENVIRONMENT
                        AND L.STATUS = 'Success'
                )
            ORDER BY A.CREATED_DATE DESC, A.EPISODE_ID ASC, A.RESOURCE_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function sistolRawatJalan(string $environment): array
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
                B.TD_ATAS,
                TO_CHAR(B.CREATED_DATE - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS EFFECTIVE_DATETIME,
                C.IHS_ID AS PRACTITIONER_ID
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN (
                SELECT
                    M.LOKASI_ID,
                    M.PASIEN_ID,
                    M.EPISODE_ID,
                    MAX(M.CREATED_DATE) AS CREATED_DATE,
                    MIN(M.CREATED_BY) KEEP (DENSE_RANK FIRST ORDER BY M.CREATED_DATE DESC, M.CREATED_BY ASC NULLS LAST, M.TD_ATAS DESC) AS CREATED_BY,
                    MIN(M.TD_ATAS) KEEP (DENSE_RANK FIRST ORDER BY M.CREATED_DATE DESC, M.CREATED_BY ASC NULLS LAST, M.TD_ATAS DESC) AS TD_ATAS
                FROM SR01_MED_ASSESMEN_AWAL M
                WHERE M.LOKASI_ID = '001'
                    AND M.AKTIF = '1'
                    AND (M.CREATED_BY IS NULL OR UPPER(TRIM(M.CREATED_BY)) <> 'SIMRS_MANAGER')
                    AND M.CREATED_DATE IS NOT NULL
                    AND REGEXP_LIKE(TRIM(M.TD_ATAS), '^[0-9]+([.][0-9]+)?$')
                    AND REGEXP_LIKE(TRIM(M.TD_ATAS), '[1-9]')
                GROUP BY M.LOKASI_ID, M.PASIEN_ID, M.EPISODE_ID
            ) B
                ON B.LOKASI_ID = A.LOKASI_ID
                AND B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID

            JOIN (
                SELECT
                    U.LOKASI_ID,
                    'SIRS01_' || UPPER(U.USER_ID) AS CREATED_BY,
                    MIN(U.IHS_ID) KEEP (DENSE_RANK FIRST ORDER BY U.USER_ID, U.IHS_ID) AS IHS_ID
                FROM SR01_GEN_USER_DATA U
                WHERE U.AKTIF = '1'
                    AND U.IHS_ID NOT IN ('NOT FOUND', 'X')
                GROUP BY U.LOKASI_ID, UPPER(U.USER_ID)
            ) C
                ON C.LOKASI_ID = A.LOKASI_ID
                AND C.CREATED_BY = UPPER(B.CREATED_BY)

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.STATUS = 'Success'
                AND A.JENIS = '1'
                AND A.ENVIRONMENT = ?
                AND A.RESOURCE_ID IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_OBSERVATION L
                    WHERE L.LOKASI_ID = A.LOKASI_ID
                        AND L.PASIEN_ID = A.PASIEN_ID
                        AND L.EPISODE_ID = A.EPISODE_ID
                        AND L.ENCOUNTER_ID = A.RESOURCE_ID
                        AND L.IDENTIFIER = 'RJ_TTV_SISTOL-' || A.EPISODE_ID
                        AND L.JENIS = '4'
                        AND L.ENVIRONMENT = A.ENVIRONMENT
                        AND L.STATUS = 'Success'
                )
            ORDER BY A.CREATED_DATE DESC, A.EPISODE_ID ASC, A.RESOURCE_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function diastolRawatJalan(string $environment): array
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
                B.TD_BAWAH,
                TO_CHAR(B.CREATED_DATE - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS EFFECTIVE_DATETIME,
                C.IHS_ID AS PRACTITIONER_ID
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN (
                SELECT
                    M.LOKASI_ID,
                    M.PASIEN_ID,
                    M.EPISODE_ID,
                    MAX(M.CREATED_DATE) AS CREATED_DATE,
                    MIN(M.CREATED_BY) KEEP (DENSE_RANK FIRST ORDER BY M.CREATED_DATE DESC, M.CREATED_BY ASC NULLS LAST, M.TD_BAWAH DESC) AS CREATED_BY,
                    MIN(M.TD_BAWAH) KEEP (DENSE_RANK FIRST ORDER BY M.CREATED_DATE DESC, M.CREATED_BY ASC NULLS LAST, M.TD_BAWAH DESC) AS TD_BAWAH
                FROM SR01_MED_ASSESMEN_AWAL M
                WHERE M.LOKASI_ID = '001'
                    AND M.AKTIF = '1'
                    AND (M.CREATED_BY IS NULL OR UPPER(TRIM(M.CREATED_BY)) <> 'SIMRS_MANAGER')
                    AND M.CREATED_DATE IS NOT NULL
                    AND REGEXP_LIKE(TRIM(M.TD_BAWAH), '^[0-9]+([.][0-9]+)?$')
                    AND REGEXP_LIKE(TRIM(M.TD_BAWAH), '[1-9]')
                GROUP BY M.LOKASI_ID, M.PASIEN_ID, M.EPISODE_ID
            ) B
                ON B.LOKASI_ID = A.LOKASI_ID
                AND B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID

            JOIN (
                SELECT
                    U.LOKASI_ID,
                    'SIRS01_' || UPPER(U.USER_ID) AS CREATED_BY,
                    MIN(U.IHS_ID) KEEP (DENSE_RANK FIRST ORDER BY U.USER_ID, U.IHS_ID) AS IHS_ID
                FROM SR01_GEN_USER_DATA U
                WHERE U.AKTIF = '1'
                    AND U.IHS_ID NOT IN ('NOT FOUND', 'X')
                GROUP BY U.LOKASI_ID, UPPER(U.USER_ID)
            ) C
                ON C.LOKASI_ID = A.LOKASI_ID
                AND C.CREATED_BY = UPPER(B.CREATED_BY)

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.STATUS = 'Success'
                AND A.EPISODE_ID='B126113391195'
                AND A.JENIS = '1'
                AND A.ENVIRONMENT = ?
                AND A.RESOURCE_ID IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_OBSERVATION L
                    WHERE L.LOKASI_ID = A.LOKASI_ID
                        AND L.PASIEN_ID = A.PASIEN_ID
                        AND L.EPISODE_ID = A.EPISODE_ID
                        AND L.ENCOUNTER_ID = A.RESOURCE_ID
                        AND L.IDENTIFIER = 'RJ_TTV_DIASTOL-' || A.EPISODE_ID
                        AND L.JENIS = '5'
                        AND L.ENVIRONMENT = A.ENVIRONMENT
                        AND L.STATUS = 'Success'
                )
            ORDER BY A.CREATED_DATE DESC, A.EPISODE_ID ASC, A.RESOURCE_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function suhuRawatJalan(string $environment): array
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
                B.SUHU,
                TO_CHAR(B.CREATED_DATE - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS EFFECTIVE_DATETIME,
                C.IHS_ID AS PRACTITIONER_ID
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN (
                SELECT
                    M.LOKASI_ID,
                    M.PASIEN_ID,
                    M.EPISODE_ID,
                    MAX(M.CREATED_DATE) AS CREATED_DATE,
                    MIN(M.CREATED_BY) KEEP (DENSE_RANK FIRST ORDER BY M.CREATED_DATE DESC, M.CREATED_BY ASC NULLS LAST, M.SUHU DESC) AS CREATED_BY,
                    MIN(M.SUHU) KEEP (DENSE_RANK FIRST ORDER BY M.CREATED_DATE DESC, M.CREATED_BY ASC NULLS LAST, M.SUHU DESC) AS SUHU
                FROM SR01_MED_ASSESMEN_AWAL M
                WHERE M.LOKASI_ID = '001'
                    AND M.AKTIF = '1'
                    AND (M.CREATED_BY IS NULL OR UPPER(TRIM(M.CREATED_BY)) <> 'SIMRS_MANAGER')
                    AND M.CREATED_DATE IS NOT NULL
                    AND REGEXP_LIKE(TRIM(M.SUHU), '^[0-9]+([.][0-9]+)?$')
                    AND REGEXP_LIKE(TRIM(M.SUHU), '[1-9]')
                GROUP BY M.LOKASI_ID, M.PASIEN_ID, M.EPISODE_ID
            ) B
                ON B.LOKASI_ID = A.LOKASI_ID
                AND B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID

            JOIN (
                SELECT
                    U.LOKASI_ID,
                    'SIRS01_' || UPPER(U.USER_ID) AS CREATED_BY,
                    MIN(U.IHS_ID) KEEP (DENSE_RANK FIRST ORDER BY U.USER_ID, U.IHS_ID) AS IHS_ID
                FROM SR01_GEN_USER_DATA U
                WHERE U.AKTIF = '1'
                    AND U.IHS_ID NOT IN ('NOT FOUND', 'X')
                GROUP BY U.LOKASI_ID, UPPER(U.USER_ID)
            ) C
                ON C.LOKASI_ID = A.LOKASI_ID
                AND C.CREATED_BY = UPPER(B.CREATED_BY)

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.STATUS = 'Success'
                AND A.JENIS = '1'
                AND A.ENVIRONMENT = ?
                AND A.RESOURCE_ID IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_OBSERVATION L
                    WHERE L.LOKASI_ID = A.LOKASI_ID
                        AND L.PASIEN_ID = A.PASIEN_ID
                        AND L.EPISODE_ID = A.EPISODE_ID
                        AND L.ENCOUNTER_ID = A.RESOURCE_ID
                        AND L.IDENTIFIER = 'RJ_TTV_SUHU-' || A.EPISODE_ID
                        AND L.JENIS = '6'
                        AND L.ENVIRONMENT = A.ENVIRONMENT
                        AND L.STATUS = 'Success'
                )
            ORDER BY A.CREATED_DATE DESC, A.EPISODE_ID ASC, A.RESOURCE_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function observasiradiologi(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.LOKASI_ID,
                A.PASIEN_ID,
                A.EPISODE_ID,
                B.TRANS_CO,
                B.TEST_ID,
                A.IHS_ID,
                A.NAME,
                A.RESOURCE_ID AS ENCOUNTER_ID,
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
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN WEB_CO_RAD_DT B
                ON B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID

            JOIN SR01_WORKLIST_RAD_DT W
                ON W.LOKASI_ID = A.LOKASI_ID
                AND W.AKTIF = '1'
                AND W.PASIEN_ID = A.PASIEN_ID
                AND W.EPISODE_ID = B.EPISODE_ID
                AND W.TRANS_CO = B.TRANS_CO
                AND W.TEST_ID = B.TEST_ID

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
                AND M.LAYAN_ID = B.TEST_ID

            JOIN SR01_SATUSEHAT_LOINC L
                ON L.LOKASI_ID = W.LOKASI_ID
                AND L.AKTIF = '1'
                AND L.RS_ID = M.LOINC_ID

            JOIN SR01_SATUSEHAT_TRANS_SERVICEREQUEST S
                ON S.LOKASI_ID = A.LOKASI_ID
                AND S.PASIEN_ID = B.PASIEN_ID
                AND S.EPISODE_ID = B.EPISODE_ID
                AND S.IDENTIFIER = B.TRANS_CO || '-' || B.TEST_ID
                AND S.AKTIF = '1'
                AND S.JENIS = '1'
                AND S.ENVIRONMENT = A.ENVIRONMENT
                AND S.ENCOUNTER_ID = A.RESOURCE_ID
                AND S.RESOURCE_ID IS NOT NULL

            JOIN SR01_SATUSEHAT_TRANS_PROCEDURE PR
                ON PR.LOKASI_ID = S.LOKASI_ID
                AND PR.PASIEN_ID = S.PASIEN_ID
                AND PR.EPISODE_ID = S.EPISODE_ID
                AND PR.ENCOUNTER_ID = S.ENCOUNTER_ID
                AND PR.IDENTIFIER = S.IDENTIFIER
                AND PR.AKTIF = '1'
                AND PR.JENIS = '1'
                AND PR.ENVIRONMENT = S.ENVIRONMENT
                AND PR.RESOURCE_ID IS NOT NULL

            WHERE B.SHOW_ITEM = '1'
                AND A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.STATUS = 'Success'
                AND A.ENVIRONMENT = ?
                AND R.RADIOLOG_DATETIME_START IS NOT NULL
                AND R.RADIOLOG_DATETIME_END >= R.RADIOLOG_DATETIME_START
                AND R.EXPERTISE_TEXT_CONCLUSION IS NOT NULL
                AND EXISTS (
                    SELECT 1
                    FROM SR01_WORKLIST_RAD WR
                    WHERE WR.LOKASI_ID = W.LOKASI_ID
                        AND WR.AKTIF = '1'
                        AND WR.STATUS = '1'
                        AND WR.PASIEN_ID = B.PASIEN_ID
                        AND WR.EPISODE_ID = B.EPISODE_ID
                        AND WR.TRANS_CO = B.TRANS_CO
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_OBSERVATION E
                    WHERE E.LOKASI_ID = S.LOKASI_ID
                        AND E.IDENTIFIER = S.IDENTIFIER
                        AND E.JENIS = '1'
                        AND E.ENVIRONMENT = S.ENVIRONMENT
                )
            ORDER BY B.CREATED_DATE DESC, B.TRANS_CO ASC, B.TEST_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
