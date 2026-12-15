<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class MedicationDispenseModel extends Model
{
    public function dispensenonracikan(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                H.LOKASI_ID,
                H.PASIEN_ID,
                H.EPISODE_ID,
                R.DOKTER_ID,
                A.IHS_ID,
                A.NAME,
                A.RESOURCE_ID AS ENCOUNTER_ID,
                H.TRANS_VALID_ID,
                I.OBAT_ID,
                I.URUT AS ITEM_SEQUENCE,
                M.RESOURCE_ID AS MEDICATION_ID,
                R.RESOURCE_ID AS MEDICATION_REQUEST_ID,
                P.KFA_ID,
                SUM(I.QTY) AS QUANTITY
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN SR01_FRM_VALIDASI_HD H
                ON H.LOKASI_ID = A.LOKASI_ID
                AND H.PASIEN_ID = A.PASIEN_ID
                AND H.EPISODE_ID = A.EPISODE_ID

            JOIN SR01_FRM_VALIDASI_IT I
                ON I.LOKASI_ID = H.LOKASI_ID
                AND I.TRANS_VALID_ID = H.TRANS_VALID_ID
                AND I.PASIEN_ID = H.PASIEN_ID
                AND I.EPISODE_ID = H.EPISODE_ID
                AND I.TRANS_CO = H.TRANS_CO
                AND I.SHOW_ITEM = '1'

            JOIN SR01_SATUSEHAT_TRANS_MEDICATIONREQ R
                ON R.LOKASI_ID = H.LOKASI_ID
                AND R.PASIEN_ID = H.PASIEN_ID
                AND R.EPISODE_ID = H.EPISODE_ID
                AND R.IDENTIFIER IN (
                    H.EPISODE_ID || '-' || H.TRANS_CO || '-' || I.OBAT_ID,
                    H.EPISODE_ID || '-' || H.TRANS_CO || '-' || I.OBAT_ID || '-' || TO_CHAR(I.URUT),
                    H.TRANS_CO || '-' || TO_CHAR(I.URUT)
                )
                AND R.AKTIF = '1'
                AND R.STATUS = 'Success'
                AND R.JENIS = '1'
                AND R.ENVIRONMENT = A.ENVIRONMENT
                AND R.RESOURCE_ID IS NOT NULL
                AND R.ENCOUNTER_ID = A.RESOURCE_ID

            JOIN SR01_SATUSEHAT_TRANS_MEDICATION M
                ON M.LOKASI_ID = R.LOKASI_ID
                AND M.PASIEN_ID = R.PASIEN_ID
                AND M.EPISODE_ID = R.EPISODE_ID
                AND M.ENCOUNTER_ID = R.ENCOUNTER_ID
                AND M.IDENTIFIER = H.EPISODE_ID || '-' || H.TRANS_CO || '-' || I.OBAT_ID
                AND M.AKTIF = '1'
                AND M.STATUS = 'Success'
                AND M.JENIS = R.JENIS
                AND M.ENVIRONMENT = R.ENVIRONMENT
                AND M.RESOURCE_ID IS NOT NULL

            JOIN (
                SELECT O.LOKASI_ID, O.OBAT_ID, MAX(P.KFA_ID) AS KFA_ID
                FROM SR01_FRM_OBAT_MS O

                JOIN SR01_SATUSEHAT_POA_MS P
                    ON P.LOKASI_ID = O.LOKASI_ID
                    AND P.KFA_ID = O.KFA_ID
                    AND P.UOM = 'Tablet'

                WHERE O.AKTIF = '1'
                    AND REGEXP_LIKE(P.KFA_ID, '^93[0-9]{6}$')
                GROUP BY O.LOKASI_ID, O.OBAT_ID
                HAVING COUNT(DISTINCT P.KFA_ID) = 1
            ) P
                ON P.LOKASI_ID = I.LOKASI_ID
                AND P.OBAT_ID = I.OBAT_ID

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.STATUS = 'Success'
                AND A.ENVIRONMENT = ?
                AND H.AKTIF = '1'
                AND H.TRANS_VALID_ID IS NOT NULL
                AND H.STATUS_TR = '00'
                AND EXISTS (
                    SELECT 1
                    FROM SR01_WORKLIST_FRM W
                    WHERE W.LOKASI_ID = H.LOKASI_ID
                        AND W.PASIEN_ID = H.PASIEN_ID
                        AND W.EPISODE_ID = H.EPISODE_ID
                        AND W.TRANS_CO = H.TRANS_CO
                        AND W.TRANS_VALID_ID = H.TRANS_VALID_ID
                        AND W.STATUS = '1'
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_MEDICATIONDISP L
                    WHERE L.LOKASI_ID = H.LOKASI_ID
                        AND L.PASIEN_ID = H.PASIEN_ID
                        AND L.EPISODE_ID = H.EPISODE_ID
                        AND L.IDENTIFIER IN (H.TRANS_VALID_ID || '-' || I.OBAT_ID, H.TRANS_VALID_ID || '-' || I.OBAT_ID || '-' || TO_CHAR(I.URUT))
                        AND L.AKTIF = '1'
                        AND L.JENIS = R.JENIS
                        AND L.ENVIRONMENT = R.ENVIRONMENT
                        AND L.STATUS = 'Success'
                )

            GROUP BY H.LOKASI_ID, H.PASIEN_ID, H.EPISODE_ID, R.DOKTER_ID, A.RESOURCE_ID,
                H.TRANS_VALID_ID, I.OBAT_ID, I.URUT, M.RESOURCE_ID, R.RESOURCE_ID, P.KFA_ID, A.IHS_ID, A.NAME
            HAVING SUM(I.QTY) > 0
            ORDER BY MAX(H.CREATED_DATE) DESC NULLS LAST, H.TRANS_VALID_ID ASC, I.OBAT_ID ASC, I.URUT ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
