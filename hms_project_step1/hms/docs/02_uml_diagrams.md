# B. UML Diagrams

All diagrams are written in **Mermaid** syntax (industry-standard "diagram-as-code"),
so they can be rendered in GitHub, VS Code, or any Mermaid-compatible viewer/IDE.

---

## B.1 Use Case Diagram

**Explanation:** This diagram shows the 8 actors and their primary interactions with
the system. Patient is an external actor with self-service access; the remaining 7
are internal staff actors. `<<include>>` relationships show mandatory sub-steps
(e.g., booking an appointment always includes verifying patient existence).

```mermaid
flowchart LR
    Admin([Administrator])
    Reception([Receptionist])
    Doctor([Doctor])
    Nurse([Nurse])
    LabTech([Lab Technician])
    Pharmacist([Pharmacist])
    Cashier([Cashier])
    Patient([Patient])

    subgraph HMS[Hospital Management System]
        UC1((Login))
        UC2((Manage Users))
        UC3((Manage Patients))
        UC4((Manage Doctors))
        UC5((Manage Departments/Rooms))
        UC6((Book Appointment))
        UC7((Manage Medical Records))
        UC8((Order/Record Lab Test))
        UC9((Issue Prescription))
        UC10((Dispense Medicine))
        UC11((Manage Inventory))
        UC12((Generate Invoice))
        UC13((Record Payment))
        UC14((View Reports))
        UC15((View Own Records))
    end

    Admin --> UC1
    Admin --> UC2
    Admin --> UC4
    Admin --> UC5
    Admin --> UC14

    Reception --> UC1
    Reception --> UC3
    Reception --> UC6

    Doctor --> UC1
    Doctor --> UC7
    Doctor --> UC8
    Doctor --> UC9

    Nurse --> UC1
    Nurse --> UC7

    LabTech --> UC1
    LabTech --> UC8

    Pharmacist --> UC1
    Pharmacist --> UC10
    Pharmacist --> UC11

    Cashier --> UC1
    Cashier --> UC12
    Cashier --> UC13

    Patient --> UC1
    Patient --> UC6
    Patient --> UC15

    UC6 -.include.-> UC3
    UC9 -.include.-> UC7
    UC12 -.include.-> UC13
```

---

## B.2 Use Case Specifications (key use cases)

### UC-06: Book Appointment
| Field | Description |
|---|---|
| Actor | Receptionist, Patient |
| Precondition | Patient is registered; doctor's schedule/department known |
| Main Flow | 1. Actor selects patient 2. Selects department & doctor 3. Selects available date/time slot 4. System validates no conflict (BR-02) 5. System creates appointment with status `Scheduled` 6. Confirmation shown |
| Alternate Flow | If slot taken → system shows next available slots |
| Postcondition | Appointment record created, visible on doctor's schedule |

### UC-09: Issue Prescription
| Field | Description |
|---|---|
| Actor | Doctor |
| Precondition | An open medical record exists for the current visit |
| Main Flow | 1. Doctor opens medical record 2. Adds one or more medicines with dosage/duration 3. Saves prescription (status `Pending`) |
| Postcondition | Prescription available to Pharmacist for dispensing |

### UC-10: Dispense Medicine
| Field | Description |
|---|---|
| Actor | Pharmacist |
| Precondition | Prescription status = `Pending`; sufficient stock (BR-05) |
| Main Flow | 1. Pharmacist opens prescription 2. Confirms items & quantity 3. System decrements `medicine_inventory.stock_quantity` 4. Marks prescription `Dispensed` |
| Exception | Insufficient stock → system blocks dispensing, flags reorder |

---

## B.3 Activity Diagram — Appointment Booking to Billing

**Explanation:** Shows the end-to-end clinical/financial flow a patient visit follows,
crossing 4 role swimlanes conceptually (reception → doctor → lab/pharmacy → cashier).

```mermaid
flowchart TD
    Start([Start]) --> A[Receptionist registers/finds patient]
    A --> B[Book appointment with doctor]
    B --> C{Slot available?}
    C -- No --> B
    C -- Yes --> D[Appointment confirmed]
    D --> E[Doctor conducts consultation]
    E --> F[Doctor creates medical record]
    F --> G{Lab test needed?}
    G -- Yes --> H[Lab Technician performs test & records result]
    G -- No --> I{Prescription needed?}
    H --> I
    I -- Yes --> J[Pharmacist dispenses medicine]
    I -- No --> K[Cashier generates invoice]
    J --> K
    K --> L[Cashier records payment]
    L --> End([End])
```

---

## B.4 Sequence Diagram — Login (Authentication)

```mermaid
sequenceDiagram
    actor U as User
    participant V as Login View
    participant C as AuthController
    participant M as User Model
    participant DB as MySQL DB
    participant S as Session

    U->>V: Submit username + password
    V->>C: POST /login
    C->>C: Validate CSRF token
    C->>M: findByUsername(username)
    M->>DB: SELECT * FROM users WHERE username=?
    DB-->>M: user row
    M-->>C: User object
    C->>C: password_verify(password, user.password_hash)
    alt valid credentials
        C->>S: regenerate session id, store user_id + role
        C-->>V: redirect to /dashboard
    else invalid
        C-->>V: redirect to /login with error
    end
```

## B.5 Sequence Diagram — Book Appointment

```mermaid
sequenceDiagram
    actor R as Receptionist
    participant V as Appointment View
    participant C as AppointmentController
    participant AM as Appointment Model
    participant DB as MySQL DB

    R->>V: Select patient, doctor, date/time
    V->>C: POST /appointments/store
    C->>AM: isSlotTaken(doctor_id, date, time)
    AM->>DB: SELECT COUNT(*) FROM appointments WHERE ...
    DB-->>AM: count
    AM-->>C: boolean
    alt slot free
        C->>AM: create(appointmentData)
        AM->>DB: INSERT INTO appointments (...)
        DB-->>AM: appointment_id
        C-->>V: success message + redirect
    else slot taken
        C-->>V: error "slot unavailable"
    end
```

---

## B.6 Class Diagram (domain model, simplified)

```mermaid
classDiagram
    class User {
        +int id
        +string username
        +string password_hash
        +string role
        +bool is_active
        +login()
        +logout()
    }
    class Patient {
        +int id
        +string full_name
        +date dob
        +string gender
        +string phone
        +string address
        +string blood_group
    }
    class Doctor {
        +int id
        +int user_id
        +int department_id
        +string specialization
    }
    class Department {
        +int id
        +string name
    }
    class Room {
        +int id
        +string room_number
        +string type
        +string status
        +int department_id
    }
    class Appointment {
        +int id
        +int patient_id
        +int doctor_id
        +datetime appointment_date
        +string status
        +book()
        +cancel()
        +reschedule()
    }
    class MedicalRecord {
        +int id
        +int appointment_id
        +int patient_id
        +int doctor_id
        +text diagnosis
        +text notes
    }
    class LabTest {
        +int id
        +int medical_record_id
        +string test_name
        +string status
        +text result
        +int technician_id
    }
    class Prescription {
        +int id
        +int medical_record_id
        +int doctor_id
        +string status
    }
    class PrescriptionItem {
        +int id
        +int prescription_id
        +int medicine_id
        +string dosage
        +int quantity
    }
    class Medicine {
        +int id
        +string name
        +string unit
        +decimal unit_price
        +int stock_quantity
        +int reorder_level
        +date expiry_date
    }
    class Invoice {
        +int id
        +int patient_id
        +int appointment_id
        +decimal total_amount
        +decimal amount_paid
        +string status
        +generateInvoice()
    }
    class Payment {
        +int id
        +int invoice_id
        +decimal amount
        +string method
        +int cashier_id
    }

    User "1" --> "0..1" Doctor : is
    Doctor "1" --> "many" Appointment : handles
    Patient "1" --> "many" Appointment : books
    Appointment "1" --> "0..1" MedicalRecord : produces
    MedicalRecord "1" --> "many" LabTest : orders
    MedicalRecord "1" --> "many" Prescription : issues
    Prescription "1" --> "many" PrescriptionItem : contains
    PrescriptionItem "many" --> "1" Medicine : refers
    Department "1" --> "many" Doctor : employs
    Department "1" --> "many" Room : contains
    Patient "1" --> "many" Invoice : billed
    Invoice "1" --> "many" Payment : receives
```

---

## B.7 State Diagram — Appointment Lifecycle

```mermaid
stateDiagram-v2
    [*] --> Scheduled
    Scheduled --> Confirmed : receptionist confirms
    Scheduled --> Cancelled : cancelled by patient/staff
    Confirmed --> InProgress : patient checks in
    InProgress --> Completed : consultation finished
    Confirmed --> Cancelled
    Completed --> [*]
    Cancelled --> [*]
```

## B.8 State Diagram — Prescription Lifecycle

```mermaid
stateDiagram-v2
    [*] --> Pending
    Pending --> Dispensed : pharmacist dispenses (stock sufficient)
    Pending --> Cancelled : doctor cancels
    Dispensed --> [*]
    Cancelled --> [*]
```
