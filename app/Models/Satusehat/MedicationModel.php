<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class MedicationModel extends Model
{
    public function ordernonracikan(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                S.LOKASI_ID,
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.TRANS_CO,
                A.OBAT_ID,
                O.KFA_ID AS KFAID,
                P.NAME AS POANAME,
                S.POLI_ID,
                S.DOKTER_ID,
                S.RESOURCE_ID AS ENCOUNTER_ID,
                TO_CHAR(
                    MAX(COALESCE(A.CREATED_DATE, A.LAST_UPDATED_DATE)) - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS CREATEDDATE
            FROM WEB_CO_RESEP_DT A

            JOIN SR01_FRM_OBAT_MS O
                ON O.LOKASI_ID = '001'
                AND O.AKTIF = '1'
                AND O.OBAT_ID = A.OBAT_ID
                AND REGEXP_LIKE(O.KFA_ID, '^9[23][0-9]{6}$')

            JOIN SR01_SATUSEHAT_POA_MS P
                ON P.LOKASI_ID = O.LOKASI_ID
                AND P.KFA_ID = O.KFA_ID
                AND P.UOM = 'Tablet'
                AND TRIM(P.NAME) IS NOT NULL

            JOIN SR01_SATUSEHAT_TRANS_ENCOUNTER S
                ON S.LOKASI_ID = O.LOKASI_ID
                AND S.PASIEN_ID = A.PASIEN_ID
                AND S.EPISODE_ID = A.EPISODE_ID
                AND S.AKTIF = '1'
                AND S.JENIS = '1'
                AND S.ENVIRONMENT = ?
                AND S.RESOURCE_ID IS NOT NULL

            WHERE A.SHOW_ITEM = '1'
                AND A.TYPE = '00'
                AND A.CREATED_BY LIKE 'DR%'
                AND A.TRANS_CO IS NOT NULL
                AND EXISTS (
                    SELECT 1
                    FROM SR01_WORKLIST_FRM W
                    WHERE W.PASIEN_ID = A.PASIEN_ID
                        AND W.EPISODE_ID = A.EPISODE_ID
                        AND W.TRANS_CO = A.TRANS_CO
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
                        AND I.OBAT_ID = A.OBAT_ID

                    WHERE H.PASIEN_ID = A.PASIEN_ID
                        AND H.EPISODE_ID = A.EPISODE_ID
                        AND H.TRANS_CO = A.TRANS_CO
                        AND H.TRANS_VALID_ID IS NOT NULL
                        AND H.STATUS_TR = '00'
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_MEDICATION L
                    WHERE L.LOKASI_ID = S.LOKASI_ID
                        AND L.PASIEN_ID = A.PASIEN_ID
                        AND L.EPISODE_ID = A.EPISODE_ID
                        AND L.IDENTIFIER = A.EPISODE_ID || '-' || A.TRANS_CO || '-' || A.OBAT_ID
                        AND L.AKTIF = '1'
                        AND L.JENIS = '1'
                        AND L.ENVIRONMENT = S.ENVIRONMENT
                        AND L.STATUS = 'Success'
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANSAKSI T
                    WHERE T.LOKASI_ID = S.LOKASI_ID
                        AND T.PASIEN_ID = A.PASIEN_ID
                        AND T.EPISODE_ID = A.EPISODE_ID
                        AND T.TRANS_CO = A.TRANS_CO
                        AND T.OBAT_ID = A.OBAT_ID
                        AND T.AKTIF = '1'
                        AND T.RESOURCE_TYPE = 'Medication'
                        AND T.JENIS = '1'
                        AND T.ENVIRONMENT = S.ENVIRONMENT
                )

            GROUP BY S.LOKASI_ID, A.PASIEN_ID, A.EPISODE_ID, A.TRANS_CO, A.OBAT_ID,
                O.KFA_ID, P.NAME, S.POLI_ID, S.DOKTER_ID, S.RESOURCE_ID
            ORDER BY MAX(A.CREATED_DATE) DESC NULLS LAST, A.TRANS_CO ASC, A.OBAT_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
