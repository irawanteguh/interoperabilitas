<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('restapi/satusehat', ['filter' => 'satusehatToken'], static function ($routes) {

    $routes->post('practitioner', 'Restapi\Satusehat\Practitioner\GetPractitioner::PractitionerByNIK');
    $routes->post('patient', 'Restapi\Satusehat\Patient\GetPatient::PatientByNIK');
    $routes->post('encounterrj', 'Restapi\Satusehat\Encounter\PostEncounter::EncounterRJ');

});
