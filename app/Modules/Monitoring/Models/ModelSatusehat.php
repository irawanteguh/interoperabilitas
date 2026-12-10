<?php

namespace App\Modules\Monitoring\Models;

use App\Models\Satusehat\ResourceLogModel;
use Config\Database;

class ModelSatusehat
{
    private const PATIENT_MAPPING = 'PatientMapping';

    public const TABLES = [
        self::PATIENT_MAPPING => 'SR01_GEN_PASIEN_MS',
        'Encounter' => ResourceLogModel::TABLES['Encounter'],
        'Condition' => ResourceLogModel::TABLES['Condition'],
        'Observation' => ResourceLogModel::TABLES['Observation'],
        'ServiceRequest' => ResourceLogModel::TABLES['ServiceRequest'],
        'Procedure' => ResourceLogModel::TABLES['Procedure'],
    ] + ResourceLogModel::TABLES + [
        'EpisodeOfCare' => 'SR01_SATUSEHAT_EOC',
    ];

    public function summary(string $resource, string $environment): array
    {
        if ($resource === self::PATIENT_MAPPING) {
            return $this->patientMappingSummary();
        }

        $db = Database::connect();
        $table = self::TABLES[$resource];
        $isEpisodeOfCare = $resource === 'EpisodeOfCare';
        $builder = $db->table($table)
            ->where('ENVIRONMENT', $environment)
            ->where('AKTIF', '1');

        if ($isEpisodeOfCare) {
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
