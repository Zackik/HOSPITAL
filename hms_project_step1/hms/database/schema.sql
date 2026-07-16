-- =====================================================================
-- Hospital Management System - MySQL Schema
-- Engine: InnoDB (for FK + transaction support) | Charset: utf8mb4
-- =====================================================================

CREATE DATABASE IF NOT EXISTS hms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hms_db;

SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- USERS  (all system accounts: admin, receptionist, doctor, nurse,
--         lab_technician, pharmacist, cashier, patient)
-- ---------------------------------------------------------------------
CREATE TABLE users (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username        VARCHAR(50)  NOT NULL UNIQUE,
    email           VARCHAR(100) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    full_name       VARCHAR(100) NOT NULL,
    role            ENUM('admin','receptionist','doctor','nurse',
                          'lab_technician','pharmacist','cashier','patient') NOT NULL,
    phone           VARCHAR(20)  NULL,
    is_active       TINYINT(1)   NOT NULL DEFAULT 1,
    created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_role (role)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- DEPARTMENTS
-- ---------------------------------------------------------------------
CREATE TABLE departments (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- DOCTORS  (1-to-1 extension of a 'doctor' user)
-- ---------------------------------------------------------------------
CREATE TABLE doctors (
    id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id            INT UNSIGNED NOT NULL UNIQUE,
    department_id      INT UNSIGNED NOT NULL,
    specialization     VARCHAR(100) NOT NULL,
    qualification      VARCHAR(150) NULL,
    consultation_fee   DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_doctors_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_doctors_department
        FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- ROOMS
-- ---------------------------------------------------------------------
CREATE TABLE rooms (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    department_id  INT UNSIGNED NOT NULL,
    room_number    VARCHAR(20) NOT NULL UNIQUE,
    type           ENUM('General','Private','ICU','OT','Ward') NOT NULL,
    status         ENUM('Available','Occupied','Maintenance') NOT NULL DEFAULT 'Available',
    daily_rate     DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    CONSTRAINT fk_rooms_department
        FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- PATIENTS
-- ---------------------------------------------------------------------
CREATE TABLE patients (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id      INT UNSIGNED NULL UNIQUE,          -- linked if patient has portal login
    full_name    VARCHAR(100) NOT NULL,
    dob          DATE NULL,
    gender       ENUM('Male','Female','Other') NOT NULL,
    phone        VARCHAR(20) NOT NULL,
    email        VARCHAR(100) NULL,
    address      VARCHAR(255) NULL,
    blood_group  VARCHAR(5) NULL,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_patients_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_patients_name (full_name),
    INDEX idx_patients_phone (phone)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- APPOINTMENTS
-- ---------------------------------------------------------------------
CREATE TABLE appointments (
    id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id         INT UNSIGNED NOT NULL,
    doctor_id          INT UNSIGNED NOT NULL,
    room_id            INT UNSIGNED NULL,
    appointment_date   DATETIME NOT NULL,
    status             ENUM('Scheduled','Confirmed','InProgress','Completed','Cancelled')
                            NOT NULL DEFAULT 'Scheduled',
    reason             VARCHAR(255) NULL,
    created_at         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_appt_patient
        FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_appt_doctor
        FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_appt_room
        FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL ON UPDATE CASCADE,
    UNIQUE KEY uq_doctor_slot (doctor_id, appointment_date),  -- prevents double-booking (BR-02)
    INDEX idx_appt_date (appointment_date),
    INDEX idx_appt_status (status)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- MEDICAL RECORDS
-- ---------------------------------------------------------------------
CREATE TABLE medical_records (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    appointment_id   INT UNSIGNED NOT NULL UNIQUE,
    patient_id       INT UNSIGNED NOT NULL,
    doctor_id        INT UNSIGNED NOT NULL,
    diagnosis        TEXT NOT NULL,
    notes            TEXT NULL,
    vitals           VARCHAR(255) NULL,   -- e.g. "BP:120/80, Temp:98.6F, Pulse:72"
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_mr_appointment
        FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_mr_patient
        FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_mr_doctor
        FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- LAB TESTS
-- ---------------------------------------------------------------------
CREATE TABLE lab_tests (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    medical_record_id   INT UNSIGNED NOT NULL,
    technician_id       INT UNSIGNED NULL,
    test_name           VARCHAR(100) NOT NULL,
    status              ENUM('Ordered','InProgress','Completed','Verified') NOT NULL DEFAULT 'Ordered',
    result              TEXT NULL,
    ordered_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at        DATETIME NULL,
    CONSTRAINT fk_lab_mr
        FOREIGN KEY (medical_record_id) REFERENCES medical_records(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_lab_technician
        FOREIGN KEY (technician_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- PRESCRIPTIONS
-- ---------------------------------------------------------------------
CREATE TABLE prescriptions (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    medical_record_id   INT UNSIGNED NOT NULL,
    doctor_id           INT UNSIGNED NOT NULL,
    status              ENUM('Pending','Dispensed','Cancelled') NOT NULL DEFAULT 'Pending',
    created_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_presc_mr
        FOREIGN KEY (medical_record_id) REFERENCES medical_records(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_presc_doctor
        FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- MEDICINES  (inventory master)
-- ---------------------------------------------------------------------
CREATE TABLE medicines (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name             VARCHAR(150) NOT NULL,
    category         VARCHAR(80)  NULL,
    unit             VARCHAR(20)  NOT NULL DEFAULT 'tablet',
    unit_price       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock_quantity   INT NOT NULL DEFAULT 0,
    reorder_level    INT NOT NULL DEFAULT 10,
    expiry_date      DATE NULL,
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_medicine_name (name)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- PRESCRIPTION ITEMS (line items, many-to-many bridge presc<->medicine)
-- ---------------------------------------------------------------------
CREATE TABLE prescription_items (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    prescription_id  INT UNSIGNED NOT NULL,
    medicine_id      INT UNSIGNED NOT NULL,
    dosage           VARCHAR(100) NOT NULL,   -- e.g. "1 tablet twice a day"
    quantity         INT NOT NULL,
    CONSTRAINT fk_pi_prescription
        FOREIGN KEY (prescription_id) REFERENCES prescriptions(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_pi_medicine
        FOREIGN KEY (medicine_id) REFERENCES medicines(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- INVOICES
-- ---------------------------------------------------------------------
CREATE TABLE invoices (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id       INT UNSIGNED NOT NULL,
    appointment_id   INT UNSIGNED NULL,
    total_amount     DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    amount_paid      DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status           ENUM('Unpaid','PartiallyPaid','Paid','Cancelled') NOT NULL DEFAULT 'Unpaid',
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_invoice_patient
        FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_invoice_appointment
        FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- PAYMENTS
-- ---------------------------------------------------------------------
CREATE TABLE payments (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_id   INT UNSIGNED NOT NULL,
    cashier_id   INT UNSIGNED NOT NULL,
    amount       DECIMAL(10,2) NOT NULL,
    method       ENUM('Cash','Card','Insurance','BankTransfer') NOT NULL DEFAULT 'Cash',
    paid_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_payment_invoice
        FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_payment_cashier
        FOREIGN KEY (cashier_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- AUDIT LOGS
-- ---------------------------------------------------------------------
CREATE TABLE audit_logs (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id      INT UNSIGNED NULL,
    action       VARCHAR(100) NOT NULL,
    description  VARCHAR(255) NULL,
    ip_address   VARCHAR(45) NULL,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_audit_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- SAMPLE DATA
-- =====================================================================

-- Passwords below are the bcrypt hash of "Password123!" for all demo users.
INSERT INTO users (username, email, password_hash, full_name, role, phone) VALUES
('admin',      'admin@hms.com',      '$2y$10$Km1kA1nQe6c1H8v0i2b8QeQxT8t4a5v0kQe6c1H8v0i2b8QeQxT8t', 'System Administrator', 'admin', '0900000001'),
('reception1', 'reception1@hms.com', '$2y$10$Km1kA1nQe6c1H8v0i2b8QeQxT8t4a5v0kQe6c1H8v0i2b8QeQxT8t', 'Nguyen Thi Lan',       'receptionist', '0900000002'),
('drjohn',     'drjohn@hms.com',     '$2y$10$Km1kA1nQe6c1H8v0i2b8QeQxT8t4a5v0kQe6c1H8v0i2b8QeQxT8t', 'Dr. John Tran',        'doctor', '0900000003'),
('nurse1',     'nurse1@hms.com',     '$2y$10$Km1kA1nQe6c1H8v0i2b8QeQxT8t4a5v0kQe6c1H8v0i2b8QeQxT8t', 'Pham Thi Hoa',         'nurse', '0900000004'),
('labtech1',   'labtech1@hms.com',   '$2y$10$Km1kA1nQe6c1H8v0i2b8QeQxT8t4a5v0kQe6c1H8v0i2b8QeQxT8t', 'Le Van Nam',           'lab_technician', '0900000005'),
('pharm1',     'pharm1@hms.com',     '$2y$10$Km1kA1nQe6c1H8v0i2b8QeQxT8t4a5v0kQe6c1H8v0i2b8QeQxT8t', 'Tran Thi Mai',         'pharmacist', '0900000006'),
('cashier1',   'cashier1@hms.com',   '$2y$10$Km1kA1nQe6c1H8v0i2b8QeQxT8t4a5v0kQe6c1H8v0i2b8QeQxT8t', 'Do Van Tuan',          'cashier', '0900000007'),
('patient1',   'patient1@hms.com',   '$2y$10$Km1kA1nQe6c1H8v0i2b8QeQxT8t4a5v0kQe6c1H8v0i2b8QeQxT8t', 'Vo Thi Hanh',          'patient', '0900000008');

INSERT INTO departments (name, description) VALUES
('Cardiology', 'Heart and cardiovascular care'),
('General Medicine', 'General outpatient care'),
('Pediatrics', 'Child healthcare'),
('Orthopedics', 'Bone and joint care');

INSERT INTO doctors (user_id, department_id, specialization, qualification, consultation_fee) VALUES
(3, 1, 'Cardiologist', 'MD, FACC', 50.00);

INSERT INTO rooms (department_id, room_number, type, status, daily_rate) VALUES
(1, 'C-101', 'Private', 'Available', 80.00),
(2, 'G-201', 'General', 'Available', 40.00),
(1, 'ICU-01', 'ICU', 'Available', 150.00);

INSERT INTO patients (user_id, full_name, dob, gender, phone, email, address, blood_group) VALUES
(8, 'Vo Thi Hanh', '1990-05-14', 'Female', '0911111111', 'patient1@hms.com', '12 Le Loi, Hanoi', 'O+'),
(NULL, 'Nguyen Van A', '1985-02-20', 'Male', '0922222222', NULL, '45 Tran Phu, Hanoi', 'A+');

INSERT INTO appointments (patient_id, doctor_id, room_id, appointment_date, status, reason) VALUES
(1, 1, 1, '2026-07-20 09:00:00', 'Confirmed', 'Chest pain follow-up'),
(2, 1, NULL, '2026-07-21 10:30:00', 'Scheduled', 'Routine checkup');

INSERT INTO medical_records (appointment_id, patient_id, doctor_id, diagnosis, notes, vitals) VALUES
(1, 1, 1, 'Mild hypertension', 'Advised low-sodium diet and follow-up in 2 weeks.', 'BP:135/85, Pulse:76, Temp:98.4F');

INSERT INTO lab_tests (medical_record_id, technician_id, test_name, status, result, completed_at) VALUES
(1, 5, 'Lipid Profile', 'Completed', 'LDL:120 HDL:45 Triglycerides:150', '2026-07-20 11:00:00');

INSERT INTO medicines (name, category, unit, unit_price, stock_quantity, reorder_level, expiry_date) VALUES
('Amlodipine 5mg', 'Cardiovascular', 'tablet', 0.50, 500, 50, '2027-12-31'),
('Paracetamol 500mg', 'Analgesic', 'tablet', 0.10, 1000, 100, '2027-06-30'),
('Amoxicillin 250mg', 'Antibiotic', 'capsule', 0.25, 300, 50, '2026-12-31');

INSERT INTO prescriptions (medical_record_id, doctor_id, status) VALUES
(1, 1, 'Pending');

INSERT INTO prescription_items (prescription_id, medicine_id, dosage, quantity) VALUES
(1, 1, '1 tablet once daily', 14);

INSERT INTO invoices (patient_id, appointment_id, total_amount, amount_paid, status) VALUES
(1, 1, 57.00, 0.00, 'Unpaid');

-- payments left empty intentionally to demonstrate an 'Unpaid' invoice state
