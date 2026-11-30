<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->post('restapi/satusehat/patient/get-patient/patient-by-nik', 'Restapi\Satusehat\Patient\GetPatient::PatientByNIK', [
    'filter' => 'patientSyncToken',
]);
