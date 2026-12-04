<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class CompositionModel extends Model
{
    public function resumemedisrawatjalan(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                E.LOKASI_ID,
                E.PASIEN_ID,
                E.EPISODE_ID,
                E.DOKTER_ID,
                E.RESOURCE_ID AS ENCOUNTER_ID
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER E

            WHERE E.LOKASI_ID = '001'
                AND E.AKTIF = '1'
                AND E.JENIS = '1'
                AND E.ENVIRONMENT = ?
                AND E.RESOURCE_ID IS NOT NULL

                AND EXISTS (
                    SELECT 1
                    FROM SR01_GEN_PASIEN_MS P
                    WHERE P.PASIEN_ID = E.PASIEN_ID
                        AND P.LOKASI_ID = E.LOKASI_ID
                        AND P.AKTIF = '1'
                        AND P.ACC_SATUSEHAT = 'Y'
                        AND P.ACC_SATUSEHAT_FASKES IS NOT NULL
                )

                AND EXISTS (
                    SELECT 1
                    FROM SR01_RESUME_MEDIS RM
                    WHERE RM.LOKASI_ID = E.LOKASI_ID
                        AND RM.EPISODE_ID = E.EPISODE_ID
                        AND RM.AKTIF IN ('1', '2')
                        AND RM.APPROVE_DR = 'Y'
                        AND RM.IS_CASEMIX = 'Y'
                )

                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_COMPOSITION C
                    WHERE C.LOKASI_ID = E.LOKASI_ID
                        AND C.PASIEN_ID = E.PASIEN_ID
                        AND C.EPISODE_ID = E.EPISODE_ID
                        AND C.JENIS = E.JENIS
                        AND C.ENVIRONMENT = E.ENVIRONMENT
                )

            ORDER BY E.EPISODE_ID DESC, E.RESOURCE_ID ASC
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }
}
