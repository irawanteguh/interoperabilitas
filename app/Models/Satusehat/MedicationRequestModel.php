<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class MedicationRequestModel extends Model
{
    public function ordernonracikan(string $environment): array
    {
        $query = <<<'SQL'
            SELECT LOKASI_ID, PASIEN_ID, EPISODE_ID, TRANS_CO, OBAT_ID, CATATAN, DOKTER_ID,
                ENCOUNTER_ID, MEDICATION_ID, IDENTIFIER, PRACTITIONER_ID, PRACTITIONER_NAME, AUTHORED_ON
            FROM (
                SELECT
                    M.LOKASI_ID,
                    A.PASIEN_ID,
                    A.EPISODE_ID,
                    A.TRANS_CO,
                    A.OBAT_ID,
                    A.CATATAN,
                    U.DOKTER_ID,
                    M.ENCOUNTER_ID,
                    M.RESOURCE_ID AS MEDICATION_ID,
                    M.IDENTIFIER,
                    U.IHS_ID AS PRACTITIONER_ID,
                    U.NAMA AS PRACTITIONER_NAME,
                    TO_CHAR(
                        COALESCE(A.CREATED_DATE, A.LAST_UPDATED_DATE) - INTERVAL '7' HOUR,
                        'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                    ) AS AUTHORED_ON,
                    A.CREATED_DATE,
                    ROW_NUMBER() OVER (
                        PARTITION BY M.LOKASI_ID, M.PASIEN_ID, M.EPISODE_ID, M.IDENTIFIER
                        ORDER BY A.CREATED_DATE DESC NULLS LAST, A.LAST_UPDATED_DATE DESC NULLS LAST, A.ROWID DESC, M.RESOURCE_ID, U.USER_ID
                    ) AS ITEM_RANK
                FROM WEB_CO_RESEP_DT A

                JOIN SR01_SATUSEHAT_TRANS_MEDICATION M
                    ON M.LOKASI_ID = '001'
                    AND M.PASIEN_ID = A.PASIEN_ID
                    AND M.EPISODE_ID = A.EPISODE_ID
                    AND M.IDENTIFIER = A.EPISODE_ID || '-' || A.TRANS_CO || '-' || A.OBAT_ID
                    AND M.AKTIF = '1'
                    AND M.STATUS = 'Success'
                    AND M.JENIS = '1'
                    AND M.ENVIRONMENT = ?
                    AND M.ENCOUNTER_ID IS NOT NULL
                    AND M.RESOURCE_ID IS NOT NULL

                JOIN SR01_GEN_USER_DATA U
                    ON U.LOKASI_ID = M.LOKASI_ID
                    AND U.DOKTER_ID = A.CREATED_BY
                    AND U.AKTIF = '1'
                    AND U.IHS_ID NOT IN ('NOT FOUND', 'X')

                WHERE A.SHOW_ITEM = '1'
                    AND A.TYPE = '00'
                    AND A.CREATED_BY LIKE 'DR%'
                    AND A.TRANS_CO IS NOT NULL
                    AND EXISTS (
                        SELECT 1
                        FROM SR01_FRM_OBAT_MS O

                        JOIN SR01_SATUSEHAT_POA_MS P
                            ON P.LOKASI_ID = O.LOKASI_ID
                            AND P.KFA_ID = O.KFA_ID
                            AND P.UOM = 'Tablet'

                        WHERE O.LOKASI_ID = M.LOKASI_ID
                            AND O.OBAT_ID = A.OBAT_ID
                            AND O.AKTIF = '1'
                    )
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
                        FROM SR01_SATUSEHAT_TRANS_MEDICATIONREQ L
                        WHERE L.LOKASI_ID = M.LOKASI_ID
                            AND L.PASIEN_ID = M.PASIEN_ID
                            AND L.EPISODE_ID = M.EPISODE_ID
                            AND L.IDENTIFIER = M.IDENTIFIER
                            AND L.AKTIF = '1'
                            AND L.STATUS = 'Success'
                            AND L.JENIS = M.JENIS
                            AND L.ENVIRONMENT = M.ENVIRONMENT
                    )
                    AND NOT EXISTS (
                        SELECT 1
                        FROM SR01_SATUSEHAT_TRANSAKSI L
                        WHERE L.LOKASI_ID = M.LOKASI_ID
                            AND L.PASIEN_ID = A.PASIEN_ID
                            AND L.EPISODE_ID = A.EPISODE_ID
                            AND L.TRANS_CO = A.TRANS_CO
                            AND L.OBAT_ID = A.OBAT_ID
                            AND L.AKTIF = '1'
                            AND L.RESOURCE_TYPE = 'MedicationRequest'
                            AND L.JENIS = M.JENIS
                            AND L.ENVIRONMENT = M.ENVIRONMENT
                    )
            )
            WHERE ITEM_RANK = 1
            ORDER BY CREATED_DATE DESC NULLS LAST, TRANS_CO ASC, OBAT_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
