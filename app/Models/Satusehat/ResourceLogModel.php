<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class ResourceLogModel extends Model
{
    public const TABLES = [
        'Encounter'             => 'SR01_SATUSEHAT_TRANS_ENCOUNTER',
        'Condition'             => 'SR01_SATUSEHAT_TRANS_CONDITION',
        'ServiceRequest'        => 'SR01_SATUSEHAT_TRANS_SERVICEREQUEST',
        'Specimen'              => 'SR01_SATUSEHAT_TRANS_SPECIMEN',
        'Immunization'          => 'SR01_SATUSEHAT_TRANS_IMMUNIZATION',
        'AllergyIntolerance'    => 'SR01_SATUSEHAT_TRANS_ALLERGY',
        'Medication'            => 'SR01_SATUSEHAT_TRANS_MEDICATION',
        'MedicationRequest'     => 'SR01_SATUSEHAT_TRANS_MEDICATIONREQ',
        'MedicationDispense'    => 'SR01_SATUSEHAT_TRANS_MEDICATIONDISP',
        'Procedure'             => 'SR01_SATUSEHAT_TRANS_PROCEDURE',
        'ImagingStudy' => 'SR01_SATUSEHAT_TRANS_IMAGINGSTUDY',
        'DiagnosticReport'      => 'SR01_SATUSEHAT_TRANS_DIAGNOSTICREPORT',
        'Observation'           => 'SR01_SATUSEHAT_TRANS_OBSERVATION',
        'Composition'           => 'SR01_SATUSEHAT_TRANS_COMPOSITION',
        'CarePlan'              => 'SR01_SATUSEHAT_TRANS_CAREPLAN',
        'NutritionOrder'        => 'SR01_SATUSEHAT_TRANS_NUTRITIONORDER',
        'ClinicalImpression'    => 'SR01_SATUSEHAT_TRANS_CLINICALIMP',
        'QuestionnaireResponse' => 'SR01_SATUSEHAT_TRANS_QUESTIONNAIRE',
    ];

    public function saveResource(object $patient, array $payload, object $resource, int $status, string $environment, string $jenis = '1', ?string $getUrl = null): bool
    {
        $entries = [(object) ['response' => (object) [
            'resourceType' => $resource->resourceType ?? null,
            'resourceID'   => $resource->id ?? null,
            'status'       => $status,
            'etag'         => isset($resource->meta->versionId) ? 'W/"' . $resource->meta->versionId . '"': null,
            'lastModified' => $resource->meta->lastUpdated ?? null,
        ]]];

        return $this->saveBundle($patient, ['entry' => [['resource' => $payload]]], $entries, $environment, $jenis, [$getUrl]);
    }

    public function saveBundle(object $patient, array $payload, array $entries, string $environment, string $jenis = '1', array $getUrls = []): bool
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

            $localIdentifier = $patient->EPISODE_ID;
            if ($type === 'QuestionnaireResponse' && ($resource['questionnaire'] ?? null) === 'https://fhir.kemkes.go.id/Questionnaire/Q0014') {
                $localIdentifier = 'Q0014-' . $patient->EPISODE_ID;
            }

            $logs[] = [
                'RESOURCE_TYPE' => $type,
                'LOKASI_ID'     => $patient->LOKASI_ID ?? '001',
                'PASIEN_ID'     => $patient->PASIEN_ID,
                'EPISODE_ID'    => $patient->EPISODE_ID,
                'IDENTIFIER'    => $resource['identifier'][in_array($type, ['MedicationRequest', 'MedicationDispense'], true) ? 1 : 0]['value'] ?? $resource['identifier']['value'] ?? $localIdentifier,
                'DOKTER_ID'     => $patient->DOKTER_ID ?? null,
                'LOCATION'      => $location,
                'RESOURCE_ID'   => $id,
                'ETAG'          => $response->etag ?? null,
                'STATUS'        => 'Success',
                'NOTE'          => $getUrls[$index] ?? null,
                'LAST_MODIFIED' => $response->lastModified ?? null,
                'JENIS'         => $jenis,
                'ENVIRONMENT'   => $environment,
                'AKTIF'         => '1',
                'CREATED_BY'    => 'INTEROPERABILITAS',
            ];

            if ($type === 'Encounter') {
                $logIndex                  = count($logs) - 1;
                $subjectReference          = $resource['subject']['reference'] ?? '';
                $logs[$logIndex]['IHS_ID'] = preg_match('~\APatient/([A-Za-z0-9.-]{1,64})\z~', $subjectReference, $subjectMatches) ? $subjectMatches[1]: null;
                $logs[$logIndex]['NAME']   = $resource['subject']['display'] ?? null;
            }

            if (in_array($type, ['Medication', 'ImagingStudy'], true)) {
                $logIndex    = count($logs) - 1;
                unset($logs[$logIndex]['LOCATION']);
                $encounterId = $patient->ENCOUNTER_ID ?? null;

                if (! is_string($encounterId) || ! preg_match('~\A[A-Za-z0-9.-]{1,64}\z~', $encounterId)) {
                    return false;
                }

                $logs[$logIndex]['ENCOUNTER_ID'] = $encounterId;
            }

            if (in_array($type, ['ServiceRequest', 'Specimen', 'Procedure', 'DiagnosticReport', 'Observation', 'Composition', 'CarePlan', 'NutritionOrder', 'ClinicalImpression', 'QuestionnaireResponse', 'Immunization', 'AllergyIntolerance', 'MedicationRequest', 'MedicationDispense'], true)) {
                $logIndex = count($logs) - 1;
                unset($logs[$logIndex]['LOCATION']);

                if ($type === 'DiagnosticReport') {
                    $logs[$logIndex]['LAYAN_ID'] = $patient->TEST_ID ?? null;
                }

                $reference = $type === 'Specimen' ? 'Encounter/' . ($patient->ENCOUNTER_ID ?? '') : ($resource['encounter']['reference'] ?? '');

                if ($type === 'MedicationDispense') {
                    $reference = $resource['context']['reference'] ?? '';
                }

                if (!preg_match('~\AEncounter/([A-Za-z0-9.-]{1,64})\z~', $reference, $matches)) {
                    return false;
                }
                
                $logs[$logIndex]['ENCOUNTER_ID'] = $matches[1];
                $encounterId = $matches[1];
            }
        }
        if ($encounterId === null) {
            return false;
        }

        $this->db->transStart();
        foreach ($logs as $log) {

            $table = self::TABLES[$log['RESOURCE_TYPE']];

            if ($log['RESOURCE_TYPE'] === 'Encounter') {
                $log['POLI_ID'] = $patient->POLI_ID ?? null;
                $log['RUANGRWT_ID'] = $patient->RUANGRWT_ID ?? null;
            } else {
                $log['ENCOUNTER_ID'] = $log['ENCOUNTER_ID'] ?? $encounterId;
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
