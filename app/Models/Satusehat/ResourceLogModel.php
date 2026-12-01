<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class ResourceLogModel extends Model
{
    private const TABLES = [
        'Encounter' => 'SR01_SATUSEHAT_TRANS_ENCOUNTER',
        'Condition' => 'SR01_SATUSEHAT_TRANS_CONDITION',
    ];

    public function saveBundle(object $patient, array $payload, array $entries, string $environment, string $jenis = '1'): bool
    {
        if (count($entries) !== count($payload['entry'] ?? [])) {
            return false;
        }

        $logs = [];
        $encounterId = null;
        foreach ($entries as $index => $entry) {
            $response = $entry->response ?? null;
            $resource = $payload['entry'][$index]['resource'] ?? [];
            $type     = $response->resourceType ?? $resource['resourceType'] ?? '';
            $id       = $response->resourceID ?? null;
            $location = $response->location ?? '';

            if (!$id && preg_match('~/[A-Za-z]+/([A-Za-z0-9.-]+)(?:/_history/[^/]+)?$~', $location, $matches)) {
                $id = $matches[1];
            }

            $status = (int) ($response->status ?? 0);
            if (!isset(self::TABLES[$type]) || $status < 200 || $status >= 300 || !is_string($id) || $id === '') {
                return false;
            }

            if ($type === 'Encounter') {
                $encounterId = $id;
            }

            $logs[] = [
                'RESOURCE_TYPE' => $type,
                'LOKASI_ID'     => $patient->LOKASI_ID ?? '001',
                'PASIEN_ID'     => $patient->PASIEN_ID,
                'EPISODE_ID'    => $patient->EPISODE_ID,
                'IDENTIFIER'    => $resource['identifier'][0]['value'] ?? $patient->EPISODE_ID,
                'POLI_ID'       => $patient->POLI_ID ?? null,
                'DOKTER_ID'     => $patient->DOKTER_ID ?? null,
                'LOCATION'      => $location,
                'RESOURCE_ID'   => $id,
                'ETAG'          => $response->etag ?? null,
                'STATUS'        => 'Success',
                'NOTE'          => substr('HTTP ' . $response->status, 0, 500),
                'LAST_MODIFIED' => $response->lastModified ?? null,
                'JENIS'         => $jenis,
                'ENVIRONMENT'   => $environment,
                'AKTIF'         => '1',
                'CREATED_BY'    => 'INTEROPERABILITAS',
            ];
        }
        if ($encounterId === null) {
            return false;
        }

        $this->db->transStart();
        foreach ($logs as $log) {

            $table = self::TABLES[$log['RESOURCE_TYPE']];

            if ($log['RESOURCE_TYPE'] != 'Encounter') {
                $log['ENCOUNTER_ID'] = $encounterId;
            }
            unset($log['RESOURCE_TYPE']);

            $existing = $this->db->table($table)->where([
                'LOKASI_ID'   => $log['LOKASI_ID'],
                'EPISODE_ID'  => $log['EPISODE_ID'],
                'RESOURCE_ID' => $log['RESOURCE_ID'],
                'ENVIRONMENT' => $environment,
                'JENIS'       => $jenis,
            ])->countAllResults();

            if ($existing === 0 && !$this->db->table($table)->insert($log)) {
                $this->db->transRollback();
                return false;
            }
        }
        $this->db->transComplete();

        return $this->db->transStatus();
    }
}
