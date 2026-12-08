<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;
use CodeIgniter\Database\Exceptions\DatabaseException;
use ErrorException;

class RecoveryModel extends Model
{
    public function observations(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.EPISODE_ID,
                A.RESOURCE_ID
            FROM SR01_SATUSEHAT_TRANS_OBSERVATION A
            WHERE A.ENVIRONMENT = ?
                AND A.STATUS = 'Success'
                AND A.AKTIF = '1'
                AND 1 = (
                    SELECT COUNT(*)
                    FROM SR01_SATUSEHAT_TRANS_OBSERVATION L
                    WHERE L.ENVIRONMENT = A.ENVIRONMENT
                        AND L.RESOURCE_ID = A.RESOURCE_ID
                        AND L.STATUS = 'Success'
                        AND L.AKTIF = '1'
                )
            -- ORDER BY A.CREATED_DATE DESC, A.RESOURCE_ID
            FETCH FIRST 500 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function markObservationEnteredInError(object $observation, string $environment): bool
    {
        $query = <<<'SQL'
            UPDATE SR01_SATUSEHAT_TRANS_OBSERVATION A
            SET NOTE = 'entered-in-error',
                AKTIF = '0'
            WHERE A.ENVIRONMENT = ?
                AND A.EPISODE_ID = ?
                AND A.RESOURCE_ID = ?
                AND A.STATUS = 'Success'
                AND A.AKTIF = '1'
                AND 1 = (
                    SELECT COUNT(*)
                    FROM SR01_SATUSEHAT_TRANS_OBSERVATION L
                    WHERE L.ENVIRONMENT = A.ENVIRONMENT
                        AND L.RESOURCE_ID = A.RESOURCE_ID
                        AND L.STATUS = 'Success'
                        AND L.AKTIF = '1'
                )
        SQL;

        try {
            $saved = $this->db->query($query, [$environment, $observation->EPISODE_ID, $observation->RESOURCE_ID]);
            return $saved && $this->db->affectedRows() === 1;
        } catch (DatabaseException | ErrorException $exception) {
            log_message('error', 'Gagal memperbarui NOTE log recovery Observation: {message}', ['message' => $exception->getMessage()]);
            return false;
        }
    }

    public function conditions(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.EPISODE_ID,
                A.RESOURCE_ID
            FROM SR01_SATUSEHAT_TRANS_CONDITION A
            WHERE A.ENVIRONMENT = ?
                AND A.STATUS = 'Success'
                AND A.AKTIF = '1'
            -- ORDER BY A.CREATED_DATE DESC, A.RESOURCE_ID
            FETCH FIRST 145 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function markConditionEnteredInError(string $resourceId, string $environment): bool
    {
        $query = <<<'SQL'
            UPDATE SR01_SATUSEHAT_TRANS_CONDITION A
            SET NOTE = 'entered-in-error',
                AKTIF = '0'
            WHERE A.ENVIRONMENT = ?
                AND A.RESOURCE_ID = ?
                AND A.STATUS = 'Success'
                AND A.AKTIF = '1'
                AND 1 = (
                    SELECT COUNT(*)
                    FROM SR01_SATUSEHAT_TRANS_CONDITION L
                    WHERE L.ENVIRONMENT = A.ENVIRONMENT
                        AND L.RESOURCE_ID = A.RESOURCE_ID
                        AND L.STATUS = 'Success'
                        AND L.AKTIF = '1'
                )
        SQL;

        try {
            $saved = $this->db->query($query, [$environment, $resourceId]);
            return $saved && $this->db->affectedRows() === 1;
        } catch (DatabaseException | ErrorException $exception) {
            log_message('error', 'Gagal memperbarui NOTE log recovery Condition: {message}', ['message' => $exception->getMessage()]);
            return false;
        }
    }

    public function encounters(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.EPISODE_ID,
                A.RESOURCE_ID
            FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A
            WHERE A.ENVIRONMENT = ?
                AND A.STATUS = 'Success'
                AND A.AKTIF = '1'
                AND 1 = (
                    SELECT COUNT(*)
                    FROM SR01_SATUSEHAT_TRANS_ENCOUNTER L
                    WHERE L.ENVIRONMENT = A.ENVIRONMENT
                        AND L.RESOURCE_ID = A.RESOURCE_ID
                        AND L.STATUS = 'Success'
                        AND L.AKTIF = '1'
                )
            -- ORDER BY A.CREATED_DATE DESC, A.RESOURCE_ID
            FETCH FIRST 500 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function markEncounterEnteredInError(string $resourceId, string $environment): bool
    {
        $query = <<<'SQL'
            UPDATE SR01_SATUSEHAT_TRANS_ENCOUNTER A
            SET NOTE = 'entered-in-error',
                AKTIF = '0'
            WHERE A.ENVIRONMENT = ?
                AND A.RESOURCE_ID = ?
                AND A.STATUS = 'Success'
                AND A.AKTIF = '1'
                AND 1 = (
                    SELECT COUNT(*)
                    FROM SR01_SATUSEHAT_TRANS_ENCOUNTER L
                    WHERE L.ENVIRONMENT = A.ENVIRONMENT
                        AND L.RESOURCE_ID = A.RESOURCE_ID
                        AND L.STATUS = 'Success'
                        AND L.AKTIF = '1'
                )
        SQL;

        try {
            $saved = $this->db->query($query, [$environment, $resourceId]);
            return $saved && $this->db->affectedRows() === 1;
        } catch (DatabaseException | ErrorException $exception) {
            log_message('error', 'Gagal memperbarui NOTE log recovery Encounter: {message}', ['message' => $exception->getMessage()]);
            return false;
        }
    }
}
