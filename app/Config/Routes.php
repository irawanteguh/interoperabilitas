<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->post('restapi/satusehat/practitioner', 'Restapi\Satusehat\Practitioner\GetPractitioner::PractitionerByNIK', ['filter' => 'satusehatToken',]);
$routes->post('restapi/satusehat/patient', 'Restapi\Satusehat\Patient\GetPatient::PatientByNIK', ['filter' => 'satusehatToken',]);
