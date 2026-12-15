<?php

use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Modules\Mapping\Libraries\LocationRoomPayload;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Test\CIUnitTestCase;

final class LocationRoomTest extends CIUnitTestCase
{
    public function testRoomNameAndCoordinatesCannotBeOverridden(): void
    {
        $body = LocationRoomPayload::build('R101', [
            'name' => 'Nama lain',
            'description' => 'Deskripsi lain',
            'code' => 'OTHER',
            'type' => 'bd',
            'latitude' => '0',
            'longitude' => '0',
        ], 'test-org', []);

        $this->assertSame('KAMAR RAWAT INAP R101', $body['name']);
        $this->assertSame($body['name'], $body['description']);
        $this->assertSame('R101', $body['identifier'][0]['value']);
        $this->assertSame('bd', $body['physicalType']['coding'][0]['code']);
        $this->assertSame(-6.23115426275766, $body['position']['latitude']);
        $this->assertSame(106.83239885393944, $body['position']['longitude']);
        $this->assertSame('Organization/test-org', $body['managingOrganization']['reference']);
    }

    public function testUnknownParentIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        LocationRoomPayload::build('R101', ['parent_location' => 'unknown'], 'test-org', []);
    }

    public function testForeignManagingOrganizationIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        LocationRoomPayload::build('R101', ['part_of' => 'foreign-org'], 'test-org', []);
    }

    public function testDuplicateIdentifierIsRejected(): void
    {
        $this->expectException(DomainException::class);
        LocationRoomPayload::build('R101', [], 'test-org', [[
            'id' => 'existing',
            'identifier' => [['system' => 'http://sys-ids.kemkes.go.id/location/test-org', 'value' => 'R101']],
        ]]);
    }

    /** @dataProvider locationSearchCases */
    public function testRecoveryChecksCompleteAndMatchingResults(array $bundle, ?string $expectedId): void
    {
        $body = LocationRoomPayload::build('R101', [], 'test-org', []);
        $response = $this->createMock(ResponseInterface::class);
        $response->method('getStatusCode')->willReturn(200);
        $response->method('getBody')->willReturn(json_encode($bundle));
        $client = $this->getMockBuilder(SatusehatClient::class)->disableOriginalConstructor()->onlyMethods(['get'])->getMock();
        $client->expects($this->once())->method('get')->with('Location', [
            'identifier' => 'http://sys-ids.kemkes.go.id/location/test-org|R101',
        ])->willReturn($response);
        [, $found] = (new SatusehatResourceRecovery($client))->findLocation($body);
        if ($expectedId === 'empty') {
            $this->assertSame([], $found);
        } elseif ($expectedId === null) {
            $this->assertNull($found);
        } else {
            $this->assertSame($expectedId, $found['id']);
        }
    }

    public static function locationSearchCases(): array
    {
        $resource = [
            'resourceType' => 'Location',
            'id' => 'location-test',
            'name' => 'KAMAR RAWAT INAP R101',
            'managingOrganization' => ['reference' => 'Organization/test-org'],
            'physicalType' => ['coding' => [['code' => 'ro']]],
            'identifier' => [['system' => 'http://sys-ids.kemkes.go.id/location/test-org', 'value' => 'R101']],
        ];
        $bundle = ['resourceType' => 'Bundle', 'type' => 'searchset', 'total' => 1, 'entry' => [['resource' => $resource]]];
        $foreign = $resource;
        $foreign['managingOrganization']['reference'] = 'Organization/foreign';
        return [
            'matching' => [$bundle, 'location-test'],
            'empty' => [['resourceType' => 'Bundle', 'type' => 'searchset', 'total' => 0], 'empty'],
            'paginated' => [array_merge($bundle, ['link' => [['relation' => 'next']]]), null],
            'incomplete' => [array_merge($bundle, ['total' => 2]), null],
            'ambiguous' => [array_merge($bundle, ['total' => 2, 'entry' => [['resource' => $resource], ['resource' => $resource]]]), null],
            'foreign' => [array_merge($bundle, ['entry' => [['resource' => $foreign]]]), null],
            'outcome error' => [array_merge($bundle, ['entry' => [['resource' => ['resourceType' => 'OperationOutcome', 'issue' => [['severity' => 'error']]]]]]), null],
        ];
    }
}
