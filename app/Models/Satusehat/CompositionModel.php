<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class CompositionModel extends Model
{
    public function resumemedisrawatjalan(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.LOKASI_ID,
                A.PASIEN_ID,
                A.EPISODE_ID,
                A.DOKTER_ID,
                A.IHS_ID,
                A.NAME,
                A.RESOURCE_ID AS ENCOUNTER_ID
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS = '1'
                AND A.ENVIRONMENT = ?
                AND A.RESOURCE_ID IS NOT NULL

                AND EXISTS (
                    SELECT 1
                    FROM SR01_RESUME_MEDIS RM
                    WHERE RM.LOKASI_ID = A.LOKASI_ID
                        AND RM.EPISODE_ID = A.EPISODE_ID
                        AND RM.AKTIF IN ('1', '2')
                        AND RM.APPROVE_DR = 'Y'
                        AND RM.IS_CASEMIX = 'Y'
                )

                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_COMPOSITION C
                    WHERE C.LOKASI_ID = A.LOKASI_ID
                        AND C.PASIEN_ID = A.PASIEN_ID
                        AND C.EPISODE_ID = A.EPISODE_ID
                        AND C.JENIS = '1'
                        AND C.ENVIRONMENT = A.ENVIRONMENT
                )

            ORDER BY A.CREATED_DATE DESC, A.RESOURCE_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
