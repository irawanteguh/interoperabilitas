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

    /** @return array{ResponseInterface, array|null} Empty array means no existing Location. */
    public function findLocation(array $body): array
    {
        $identifier = $body['identifier'][0];
        $response = $this->client->get('Location', [
            'identifier' => $identifier['system'] . '|' . $identifier['value'],
        ]);
        $bundle = json_decode($response->getBody(), true);
        $entries = $bundle['entry'] ?? [];
        if ($response->getStatusCode() !== 200 || ($bundle['resourceType'] ?? '') !== 'Bundle' || ($bundle['type'] ?? '') !== 'searchset' || ! is_array($entries)) {
            return [$response, null];
        }
        foreach ($bundle['link'] ?? [] as $link) {
            if (($link['relation'] ?? '') === 'next') {
                return [$response, null];
            }
        }
        $resources = [];
        foreach ($entries as $entry) {
            $resource = $entry['resource'] ?? [];
            if (($resource['resourceType'] ?? '') === 'OperationOutcome') {
                $issues = $resource['issue'] ?? [];
                foreach (is_array($issues) ? $issues : [] as $issue) {
                    if (in_array($issue['severity'] ?? '', ['error', 'fatal'], true)) {
                        return [$response, null];
                    }
                }
                continue;
            }
            $resources[] = $resource;
        }
        if (isset($bundle['total']) && $bundle['total'] !== count($resources)) {
            return [$response, null];
        }
        if ($resources === []) {
            return [$response, []];
        }
        if (count($resources) !== 1) {
            return [$response, null];
        }
        $resource = $resources[0];
        if (($resource['resourceType'] ?? '') !== 'Location' || ! is_string($resource['id'] ?? null) || ! preg_match('~^[A-Za-z0-9.-]{1,64}$~D', $resource['id']) || ($resource['managingOrganization']['reference'] ?? '') !== $body['managingOrganization']['reference'] || ($resource['physicalType']['coding'][0]['code'] ?? '') !== $body['physicalType']['coding'][0]['code'] || ($resource['name'] ?? '') !== $body['name']) {
            return [$response, null];
        }
        foreach ($resource['identifier'] ?? [] as $candidate) {
            if (($candidate['system'] ?? '') === $identifier['system'] && ($candidate['value'] ?? '') === $identifier['value']) {
                return [$response, $resource];
            }
        }
        return [$response, null];
    }

    public function findEpisodeOfCare(array $body): array
    {
        $patientReference = $body['patient']['reference'];
        $response = $this->client->get('EpisodeOfCare', ['patient' => substr($patientReference, strlen('Patient/'))]);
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

        $resourceCount = 0;
        $matches = [];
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

            $resourceCount++;
            if (($resource->resourceType ?? null) !== 'EpisodeOfCare' || ($resource->status ?? null) !== $body['status'] || ($resource->patient->reference ?? null) !== $patientReference || ! is_string($resource->id ?? null) || ! preg_match('~^[A-Za-z0-9.-]{1,64}$~D', $resource->id)) {
                continue;
            }

            $types = $resource->type ?? [];
            foreach (is_array($types) ? $types : [] as $type) {
                $codings = $type->coding ?? [];
                foreach (is_array($codings) ? $codings : [] as $coding) {
                    if (($coding->system ?? null) === $body['type'][0]['coding'][0]['system'] && ($coding->code ?? null) === $body['type'][0]['coding'][0]['code']) {
                        $matches[] = $resource;
                        continue 3;
                    }
                }
            }
        }

        if (isset($bundle->total) && $bundle->total !== $resourceCount) {
            return [$response, null];
        }

        return [$response, count($matches) === 1 ? $matches[0] : null];
    }

    public function findPatientNewborn(string $nik, string $nameText, string $birthDate): array
    {
        $response = $this->client->get('Patient', [
            'identifier' => 'https://fhir.kemkes.go.id/id/nik-ibu|' . $nik,
            'name' => $nameText,
            'birthdate' => $birthDate,
        ]);
        $responsecode = $response->getStatusCode();
        $bundle = json_decode($response->getBody());
        $entries = $bundle->entry ?? [];
        $complete = $responsecode === 200 && ($bundle->resourceType ?? '') === 'Bundle' && ($bundle->type ?? '') === 'searchset' && is_array($entries);
        foreach ($bundle->link ?? [] as $link) {
            if (($link->relation ?? '') === 'next') {
                $complete = false;
            }
        }
        $matches = [];
        $resourceCount = 0;
        foreach (is_array($entries) ? $entries : [] as $entry) {
            $patient = $entry->resource ?? null;
            if (($patient->resourceType ?? '') === 'OperationOutcome') {
                foreach ($patient->issue ?? [] as $issue) {
                    if (in_array($issue->severity ?? '', ['error', 'fatal'], true)) {
                        $complete = false;
                    }
                }
                continue;
            }
            $resourceCount++;
            if (($patient->resourceType ?? '') !== 'Patient' || empty($patient->id)) {
                $complete = false;
                continue;
            }
            foreach ($patient->name ?? [] as $name) {
                if (mb_strtoupper(trim($name->text ?? '')) === mb_strtoupper($nameText) && ($patient->birthDate ?? '') === $birthDate) {
                    foreach ($patient->identifier ?? [] as $identifier) {
                        if (($identifier->system ?? '') === 'https://fhir.kemkes.go.id/id/nik-ibu' && ($identifier->value ?? '') === $nik) {
                            $matches[$patient->id] = $patient;
                        }
                    }
                }
            }
        }
        if (isset($bundle->total) && (int) $bundle->total !== $resourceCount) {
            $complete = false;
        }
        return [$response, $matches, $complete];
    }

    public function findPatient(string $nik): array
    {
        $response = $this->client->getPatientId($nik);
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

        $resourceCount = 0;
        $patients = [];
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

            $resourceCount++;
            if (($resource->resourceType ?? null) !== 'Patient' || ! is_string($resource->id ?? null) || ! preg_match('/\A[A-Za-z0-9.-]{1,64}\z/', $resource->id)) {
                return [$response, null];
            }
            $identifiers = $resource->identifier ?? [];
            if (! is_array($identifiers)) {
                return [$response, null];
            }
            $matches = false;
            foreach ($identifiers as $identifier) {
                if (($identifier->system ?? null) === 'https://fhir.kemkes.go.id/id/nik' && ($identifier->value ?? null) === $nik) {
                    $matches = true;
                }
            }
            if (! $matches) {
                return [$response, null];
            }
            $patients[] = $resource;
        }

        if ((isset($bundle->total) && $bundle->total !== $resourceCount) || count($patients) !== 1) {
            return [$response, null];
        }
        return [$response, $patients[0]];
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

        if ($responsecode !== 200 || ($bundle->resourceType ?? null) !== 'Bundle' || ($bundle->type ?? null) !== 'searchset' || ! is_array($entries) || ($bundle->total ?? null) !== 1 || count($entries) !== 1) {
            return null;
        }

        foreach ($bundle->link ?? [] as $link) {
            if (($link->relation ?? null) === 'next') {
                return null;
            }
        }

        $resource = $entries[0]->resource ?? null;
        if (($resource->resourceType ?? null) !== 'Encounter' || empty($resource->id)) {
            return null;
        }

        return $resource;
    }

    public function findConditions(object $encounter): array
    {
        $response = $this->client->get('Condition', [
            'encounter' => $encounter->id,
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
            if (isset($resources['Condition/' . $resource->id])) {
                return [$response, null];
            }
            $resources['Condition/' . $resource->id] = $resource;
        }

        if (isset($bundle->total) && $bundle->total !== $resourceCount) {
            return [$response, null];
        }

        $diagnoses = $encounter->diagnosis ?? [];
        $subject = $encounter->subject->reference ?? null;
        if (! is_array($diagnoses) || ! is_string($subject) || ! preg_match('~^Patient/[A-Za-z0-9.-]{1,64}$~D', $subject)) {
            return [$response, null];
        }

        $conditions = [];
        foreach ($diagnoses as $diagnosis) {
            $reference = $diagnosis->condition->reference ?? null;
            $condition = is_string($reference) ? ($resources[$reference] ?? null) : null;
            if ($condition === null || ($condition->encounter->reference ?? null) !== 'Encounter/' . $encounter->id || ($condition->subject->reference ?? null) !== $subject) {
                return [$response, null];
            }
            $conditions[$reference] = $condition;
        }

        return [$response, array_values($conditions)];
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
        $basedOnReference = $body['basedOn'][0]['reference'] ?? null;
        $query = [
            'subject' => substr($body['subject']['reference'], strlen('Patient/')),
        ];
        if ($basedOnReference !== null) {
            $query['based-on'] = substr($basedOnReference, strlen('ServiceRequest/'));
        } else {
            $query['encounter'] = substr($body['encounter']['reference'], strlen('Encounter/'));
        }
        $response = $this->client->get('Observation', $query);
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

        $matched = null;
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
            if ($basedOnReference !== null && (! is_array($basedOn) || ! in_array($basedOnReference, array_column($basedOn, 'reference'), true))) {
                continue;
            }

            $identifiers = $resource->identifier ?? [];
            foreach (is_array($identifiers) ? $identifiers : [$identifiers] as $candidate) {
                if (($candidate->system ?? null) === $identifier['system'] && ($candidate->value ?? null) === $identifier['value']) {
                    $matched = $resource;
                    break;
                }
            }
        }

        if (isset($bundle->total) && $bundle->total !== $resourceCount) {
            return [$response, null];
        }

        return [$response, $matched];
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

    public function findNutritionOrder(string $encounterId, array $body): array
    {
        $identifier = $body['identifier'][0];
        $response = $this->client->get('NutritionOrder', [
            'patient' => substr($body['patient']['reference'], strlen('Patient/')),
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
            if (($resource->resourceType ?? null) !== 'NutritionOrder' || ! is_string($resource->id ?? null) || $resource->id === '' || ($resource->encounter->reference ?? null) !== $body['encounter']['reference'] || ($resource->patient->reference ?? null) !== $body['patient']['reference']) {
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

    public function findQuestionnaireResponse(string $encounterId, array $body): array
    {
        $expectedGroup = $body['item'][0];
        $expectedItem = $expectedGroup['item'][0];
        $response = $this->client->get('QuestionnaireResponse', [
            'patient' => substr($body['subject']['reference'], strlen('Patient/')),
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
            if (($resource->resourceType ?? null) !== 'QuestionnaireResponse' || ! is_string($resource->id ?? null) || $resource->id === '' || ($resource->encounter->reference ?? null) !== $body['encounter']['reference'] || ($resource->subject->reference ?? null) !== $body['subject']['reference']) {
                continue;
            }

            if (($resource->questionnaire ?? null) !== $body['questionnaire'] || ($resource->status ?? null) !== $body['status']) {
                continue;
            }

            foreach (is_array($resource->item ?? null) ? $resource->item : [] as $group) {
                if (($group->linkId ?? null) !== $expectedGroup['linkId'] || ! is_array($group->item ?? null)) {
                    continue;
                }

                foreach ($group->item as $item) {
                    if (($item->linkId ?? null) === $expectedItem['linkId'] && is_array($item->answer ?? null) && count($item->answer) === 1 && ($item->answer[0]->valueBoolean ?? null) === $expectedItem['answer'][0]['valueBoolean']) {
                        $resources[$resource->id] = $resource;
                        break 2;
                    }
                }
            }
        }

        if (isset($bundle->total) && $bundle->total !== $resourceCount) {
            return [$response, null];
        }

        return [$response, count($resources) === 1 ? reset($resources) : null];
    }

    public function findSpecimen(string $serviceRequestId, array $body): array
    {
        $identifier = $body['identifier'][0];
        $response = $this->client->get('Specimen', [
            'request' => $serviceRequestId,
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
            if (($resource->resourceType ?? null) !== 'Specimen' || ! is_string($resource->id ?? null) || $resource->id === '' || ($resource->subject->reference ?? null) !== $body['subject']['reference']) {
                continue;
            }

            $requests = $resource->request ?? [];
            if (! is_array($requests) || ! in_array($body['request'][0]['reference'], array_column($requests, 'reference'), true)) {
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

    public function findImmunization(array $body): array
    {
        $identifier = $body['identifier'][0];
        $response = $this->client->get('Immunization', [
            'patient' => substr($body['patient']['reference'], strlen('Patient/')),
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
            if (($resource->resourceType ?? null) !== 'Immunization' || ! is_string($resource->id ?? null) || $resource->id === '' || ($resource->encounter->reference ?? null) !== $body['encounter']['reference'] || ($resource->patient->reference ?? null) !== $body['patient']['reference']) {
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

    public function findAllergyIntolerance(array $body): array
    {
        $identifier = $body['identifier'][0];
        $response = $this->client->get('AllergyIntolerance', [
            'patient' => substr($body['patient']['reference'], strlen('Patient/')),
            'code' => $body['code']['coding'][0]['code'],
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
            if (($resource->resourceType ?? null) !== 'AllergyIntolerance' || ! is_string($resource->id ?? null) || $resource->id === '' || ($resource->patient->reference ?? null) !== $body['patient']['reference']) {
                continue;
            }

            $coding = $resource->code->coding ?? [];
            $allergyCode = $body['code']['coding'][0];
            $hasMatchingCode = false;
            foreach (is_array($coding) ? $coding : [] as $candidate) {
                if (($candidate->system ?? null) === $allergyCode['system'] && ($candidate->code ?? null) === $allergyCode['code']) {
                    $hasMatchingCode = true;
                    break;
                }
            }

            if (! $hasMatchingCode || ! in_array('active', array_column((array) ($resource->clinicalStatus->coding ?? []), 'code'), true) || ! in_array('confirmed', array_column((array) ($resource->verificationStatus->coding ?? []), 'code'), true)) {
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

    public function findMedication(array $body): array
    {
        $identifier = $body['identifier'][0];
        $response = $this->client->get('Medication', [
            'identifier' => $identifier['system'] . '|' . $identifier['value'],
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
            if (($resource->resourceType ?? null) !== 'Medication' || ! is_string($resource->id ?? null) || $resource->id === '') {
                continue;
            }

            $coding = $resource->code->coding ?? [];
            $expectedCode = $body['code']['coding'][0];
            $hasMatchingCode = false;
            foreach (is_array($coding) ? $coding : [] as $candidate) {
                if (($candidate->system ?? null) === $expectedCode['system'] && ($candidate->code ?? null) === $expectedCode['code']) {
                    $hasMatchingCode = true;
                    break;
                }
            }

            if (! $hasMatchingCode || ($resource->status ?? null) !== 'active') {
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

    public function findMedicationRequest(string $encounterId, array $body): array
    {
        $identifier = $body['identifier'][1];
        $response = $this->client->get('MedicationRequest', [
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
            if (($resource->resourceType ?? null) !== 'MedicationRequest' || ! is_string($resource->id ?? null) || $resource->id === '' || ($resource->encounter->reference ?? null) !== $body['encounter']['reference'] || ($resource->subject->reference ?? null) !== $body['subject']['reference'] || ($resource->medicationReference->reference ?? null) !== $body['medicationReference']['reference']) {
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

    public function findMedicationDispense(string $medicationRequestId, array $body): array
    {
        $identifier = $body['identifier'][1];
        $response = $this->client->get('MedicationDispense', [
            'subject' => substr($body['subject']['reference'], strlen('Patient/')),
            'prescription' => $medicationRequestId,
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
            if (($resource->resourceType ?? null) !== 'MedicationDispense' || ! is_string($resource->id ?? null) || $resource->id === '' || ($resource->context->reference ?? null) !== $body['context']['reference'] || ($resource->subject->reference ?? null) !== $body['subject']['reference']) {
                continue;
            }

            $prescriptions = $resource->authorizingPrescription ?? [];
            if (! is_array($prescriptions) || ! in_array($body['authorizingPrescription'][0]['reference'], array_column($prescriptions, 'reference'), true) || ($resource->medicationReference->reference ?? null) !== $body['medicationReference']['reference']) {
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
    public function findImagingStudy(array $body): array
    {
        $identifier = $body['identifier'][0];
        $response = $this->client->get('ImagingStudy', [
            'identifier' => $identifier['system'] . '|' . $identifier['value'],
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
            if (($resource->resourceType ?? null) !== 'ImagingStudy' || ! is_string($resource->id ?? null) || $resource->id === '' || ($resource->basedOn[0]->reference ?? null) !== $body['basedOn'][0]['reference'] || ($resource->subject->reference ?? null) !== $body['subject']['reference']) {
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
