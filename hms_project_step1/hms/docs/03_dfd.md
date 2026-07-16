# C. Data Flow Diagrams

## C.1 Context Diagram (DFD Level 0)

**Explanation:** The whole HMS is treated as a single process. External entities
(the 8 actor roles collapsed into 4 external groups for clarity: Staff, Doctor/Nurse,
Lab/Pharmacy, Patient) send/receive data across the system boundary.

```mermaid
flowchart LR
    Reception[Receptionist / Admin]
    Clinical[Doctor / Nurse]
    LabPharm[Lab Technician / Pharmacist]
    Cashier[Cashier]
    Patient[Patient]

    Reception -- patient data, appointment requests --> HMS((0.0 \n Hospital Management System))
    Clinical -- diagnosis, orders, prescriptions --> HMS
    LabPharm -- test results, stock updates --> HMS
    Cashier -- payment data --> HMS
    Patient -- appointment requests --> HMS

    HMS -- confirmations, records, reports --> Reception
    HMS -- schedules, patient history --> Clinical
    HMS -- orders, stock levels --> LabPharm
    HMS -- invoices --> Cashier
    HMS -- appointment status, bills, prescriptions --> Patient
```

## C.2 DFD Level 1 — Major Processes

**Explanation:** Decomposes the single HMS process into its major functional
processes and the data stores each one reads/writes.

```mermaid
flowchart TD
    Reception[Receptionist]
    Doctor[Doctor]
    LabTech[Lab Technician]
    Pharmacist[Pharmacist]
    Cashier[Cashier]
    PatientEnt[Patient]

    P1[1.0 Manage Patients]
    P2[2.0 Manage Appointments]
    P3[3.0 Manage Medical Records]
    P4[4.0 Manage Lab Tests]
    P5[5.0 Manage Prescriptions & Pharmacy]
    P6[6.0 Manage Billing]
    P7[7.0 Generate Reports]

    D1[(D1 Patients)]
    D2[(D2 Appointments)]
    D3[(D3 Medical Records)]
    D4[(D4 Lab Tests)]
    D5[(D5 Medicines / Prescriptions)]
    D6[(D6 Invoices / Payments)]

    Reception --> P1 --> D1
    Reception --> P2
    PatientEnt --> P2
    P2 --> D2
    D1 --> P2

    Doctor --> P3
    D2 --> P3
    P3 --> D3

    Doctor --> P4
    D3 --> P4
    P4 --> D4
    LabTech --> P4

    Doctor --> P5
    D3 --> P5
    P5 --> D5
    Pharmacist --> P5

    Cashier --> P6
    D2 --> P6
    D4 --> P6
    D5 --> P6
    P6 --> D6

    D1 --> P7
    D2 --> P7
    D6 --> P7
    D5 --> P7
    P7 --> Reception
```

## C.3 DFD Level 2 — Process 2.0 "Manage Appointments"

```mermaid
flowchart TD
    Reception[Receptionist]
    PatientEnt[Patient]
    Doctor[Doctor]

    D1[(D1 Patients)]
    D2[(D2 Appointments)]
    D7[(D7 Doctors)]

    P2_1[2.1 Search / Verify Patient]
    P2_2[2.2 Check Doctor Availability]
    P2_3[2.3 Create Appointment]
    P2_4[2.4 Update / Cancel Appointment]

    Reception --> P2_1 --> D1
    PatientEnt --> P2_1
    P2_1 --> P2_2
    P2_2 --> D7
    P2_2 --> D2
    P2_2 --> P2_3
    P2_3 --> D2
    P2_3 --> Doctor
    Reception --> P2_4
    P2_4 --> D2
    P2_4 --> Doctor
```

## C.4 DFD Level 2 — Process 6.0 "Manage Billing"

```mermaid
flowchart TD
    Cashier[Cashier]
    D2[(D2 Appointments)]
    D4[(D4 Lab Tests)]
    D5[(D5 Prescriptions)]
    D6[(D6 Invoices)]
    D8[(D8 Payments)]

    P6_1[6.1 Aggregate Charges]
    P6_2[6.2 Generate Invoice]
    P6_3[6.3 Record Payment]
    P6_4[6.4 Update Invoice Status]

    D2 --> P6_1
    D4 --> P6_1
    D5 --> P6_1
    P6_1 --> P6_2
    P6_2 --> D6
    Cashier --> P6_3
    D6 --> P6_3
    P6_3 --> D8
    P6_3 --> P6_4
    P6_4 --> D6
    P6_4 --> Cashier
```
