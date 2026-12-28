<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class EncounterModel extends Model
{
    public function kunjunganinc(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.LOKASI_ID,
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.RUANGRWT_ID,
                A.DOKTER_ID,
                TO_CHAR(A.TGL_MASUK - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS PERIODSTART,
                P.IHS_ID AS PATIENTID,
                P.NAMA_BAYI AS PATIENTNAME,
                L.SATUSEHAT_ID AS LOCATIONID,
                L.NAME AS LOCATIONNAME,
                U.IHS_ID AS PRACTITIONERID,
                UPPER(U.NAMA) AS PRACTITIONERNAME,
                E.RESOURCE_ID AS EOCID
                            
            FROM SR01_KEU_EPISODE A
            JOIN SR01_MED_LOGIN_BAYI P
                ON P.PASIEN_ID = A.PASIEN_ID
                AND P.LOKASI_ID = A.LOKASI_ID
                AND P.AKTIF = '1'
                AND P.IHS_ID IS NOT NULL
                AND P.IHS_ID NOT IN ('NOT FOUND', 'X')
            JOIN SR01_SATUSEHAT_LOCATION L
                ON L.VALUE = A.RUANGRWT_ID
                AND L.AKTIF = '1'
                AND L.STATUS = 'active'
            JOIN SR01_GEN_USER_DATA U
                ON U.DOKTER_ID = A.DOKTER_ID
                AND U.LOKASI_ID = A.LOKASI_ID
                AND U.AKTIF = '1'
                AND U.IHS_ID NOT IN ('NOT FOUND', 'X')
            LEFT JOIN SR01_SATUSEHAT_EOC E
                ON E.STATUS = 'active'
                AND E.TYPE = 'Neonate'
                AND E.ENVIRONMENT = ?
                AND E.PASIEN_ID = A.PASIEN_ID
            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS_EPISODE = 'I'
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_ENCOUNTER T
                    WHERE T.LOKASI_ID = A.LOKASI_ID
                        AND T.PASIEN_ID = A.PASIEN_ID
                        AND T.EPISODE_ID = A.EPISODE_ID
                        AND T.AKTIF = '1'
                        AND T.JENIS = '5'
                        AND T.ENVIRONMENT = ?
                )
            ORDER BY A.TGL_MASUK DESC, A.EPISODE_ID ASC, E.RESOURCE_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment, $environment])->getResult();
    }

    public function kunjunganrawatinapanc(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.LOKASI_ID,
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.RUANGRWT_ID,
                A.DOKTER_ID,
                TO_CHAR(A.TGL_MASUK - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS PERIODSTART,
                P.SATUSEHAT_ID AS PATIENTID,
                P.INT_PASIEN_ID AS PATIENTMR,
                P.NAMA AS PATIENTNAME,
                L.SATUSEHAT_ID AS LOCATIONID,
                L.NAME AS LOCATIONNAME,
                U.IHS_ID AS PRACTITIONERID,
                UPPER(U.NAMA) AS PRACTITIONERNAME,
                E.RESOURCE_ID AS EOCID
                            
            FROM SR01_KEU_EPISODE A
            JOIN SR01_GEN_PASIEN_MS P
                ON P.PASIEN_ID = A.PASIEN_ID
                AND P.LOKASI_ID = A.LOKASI_ID
                AND P.AKTIF = '1'
                AND P.SATUSEHAT_ID IS NOT NULL
                AND P.SATUSEHAT_ID NOT IN ('NOT FOUND', 'X')
            JOIN SR01_SATUSEHAT_LOCATION L
                ON L.VALUE = A.RUANGRWT_ID
                AND L.AKTIF = '1'
                AND L.STATUS = 'active'
            JOIN SR01_GEN_USER_DATA U
                ON U.DOKTER_ID = A.DOKTER_ID
                AND U.LOKASI_ID = A.LOKASI_ID
                AND U.AKTIF = '1'
                AND U.IHS_ID NOT IN ('NOT FOUND', 'X')
            LEFT JOIN SR01_SATUSEHAT_EOC E
                ON E.STATUS = 'active'
                AND E.TYPE = 'ANC'
                AND E.ENVIRONMENT = ?
                AND E.PASIEN_ID = A.PASIEN_ID
            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS_EPISODE = 'I'
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_ENCOUNTER T
                    WHERE T.LOKASI_ID = A.LOKASI_ID
                        AND T.PASIEN_ID = A.PASIEN_ID
                        AND T.EPISODE_ID = A.EPISODE_ID
                        AND T.AKTIF = '1'
                        AND T.JENIS IN ('3', '4')
                        AND T.ENVIRONMENT = ?
                )
                AND EXISTS (
                    SELECT 1
                    FROM SR01_MED_LOGIN_BAYI B
                    WHERE B.LOKASI_ID = A.LOKASI_ID
                        AND B.IBU_PASIEN_ID = A.PASIEN_ID
                        AND B.EPISODE_IBU = A.EPISODE_ID
                        AND B.AKTIF = '1'
                )
            ORDER BY A.TGL_MASUK DESC, A.EPISODE_ID ASC, E.RESOURCE_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment, $environment])->getResult();
    }

    public function kunjunganrawatjalan(string $env = 'development'): array
    {
        $query = <<<'SQL'
            SELECT
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.POLI_ID,
                A.DOKTER_ID,

                D.CONDITION,

                TO_CHAR(
                    R.PLANNED_DATE - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS PLANNED,

                TO_CHAR(
                    R.PERIODSTART_DATE - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS PERIODSTART,

                TO_CHAR(
                    T.TRIAGE_DATE - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS TRIAGE,

                TO_CHAR(
                    M.INPROGRESSSTART_DATE - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS INPROGRESSSTART,

                TO_CHAR(
                    S.INPROGRESSEND_DATE - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS INPROGRESSEND,

                TO_CHAR(
                    GREATEST(
                        A.TGL_KELUAR,
                        NVL(A.LAST_UPDATED_DATE, A.TGL_KELUAR)
                    ) - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS FINISH,

                P.SATUSEHAT_ID AS PATIENTID,
                P.INT_PASIEN_ID AS PATIENTMR,
                P.NAMA AS PATIENTNAME,

                L.SATUSEHAT_ID AS LOCATIONID,
                L.NAME AS LOCATIONNAME,

                U.IHS_ID AS PRACTITIONERID,
                UPPER(U.NAMA) AS PRACTITIONERNAME

            FROM SR01_KEU_EPISODE A

            JOIN SR01_GEN_PASIEN_MS P
                ON P.PASIEN_ID = A.PASIEN_ID
                AND P.LOKASI_ID = A.LOKASI_ID
                AND P.AKTIF = '1'
                AND P.SATUSEHAT_ID IS NOT NULL
                AND P.SATUSEHAT_ID NOT IN ('NOT FOUND', 'X')

            JOIN SR01_SATUSEHAT_LOCATION L
                ON L.VALUE = A.POLI_ID
                AND L.LOKASI_ID = A.LOKASI_ID
                AND L.AKTIF = '1'
                AND L.STATUS = 'active'

            JOIN SR01_GEN_USER_DATA U
                ON U.DOKTER_ID = A.DOKTER_ID
                AND U.LOKASI_ID = A.LOKASI_ID
                AND U.AKTIF = '1'
                AND U.IHS_ID <> 'NOT FOUND'

            JOIN (
                SELECT DISTINCT EPISODE_ID
                FROM SR01_RESUME_MEDIS
                WHERE LOKASI_ID = '001'
                    AND AKTIF IN ('1', '2')
                    AND APPROVE_DR = 'Y'
                    AND IS_CASEMIX = 'Y'
            ) RM ON RM.EPISODE_ID = A.EPISODE_ID

            JOIN (
                SELECT
                    EPISODE_ID,
                    LISTAGG(
                        DISTINCT ICD10_ID || ';' || DIAGNOSA,
                        '|'
                    ) WITHIN GROUP (
                        ORDER BY JENIS ASC, DIAGNOSA ASC
                    ) AS CONDITION
                FROM SR01_RM_RESUME_ICD10
                WHERE LOKASI_ID = '001'
                    AND AKTIF = '1'
                    AND JNS_R = 'F'
                    AND TIPE = 'IDRG'
                    AND ICD10_ID NOT IN (
                        SELECT KODE
                        FROM SR01_SATUSEHAT_ICD_EXCLUDE
                    )
                GROUP BY EPISODE_ID
            ) D ON D.EPISODE_ID = A.EPISODE_ID

            JOIN (
                SELECT
                    PASIEN_ID,
                    EPISODE_ID,
                    MIN(CREATED_DATE) AS PLANNED_DATE,
                    MIN(TGL_HADIR) AS PERIODSTART_DATE
                FROM WEB_CO_REGISTRASI_ONLINE_HD
                WHERE LOKASI_ID = '001'
                    AND AKTIF = '1'
                GROUP BY PASIEN_ID, EPISODE_ID
                HAVING MAX(
                    CASE WHEN HADIR = 'Y' THEN 1 ELSE 0 END
                ) = 1
            ) R ON R.PASIEN_ID = A.PASIEN_ID
                AND R.EPISODE_ID = A.EPISODE_ID

            JOIN (
                SELECT
                    PASIEN_ID,
                    EPISODE_ID,
                    MIN(CREATED_DATE) AS TRIAGE_DATE
                FROM SR01_MED_PRWT_TR
                WHERE LOKASI_ID = '001'
                    AND AKTIF = '1'
                GROUP BY PASIEN_ID, EPISODE_ID
            ) T ON T.PASIEN_ID = A.PASIEN_ID
                AND T.EPISODE_ID = A.EPISODE_ID

            JOIN (
                SELECT
                    PASIEN_ID,
                    EPISODE_ID,
                    MIN(CREATED_DATE) AS INPROGRESSSTART_DATE
                FROM WEB_CO_MULAI_PERIKSA
                WHERE SHOW_ITEM = '1'
                GROUP BY PASIEN_ID, EPISODE_ID
            ) M ON M.PASIEN_ID = A.PASIEN_ID
                AND M.EPISODE_ID = A.EPISODE_ID

            JOIN (
                SELECT
                    PASIEN_ID,
                    EPISODE_ID,
                    MAX(CREATED_DATE) AS INPROGRESSEND_DATE
                FROM WEB_CO_SELESAI_PERIKSA
                WHERE SHOW_ITEM = '1'
                GROUP BY PASIEN_ID, EPISODE_ID
            ) S ON S.PASIEN_ID = A.PASIEN_ID
                AND S.EPISODE_ID = A.EPISODE_ID

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS_EPISODE = 'O'
                AND A.STATUS_EPISODE = '55'
                AND A.TGL_KELUAR IS NOT NULL
                AND A.EPISODE_ID='B126123415923'

                AND A.POLI_ID NOT IN (
                    'UGD01',
                    'UGD02',
                    'MEDIC0000000000',
                    'POLI0000000039',
                    'HEMOD0000000000'
                )

                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_ENCOUNTER E
                    WHERE E.LOKASI_ID = A.LOKASI_ID
                        AND E.PASIEN_ID = A.PASIEN_ID
                        AND E.EPISODE_ID = A.EPISODE_ID
                        AND E.AKTIF = '1'
                        AND E.JENIS = '1'
                        AND E.ENVIRONMENT = ?
                )

            ORDER BY A.TGL_MASUK DESC, A.EPISODE_ID ASC
            FETCH FIRST 20 ROWS ONLY
        SQL;

        return $this->db->query($query, [$env])->getResult();
    }

    public function kunjunganigd(string $env = 'development'): array
    {
        $query = <<<'SQL'
            SELECT
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.POLI_ID,
                SR01_GET_DOKTERID_IGD_AKHIR(A.EPISODE_ID)DOKTER_ID,
                TO_CHAR(A.TGL_MASUK - INTERVAL '7' HOUR,'YYYY-MM-DD')||'T'||TO_CHAR(TGL_MASUK - INTERVAL '7' HOUR,'HH24:MI:SS')||'+00:00' PERIODSTART,

                D.CONDITION,

                TO_CHAR(
                    GREATEST(
                        A.TGL_KELUAR,
                        NVL(A.LAST_UPDATED_DATE, A.TGL_KELUAR)
                    ) - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS FINISH,

                P.SATUSEHAT_ID AS PATIENTID,
                P.INT_PASIEN_ID AS PATIENTMR,
                P.NAMA AS PATIENTNAME,

                L.SATUSEHAT_ID AS LOCATIONID,
                L.NAME AS LOCATIONNAME,

                U.IHS_ID AS PRACTITIONERID,
                UPPER(U.NAMA) AS PRACTITIONERNAME

            FROM SR01_KEU_EPISODE A

            JOIN SR01_GEN_PASIEN_MS P
                ON P.PASIEN_ID = A.PASIEN_ID
                AND P.LOKASI_ID = A.LOKASI_ID
                AND P.AKTIF = '1'
                AND P.SATUSEHAT_ID IS NOT NULL
                AND P.SATUSEHAT_ID NOT IN ('NOT FOUND', 'X')

            JOIN SR01_SATUSEHAT_LOCATION L
                ON L.VALUE = A.POLI_ID
                AND L.LOKASI_ID = A.LOKASI_ID
                AND L.AKTIF = '1'
                AND L.STATUS = 'active'

            JOIN SR01_GEN_USER_DATA U
                ON U.DOKTER_ID = SR01_GET_DOKTERID_IGD_AKHIR(A.EPISODE_ID)
                AND U.LOKASI_ID = A.LOKASI_ID
                AND U.AKTIF = '1'
                AND U.IHS_ID <> 'NOT FOUND'

            JOIN (
                SELECT DISTINCT EPISODE_ID
                FROM SR01_RESUME_MEDIS
                WHERE LOKASI_ID = '001'
                    AND AKTIF IN ('1', '2')
                    AND APPROVE_DR = 'Y'
                    AND IS_CASEMIX = 'Y'
            ) RM ON RM.EPISODE_ID = A.EPISODE_ID

            JOIN (
                SELECT
                    EPISODE_ID,
                    LISTAGG(
                        DISTINCT ICD10_ID || ';' || DIAGNOSA,
                        '|'
                    ) WITHIN GROUP (
                        ORDER BY JENIS ASC, DIAGNOSA ASC
                    ) AS CONDITION
                FROM SR01_RM_RESUME_ICD10
                WHERE LOKASI_ID = '001'
                    AND AKTIF = '1'
                    AND JNS_R = 'F'
                    AND TIPE = 'IDRG'
                    AND ICD10_ID NOT IN (
                        SELECT KODE
                        FROM SR01_SATUSEHAT_ICD_EXCLUDE
                    )
                GROUP BY EPISODE_ID
            ) D ON D.EPISODE_ID = A.EPISODE_ID

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS_EPISODE = 'O'
                AND A.STATUS_EPISODE = '55'
                AND A.POLI_ID = 'UGD01'

                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_ENCOUNTER E
                    WHERE E.LOKASI_ID = A.LOKASI_ID
                        AND E.PASIEN_ID = A.PASIEN_ID
                        AND E.EPISODE_ID = A.EPISODE_ID
                        AND E.AKTIF = '1'
                        AND E.JENIS = '2'
                        AND E.ENVIRONMENT = ?
                )

            ORDER BY A.TGL_MASUK DESC, A.EPISODE_ID ASC
            FETCH FIRST 20 ROWS ONLY
        SQL;

        return $this->db->query($query, [$env])->getResult();
    }

    public function kunjunganrawatinap(string $env = 'development'): array
    {
        $query = <<<'SQL'
            SELECT
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.RUANGRWT_ID,
                A.DOKTER_ID,
                TO_CHAR(A.TGL_MASUK - INTERVAL '7' HOUR,'YYYY-MM-DD')||'T'||TO_CHAR(TGL_MASUK - INTERVAL '7' HOUR,'HH24:MI:SS')||'+00:00' PERIODSTART,

                D.CONDITION,

                TO_CHAR(
                    GREATEST(
                        A.TGL_KELUAR,
                        NVL(A.LAST_UPDATED_DATE, A.TGL_KELUAR)
                    ) - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS FINISH,

                P.SATUSEHAT_ID AS PATIENTID,
                P.INT_PASIEN_ID AS PATIENTMR,
                P.NAMA AS PATIENTNAME,

                L.SATUSEHAT_ID AS LOCATIONID,
                L.NAME AS LOCATIONNAME,

                U.IHS_ID AS PRACTITIONERID,
                UPPER(U.NAMA) AS PRACTITIONERNAME

            FROM SR01_KEU_EPISODE A

            JOIN SR01_GEN_PASIEN_MS P
                ON P.PASIEN_ID = A.PASIEN_ID
                AND P.LOKASI_ID = A.LOKASI_ID
                AND P.AKTIF = '1'
                AND P.SATUSEHAT_ID IS NOT NULL
                AND P.SATUSEHAT_ID NOT IN ('NOT FOUND', 'X')

            JOIN SR01_SATUSEHAT_LOCATION L
                ON L.VALUE = A.RUANGRWT_ID
                AND L.LOKASI_ID = A.LOKASI_ID
                AND L.AKTIF = '1'
                AND L.STATUS = 'active'

            JOIN SR01_GEN_USER_DATA U
                ON U.DOKTER_ID = A.DOKTER_ID
                AND U.LOKASI_ID = A.LOKASI_ID
                AND U.AKTIF = '1'
                AND U.IHS_ID <> 'NOT FOUND'

            JOIN (
                SELECT DISTINCT EPISODE_ID
                FROM SR01_RESUME_MEDIS
                WHERE LOKASI_ID = '001'
                    AND AKTIF IN ('1', '2')
                    AND APPROVE_DR = 'Y'
                    AND IS_CASEMIX = 'Y'
            ) RM
                ON RM.EPISODE_ID = A.EPISODE_ID

            JOIN (
                SELECT
                    EPISODE_ID,
                    LISTAGG(
                        DISTINCT ICD10_ID || ';' || DIAGNOSA,
                        '|'
                    ) WITHIN GROUP (
                        ORDER BY JENIS ASC, DIAGNOSA ASC
                    ) AS CONDITION
                FROM SR01_RM_RESUME_ICD10
                WHERE LOKASI_ID = '001'
                    AND AKTIF = '1'
                    AND JNS_R = 'F'
                    AND TIPE = 'IDRG'
                    AND ICD10_ID NOT IN (
                        SELECT KODE
                        FROM SR01_SATUSEHAT_ICD_EXCLUDE
                    )
                GROUP BY EPISODE_ID
            ) D
                ON D.EPISODE_ID = A.EPISODE_ID

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS_EPISODE = 'I'
                AND A.STATUS_EPISODE = '55'

                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_ENCOUNTER E
                    WHERE E.LOKASI_ID = A.LOKASI_ID
                        AND E.PASIEN_ID = A.PASIEN_ID
                        AND E.EPISODE_ID = A.EPISODE_ID
                        AND E.AKTIF = '1'
                        AND E.JENIS = '3'
                        AND E.ENVIRONMENT = ?
                )

                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_MED_LOGIN_BAYI E
                    WHERE E.LOKASI_ID = A.LOKASI_ID
                        AND E.IBU_PASIEN_ID = A.PASIEN_ID
                        AND E.EPISODE_IBU = A.EPISODE_ID
                        AND E.AKTIF = '1'
                )

            ORDER BY A.TGL_MASUK DESC, A.EPISODE_ID ASC
            FETCH FIRST 20 ROWS ONLY
        SQL;

        return $this->db->query($query, [$env])->getResult();
    }

}
