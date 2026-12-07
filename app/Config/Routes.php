<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('restapi/satusehat', ['filter' => 'satusehatToken'], static function ($routes) {
    $routes->post('eoc', 'Restapi\Satusehat\Eoc\GetEoc::EocANC');
    $routes->post('procedurerad', 'Restapi\Satusehat\Procedure\PostProcedure::ProcedureRAD');
    $routes->post('diagnosticreportrad', 'Restapi\Satusehat\DiagnosticReport\PostDiagnosticReport::DiagnosticReportRAD');
    $routes->post('observationrad', 'Restapi\Satusehat\Observation\PostObservation::ObservationRAD');
    $routes->post('compositionresumerj', 'Restapi\Satusehat\Composition\PostComposition::CompositionResumeRJ');

    $routes->post('practitioner', 'Restapi\Satusehat\Practitioner\GetPractitioner::PractitionerByNIK');
    $routes->post('patient', 'Restapi\Satusehat\Patient\GetPatient::PatientByNIK');
    $routes->post('encounterrj', 'Restapi\Satusehat\Encounter\PostEncounter::EncounterRJ');
    $routes->post('careplanrj', 'Restapi\Satusehat\CarePlan\PostCarePlan::CarePlanRJ');
    $routes->post('clinicalimpressionrj', 'Restapi\Satusehat\ClinicalImpression\PostClinicalImpression::ClinicalImpressionRJ');
    $routes->post('encounterigd', 'Restapi\Satusehat\Encounter\PostEncounter::EncounterIGD');
    $routes->post('eocanc', 'Restapi\Satusehat\Eoc\GetEoc::EocANC');
    $routes->post('servicerequestrad', 'Restapi\Satusehat\ServiceRequest\PostServiceRequest::ServiceRequestRAD');

});
