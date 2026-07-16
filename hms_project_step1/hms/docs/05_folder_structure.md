# F. PHP MVC Folder Structure

```
hms/
├── app/
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── PatientController.php
│   │   ├── DoctorController.php          (Step 2 continuation)
│   │   ├── AppointmentController.php     (Step 2 continuation)
│   │   └── ...                           (one controller per module)
│   ├── models/
│   │   ├── User.php
│   │   ├── Patient.php
│   │   ├── Doctor.php                    (Step 2 continuation)
│   │   └── ...
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── app.php        (main layout: navbar + sidebar + content slot)
│   │   │   └── guest.php      (layout for login page)
│   │   ├── auth/
│   │   │   └── login.php
│   │   ├── dashboard/
│   │   │   └── index.php
│   │   └── patients/
│   │       ├── index.php
│   │       ├── create.php
│   │       ├── edit.php
│   │       └── show.php
│   └── core/
│       ├── Database.php       (PDO singleton wrapper)
│       ├── Router.php         (simple front-controller router)
│       ├── Controller.php     (base controller: view(), redirect(), input())
│       ├── Model.php          (base model: PDO helper methods)
│       ├── Auth.php           (login/logout/session/role checks)
│       └── Csrf.php           (CSRF token generate/verify)
├── config/
│   ├── config.php             (app constants, base URL)
│   └── database.php           (DB credentials)
├── database/
│   └── schema.sql
├── public/
│   ├── index.php              (single entry point / front controller)
│   ├── .htaccess               (rewrite all requests to index.php)
│   └── assets/ (css/js — Bootstrap 5 via CDN, so kept minimal)
└── routes/
    └── web.php                (route table: method, path -> Controller@action)
```

**Design rationale:** Every HTTP request enters through `public/index.php`, which
loads config, starts the session, then hands off to `Router` which matches the URL
against `routes/web.php` and dispatches to `Controller@method`. Controllers depend
only on Models (never directly on PDO/SQL) and Views (never contain business logic),
keeping a clean separation of concerns (SRP from SOLID).
