<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class NutritionOrderModel extends Model
{
    public function makanpagi_ri(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.LOKASI_ID,
                B.TRANS_ID,
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.PASIEN_ID || '-' || A.EPISODE_ID || '-' || B.TRANS_ID AS ORDER_IDENTIFIER,
                MAX(A.RESOURCE_ID) KEEP (
                    DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC
                ) AS ENCOUNTER_ID,
                MAX(A.IHS_ID) KEEP (DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC) AS IHS_ID,
                MAX(A.NAME) KEEP (DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC) AS NAME,
                MAX(TRIM(B.MAKAN_PAGI)) KEEP (
                    DENSE_RANK FIRST ORDER BY B.CREATED_DATE DESC, TRIM(B.MAKAN_PAGI) DESC
                ) AS DIET_INSTRUCTION,
                TO_CHAR(MAX(B.CREATED_DATE) - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS ORDER_DATETIME
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN SR01_GIZ_VERIF_DIETISIEN B
                ON B.LOKASI_ID = A.LOKASI_ID
                AND B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID
                AND B.AKTIF = '1'
                AND B.TRANS_ID IS NOT NULL
                AND B.CREATED_DATE IS NOT NULL
                AND TRIM(B.MAKAN_PAGI) IS NOT NULL

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS = '3'
                AND A.ENVIRONMENT = ?
                AND A.STATUS = 'Success'
                AND A.RESOURCE_ID IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_NUTRITIONORDER C
                    WHERE C.LOKASI_ID = A.LOKASI_ID
                        AND C.PASIEN_ID = A.PASIEN_ID
                        AND C.EPISODE_ID = A.EPISODE_ID
                        AND C.IDENTIFIER = A.PASIEN_ID || '-' || A.EPISODE_ID || '-' || B.TRANS_ID
                        AND C.JENIS = '1'
                        AND C.ENVIRONMENT = A.ENVIRONMENT
                        AND C.STATUS = 'Success'
                )

            GROUP BY A.LOKASI_ID, A.PASIEN_ID, A.EPISODE_ID, B.TRANS_ID
            ORDER BY MAX(A.CREATED_DATE) DESC NULLS LAST, A.PASIEN_ID, A.EPISODE_ID, B.TRANS_ID
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function snackpagi_ri(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.LOKASI_ID,
                B.TRANS_ID,
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.PASIEN_ID || '-' || A.EPISODE_ID || '-' || B.TRANS_ID || '-SNACK_PAGI' AS ORDER_IDENTIFIER,
                MAX(A.RESOURCE_ID) KEEP (
                    DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC
                ) AS ENCOUNTER_ID,
                MAX(A.IHS_ID) KEEP (DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC) AS IHS_ID,
                MAX(A.NAME) KEEP (DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC) AS NAME,
                MAX(TRIM(B.SNACK_PAGI)) KEEP (
                    DENSE_RANK FIRST ORDER BY B.CREATED_DATE DESC, TRIM(B.SNACK_PAGI) DESC
                ) AS DIET_INSTRUCTION,
                TO_CHAR(MAX(B.CREATED_DATE) - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS ORDER_DATETIME
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN SR01_GIZ_VERIF_DIETISIEN B
                ON B.LOKASI_ID = A.LOKASI_ID
                AND B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID
                AND B.AKTIF = '1'
                AND B.TRANS_ID IS NOT NULL
                AND B.CREATED_DATE IS NOT NULL
                AND TRIM(B.SNACK_PAGI) IS NOT NULL

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS = '3'
                AND A.ENVIRONMENT = ?
                AND A.STATUS = 'Success'
                AND A.RESOURCE_ID IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_NUTRITIONORDER C
                    WHERE C.LOKASI_ID = A.LOKASI_ID
                        AND C.PASIEN_ID = A.PASIEN_ID
                        AND C.EPISODE_ID = A.EPISODE_ID
                        AND C.IDENTIFIER = A.PASIEN_ID || '-' || A.EPISODE_ID || '-' || B.TRANS_ID || '-SNACK_PAGI'
                        AND C.JENIS = '2'
                        AND C.ENVIRONMENT = A.ENVIRONMENT
                        AND C.STATUS = 'Success'
                )

            GROUP BY A.LOKASI_ID, A.PASIEN_ID, A.EPISODE_ID, B.TRANS_ID
            ORDER BY MAX(A.CREATED_DATE) DESC NULLS LAST, A.PASIEN_ID, A.EPISODE_ID, B.TRANS_ID
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function makansiang_ri(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.LOKASI_ID,
                B.TRANS_ID,
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.PASIEN_ID || '-' || A.EPISODE_ID || '-' || B.TRANS_ID || '-MAKAN_SIANG' AS ORDER_IDENTIFIER,
                MAX(A.RESOURCE_ID) KEEP (
                    DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC
                ) AS ENCOUNTER_ID,
                MAX(A.IHS_ID) KEEP (DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC) AS IHS_ID,
                MAX(A.NAME) KEEP (DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC) AS NAME,
                MAX(TRIM(B.MAKAN_SIANG)) KEEP (
                    DENSE_RANK FIRST ORDER BY B.CREATED_DATE DESC, TRIM(B.MAKAN_SIANG) DESC
                ) AS DIET_INSTRUCTION,
                TO_CHAR(MAX(B.CREATED_DATE) - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS ORDER_DATETIME
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN SR01_GIZ_VERIF_DIETISIEN B
                ON B.LOKASI_ID = A.LOKASI_ID
                AND B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID
                AND B.AKTIF = '1'
                AND B.TRANS_ID IS NOT NULL
                AND B.CREATED_DATE IS NOT NULL
                AND TRIM(B.MAKAN_SIANG) IS NOT NULL

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS = '3'
                AND A.ENVIRONMENT = ?
                AND A.STATUS = 'Success'
                AND A.RESOURCE_ID IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_NUTRITIONORDER C
                    WHERE C.LOKASI_ID = A.LOKASI_ID
                        AND C.PASIEN_ID = A.PASIEN_ID
                        AND C.EPISODE_ID = A.EPISODE_ID
                        AND C.IDENTIFIER = A.PASIEN_ID || '-' || A.EPISODE_ID || '-' || B.TRANS_ID || '-MAKAN_SIANG'
                        AND C.JENIS = '3'
                        AND C.ENVIRONMENT = A.ENVIRONMENT
                        AND C.STATUS = 'Success'
                )

            GROUP BY A.LOKASI_ID, A.PASIEN_ID, A.EPISODE_ID, B.TRANS_ID
            ORDER BY MAX(A.CREATED_DATE) DESC NULLS LAST, A.PASIEN_ID, A.EPISODE_ID, B.TRANS_ID
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function snacksore_ri(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.LOKASI_ID,
                B.TRANS_ID,
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.PASIEN_ID || '-' || A.EPISODE_ID || '-' || B.TRANS_ID || '-SNACK_SORE' AS ORDER_IDENTIFIER,
                MAX(A.RESOURCE_ID) KEEP (
                    DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC
                ) AS ENCOUNTER_ID,
                MAX(A.IHS_ID) KEEP (DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC) AS IHS_ID,
                MAX(A.NAME) KEEP (DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC) AS NAME,
                MAX(TRIM(B.SNACK_SORE)) KEEP (
                    DENSE_RANK FIRST ORDER BY B.CREATED_DATE DESC, TRIM(B.SNACK_SORE) DESC
                ) AS DIET_INSTRUCTION,
                TO_CHAR(MAX(B.CREATED_DATE) - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS ORDER_DATETIME
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN SR01_GIZ_VERIF_DIETISIEN B
                ON B.LOKASI_ID = A.LOKASI_ID
                AND B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID
                AND B.AKTIF = '1'
                AND B.TRANS_ID IS NOT NULL
                AND B.CREATED_DATE IS NOT NULL
                AND TRIM(B.SNACK_SORE) IS NOT NULL

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS = '3'
                AND A.ENVIRONMENT = ?
                AND A.STATUS = 'Success'
                AND A.RESOURCE_ID IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_NUTRITIONORDER C
                    WHERE C.LOKASI_ID = A.LOKASI_ID
                        AND C.PASIEN_ID = A.PASIEN_ID
                        AND C.EPISODE_ID = A.EPISODE_ID
                        AND C.IDENTIFIER = A.PASIEN_ID || '-' || A.EPISODE_ID || '-' || B.TRANS_ID || '-SNACK_SORE'
                        AND C.JENIS = '4'
                        AND C.ENVIRONMENT = A.ENVIRONMENT
                        AND C.STATUS = 'Success'
                )

            GROUP BY A.LOKASI_ID, A.PASIEN_ID, A.EPISODE_ID, B.TRANS_ID
            ORDER BY MAX(A.CREATED_DATE) DESC NULLS LAST, A.PASIEN_ID, A.EPISODE_ID, B.TRANS_ID
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function makanmalam_ri(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.LOKASI_ID,
                B.TRANS_ID,
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.PASIEN_ID || '-' || A.EPISODE_ID || '-' || B.TRANS_ID || '-MAKAN_MALAM' AS ORDER_IDENTIFIER,
                MAX(A.RESOURCE_ID) KEEP (
                    DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC
                ) AS ENCOUNTER_ID,
                MAX(A.IHS_ID) KEEP (DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC) AS IHS_ID,
                MAX(A.NAME) KEEP (DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC) AS NAME,
                MAX(TRIM(B.MAKAN_MALAM)) KEEP (
                    DENSE_RANK FIRST ORDER BY B.CREATED_DATE DESC, TRIM(B.MAKAN_MALAM) DESC
                ) AS DIET_INSTRUCTION,
                TO_CHAR(MAX(B.CREATED_DATE) - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS ORDER_DATETIME
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN SR01_GIZ_VERIF_DIETISIEN B
                ON B.LOKASI_ID = A.LOKASI_ID
                AND B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID
                AND B.AKTIF = '1'
                AND B.TRANS_ID IS NOT NULL
                AND B.CREATED_DATE IS NOT NULL
                AND TRIM(B.MAKAN_MALAM) IS NOT NULL

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS = '3'
                AND A.ENVIRONMENT = ?
                AND A.STATUS = 'Success'
                AND A.RESOURCE_ID IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_NUTRITIONORDER C
                    WHERE C.LOKASI_ID = A.LOKASI_ID
                        AND C.PASIEN_ID = A.PASIEN_ID
                        AND C.EPISODE_ID = A.EPISODE_ID
                        AND C.IDENTIFIER = A.PASIEN_ID || '-' || A.EPISODE_ID || '-' || B.TRANS_ID || '-MAKAN_MALAM'
                        AND C.JENIS = '5'
                        AND C.ENVIRONMENT = A.ENVIRONMENT
                        AND C.STATUS = 'Success'
                )

            GROUP BY A.LOKASI_ID, A.PASIEN_ID, A.EPISODE_ID, B.TRANS_ID
            ORDER BY MAX(A.CREATED_DATE) DESC NULLS LAST, A.PASIEN_ID, A.EPISODE_ID, B.TRANS_ID
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function snackmalam_ri(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.LOKASI_ID,
                B.TRANS_ID,
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.PASIEN_ID || '-' || A.EPISODE_ID || '-' || B.TRANS_ID || '-SNACK_MALAM' AS ORDER_IDENTIFIER,
                MAX(A.RESOURCE_ID) KEEP (
                    DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC
                ) AS ENCOUNTER_ID,
                MAX(A.IHS_ID) KEEP (DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC) AS IHS_ID,
                MAX(A.NAME) KEEP (DENSE_RANK FIRST ORDER BY A.CREATED_DATE DESC NULLS LAST, A.RESOURCE_ID DESC) AS NAME,
                MAX(TRIM(B.SNACK_MALAM)) KEEP (
                    DENSE_RANK FIRST ORDER BY B.CREATED_DATE DESC, TRIM(B.SNACK_MALAM) DESC
                ) AS DIET_INSTRUCTION,
                TO_CHAR(MAX(B.CREATED_DATE) - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS ORDER_DATETIME
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN SR01_GIZ_VERIF_DIETISIEN B
                ON B.LOKASI_ID = A.LOKASI_ID
                AND B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID
                AND B.AKTIF = '1'
                AND B.TRANS_ID IS NOT NULL
                AND B.CREATED_DATE IS NOT NULL
                AND TRIM(B.SNACK_MALAM) IS NOT NULL

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS = '3'
                AND A.ENVIRONMENT = ?
                AND A.STATUS = 'Success'
                AND A.RESOURCE_ID IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_NUTRITIONORDER C
                    WHERE C.LOKASI_ID = A.LOKASI_ID
                        AND C.PASIEN_ID = A.PASIEN_ID
                        AND C.EPISODE_ID = A.EPISODE_ID
                        AND C.IDENTIFIER = A.PASIEN_ID || '-' || A.EPISODE_ID || '-' || B.TRANS_ID || '-SNACK_MALAM'
                        AND C.JENIS = '6'
                        AND C.ENVIRONMENT = A.ENVIRONMENT
                        AND C.STATUS = 'Success'
                )

            GROUP BY A.LOKASI_ID, A.PASIEN_ID, A.EPISODE_ID, B.TRANS_ID
            ORDER BY MAX(A.CREATED_DATE) DESC NULLS LAST, A.PASIEN_ID, A.EPISODE_ID, B.TRANS_ID
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
