<?php

namespace App\Libraries;

use CodeIgniter\HTTP\CURLRequest;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;
use Config\Services;
use InvalidArgumentException;
use RuntimeException;

class SatusehatClient
{
    private Satusehat $config;
    private CURLRequest $http;
    private string $environment;
    private ?string $accessToken = null;
    private int $tokenExpiresAt = 0;
    private ?ResponseInterface $lastGetResponse = null;
    private ?string $lastGetUrl = null;

    public function __construct(?Satusehat $config = null, ?CURLRequest $http = null)
    {
        $this->config = $config ?? new Satusehat();
        $this->http = $http ?? Services::curlrequest([], null, null, false);
        $this->environment = (string) env('CI_ENVIRONMENT', 'production');
        SatusehatRequestMetrics::initialize($this->environment);
    }

    /** @return string|ResponseInterface */
    private function getAccessToken()
    {
        $requestedAt = time();
        if ($this->accessToken !== null && $requestedAt < $this->tokenExpiresAt) {
            return $this->accessToken;
        }

        $url = rtrim($this->config->oauthBaseUrl, '/') . '/accesstoken';
        $response = $this->request('POST', $url, [
            'query' => ['grant_type' => 'client_credentials'],
            'form_params' => [
                'client_id'     => $this->config->clientId,
                'client_secret' => $this->config->clientSecret,
            ],
        ], true);

        $status = $response->getStatusCode();
        if ($status === 429) {
            return $response;
        }
        if ($status < 200 || $status >= 300) {
            throw new RuntimeException('SATUSEHAT token request failed with HTTP ' . $status . '.', $status);
        }

        $body      = json_decode($response->getBody(), true);
        $token     = $body['access_token'] ?? null;
        $expiresIn = filter_var($body['expires_in'] ?? null, FILTER_VALIDATE_INT);
        
        if (! is_string($token) || $token === '' || $expiresIn === false || $expiresIn <= 0) {
            throw new RuntimeException('SATUSEHAT returned an invalid token response.');
        }

        $this->accessToken = $token;
        $this->tokenExpiresAt = $requestedAt + max(0, $expiresIn - 30);

        return $token;
    }

    public function get(string $path, array $query = []): ResponseInterface
    {
        return $this->requestFhir('GET', $path, ['query' => $query]);
    }

    public function getLastGetUrl(ResponseInterface $response): ?string
    {
        return $response === $this->lastGetResponse ? $this->lastGetUrl : null;
    }

    public function post(string $resource, array $payload): ResponseInterface
    {
        if (($payload['resourceType'] ?? null) !== $resource) {
            throw new InvalidArgumentException('FHIR resourceType must match the POST resource.');
        }

        return $this->requestFhir('POST', $resource, [
            'headers' => ['Content-Type' => 'application/json'],
            'body' => json_encode($payload, JSON_THROW_ON_ERROR),
        ]);
    }

    public function patch(string $path, array $payload): ResponseInterface
    {
        return $this->requestFhir('PATCH', $path, [
            'headers' => ['Content-Type' => 'application/json-patch+json'],
            'body' => json_encode($payload, JSON_THROW_ON_ERROR),
        ]);
    }

    public function put(string $path, array $payload): ResponseInterface
    {
        if ($path !== ($payload['resourceType'] ?? '') . '/' . ($payload['id'] ?? '')) {
            throw new InvalidArgumentException('FHIR resourceType and id must match the PUT path.');
        }

        return $this->requestFhir('PUT', $path, [
            'headers' => ['Content-Type' => 'application/json'],
            'body' => json_encode($payload, JSON_THROW_ON_ERROR),
        ]);
    }

    public function postBundle(array $body): ResponseInterface
    {
        if (($body['resourceType'] ?? null) !== 'Bundle') {
            throw new InvalidArgumentException('Payload harus memiliki resourceType Bundle.');
        }

        $token = $this->getAccessToken();
        if ($token instanceof ResponseInterface) {
            return $token;
        }

        return $this->request('POST', $this->config->bundleUrl, [
            'headers' => [
                'Accept'        => 'application/json',
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . $token,
            ],
            'body' => json_encode($body, JSON_THROW_ON_ERROR),
        ]);
    }

    public function getPatientId(string $nik): ResponseInterface
    {
        if (! preg_match('/\A[0-9]{16}\z/', $nik)) {
            throw new InvalidArgumentException('NIK pasien harus berisi 16 digit.');
        }

        return $this->get('Patient', [
            'identifier' => 'https://fhir.kemkes.go.id/id/nik|' . $nik,
        ]);
    }
    
    public function getPractitionerId(string $nik): ResponseInterface
    {
        if (! preg_match('/\A[0-9]{16}\z/', $nik)) {
            throw new InvalidArgumentException('NIK pasien harus berisi 16 digit.');
        }

        return $this->get('Practitioner', [
            'identifier' => 'https://fhir.kemkes.go.id/id/nik|' . $nik,
        ]);
    }

    private function requestFhir(string $method, string $path, array $options): ResponseInterface
    {
        if (! preg_match('/\A[A-Z][A-Za-z0-9]*(?:\/[A-Za-z0-9][A-Za-z0-9.-]{0,63})?\z/', $path)) {
            throw new InvalidArgumentException('Use a FHIR resource name or a resource name followed by its ID.');
        }

        $token = $this->getAccessToken();
        if ($token instanceof ResponseInterface) {
            return $token;
        }

        $options['headers']['Accept']        = 'application/json';
        $options['headers']['Authorization'] = 'Bearer ' . $token;
        
        $url = rtrim($this->config->fhirBaseUrl, '/') . '/' . $path;
        $response = $this->request($method, $url, $options);
        if ($method === 'GET') {
            $this->lastGetResponse = $response;
            $this->lastGetUrl = $url . ($options['query'] === [] ? '' : '?' . http_build_query($options['query']));
        }
        if ($response->getStatusCode() === 401) {
            $this->accessToken = null;
        }

        return $response;
    }

    private function request(string $method, string $url, array $options, bool $oauth = false): ResponseInterface
    {
        $startedAt = time();
        $status = 0;
        try {
            $response = $this->http->request($method, $url, $options + [
                'connect_timeout' => 5,
                'timeout'         => 30,
                'http_errors'     => false,
                'allow_redirects' => false,
                'verify'          => true,
            ]);
            $status = $response->getStatusCode();

            return $response;
        } finally {
            $relative = substr($url, strlen(rtrim($this->config->fhirBaseUrl, '/')));
            $resource = explode('/', trim($relative, '/'))[0];
            $source = $oauth ? 'OAuth' : ($url === $this->config->bundleUrl ? 'Bundle' : $resource);
            if ($source === 'Bundle' && isset($options['body'])) {
                $payload = json_decode($options['body'], true);
                $types = [];
                foreach ($payload['entry'] ?? [] as $entry) {
                    $type = $entry['resource']['resourceType'] ?? '';
                    if (is_string($type) && preg_match('/\A[A-Za-z]+\z/', $type)) {
                        $types[$type] = true;
                    }
                }
                if ($types !== []) {
                    $source .= ':' . implode('+', array_keys($types));
                }
            }
            SatusehatRequestMetrics::record($this->environment, $startedAt, $oauth, $status, $method . ':' . $source);
        }
    }
}
