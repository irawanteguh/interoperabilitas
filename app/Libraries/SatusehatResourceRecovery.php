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

        $bundle   = json_decode($response->getBody());
        $entries  = $bundle->entry ?? [];
        $resource = is_array($entries) ? ($entries[0]->resource ?? null) : null;
        if ($response->getStatusCode() !== 200 || ($bundle->resourceType ?? null) !== 'Bundle' || ($bundle->total ?? null) !== 1 || !is_array($entries) || count($entries) !== 1 || ($resource->resourceType ?? null) !== 'Encounter' || empty($resource->id)) {
            return null;
        }

        return $resource;
    }

    /** @param-out ResponseInterface $response */
    public function findConditions(string $episodeId, ?ResponseInterface &$response = null): ?array
    {
        $response = $this->client->get('Condition', [
            'identifier' => $episodeId,
        ]);

        $bundle  = json_decode($response->getBody());
        $entries = $bundle->entry ?? [];

        if ($response->getStatusCode() !== 200 || ($bundle->resourceType ?? null) !== 'Bundle' || !is_array($entries)) {
            return null;
        }

        // Pemulihan log hanya menerima hasil pencarian lengkap.
        foreach ($bundle->link ?? [] as $link) {
            if (($link->relation ?? null) === 'next') {
                return null;
            }
        }
        if (isset($bundle->total) && $bundle->total !== count($entries)) {
            return null;
        }

        $conditions = [];

        foreach ($entries as $entry) {
            $resource = $entry->resource ?? null;

            if (($resource->resourceType ?? null) === 'OperationOutcome') {
                foreach ($resource->issue ?? [] as $issue) {
                    if (in_array($issue->severity ?? '', ['error', 'fatal'], true)) {
                        return null;
                    }
                }
                continue;
            }

            if (($resource->resourceType ?? null) !== 'Condition' || empty($resource->id)) {
                return null;
            }
            $conditions[] = $resource;
        }

        return $conditions;
    }

    public function findComposition(string $encounterId, array $body): array
    {
        $response = $this->client->get('Composition', [
            'encounter' => $encounterId,
        ]);
        $bundle = json_decode($response->getBody());

        if ($response->getStatusCode() !== 200 || ($bundle->resourceType ?? null) !== 'Bundle' || ($bundle->type ?? null) !== 'searchset') {
            return [$response, null];
        }

        foreach ($bundle->link ?? [] as $link) {
            if (($link->relation ?? null) === 'next') {
                return [$response, null];
            }
        }

        $matches = [];
        foreach ($bundle->entry ?? [] as $entry) {
            $resource = $entry->resource ?? null;
            if (($resource->resourceType ?? null) === 'Composition' && is_string($resource->id ?? null) && $resource->id !== '' && ($resource->encounter->reference ?? null) === $body['encounter']['reference'] && ($resource->subject->reference ?? null) === $body['subject']['reference'] && ($resource->identifier->system ?? null) === $body['identifier']['system'] && ($resource->identifier->value ?? null) === $body['identifier']['value']) {
                $matches[$resource->id] = $resource;
            }
        }

        return [$response, count($matches) === 1 ? reset($matches) : null];
    }
}
