<?php

namespace App\Modules\Monitoring\Models;

use App\Models\Satusehat\ResourceLogModel;
use Config\Database;

class ModelSatusehat
{
    public const TABLES = [
        'Encounter' => ResourceLogModel::TABLES['Encounter'],
        'Condition' => ResourceLogModel::TABLES['Condition'],
        'Observation' => ResourceLogModel::TABLES['Observation'],
    ] + ResourceLogModel::TABLES + [
        'EpisodeOfCare' => 'SR01_SATUSEHAT_EOC',
    ];

    public function summary(string $resource, string $environment): array
    {
        $db = Database::connect();
        $table = self::TABLES[$resource];
        $builder = $db->table($table)
            ->where('ENVIRONMENT', $environment)
            ->where('AKTIF', '1')
            ->where('STATUS', 'Success');

        $columns = [$resource === 'EpisodeOfCare' ? 'TYPE' : 'JENIS', 'STATUS'];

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
}
