<?php

use App\Libraries\SatusehatClient;
use App\Modules\Mapping\Controllers\Location;
use App\Modules\Mapping\Models\ModelLocation;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\Response;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Test\CIUnitTestCase;

final class LocationRoomControllerTest extends CIUnitTestCase
{
    /** @dataProvider updateRateLimitCases */
    public function testUpdateRateLimitDoesNotWriteLocalData(bool $limitGet): void
    {
        $root = (new Config\Satusehat())->organizationId;
        $row = ['SATUSEHAT_ID' => 'mock-location', 'VALUE' => 'R101', 'NAME' => 'Nama lokal', 'DESCRIPTION' => 'Deskripsi lokal', 'STATUS' => 'active', 'TYPE' => 'ro', 'PARTOF' => null];
        $input = array_merge(App\Modules\Mapping\Libraries\LocationRoomPayload::defaults($root), [
            'id' => 'mock-location', 'version' => hash('sha256', json_encode($row)),
            'code' => 'R101', 'name' => 'Nama lokal', 'description' => 'Deskripsi lokal',
        ]);
        $md = $this->getMockBuilder(ModelLocation::class)->disableOriginalConstructor()
            ->onlyMethods(['getDatalocationdetail', 'getDatalocation', 'updateLocation'])->getMock();
        $md->expects($this->once())->method('getDatalocationdetail')->with('mock-location')->willReturn([$row]);
        $md->method('getDatalocation')->willReturn([$row]);
        $md->expects($this->never())->method('updateLocation');
        $limited = $this->jsonResponse(429, ['resourceType' => 'OperationOutcome'])->setHeader('Retry-After', '120');
        $original = $this->jsonResponse(200, [
            'resourceType' => 'Location', 'id' => 'mock-location', 'name' => 'Nama lokal',
            'managingOrganization' => ['reference' => 'Organization/' . $root],
        ]);
        $client = $this->getMockBuilder(SatusehatClient::class)->disableOriginalConstructor()->onlyMethods(['get', 'put'])->getMock();
        $client->expects($this->once())->method('get')->with('Location/mock-location')->willReturn($limitGet ? $limited : $original);
        $client->expects($limitGet ? $this->never() : $this->once())->method('put')->willReturn($limited);
        $request = $this->getMockBuilder(IncomingRequest::class)->disableOriginalConstructor()->onlyMethods(['getPost'])->getMock();
        $request->method('getPost')->willReturn($input);
        $controller = new class($md, $client) extends Location {
            public function bindHttp(IncomingRequest $request, ResponseInterface $response): void
            {
                $this->request = $request;
                $this->response = $response;
            }
        };
        $controller->bindHttp($request, new Response(new Config\App()));
        $response = $controller->updateLocation();
        $this->assertSame(429, $response->getStatusCode());
        $this->assertSame('120', $response->getHeaderLine('Retry-After'));
        $this->assertStringContainsString('120 detik', json_decode($response->getBody(), true)['responDesc']);
    }

    public static function updateRateLimitCases(): array
    {
        return ['GET limited' => [true], 'PUT limited' => [false]];
    }

    /** @dataProvider localLocationCases */
    public function testUpdateModalReadsLocalTable(array $rows, int $expectedStatus): void
    {
        $md = $this->getMockBuilder(ModelLocation::class)->disableOriginalConstructor()
            ->onlyMethods(['getDatalocationdetail'])->getMock();
        $md->expects($this->once())->method('getDatalocationdetail')->with('mock-location')->willReturn($rows);
        $client = $this->getMockBuilder(SatusehatClient::class)->disableOriginalConstructor()
            ->onlyMethods(['get', 'post', 'put'])->getMock();
        $client->expects($this->never())->method('get');
        $client->expects($this->never())->method('post');
        $client->expects($this->never())->method('put');
        $request = $this->getMockBuilder(IncomingRequest::class)->disableOriginalConstructor()->onlyMethods(['getGet'])->getMock();
        $request->method('getGet')->with('id')->willReturn('mock-location');
        $controller = new class($md, $client) extends Location {
            public function bindHttp(IncomingRequest $request, ResponseInterface $response): void
            {
                $this->request = $request;
                $this->response = $response;
            }
        };
        $controller->bindHttp($request, new Response(new Config\App()));
        $response = $controller->getDatalocationdetail();
        $this->assertSame($expectedStatus, $response->getStatusCode());
        if ($expectedStatus === 200) {
            $json = json_decode($response->getBody(), true);
            $this->assertSame($rows, $json['responResult']);
            $this->assertSame(hash('sha256', json_encode($rows[0])), $json['version']);
            $this->assertArrayNotHasKey('resource', $json);
        }
    }

    public static function localLocationCases(): array
    {
        $row = ['SATUSEHAT_ID' => 'mock-location', 'VALUE' => 'R101', 'NAME' => 'Nama lokal', 'DESCRIPTION' => 'Deskripsi lokal', 'STATUS' => 'active', 'TYPE' => 'ro', 'PARTOF' => null];
        return [
            'local row' => [[$row], 200],
            'missing row' => [[], 404],
            'ambiguous rows' => [[$row, $row], 404],
        ];
    }

    /** @dataProvider createCases */
    public function testCreateWithoutDatabaseOrNetwork(bool $eligible, bool $existing, bool $saved, int $postStatus, int $expectedStatus): void
    {
        $roomId = 'R101';
        $root = (new Config\Satusehat())->organizationId;
        $resource = [
            'resourceType' => 'Location',
            'id' => 'mock-location',
            'name' => 'KAMAR RAWAT INAP R101',
            'description' => 'KAMAR RAWAT INAP R101',
            'status' => 'active',
            'physicalType' => ['coding' => [['code' => 'ro']]],
            'managingOrganization' => ['reference' => 'Organization/' . $root],
            'identifier' => [['system' => 'http://sys-ids.kemkes.go.id/location/' . $root, 'value' => $roomId]],
        ];
        $md = $this->getMockBuilder(ModelLocation::class)->disableOriginalConstructor()
            ->onlyMethods(['getDataroom', 'getDatalocation', 'createRoomLocation'])->getMock();
        $md->expects($this->once())->method('getDataroom')->with($roomId)->willReturn($eligible ? [['RUANGRWT_ID' => $roomId]] : []);
        $md->method('getDatalocation')->willReturn([]);
        $shouldSave = $eligible && ($existing || $postStatus === 201);
        $md->expects($shouldSave ? $this->once() : $this->never())->method('createRoomLocation')
            ->with($this->callback(static function (array $data): bool {
                return $data['LOKASI_ID'] === '001' && $data['VALUE'] === 'R101'
                    && $data['NAME'] === 'KAMAR RAWAT INAP R101' && $data['DESCRIPTION'] === $data['NAME']
                    && $data['TYPE'] === 'ro' && $data['AKTIF'] === '1' && $data['SATUSEHAT_ID'] === 'mock-location';
            }))->willReturn($saved);
        $client = $this->getMockBuilder(SatusehatClient::class)->disableOriginalConstructor()->onlyMethods(['get', 'post'])->getMock();
        $search = $this->jsonResponse(200, [
            'resourceType' => 'Bundle', 'type' => 'searchset', 'total' => $existing ? 1 : 0,
            'entry' => $existing ? [['resource' => $resource]] : [],
        ]);
        $client->expects($eligible ? $this->once() : $this->never())->method('get')->willReturn($search);
        $client->expects($eligible && !$existing ? $this->once() : $this->never())->method('post')
            ->with('Location', $this->callback(static function (array $body): bool {
                return $body['name'] === 'KAMAR RAWAT INAP R101' && $body['description'] === $body['name'];
            }))->willReturn($this->jsonResponse($postStatus, $postStatus === 201 ? $resource : ['resourceType' => 'OperationOutcome']));

        $request = $this->getMockBuilder(IncomingRequest::class)->disableOriginalConstructor()->onlyMethods(['getPost'])->getMock();
        $request->method('getPost')->willReturn(['room_id' => $roomId]);
        $controller = new class($md, $client) extends Location {
            public function bindHttp(IncomingRequest $request, ResponseInterface $response): void
            {
                $this->request = $request;
                $this->response = $response;
            }
        };
        $controller->bindHttp($request, new Response(new Config\App()));
        $response = $controller->createRoom();
        $this->assertSame($expectedStatus, $response->getStatusCode());
        $json = json_decode($response->getBody(), true);
        $this->assertSame($expectedStatus === 200 ? '00' : '02', $json['responCode']);
        if ($shouldSave) {
            $this->assertSame('mock-location', $json['responResult']['satusehat_id']);
        }
    }

    public static function createCases(): array
    {
        return [
            'create success' => [true, false, true, 201, 200],
            'local save fails' => [true, false, false, 201, 503],
            'recover existing without post' => [true, true, true, 201, 200],
            'room already mapped' => [false, false, true, 201, 409],
            'upstream failure never saves' => [true, false, true, 400, 502],
            'rate limited never saves' => [true, false, true, 429, 429],
        ];
    }

    private function jsonResponse(int $status, array $body): ResponseInterface
    {
        return (new Response(new Config\App()))->setStatusCode($status)->setJSON($body);
    }
}
