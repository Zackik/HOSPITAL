<?php
declare(strict_types=1);

/** @var \App\Core\Router $router */

// ---- Auth ----
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');

// ---- Dashboard ----
$router->get('/dashboard', 'DashboardController@index');
$router->get('/', 'DashboardController@index');

// ---- Patients (full CRUD) ----
$router->get('/patients', 'PatientController@index');
$router->get('/patients/create', 'PatientController@create');
$router->post('/patients/store', 'PatientController@store');
$router->get('/patients/{id}', 'PatientController@show');
$router->get('/patients/{id}/edit', 'PatientController@edit');
$router->post('/patients/{id}/update', 'PatientController@update');
$router->post('/patients/{id}/delete', 'PatientController@destroy');

// Additional modules (Doctors, Appointments, Medical Records, Lab, Pharmacy,
// Billing, Reports, Users) follow the exact same route pattern and will be
// added in the next implementation step.
