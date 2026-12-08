<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class MedicationModel extends Model
{
    public function ordernonracikan(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.LOKASI_ID,
                B.PASIEN_ID,
                B.EPISODE_ID,
                B.TRANS_CO,
                B.OBAT_ID,
                O.KFA_ID AS KFAID,
                P.NAME AS POANAME,
                A.POLI_ID,
                A.DOKTER_ID,
                A.RESOURCE_ID AS ENCOUNTER_ID,
                TO_CHAR(
                    MAX(COALESCE(B.CREATED_DATE, B.LAST_UPDATED_DATE)) - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS CREATEDDATE
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN WEB_CO_RESEP_DT B
                ON B.PASIEN_ID = A.PASIEN_ID
                AND B.EPISODE_ID = A.EPISODE_ID

            JOIN SR01_FRM_OBAT_MS O
                ON O.LOKASI_ID = '001'
                AND O.AKTIF = '1'
                AND O.OBAT_ID = B.OBAT_ID
                AND REGEXP_LIKE(O.KFA_ID, '^9[23][0-9]{6}$')

            JOIN SR01_SATUSEHAT_POA_MS P
                ON P.LOKASI_ID = O.LOKASI_ID
                AND P.KFA_ID = O.KFA_ID
                AND P.UOM = 'Tablet'
                AND TRIM(P.NAME) IS NOT NULL

            WHERE B.SHOW_ITEM = '1'
                AND A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS = '1'
                AND A.ENVIRONMENT = ?
                AND A.RESOURCE_ID IS NOT NULL
                AND B.TYPE = '00'
                AND B.CREATED_BY LIKE 'DR%'
                AND B.TRANS_CO IS NOT NULL
                AND EXISTS (
                    SELECT 1
                    FROM SR01_WORKLIST_FRM W
                    WHERE W.PASIEN_ID = B.PASIEN_ID
                        AND W.EPISODE_ID = B.EPISODE_ID
                        AND W.TRANS_CO = B.TRANS_CO
                        AND W.STATUS = '1'
                )
                AND EXISTS (
                    SELECT 1
                    FROM SR01_FRM_VALIDASI_HD H

                    JOIN SR01_FRM_VALIDASI_IT I
                        ON I.TRANS_VALID_ID = H.TRANS_VALID_ID
                        AND I.PASIEN_ID = H.PASIEN_ID
                        AND I.EPISODE_ID = H.EPISODE_ID
                        AND I.TRANS_CO = H.TRANS_CO
                        AND I.OBAT_ID = B.OBAT_ID

                    WHERE H.PASIEN_ID = B.PASIEN_ID
                        AND H.EPISODE_ID = B.EPISODE_ID
                        AND H.TRANS_CO = B.TRANS_CO
                        AND H.TRANS_VALID_ID IS NOT NULL
                        AND H.STATUS_TR = '00'
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_MEDICATION L
                    WHERE L.LOKASI_ID = A.LOKASI_ID
                        AND L.PASIEN_ID = B.PASIEN_ID
                        AND L.EPISODE_ID = B.EPISODE_ID
                        AND L.IDENTIFIER = B.EPISODE_ID || '-' || B.TRANS_CO || '-' || B.OBAT_ID
                        AND L.AKTIF = '1'
                        AND L.JENIS = '1'
                        AND L.ENVIRONMENT = A.ENVIRONMENT
                        AND L.STATUS = 'Success'
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANSAKSI T
                    WHERE T.LOKASI_ID = A.LOKASI_ID
                        AND T.PASIEN_ID = B.PASIEN_ID
                        AND T.EPISODE_ID = B.EPISODE_ID
                        AND T.TRANS_CO = B.TRANS_CO
                        AND T.OBAT_ID = B.OBAT_ID
                        AND T.AKTIF = '1'
                        AND T.RESOURCE_TYPE = 'Medication'
                        AND T.JENIS = '1'
                        AND T.ENVIRONMENT = A.ENVIRONMENT
                )

            GROUP BY A.LOKASI_ID, B.PASIEN_ID, B.EPISODE_ID, B.TRANS_CO, B.OBAT_ID,
                O.KFA_ID, P.NAME, A.POLI_ID, A.DOKTER_ID, A.RESOURCE_ID
            ORDER BY MAX(B.CREATED_DATE) DESC NULLS LAST, B.TRANS_CO ASC, B.OBAT_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
