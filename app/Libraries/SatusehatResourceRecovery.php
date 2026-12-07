<?php

namespace App\Libraries;

use CodeIgniter\HTTP\ResponseInterface;

class SatusehatResourceRecovery
{
    private SatusehatClient $client;

    public function __construct(SatusehatClient $client)
    {
        $this->client = $client;
    }

    /** @param-out ResponseInterface $response */
    public function findEncounter(string $episodeId, ?ResponseInterface &$response = null): ?object
    {
        $response = $this->client->get('Encounter', [
            'identifier' => $episodeId,
        ]);

        $responsecode = $response->getStatusCode();
        $bundle = json_decode($response->getBody());
        $entries = $bundle->entry ?? [];

        if ($responsecode !== 200 || ($bundle->resourceType ?? null) !== 'Bundle' || ! is_array($entries) || ($bundle->total ?? null) !== 1 || count($entries) !== 1) {
            return null;
        }

        $resource = $entries[0]->resource ?? null;
        if (($resource->resourceType ?? null) !== 'Encounter' || empty($resource->id)) {
            return null;
        }

        return $resource;
    }

    public function findConditions(string $episodeId): array
    {
        $response = $this->client->get('Condition', [
            'identifier' => $episodeId,
        ]);

        $responsecode = $response->getStatusCode();
        $bundle = json_decode($response->getBody());
        $entries = $bundle->entry ?? [];

        if ($responsecode !== 200 || ($bundle->resourceType ?? null) !== 'Bundle' || ! is_array($entries) || ($bundle->type ?? null) !== 'searchset') {
            return [$response, null];
        }

        foreach ($bundle->link ?? [] as $link) {
            if (($link->relation ?? null) === 'next') {
                return [$response, null];
            }
        }

        $resources = [];
        $resourceCount = 0;
        foreach ($entries as $entry) {
            $resource = $entry->resource ?? null;

            if (($resource->resourceType ?? null) === 'OperationOutcome') {
                foreach ($resource->issue ?? [] as $issue) {
                    if (in_array($issue->severity ?? '', ['error', 'fatal'], true)) {
                        return [$response, null];
                    }
                }
                continue;
            }

            $resourceCount++;
            if (($resource->resourceType ?? null) !== 'Condition' || ! is_string($resource->id ?? null) || $resource->id === '') {
                return [$response, null];
            }
            $resources[] = $resource;
        }

        if (isset($bundle->total) && $bundle->total !== $resourceCount) {
            return [$response, null];
        }

        return [$response, $resources];
    }

    public function findComposition(string $encounterId, array $body): array
    {
        $identifier = $body['identifier'];
        $response = $this->client->get('Composition', [
            'encounter' => $encounterId,
        ]);
        $responsecode = $response->getStatusCode();
        $bundle = json_decode($response->getBody());
        $entries = $bundle->entry ?? [];

        if ($responsecode !== 200 || ($bundle->resourceType ?? null) !== 'Bundle' || ! is_array($entries) || ($bundle->type ?? null) !== 'searchset') {
            return [$response, null];
        }

        foreach ($bundle->link ?? [] as $link) {
            if (($link->relation ?? null) === 'next') {
                return [$response, null];
            }
        }

        $resources = [];
        $resourceCount = 0;
        foreach ($entries as $entry) {
            $resource = $entry->resource ?? null;

            if (($resource->resourceType ?? null) === 'OperationOutcome') {
                foreach ($resource->issue ?? [] as $issue) {
                    if (in_array($issue->severity ?? '', ['error', 'fatal'], true)) {
                        return [$response, null];
                    }
                }
                continue;
            }

            $resourceCount++;
            if (($resource->resourceType ?? null) !== 'Composition' || ! is_string($resource->id ?? null) || $resource->id === '' || ($resource->encounter->reference ?? null) !== $body['encounter']['reference'] || ($resource->subject->reference ?? null) !== $body['subject']['reference']) {
                continue;
            }

            $identifiers = $resource->identifier ?? [];
            foreach (is_array($identifiers) ? $identifiers : [$identifiers] as $candidate) {
                if (($candidate->system ?? null) === $identifier['system'] && ($candidate->value ?? null) === $identifier['value']) {
                    $resources[$resource->id] = $resource;
                    break;
                }
            }
        }

        if (isset($bundle->total) && $bundle->total !== $resourceCount) {
            return [$response, null];
        }

        return [$response, count($resources) === 1 ? reset($resources) : null];
    }

    public function findServiceRequest(array $body): array
    {
        $identifier = $body['identifier'][0];
        $response = $this->client->get('ServiceRequest', [
            'identifier' => $identifier['value'],
        ]);
        $responsecode = $response->getStatusCode();
        $bundle = json_decode($response->getBody());
        $entries = $bundle->entry ?? [];

        if ($responsecode !== 200 || ($bundle->resourceType ?? null) !== 'Bundle' || ! is_array($entries) || ($bundle->type ?? null) !== 'searchset') {
            return [$response, null];
        }

        foreach ($bundle->link ?? [] as $link) {
            if (($link->relation ?? null) === 'next') {
                return [$response, null];
            }
        }

        $resources = [];
        $resourceCount = 0;
        foreach ($entries as $entry) {
            $resource = $entry->resource ?? null;

            if (($resource->resourceType ?? null) === 'OperationOutcome') {
                foreach ($resource->issue ?? [] as $issue) {
                    if (in_array($issue->severity ?? '', ['error', 'fatal'], true)) {
                        return [$response, null];
                    }
                }
                continue;
            }

            $resourceCount++;
            if (($resource->resourceType ?? null) !== 'ServiceRequest' || ! is_string($resource->id ?? null) || $resource->id === '' || ($resource->encounter->reference ?? null) !== $body['encounter']['reference'] || ($resource->subject->reference ?? null) !== $body['subject']['reference']) {
                continue;
            }

            $identifiers = $resource->identifier ?? [];
            foreach (is_array($identifiers) ? $identifiers : [$identifiers] as $candidate) {
                if (($candidate->system ?? null) === $identifier['system'] && ($candidate->value ?? null) === $identifier['value']) {
                    $resources[$resource->id] = $resource;
                    break;
                }
            }
        }

        if (isset($bundle->total) && $bundle->total !== $resourceCount) {
            return [$response, null];
        }

        return [$response, count($resources) === 1 ? reset($resources) : null];
    }

    public function findProcedure(string $encounterId, array $body): array
    {
        $identifier = $body['identifier'][0];
        $response = $this->client->get('Procedure', [
            'encounter' => $encounterId,
        ]);
        $responsecode = $response->getStatusCode();
        $bundle = json_decode($response->getBody());
        $entries = $bundle->entry ?? [];

        if ($responsecode !== 200 || ($bundle->resourceType ?? null) !== 'Bundle' || ! is_array($entries) || ($bundle->type ?? null) !== 'searchset') {
            return [$response, null, 'Respons pencarian bukan Bundle searchset yang valid.'];
        }

        foreach ($bundle->link ?? [] as $link) {
            if (($link->relation ?? null) === 'next') {
                return [$response, null, 'Hasil pencarian masih memiliki halaman berikutnya.'];
            }
        }

        $lastMatch = null;
        $resourceCount = 0;
        $encounterMatches = 0;
        $subjectMatches = 0;
        foreach ($entries as $entry) {
            $resource = $entry->resource ?? null;

            if (($resource->resourceType ?? null) === 'OperationOutcome') {
                foreach ($resource->issue ?? [] as $issue) {
                    if (in_array($issue->severity ?? '', ['error', 'fatal'], true)) {
                        return [$response, null, 'Bundle pencarian memuat OperationOutcome error atau fatal.'];
                    }
                }
                continue;
            }

            $resourceCount++;
            if (($resource->resourceType ?? null) !== 'Procedure' || ! is_string($resource->id ?? null) || $resource->id === '' || ($resource->encounter->reference ?? null) !== $body['encounter']['reference']) {
                continue;
            }

            $encounterMatches++;
            if (($resource->subject->reference ?? null) !== $body['subject']['reference']) {
                continue;
            }
            $subjectMatches++;

            $identifiers = $resource->identifier ?? [];
            foreach (is_array($identifiers) ? $identifiers : [$identifiers] as $candidate) {
                if (($candidate->system ?? null) === $identifier['system'] && ($candidate->value ?? null) === $identifier['value']) {
                    $lastMatch = $resource;
                    break;
                }
            }
        }

        if (isset($bundle->total) && $bundle->total !== $resourceCount) {
            return [$response, null, 'Jumlah entri pencarian tidak sesuai dengan Bundle.total.'];
        }

        if ($lastMatch === null) {
            $detail = 'Entri: ' . $resourceCount . ', Encounter cocok: ' . $encounterMatches . ', pasien cocok: ' . $subjectMatches . ', identifier cocok: 0.';
            return [$response, null, $detail];
        }

        return [$response, $lastMatch, null];
    }

    public function findObservation(array $body): array
    {
        $identifier = $body['identifier'][0];
        $response = $this->client->get('Observation', [
            'subject'  => substr($body['subject']['reference'], strlen('Patient/')),
            'based-on' => substr($body['basedOn'][0]['reference'], strlen('ServiceRequest/')),
        ]);
        $responsecode = $response->getStatusCode();
        $bundle = json_decode($response->getBody());
        $entries = $bundle->entry ?? [];

        if ($responsecode !== 200 || ($bundle->resourceType ?? null) !== 'Bundle' || ! is_array($entries) || ($bundle->type ?? null) !== 'searchset') {
            return [$response, null];
        }

        foreach ($bundle->link ?? [] as $link) {
            if (($link->relation ?? null) === 'next') {
                return [$response, null];
            }
        }

        $resources = [];
        $resourceCount = 0;
        foreach ($entries as $entry) {
            $resource = $entry->resource ?? null;

            if (($resource->resourceType ?? null) === 'OperationOutcome') {
                foreach ($resource->issue ?? [] as $issue) {
                    if (in_array($issue->severity ?? '', ['error', 'fatal'], true)) {
                        return [$response, null];
                    }
                }
                continue;
            }

            $resourceCount++;
            if (($resource->resourceType ?? null) !== 'Observation' || ! is_string($resource->id ?? null) || $resource->id === '' || ($resource->encounter->reference ?? null) !== $body['encounter']['reference'] || ($resource->subject->reference ?? null) !== $body['subject']['reference']) {
                continue;
            }

            $basedOn = $resource->basedOn ?? [];
            if (! is_array($basedOn) || ! in_array($body['basedOn'][0]['reference'], array_column($basedOn, 'reference'), true)) {
                continue;
            }

            $identifiers = $resource->identifier ?? [];
            foreach (is_array($identifiers) ? $identifiers : [$identifiers] as $candidate) {
                if (($candidate->system ?? null) === $identifier['system'] && ($candidate->value ?? null) === $identifier['value']) {
                    $resources[$resource->id] = $resource;
                    break;
                }
            }
        }

        if (isset($bundle->total) && $bundle->total !== $resourceCount) {
            return [$response, null];
        }

        return [$response, count($resources) === 1 ? reset($resources) : null];
    }

    public function findCarePlan(string $encounterId, array $body): array
    {
        $identifier = $body['identifier'][0];
        $response = $this->client->get('CarePlan', [
            'subject' => substr($body['subject']['reference'], strlen('Patient/')),
            'encounter' => $encounterId,
        ]);
        $responsecode = $response->getStatusCode();
        $bundle = json_decode($response->getBody());
        $entries = $bundle->entry ?? [];

        if ($responsecode !== 200 || ($bundle->resourceType ?? null) !== 'Bundle' || ($bundle->type ?? null) !== 'searchset' || ! is_array($entries)) {
            return [$response, null];
        }

        foreach ($bundle->link ?? [] as $link) {
            if (($link->relation ?? null) === 'next') {
                return [$response, null];
            }
        }

        $resources = [];
        $resourceCount = 0;
        foreach ($entries as $entry) {
            $resource = $entry->resource ?? null;
            if (($resource->resourceType ?? null) === 'OperationOutcome') {
                $issues = $resource->issue ?? [];
                foreach (is_array($issues) ? $issues : [] as $issue) {
                    if (in_array($issue->severity ?? '', ['error', 'fatal'], true)) {
                        return [$response, null];
                    }
                }
                continue;
            }

            if (! is_object($resource)) {
                return [$response, null];
            }

            $resourceCount++;
            if (($resource->resourceType ?? null) !== 'CarePlan' || ! is_string($resource->id ?? null) || $resource->id === '' || ($resource->encounter->reference ?? null) !== $body['encounter']['reference'] || ($resource->subject->reference ?? null) !== $body['subject']['reference']) {
                continue;
            }

            $identifiers = $resource->identifier ?? [];
            foreach (is_array($identifiers) ? $identifiers : [] as $candidate) {
                if (($candidate->system ?? null) === $identifier['system'] && ($candidate->value ?? null) === $identifier['value']) {
                    $resources[$resource->id] = $resource;
                    break;
                }
            }
        }

        if (isset($bundle->total) && $bundle->total !== $resourceCount) {
            return [$response, null];
        }

        return [$response, count($resources) === 1 ? reset($resources) : null];
    }

    public function findClinicalImpression(string $encounterId, array $body): array
    {
        $identifier = $body['identifier'][0];
        $response = $this->client->get('ClinicalImpression', [
            'subject' => substr($body['subject']['reference'], strlen('Patient/')),
            'encounter' => $encounterId,
        ]);
        $responsecode = $response->getStatusCode();
        $bundle = json_decode($response->getBody());
        $entries = $bundle->entry ?? [];

        if ($responsecode !== 200 || ($bundle->resourceType ?? null) !== 'Bundle' || ($bundle->type ?? null) !== 'searchset' || ! is_array($entries)) {
            return [$response, null];
        }

        foreach ($bundle->link ?? [] as $link) {
            if (($link->relation ?? null) === 'next') {
                return [$response, null];
            }
        }

        $resources = [];
        $resourceCount = 0;
        foreach ($entries as $entry) {
            $resource = $entry->resource ?? null;
            if (($resource->resourceType ?? null) === 'OperationOutcome') {
                $issues = $resource->issue ?? [];
                foreach (is_array($issues) ? $issues : [] as $issue) {
                    if (in_array($issue->severity ?? '', ['error', 'fatal'], true)) {
                        return [$response, null];
                    }
                }
                continue;
            }

            if (! is_object($resource)) {
                return [$response, null];
            }

            $resourceCount++;
            if (($resource->resourceType ?? null) !== 'ClinicalImpression' || ! is_string($resource->id ?? null) || $resource->id === '' || ($resource->encounter->reference ?? null) !== $body['encounter']['reference'] || ($resource->subject->reference ?? null) !== $body['subject']['reference']) {
                continue;
            }

            $identifiers = $resource->identifier ?? [];
            foreach (is_array($identifiers) ? $identifiers : [] as $candidate) {
                if (($candidate->system ?? null) === $identifier['system'] && ($candidate->value ?? null) === $identifier['value']) {
                    $resources[$resource->id] = $resource;
                    break;
                }
            }
        }

        if (isset($bundle->total) && $bundle->total !== $resourceCount) {
            return [$response, null];
        }

        return [$response, count($resources) === 1 ? reset($resources) : null];
    }

    public function findDiagnosticReport(string $encounterId, array $body): array
    {
        $identifier = $body['identifier'][0];
        $response = $this->client->get('DiagnosticReport', [
            'encounter' => $encounterId,
        ]);
        $responsecode = $response->getStatusCode();
        $bundle = json_decode($response->getBody());
        $entries = $bundle->entry ?? [];

        if ($responsecode !== 200 || ($bundle->resourceType ?? null) !== 'Bundle' || ! is_array($entries) || ($bundle->type ?? null) !== 'searchset') {
            return [$response, null];
        }

        foreach ($bundle->link ?? [] as $link) {
            if (($link->relation ?? null) === 'next') {
                return [$response, null];
            }
        }

        $resources = [];
        $resourceCount = 0;
        foreach ($entries as $entry) {
            $resource = $entry->resource ?? null;

            if (($resource->resourceType ?? null) === 'OperationOutcome') {
                foreach ($resource->issue ?? [] as $issue) {
                    if (in_array($issue->severity ?? '', ['error', 'fatal'], true)) {
                        return [$response, null];
                    }
                }
                continue;
            }

            $resourceCount++;
            if (($resource->resourceType ?? null) !== 'DiagnosticReport' || ! is_string($resource->id ?? null) || $resource->id === '' || ($resource->encounter->reference ?? null) !== $body['encounter']['reference'] || ($resource->subject->reference ?? null) !== $body['subject']['reference']) {
                continue;
            }

            $identifiers = $resource->identifier ?? [];
            foreach (is_array($identifiers) ? $identifiers : [$identifiers] as $candidate) {
                if (($candidate->system ?? null) === $identifier['system'] && ($candidate->value ?? null) === $identifier['value']) {
                    $resources[$resource->id] = $resource;
                    break;
                }
            }
        }

        if (isset($bundle->total) && $bundle->total !== $resourceCount) {
            return [$response, null];
        }

        return [$response, count($resources) === 1 ? reset($resources) : null];
    }
}
