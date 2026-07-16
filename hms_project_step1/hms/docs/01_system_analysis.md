# Hospital Management System (HMS) — System Analysis

## A.1 Project Overview
The Hospital Management System is a web-based application (PHP 8 MVC + MySQL + Bootstrap 5)
that digitizes the core clinical and administrative workflows of a mid-size hospital:
patient registration, doctor/appointment scheduling, medical records, laboratory
workflows, pharmacy/inventory, billing, and management reporting. The system replaces
paper-based registers with a role-based, auditable, multi-user platform.

## A.2 Functional Requirements (FR)

| ID | Requirement |
|----|-------------|
| FR-01 | System shall authenticate users via email/username + password (hashed). |
| FR-02 | System shall enforce role-based access control (RBAC) for 8 roles. |
| FR-03 | Admin can create/update/deactivate user accounts and assign roles. |
| FR-04 | Receptionist/Admin can register, search, update, and view patients. |
| FR-05 | Admin can manage doctors, their specializations, and department assignment. |
| FR-06 | Admin can manage departments and rooms (ward/OT/ICU/general), including bed occupancy status. |
| FR-07 | Receptionist/Patient can book, reschedule, or cancel appointments; doctor can view daily schedule. |
| FR-08 | Doctor/Nurse can create and update medical records (diagnosis, notes, vitals) tied to a visit. |
| FR-09 | Doctor can order lab tests; Lab Technician can record results and mark them complete/verified. |
| FR-10 | Doctor can issue prescriptions; Pharmacist can dispense medicine against a prescription. |
| FR-11 | Pharmacist/Admin can manage medicine inventory (stock in/out, reorder level alerts, expiry tracking). |
| FR-12 | Cashier can generate invoices (consultation, lab, pharmacy, room charges) and record payments. |
| FR-13 | System shall generate reports: daily patients, monthly revenue, doctor schedule, medicine stock, appointment statistics. |
| FR-14 | Patients can log in to view their own appointments, prescriptions, and bills (read-only, self-service portal). |
| FR-15 | System shall log critical actions (login, record edits, payments) for audit purposes. |

## A.3 Non-Functional Requirements (NFR)

| ID | Category | Requirement |
|----|----------|-------------|
| NFR-01 | Security | Passwords stored using `password_hash()` (bcrypt/argon2); all forms CSRF-protected. |
| NFR-02 | Security | All DB access via PDO prepared statements (no string-concatenated SQL). |
| NFR-03 | Security | Output escaped with `htmlspecialchars()` to prevent XSS. |
| NFR-04 | Performance | Patient/appointment search results return in < 2s for up to 100k records (indexed columns). |
| NFR-05 | Usability | Responsive UI (Bootstrap 5) usable on desktop and tablet. |
| NFR-06 | Availability | Core clinical modules (patients, appointments, records) available during hospital hours 24/7 target uptime 99%. |
| NFR-07 | Maintainability | Strict MVC separation; PSR-12 coding style; SOLID principles. |
| NFR-08 | Auditability | All financial and medical record changes are timestamped with `created_at`/`updated_at` and actor `user_id`. |
| NFR-09 | Scalability | Schema normalized to 3NF to avoid update/insert/delete anomalies as data grows. |
| NFR-10 | Data Integrity | Referential integrity enforced via FOREIGN KEY constraints with explicit ON DELETE/UPDATE rules. |

## A.4 Stakeholders

| Stakeholder | Interest |
|-------------|----------|
| Hospital Administrator | Full system oversight, user & master data management, reports |
| Receptionist | Patient registration, appointment scheduling |
| Doctor | Consultations, medical records, lab orders, prescriptions |
| Nurse | Vitals, ward/room updates, assisting medical records |
| Lab Technician | Executing and recording lab tests |
| Pharmacist | Dispensing medicine, inventory management |
| Cashier | Billing and payment collection |
| Patient | Booking appointments, viewing own records/bills |
| Hospital Management (sponsor) | ROI, operational efficiency, compliance reporting |

## A.5 Business Rules

- BR-01: A patient must be registered before an appointment can be booked.
- BR-02: An appointment can only be booked for a doctor's available time slot (no double-booking same doctor/time).
- BR-03: A medical record must be linked to exactly one appointment (visit) and one patient.
- BR-04: A prescription must reference a valid medical record and doctor.
- BR-05: Medicine cannot be dispensed if `stock_quantity` < requested quantity.
- BR-06: An invoice cannot be marked "Paid" unless `amount_paid >= total_amount`.
- BR-07: Only users with role Admin can delete master data (departments, rooms, medicines); other roles can only deactivate/soft-delete.
- BR-08: A room marked "Occupied" cannot be assigned to another patient until released.
- BR-09: Lab test results can only be entered by a Lab Technician and verified before appearing to the doctor/patient.
- BR-10: Every login attempt (success/failure) is logged with timestamp and IP for audit purposes.
