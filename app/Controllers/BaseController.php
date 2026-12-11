<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Libraries\Routingsystem;
use App\Models\Modelrouting;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use RuntimeException;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        if ($request instanceof IncomingRequest && $request->getUri()->getSegment(1) !== 'restapi') {
            $this->prepareNavigation();
        }
    }

    protected function prepareNavigation(): void
    {
        $data = ['menu' => '', 'menunavbar' => '', 'accountName' => '', 'menuItems' => []];
        $session = session();
        $userid = $session->get('user_id');
        if (is_string($userid) && $userid !== '') {
            $name = $session->get('nama');
            $data['accountName'] = is_string($name) && $name !== '' ? $name : $userid;
            try {
                $navigation = (new Routingsystem())->navigation((new Modelrouting())->catalog($userid));
                $data['menu'] = $navigation['menu'];
                $data['menunavbar'] = $navigation['menunavbar'];
            } catch (DatabaseException | RuntimeException $exception) {
                log_message('warning', 'Katalog menu halaman tidak dapat dimuat.');
            }
        } else {
            $data['menuItems']['auth/login'] = 'Masuk';
        }

        service('renderer')->setData($data);
    }

    protected function setRateLimitResult(ResponseInterface $response, array &$result): void
    {
        $retryAfter = $response->getHeaderLine('Retry-After');
        $waitSeconds = ctype_digit($retryAfter)
            ? (int) $retryAfter
            : (strtotime($retryAfter) ?: time()) - time();
        $waitSeconds = max(60, $waitSeconds);
        $this->response->setHeader('Retry-After', (string) $waitSeconds);
        $result['status'] = 'Rate Limited';
        $result['message'] = 'Batas request tercapai. Batch dihentikan, tunggu ' . $waitSeconds . ' detik.';
        $result['upstream_status'] = 429;
    }

    protected function upstreamError(string $message, ?int $upstreamStatus = null): ResponseInterface
    {
        $status = 502;
        $body = ['message' => $message];

        if ($upstreamStatus !== null) {
            $body['upstream_status'] = $upstreamStatus;

            if ($upstreamStatus >= 400 && $upstreamStatus <= 599) {
                $status = $upstreamStatus;
            }
        }

        return $this->response->setStatusCode($status, 'Upstream Error')->setJSON($body);
    }
}
