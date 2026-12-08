<?php

namespace Config;

use RuntimeException;

class Satusehat
{
    public string $oauthBaseUrl;
    public string $fhirBaseUrl;
    public string $bundleUrl;
    public string $organizationId;
    public string $clientId;
    public string $clientSecret;

    public function __construct(?string $environment = null)
    {
        $environment = $environment ?? env('CI_ENVIRONMENT');
        $profiles = [
            'development' => 'SATUSEHAT_DEV_',
            'production' => 'SATUSEHAT_PROD_',
        ];

        if (! is_string($environment) || ! isset($profiles[$environment])) {
            throw new RuntimeException('Set the SATUSEHAT environment to development or production.');
        }

        $prefix = $profiles[$environment];
        $this->oauthBaseUrl   = self::required($prefix . 'OAUTH_BASE_URL');
        $this->fhirBaseUrl    = self::required($prefix . 'FHIR_BASE_URL');
        $this->bundleUrl      = self::required($prefix . 'BUNDLE_URL');
        $this->organizationId = self::required($prefix . 'ORGANIZATION_ID');
        $this->clientId       = self::required($prefix . 'CLIENT_ID');
        $this->clientSecret   = self::required($prefix . 'CLIENT_SECRET');
    }

    private static function required(string $key): string
    {
        $value = env($key);

        if (! is_string($value) || trim($value) === '') {
            throw new RuntimeException('Missing SATUSEHAT configuration: ' . $key);
        }

        return $value;
    }
}
