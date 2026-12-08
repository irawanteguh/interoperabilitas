<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class MedicationRequestModel extends Model
{
    public function ordernonracikan(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                M.LOKASI_ID,
                RX.PASIEN_ID,
                RX.EPISODE_ID,
                RX.TRANS_CO,
                RX.OBAT_ID,
                RX.CATATAN,
                U.DOKTER_ID,
                A.RESOURCE_ID AS ENCOUNTER_ID,
                M.RESOURCE_ID AS MEDICATION_ID,
                M.IDENTIFIER,
                U.IHS_ID AS PRACTITIONER_ID,
                U.NAMA AS PRACTITIONER_NAME,
                TO_CHAR(
                    COALESCE(RX.CREATED_DATE, RX.LAST_UPDATED_DATE) - INTERVAL '7' HOUR,
                    'YYYY-MM-DD"T"HH24:MI:SS"+00:00"'
                ) AS AUTHORED_ON
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            JOIN WEB_CO_RESEP_DT RX
                ON RX.PASIEN_ID = A.PASIEN_ID
                AND RX.EPISODE_ID = A.EPISODE_ID

            JOIN SR01_SATUSEHAT_TRANS_MEDICATION M
                ON M.LOKASI_ID = A.LOKASI_ID
                AND M.PASIEN_ID = RX.PASIEN_ID
                AND M.EPISODE_ID = RX.EPISODE_ID
                AND M.IDENTIFIER = RX.EPISODE_ID || '-' || RX.TRANS_CO || '-' || RX.OBAT_ID
                AND M.AKTIF = '1'
                AND M.STATUS = 'Success'
                AND M.JENIS = '1'
                AND M.ENVIRONMENT = A.ENVIRONMENT
                AND M.ENCOUNTER_ID = A.RESOURCE_ID
                AND M.RESOURCE_ID IS NOT NULL

            JOIN SR01_GEN_USER_DATA U
                ON U.ROWID = (
                    SELECT D.ROWID
                    FROM SR01_GEN_USER_DATA D
                    WHERE D.LOKASI_ID = M.LOKASI_ID
                        AND D.DOKTER_ID = RX.CREATED_BY
                        AND D.AKTIF = '1'
                        AND D.IHS_ID NOT IN ('NOT FOUND', 'X')
                    ORDER BY D.USER_ID ASC, D.ROWID ASC
                    FETCH FIRST 1 ROW ONLY
                )

            WHERE RX.SHOW_ITEM = '1'
                AND A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.STATUS = 'Success'
                AND A.ENVIRONMENT = ?
                AND RX.TYPE = '00'
                AND RX.CREATED_BY LIKE 'DR%'
                AND RX.TRANS_CO IS NOT NULL
                AND EXISTS (
                    SELECT 1
                    FROM SR01_FRM_OBAT_MS O

                    JOIN SR01_SATUSEHAT_POA_MS P
                        ON P.LOKASI_ID = O.LOKASI_ID
                        AND P.KFA_ID = O.KFA_ID
                        AND P.UOM = 'Tablet'

                    WHERE O.LOKASI_ID = M.LOKASI_ID
                        AND O.OBAT_ID = RX.OBAT_ID
                        AND O.AKTIF = '1'
                )
                AND EXISTS (
                    SELECT 1
                    FROM SR01_WORKLIST_FRM W
                    WHERE W.PASIEN_ID = RX.PASIEN_ID
                        AND W.EPISODE_ID = RX.EPISODE_ID
                        AND W.TRANS_CO = RX.TRANS_CO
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
                        AND I.OBAT_ID = RX.OBAT_ID

                    WHERE H.PASIEN_ID = RX.PASIEN_ID
                        AND H.EPISODE_ID = RX.EPISODE_ID
                        AND H.TRANS_CO = RX.TRANS_CO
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
                        AND L.PASIEN_ID = RX.PASIEN_ID
                        AND L.EPISODE_ID = RX.EPISODE_ID
                        AND L.TRANS_CO = RX.TRANS_CO
                        AND L.OBAT_ID = RX.OBAT_ID
                        AND L.AKTIF = '1'
                        AND L.RESOURCE_TYPE = 'MedicationRequest'
                        AND L.JENIS = M.JENIS
                        AND L.ENVIRONMENT = M.ENVIRONMENT
                )
                AND RX.ROWID = (
                    SELECT B.ROWID
                    FROM WEB_CO_RESEP_DT B
                    WHERE B.PASIEN_ID = RX.PASIEN_ID
                        AND B.EPISODE_ID = RX.EPISODE_ID
                        AND B.TRANS_CO = RX.TRANS_CO
                        AND B.OBAT_ID = RX.OBAT_ID
                        AND B.SHOW_ITEM = '1'
                        AND B.TYPE = '00'
                        AND B.CREATED_BY LIKE 'DR%'
                        AND EXISTS (
                            SELECT 1
                            FROM SR01_GEN_USER_DATA D
                            WHERE D.LOKASI_ID = '001'
                                AND D.DOKTER_ID = B.CREATED_BY
                                AND D.AKTIF = '1'
                                AND D.IHS_ID NOT IN ('NOT FOUND', 'X')
                        )
                    ORDER BY B.CREATED_DATE DESC NULLS LAST, B.LAST_UPDATED_DATE DESC NULLS LAST, B.ROWID DESC
                    FETCH FIRST 1 ROW ONLY
                )
            ORDER BY RX.CREATED_DATE DESC NULLS LAST, RX.TRANS_CO ASC, RX.OBAT_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
