<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', '\App\Modules\Landingpage\Controllers\Landingpage::index');
$routes->get('auth/login', '\App\Modules\Auth\Controllers\Auth::login');
$routes->get('additional/welcomepage', '\App\Modules\Additional\Controllers\Welcomepage::index', ['filter' => 'hmvcSession']);
$routes->get('developer/modules', '\App\Modules\Developer\Controllers\Modules::index', ['filter' => 'hmvcSession']);
$routes->get('developer/modules/get-data', '\App\Modules\Developer\Controllers\Modules::getDatacatalog', ['filter' => 'hmvcSession:json']);
$routes->get('developer/component', '\App\Modules\Developer\Controllers\Component::index', ['filter' => 'hmvcSession']);
$routes->post('auth/login', '\App\Modules\Auth\Controllers\Auth::authenticate', ['filter' => 'csrf']);
$routes->get('monitoring/satusehat', '\App\Modules\Monitoring\Controllers\Satusehat::index');

$routes->group('restapi/satusehat', ['filter' => 'satusehatToken'], static function ($routes) {
    $routes->post('eoc', 'Restapi\Satusehat\Eoc\GetEoc::EocANC');
    $routes->post('eocneonate', 'Restapi\Satusehat\Eoc\PostEoc::EocNeonate');
    $routes->post('procedurerad', 'Restapi\Satusehat\Procedure\PostProcedure::ProcedureRAD');
    $routes->post('imagingstudyrad', 'Restapi\Satusehat\ImagingStudy\PostImagingStudy::ImagingStudyRAD');
    $routes->post('diagnosticreportrad', 'Restapi\Satusehat\DiagnosticReport\PostDiagnosticReport::DiagnosticReportRAD');
    $routes->post('observationrad', 'Restapi\Satusehat\Observation\PostObservation::ObservationRAD');
    $routes->post('observation_recovery', 'Restapi\Satusehat\Recovery\PostObservationRecovery::recover');
    $routes->post('condition_recovery', 'Restapi\Satusehat\Recovery\PostConditionRecovery::recover');
    $routes->post('encounter_recovery', 'Restapi\Satusehat\Recovery\PostEncounterRecovery::recover');
    $routes->post('obaservation_rj_ttv_nadi', 'Restapi\Satusehat\Observation\PostObservation::RJ_TTV_NADI');
    $routes->post('observation_rj_ttv_pernapasan', 'Restapi\Satusehat\Observation\PostObservation::RJ_TTV_PERNAPASAN');
    $routes->post('observation_rj_ttv_sistol', 'Restapi\Satusehat\Observation\PostObservation::RJ_TTV_SISTOL');
    $routes->post('observation_rj_ttv_diastol', 'Restapi\Satusehat\Observation\PostObservation::RJ_TTV_DIASTOL');
    $routes->post('observation_rj_ttv_suhu', 'Restapi\Satusehat\Observation\PostObservation::RJ_TTV_SUHU');
    $routes->post('compositionresumerj', 'Restapi\Satusehat\Composition\PostComposition::CompositionResumeRJ');

    $routes->post('practitioner', 'Restapi\Satusehat\Practitioner\GetPractitioner::PractitionerByNIK');
    $routes->post('patient', 'Restapi\Satusehat\Patient\GetPatient::PatientByNIK');
    $routes->post('patientnewborn', 'Restapi\Satusehat\Patient\PostPatient::PatientNewborn');
    $routes->post('patientnotfound', 'Restapi\Satusehat\Patient\GetPatient::PatientByNIKNotFound');
    $routes->post('patientri', 'Restapi\Satusehat\Patient\GetPatient::PatientByNIKRI');
    $routes->post('encounterrj', 'Restapi\Satusehat\Encounter\PostEncounter::EncounterRJ');
    $routes->post('immunizationrj', 'Restapi\Satusehat\Immunization\PostImmunization::ImmunizationRJ');
    $routes->post('allergyintoleranceudang', 'Restapi\Satusehat\AllergyIntolerance\PostAllergyIntolerance::AllergyIntoleranceUdang');
    $routes->post('medicationordernonracikan', 'Restapi\Satusehat\Medication\PostMedication::OrderNonaRacikan');
    $routes->post('medicationrequestordernonracikan', 'Restapi\Satusehat\MedicationRequest\PostMedicationRequest::OrderNonaRacikan');
    $routes->post('medicationdispenseordernonracikan', 'Restapi\Satusehat\MedicationDispense\PostMedicationDispense::OrderNonaRacikan');
    $routes->post('careplanrj', 'Restapi\Satusehat\CarePlan\PostCarePlan::CarePlanRJ');
    $routes->post('nutritionorderri', 'Restapi\Satusehat\NutritionOrder\PostNutritionOrder::makanpagi_ri');
    $routes->post('nutritionorder_snackpagi_ri', 'Restapi\Satusehat\NutritionOrder\PostNutritionOrder::snackpagi_ri');
    $routes->post('nutritionorder_makansiang_ri', 'Restapi\Satusehat\NutritionOrder\PostNutritionOrder::makansiang_ri');
    $routes->post('nutritionorder_snacksore_ri', 'Restapi\Satusehat\NutritionOrder\PostNutritionOrder::snacksore_ri');
    $routes->post('nutritionorder_makanmalam_ri', 'Restapi\Satusehat\NutritionOrder\PostNutritionOrder::makanmalam_ri');
    $routes->post('nutritionorder_snackmalam_ri', 'Restapi\Satusehat\NutritionOrder\PostNutritionOrder::snackmalam_ri');
    $routes->post('questionnaireResponseMalnutrisiRJ', 'Restapi\Satusehat\QuestionnaireResponse\PostQuestionnaireResponse::QuestionnaireResponseMalnutrisiRJ');
    $routes->post('clinicalimpressionrj', 'Restapi\Satusehat\ClinicalImpression\PostClinicalImpression::ClinicalImpressionRJ');
    $routes->post('encounterigd', 'Restapi\Satusehat\Encounter\PostEncounter::EncounterIGD');
    $routes->post('encounterri', 'Restapi\Satusehat\Encounter\PostEncounter::EncounterRI');
    $routes->post('encounterrianc', 'Restapi\Satusehat\Encounter\PostEncounter::EncounterRIANC');
    $routes->post('encounterinc', 'Restapi\Satusehat\Encounter\PostEncounter::EncounterINC');
    $routes->post('eocanc', 'Restapi\Satusehat\Eoc\GetEoc::EocANC');
    $routes->post('episodeofcareanc', 'Restapi\Satusehat\Eoc\PostEoc::EocANC');
    $routes->post('servicerequestrad', 'Restapi\Satusehat\ServiceRequest\PostServiceRequest::ServiceRequestRAD');
    $routes->post('servicerequestlab', 'Restapi\Satusehat\ServiceRequest\PostServiceRequest::ServiceRequestLAB');
    $routes->post('specimenlab', 'Restapi\Satusehat\Specimen\PostSpecimen::SpecimenLAB');

});

$routes->post('developer/modules/update', '\App\Modules\Developer\Controllers\Modules::updateCatalog', ['filter' => 'hmvcSession:json']);

$routes->get('mapping/location', '\App\Modules\Mapping\Controllers\Location::index', ['filter' => 'hmvcSession']);
$routes->get('mapping/location/get-data', '\App\Modules\Mapping\Controllers\Location::getDatalocation', ['filter' => 'hmvcSession:json']);
$routes->get('mapping/location/rooms', '\App\Modules\Mapping\Controllers\Location::getDataroom', ['filter' => 'hmvcSession:json']);
$routes->post('mapping/location/room/create', '\App\Modules\Mapping\Controllers\Location::createRoom', ['filter' => 'hmvcSession:json']);

$routes->post('mapping/location/update', '\App\Modules\Mapping\Controllers\Location::updateLocation', ['filter' => 'hmvcSession:json']);

$routes->get('mapping/location/resource', '\App\Modules\Mapping\Controllers\Location::getDatalocationdetail', ['filter' => 'hmvcSession:json']);

$routes->get('dashboard/dashboard', '\App\Modules\Dashboard\Controllers\Dashboard::index', ['filter' => 'hmvcSession']);
$routes->get('dashboard/dashboard/get-data', '\App\Modules\Dashboard\Controllers\Dashboard::getDataEncounter', ['filter' => 'hmvcSession:json']);
$routes->get('dashboard/dashboard/patient-mapping', '\App\Modules\Dashboard\Controllers\Dashboard::getDataPatientMapping', ['filter' => 'hmvcSession:json']);

$routes->get('mapping/lab', '\App\Modules\Mapping\Controllers\Lab::index', ['filter' => 'hmvcSession']);
$routes->get('mapping/lab/get-data', '\App\Modules\Mapping\Controllers\Lab::getDatalab', ['filter' => 'hmvcSession:json']);
$routes->post('mapping/lab/save', '\App\Modules\Mapping\Controllers\Lab::save', ['filter' => 'hmvcSession:json']);
$routes->get('mapping/lab/master', '\App\Modules\Mapping\Controllers\Lab::getDatamaster', ['filter' => 'hmvcSession:json']);
$routes->post('mapping/lab/master/snomed/create', '\App\Modules\Mapping\Controllers\Lab::createSnomed', ['filter' => 'hmvcSession:json']);
