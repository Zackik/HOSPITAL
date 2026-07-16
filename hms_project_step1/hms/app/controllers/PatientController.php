<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Csrf;
use App\Models\Patient;

class PatientController extends Controller
{
    private Patient $patients;

    public function __construct()
    {
        $this->patients = new Patient();
    }

    /** GET /patients */
    public function index(): void
    {
        Auth::requireRole(['admin', 'receptionist', 'doctor', 'nurse']);

        $term = $this->input('q', '');
        $list = $term !== '' ? $this->patients->search((string) $term) : $this->patients->all();

        $this->view('patients/index', [
            'patients' => $list,
            'term'     => $term,
            'success'  => $this->flash('success'),
        ]);
    }

    /** GET /patients/create */
    public function create(): void
    {
        Auth::requireRole(['admin', 'receptionist']);
        $this->view('patients/create', ['errors' => $this->flash('errors') ?? []]);
    }

    /** POST /patients/store */
    public function store(): void
    {
        Auth::requireRole(['admin', 'receptionist']);
        Csrf::verifyOrFail();

        $data = $this->only(['full_name', 'dob', 'gender', 'phone', 'email', 'address', 'blood_group']);
        $errors = $this->validate($data);

        if (!empty($errors)) {
            $_SESSION['old_input'] = $data;
            $this->flash('errors', implode(' ', $errors));
            $this->redirect('/patients/create');
            return;
        }

        $this->patients->create($data);
        $this->flash('success', 'Patient registered successfully.');
        $this->redirect('/patients');
    }

    /** GET /patients/{id} */
    public function show(string $id): void
    {
        Auth::requireRole(['admin', 'receptionist', 'doctor', 'nurse']);
        $patient = $this->patients->find((int) $id);
        if (!$patient) {
            http_response_code(404);
            die('Patient not found.');
        }
        $this->view('patients/show', ['patient' => $patient]);
    }

    /** GET /patients/{id}/edit */
    public function edit(string $id): void
    {
        Auth::requireRole(['admin', 'receptionist']);
        $patient = $this->patients->find((int) $id);
        if (!$patient) {
            http_response_code(404);
            die('Patient not found.');
        }
        $this->view('patients/edit', ['patient' => $patient, 'errors' => $this->flash('errors') ?? []]);
    }

    /** POST /patients/{id}/update */
    public function update(string $id): void
    {
        Auth::requireRole(['admin', 'receptionist']);
        Csrf::verifyOrFail();

        $data = $this->only(['full_name', 'dob', 'gender', 'phone', 'email', 'address', 'blood_group']);
        $errors = $this->validate($data);

        if (!empty($errors)) {
            $this->flash('errors', implode(' ', $errors));
            $this->redirect("/patients/{$id}/edit");
            return;
        }

        $this->patients->update((int) $id, $data);
        $this->flash('success', 'Patient updated successfully.');
        $this->redirect('/patients');
    }

    /** POST /patients/{id}/delete */
    public function destroy(string $id): void
    {
        // Only Admin may hard-delete master/clinical data (BR-07).
        Auth::requireRole(['admin']);
        Csrf::verifyOrFail();

        $this->patients->delete((int) $id);
        $this->flash('success', 'Patient record deleted.');
        $this->redirect('/patients');
    }

    /** @return string[] list of human-readable validation errors */
    private function validate(array $data): array
    {
        $errors = [];

        if (empty($data['full_name']) || mb_strlen($data['full_name']) < 2) {
            $errors[] = 'Full name is required (min 2 characters).';
        }
        if (empty($data['gender']) || !in_array($data['gender'], ['Male', 'Female', 'Other'], true)) {
            $errors[] = 'Gender is required.';
        }
        if (empty($data['phone']) || !preg_match('/^[0-9+\-\s]{7,20}$/', $data['phone'])) {
            $errors[] = 'A valid phone number is required.';
        }
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email format is invalid.';
        }
        if (!empty($data['dob'])) {
            $d = \DateTime::createFromFormat('Y-m-d', $data['dob']);
            if (!$d || $d > new \DateTime()) {
                $errors[] = 'Date of birth is invalid.';
            }
        }

        return $errors;
    }
}
