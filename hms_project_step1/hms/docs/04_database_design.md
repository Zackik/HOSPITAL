# D. Database Design

## D.1 ER Diagram

```mermaid
erDiagram
    USERS ||--o{ DOCTORS : "may be"
    USERS {
        int id PK
        string username
        string email
        string password_hash
        string role
        boolean is_active
        datetime created_at
    }
    DEPARTMENTS ||--o{ DOCTORS : employs
    DEPARTMENTS ||--o{ ROOMS : contains
    DEPARTMENTS {
        int id PK
        string name
        string description
    }
    DOCTORS {
        int id PK
        int user_id FK
        int department_id FK
        string specialization
        string qualification
        decimal consultation_fee
    }
    ROOMS {
        int id PK
        int department_id FK
        string room_number
        string type
        string status
        decimal daily_rate
    }
    PATIENTS {
        int id PK
        string full_name
        date dob
        string gender
        string phone
        string email
        string address
        string blood_group
        datetime created_at
    }
    PATIENTS ||--o{ APPOINTMENTS : books
    DOCTORS ||--o{ APPOINTMENTS : handles
    ROOMS ||--o{ APPOINTMENTS : "optionally assigned"
    APPOINTMENTS {
        int id PK
        int patient_id FK
        int doctor_id FK
        int room_id FK
        datetime appointment_date
        string status
        text reason
    }
    APPOINTMENTS ||--o| MEDICAL_RECORDS : produces
    PATIENTS ||--o{ MEDICAL_RECORDS : has
    DOCTORS ||--o{ MEDICAL_RECORDS : writes
    MEDICAL_RECORDS {
        int id PK
        int appointment_id FK
        int patient_id FK
        int doctor_id FK
        text diagnosis
        text notes
        string vitals
        datetime created_at
    }
    MEDICAL_RECORDS ||--o{ LAB_TESTS : orders
    USERS ||--o{ LAB_TESTS : "recorded by (technician)"
    LAB_TESTS {
        int id PK
        int medical_record_id FK
        int technician_id FK
        string test_name
        string status
        text result
        datetime ordered_at
        datetime completed_at
    }
    MEDICAL_RECORDS ||--o{ PRESCRIPTIONS : issues
    DOCTORS ||--o{ PRESCRIPTIONS : writes
    PRESCRIPTIONS {
        int id PK
        int medical_record_id FK
        int doctor_id FK
        string status
        datetime created_at
    }
    PRESCRIPTIONS ||--o{ PRESCRIPTION_ITEMS : contains
    MEDICINES ||--o{ PRESCRIPTION_ITEMS : "referenced by"
    PRESCRIPTION_ITEMS {
        int id PK
        int prescription_id FK
        int medicine_id FK
        string dosage
        int quantity
    }
    MEDICINES {
        int id PK
        string name
        string category
        string unit
        decimal unit_price
        int stock_quantity
        int reorder_level
        date expiry_date
    }
    PATIENTS ||--o{ INVOICES : billed
    APPOINTMENTS ||--o| INVOICES : "billed for"
    INVOICES {
        int id PK
        int patient_id FK
        int appointment_id FK
        decimal total_amount
        decimal amount_paid
        string status
        datetime created_at
    }
    INVOICES ||--o{ PAYMENTS : receives
    USERS ||--o{ PAYMENTS : "collected by (cashier)"
    PAYMENTS {
        int id PK
        int invoice_id FK
        int cashier_id FK
        decimal amount
        string method
        datetime paid_at
    }
```

## D.2 Relational Schema (summary)

```
users(id PK, username, email, password_hash, role, is_active, created_at, updated_at)
departments(id PK, name, description)
doctors(id PK, user_id FK->users, department_id FK->departments, specialization, qualification, consultation_fee)
rooms(id PK, department_id FK->departments, room_number, type, status, daily_rate)
patients(id PK, full_name, dob, gender, phone, email, address, blood_group, created_at)
appointments(id PK, patient_id FK->patients, doctor_id FK->doctors, room_id FK->rooms NULLABLE,
             appointment_date, status, reason, created_at)
medical_records(id PK, appointment_id FK->appointments UNIQUE, patient_id FK->patients,
             doctor_id FK->doctors, diagnosis, notes, vitals, created_at)
lab_tests(id PK, medical_record_id FK->medical_records, technician_id FK->users NULLABLE,
             test_name, status, result, ordered_at, completed_at)
prescriptions(id PK, medical_record_id FK->medical_records, doctor_id FK->doctors, status, created_at)
prescription_items(id PK, prescription_id FK->prescriptions, medicine_id FK->medicines, dosage, quantity)
medicines(id PK, name, category, unit, unit_price, stock_quantity, reorder_level, expiry_date)
invoices(id PK, patient_id FK->patients, appointment_id FK->appointments NULLABLE,
             total_amount, amount_paid, status, created_at)
payments(id PK, invoice_id FK->invoices, cashier_id FK->users, amount, method, paid_at)
audit_logs(id PK, user_id FK->users, action, description, ip_address, created_at)
```

## D.3 Primary / Foreign Keys — quick reference

| Table | PK | FKs |
|---|---|---|
| users | id | — |
| departments | id | — |
| doctors | id | user_id→users.id, department_id→departments.id |
| rooms | id | department_id→departments.id |
| patients | id | — |
| appointments | id | patient_id→patients.id, doctor_id→doctors.id, room_id→rooms.id |
| medical_records | id | appointment_id→appointments.id, patient_id→patients.id, doctor_id→doctors.id |
| lab_tests | id | medical_record_id→medical_records.id, technician_id→users.id |
| prescriptions | id | medical_record_id→medical_records.id, doctor_id→doctors.id |
| prescription_items | id | prescription_id→prescriptions.id, medicine_id→medicines.id |
| medicines | id | — |
| invoices | id | patient_id→patients.id, appointment_id→appointments.id |
| payments | id | invoice_id→invoices.id, cashier_id→users.id |
| audit_logs | id | user_id→users.id |

## D.4 Normalization to 3NF

- **1NF**: All columns are atomic (e.g., no comma-separated lists — `prescription_items`
  is a separate table rather than a "medicines" text blob on `prescriptions`).
- **2NF**: Every table uses a single-column surrogate PK (`id`), so no partial-key
  dependency issue arises (no composite PKs with partial dependencies).
- **3NF**: No transitive dependencies — e.g., `doctors.department_name` is NOT stored
  on `doctors`; instead `department_id` is a FK to `departments`, and `department.name`
  is looked up via JOIN. Similarly `medicine name/price` live only in `medicines`,
  never duplicated onto `prescription_items` (which stores only `medicine_id` + the
  visit-specific `dosage`/`quantity`).
- Derived/calculated values (e.g., `invoices.total_amount`) are stored redundantly
  only where it is a deliberate, documented denormalization for performance/audit
  (it is calculated at invoice-generation time and thereafter treated as a fact of
  that invoice, not recomputed from line items each time).
