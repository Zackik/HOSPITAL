# Hospital Management System — Step 1 Deliverable (Items 1–10)

## What's included in this package
1. `docs/01_system_analysis.md` — Project overview, FR/NFR, stakeholders, business rules
2. `docs/02_uml_diagrams.md` — Use Case (+ specs), Activity, Sequence (x2), Class, State diagrams
3. `docs/03_dfd.md` — Context Diagram (Level 0), Level 1, Level 2 (Appointments & Billing)
4. `docs/04_database_design.md` — ER Diagram, relational schema, PK/FK reference, 3NF notes
5. `docs/05_folder_structure.md` — Full MVC folder layout & design rationale
6. `database/schema.sql` — Complete MySQL DDL (13 tables) + constraints + sample data
7. `app/`, `config/`, `public/`, `routes/` — Working PHP 8 MVC skeleton:
   - Core: `Database`, `Model`, `Controller`, `Router`, `Auth` (RBAC), `Csrf`
   - **Authentication module**: login/logout, bcrypt password verify, session hardening, audit logging
   - **Patient module**: full CRUD (list+search, create, view, edit, delete) with server-side validation,
     CSRF protection, and role restriction (Admin/Receptionist manage; Doctor/Nurse read-only)
   - Bootstrap 5 views: login page, dashboard shell, sidebar/navbar layout, patients data table & forms

## How to run locally
1. Install PHP 8+, MySQL 8+, and a web server (Apache/XAMPP/Laragon) or use `php -S localhost:8000 -t public`.
2. Import the schema: `mysql -u root -p < database/schema.sql`
3. Copy this folder to your web root (e.g. `htdocs/hms`), or point Apache's DocumentRoot at `public/`.
4. Edit `config/database.php` if your DB credentials differ, and `config/config.php` -> `BASE_URL`
   to match your actual path (or `/` if using `php -S`).
5. Visit `/login`. Demo accounts (all use password `Password123!` conceptually — **replace the sample
   bcrypt hashes in `schema.sql` with real ones generated via `password_hash()` before real use**):
   - `admin` / `reception1` / `drjohn` / `nurse1` / `labtech1` / `pharm1` / `cashier1` / `patient1`

> ⚠️ Note: the sample `password_hash` values in `schema.sql` are illustrative placeholders. Before
> running the app, generate real hashes, e.g.: `php -r "echo password_hash('Password123!', PASSWORD_BCRYPT);"`
> and replace them in the INSERT statements.

## What's next (remaining deliverables)
This is being built step by step per your request. Still to come:
- Doctor, Department, Room, Appointment CRUD modules
- Medical Records, Laboratory, Pharmacy/Prescriptions, Medicine Inventory modules
- Billing & Payment module
- User Management module (Admin CRUD over accounts + role assignment)
- Report module (Daily Patients, Monthly Revenue, Doctor Schedule, Medicine Stock, Appointment Statistics)
- Full security write-up (CSRF/XSS/SQLi mapped to specific code, already partially implemented above)

Say "continue" and I'll proceed with the next modules in the same structure.
