<?php

namespace App\Modules\Mapping\Libraries;

class LocationRoomPayload
{
    public static function defaults(string $organizationId): array
    {
        return [
            'part_of' => $organizationId,
            'type' => 'ro',
            'mode' => 'instance',
            'status' => 'active',
            'longitude' => '106.83239885393944',
            'latitude' => '-6.23115426275766',
            'altitude' => '0',
            'phone' => '021-29059999',
            'email' => 'info.rsudpasarminggu@jakarta.go.id',
            'url' => 'https://rsudpasarminggu.jakarta.go.id',
            'address' => 'Jl. TB Simatupang No.1, Pasar Minggu, Ragunan, Jakarta Selatan',
            'city' => 'Jakarta',
            'postal_code' => '12550',
            'province' => '31',
            'city_code' => '3174',
            'district' => '317404',
            'village' => '3174041004',
        ];
    }

    public static function build(string $roomId, array $input, string $organizationId, array $records): array
    {
        $input = array_merge(self::defaults($organizationId), $input);
        $input['code'] = $roomId;
        $input['name'] = 'KAMAR RAWAT INAP ' . $roomId;
        $input['description'] = $input['name'];
        $input['longitude'] = '106.83239885393944';
        $input['latitude'] = '-6.23115426275766';
        $input['altitude'] = '0';

        return LocationPayload::build($input, ['org_ihs' => $organizationId], $records, []);
    }
}
