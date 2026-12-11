<?php

namespace App\Modules\Monitoring\Models;

use App\Models\Satusehat\ResourceLogModel;
use Config\Database;

class ModelSatusehat
{
    private const PATIENT_MAPPING = 'PatientMapping';
    private const PRACTITIONER_MAPPING = 'PractitionerMapping';

    public const TABLES = [
        self::PATIENT_MAPPING => 'SR01_GEN_PASIEN_MS',
        self::PRACTITIONER_MAPPING => 'SR01_GEN_USER_DATA',
        'Encounter' => ResourceLogModel::TABLES['Encounter'],
        'Condition' => ResourceLogModel::TABLES['Condition'],
        'Observation' => ResourceLogModel::TABLES['Observation'],
        'ServiceRequest' => ResourceLogModel::TABLES['ServiceRequest'],
        'ImagingStudy' => ResourceLogModel::TABLES['ImagingStudy'],
        'Procedure' => ResourceLogModel::TABLES['Procedure'],
    ] + ResourceLogModel::TABLES + [
        'EpisodeOfCare' => 'SR01_SATUSEHAT_EOC',
    ];

    public function summary(string $resource, string $environment): array
    {
        if ($resource === self::PATIENT_MAPPING) {
            return $this->patientMappingSummary();
        }

        if ($resource === self::PRACTITIONER_MAPPING) {
            return $this->practitionerMappingSummary();
        }

        $db = Database::connect();
        $table = self::TABLES[$resource];
        $isEpisodeOfCare = $resource === 'EpisodeOfCare';
        $builder = $db->table($table)
            ->where('ENVIRONMENT', $environment)
            ->where('AKTIF', '1');

        if ($isEpisodeOfCare) {
            $builder->where('ORG_ID', '100026540');
            $builder->whereIn('STATUS', ['active', 'finished']);
        } else {
            $builder->where('STATUS', 'Success');
        }

        $columns = [$isEpisodeOfCare ? 'TYPE' : 'JENIS', 'STATUS'];

        $query = $builder
            ->select($columns)
            ->selectCount('*', 'TOTAL')
            ->selectCount('*', 'TOTAL_AKTIF')
            ->groupBy($columns)
            ->orderBy(implode(', ', $columns))
            ->get();

        if ($query === false) {
            throw new \RuntimeException('Query rekap SATUSEHAT gagal.');
        }

        return array_map(static fn (array $row): array => array_change_key_case($row, CASE_UPPER), $query->getResultArray());
    }

    public function recordsPerMinute(string $environment, string $from, string $until): array
    {
        $db = Database::connect();
        $minutes = [];
        $unavailable = [];
        $sources = 0;

        foreach (self::TABLES as $resource => $table) {
            if (in_array($resource, [self::PATIENT_MAPPING, self::PRACTITIONER_MAPPING], true)) {
                continue;
            }

            $dateColumn = $resource === 'EpisodeOfCare' ? 'LAST_UPDATE_DATE' : 'CREATED_DATE';
            $sql = <<<SQL
                SELECT TO_CHAR({$dateColumn}, 'YYYY-MM-DD HH24:MI') AS MINUTE_KEY, COUNT(*) AS TOTAL
                FROM {$table}
                WHERE ENVIRONMENT = ?
                    AND {$dateColumn} >= TO_DATE(?, 'YYYY-MM-DD HH24:MI:SS')
                    AND {$dateColumn} < TO_DATE(?, 'YYYY-MM-DD HH24:MI:SS')
                GROUP BY TO_CHAR({$dateColumn}, 'YYYY-MM-DD HH24:MI')
                SQL;

            if ($resource === 'EpisodeOfCare') {
                $sql = <<<'SQL'
                    SELECT TO_CHAR(LAST_UPDATE_DATE, 'YYYY-MM-DD HH24:MI') AS MINUTE_KEY, COUNT(*) AS TOTAL
                    FROM SR01_SATUSEHAT_EOC
                    WHERE ENVIRONMENT = ?
                        AND ORG_ID = '100026540'
                        AND LAST_UPDATE_DATE >= TO_DATE(?, 'YYYY-MM-DD HH24:MI:SS')
                        AND LAST_UPDATE_DATE < TO_DATE(?, 'YYYY-MM-DD HH24:MI:SS')
                    GROUP BY TO_CHAR(LAST_UPDATE_DATE, 'YYYY-MM-DD HH24:MI')
                    SQL;
            }

            try {
                $query = $db->query($sql, [$environment, $from, $until]);
                if ($query === false) {
                    $unavailable[] = $resource;
                    continue;
                }

                $rows = $query->getResultArray();
                $sources++;
                foreach ($rows as $row) {
                    $row = array_change_key_case($row, CASE_UPPER);
                    $minute = $row['MINUTE_KEY'];
                    $minutes[$minute] = ($minutes[$minute] ?? 0) + (int) $row['TOTAL'];
                }
            } catch (\Throwable $exception) {
                $unavailable[] = $resource;
                log_message('error', 'Monitoring aktivitas {resource}: {message}', [
                    'resource' => $resource,
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        return ['minutes' => $minutes, 'unavailable' => $unavailable, 'sources' => $sources];
    }

    private function practitionerMappingSummary(): array
    {
        $sql = <<<'SQL'
            SELECT JENIS, COUNT(*) AS TOTAL_AKTIF
            FROM (
                SELECT CASE
                    WHEN IHS_ID IS NOT NULL AND IHS_ID NOT IN ('X', 'NOT FOUND') THEN 'mapped'
                    ELSE 'unmapped'
                END AS JENIS
                FROM SR01_GEN_USER_DATA
                WHERE LOKASI_ID = ?
                    AND AKTIF = '1'
            )
            GROUP BY JENIS
            SQL;

        $query = Database::connect()->query($sql, ['001']);
        if ($query === false) {
            throw new \RuntimeException('Query rekap pemetaan praktisi SATUSEHAT gagal.');
        }

        return $query->getResultArray();
    }

    private function patientMappingSummary(): array
    {
        $sql = <<<'SQL'
            SELECT JENIS, COUNT(*) AS TOTAL_AKTIF
            FROM (
                SELECT CASE
                    WHEN SATUSEHAT_ID IS NOT NULL
                        AND SATUSEHAT_ID NOT IN ('X', 'NOT FOUND')
                        THEN 'mapped'
                    ELSE 'unmapped'
                END AS JENIS
                FROM SR01_GEN_PASIEN_MS
                WHERE LOKASI_ID = ?
                    AND AKTIF = '1'
            )
            GROUP BY JENIS
            SQL;

        $query = Database::connect()->query($sql, ['001']);
        if ($query === false) {
            throw new \RuntimeException('Query rekap pemetaan pasien SATUSEHAT gagal.');
        }

        return $query->getResultArray();
    }
}
