<?php
namespace App\Modules\Mapping\Libraries;

class LocationPayload
{
    public static function build(array $input, array $env, array $records, array $organizations, array $original = []): array
    {
        $get = static function ($key, $max = 200) use ($input) {
            $value = $input[$key] ?? '';
            if (!is_string($value) || strlen(trim($value)) > $max) throw new \InvalidArgumentException('Isian ' . $key . ' tidak valid.');
            return trim($value);
        };
        $id = $original['id'] ?? '';
        $name = $get('name'); $code = $get('code', 15); $type = $get('type', 64);
        if ($name === '' || $code === '') throw new \InvalidArgumentException('Isi kode dan nama Location.');
        $types = ['si'=>'Site','bu'=>'Building','lvl'=>'Level','ro'=>'Room','bd'=>'Bed','wa'=>'Ward','wi'=>'Wing','co'=>'Corridor','ve'=>'Vehicle','ho'=>'House','ca'=>'Cabinet','rd'=>'Road','area'=>'Area','jdn'=>'Jurisdiction'];
        if (!isset($types[$type])) throw new \InvalidArgumentException('Pilih tipe fisik lokasi.');
        $status = $get('status', 20);
        if (!in_array($status, ['active', 'inactive', 'suspended'], true)) throw new \InvalidArgumentException('Status lokasi tidak valid.');
        $organization = $get('part_of', 64);
        if (!in_array($organization, array_merge([$env['org_ihs']], array_column($organizations, 'id')), true)) throw new \InvalidArgumentException('Pilih organisasi pengelola dari master environment aktif.');
        $parent = $get('parent_location', 64); $map = array_column($records, null, 'id');
        if ($parent !== '' && !isset($map[$parent])) throw new \InvalidArgumentException('Induk lokasi tidak tersedia pada master environment aktif.');
        $cursor = $parent; $seen = [];
        while ($cursor !== '') {
            if ($cursor === $id || isset($seen[$cursor])) throw new \InvalidArgumentException('Induk lokasi menyebabkan hierarki melingkar.');
            $seen[$cursor] = true; $cursor = basename($map[$cursor]['partOf']['reference'] ?? '');
        }
        $system = 'http://sys-ids.kemkes.go.id/location/' . $env['org_ihs'];
        foreach ($records as $record) {
            if (($record['id'] ?? '') === $id) continue;
            foreach ($record['identifier'] ?? [] as $identifier) if (($identifier['system'] ?? '') === $system && ($identifier['value'] ?? '') === $code) throw new \DomainException('Kode Location sudah digunakan.');
        }
        $body = $original ?: ['resourceType' => 'Location']; unset($body['meta']);
        $body['status'] = $status; $body['mode'] = $get('mode', 20) ?: 'instance';
        if (!in_array($body['mode'], ['instance', 'kind'], true)) throw new \InvalidArgumentException('Mode lokasi tidak valid.');
        $body['name'] = $name; $body['description'] = $get('description', 500);
        $body['identifier'] = array_values(array_filter($body['identifier'] ?? [], static fn($item) => ($item['system'] ?? '') !== $system));
        $body['identifier'][] = ['system' => $system, 'value' => $code];
        $body['physicalType'] = ['coding' => [['system' => 'http://terminology.hl7.org/CodeSystem/location-physical-type', 'code' => $type, 'display' => $types[$type]]]];
        $body['managingOrganization'] = ['reference' => 'Organization/' . $organization];
        if ($parent !== '') $body['partOf'] = ['reference' => 'Location/' . $parent]; else unset($body['partOf']);
        $longitude = $get('longitude', 50); $latitude = $get('latitude', 50); $altitude = $get('altitude', 50);
        if ($longitude !== '' || $latitude !== '' || $altitude !== '') {
            if (!is_numeric($longitude) || !is_numeric($latitude) || abs((float)$longitude) > 180 || abs((float)$latitude) > 90 || ($altitude !== '' && !is_numeric($altitude))) throw new \InvalidArgumentException('Isi longitude -180 sampai 180 dan latitude -90 sampai 90; altitude harus numerik.');
            $body['position'] = ['longitude' => (float)$longitude, 'latitude' => (float)$latitude];
            if ($altitude !== '') $body['position']['altitude'] = (float)$altitude;
        } else unset($body['position']);
        $telecom = array_values(array_filter($body['telecom'] ?? [], static fn($item) => !in_array($item['system'] ?? '', ['phone', 'fax', 'email', 'url'], true) || !in_array($item['use'] ?? '', ['', 'work'], true)));
        foreach (['phone', 'fax', 'email', 'url'] as $key) {
            $value = $get($key);
            if ($key === 'email' && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) throw new \InvalidArgumentException('Email tidak valid.');
            if ($value !== '') $telecom[] = ['system' => $key, 'value' => $value, 'use' => 'work'];
        }
        if ($telecom) $body['telecom'] = $telecom; else unset($body['telecom']);
        $address = $body['address'] ?? [];
        $line = $get('address', 500); $city = $get('city'); $postal = $get('postal_code', 10);
        $admin = [];
        foreach (['province' => 2, 'city_code' => 4, 'district' => 6, 'village' => null] as $key => $length) {
            $value = $get($key, 10);
            if ($value !== '') {
                if (!preg_match($length ? '/^[0-9]{' . $length . '}$/D' : '/^[0-9]{8,10}$/D', $value)) throw new \InvalidArgumentException('Kode wilayah ' . $key . ' tidak valid.');
                $admin[] = ['url' => $key === 'city_code' ? 'city' : $key, 'valueCode' => $value];
            }
        }
        foreach (['rt', 'rw'] as $key) {
            $value = $get($key, 3);
            if ($value !== '') {
                if (!preg_match('/^[0-9]{1,3}$/D', $value)) throw new \InvalidArgumentException('Isian ' . $key . ' tidak valid.');
                $admin[] = ['url' => $key, 'valueCode' => $value];
            }
        }
        if ($line !== '' || $city !== '' || $postal !== '' || $admin || $address) {
            $address = array_merge($address, ['use' => 'work', 'type' => 'both', 'line' => $line === '' ? [] : [$line], 'city' => $city, 'postalCode' => $postal, 'country' => 'ID']);
            $extensions = array_values(array_filter($address['extension'] ?? [], static fn($item) => ($item['url'] ?? '') !== 'https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode'));
            if ($admin) $extensions[] = ['url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode', 'extension' => $admin];
            if ($extensions) $address['extension'] = $extensions; else unset($address['extension']);
            $body['address'] = $address;
        }
        return $body;
    }
}
