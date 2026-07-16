<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; }
        .sidebar { min-height: calc(100vh - 56px); background: #1e293b; }
        .sidebar a { color: #cbd5e1; }
        .sidebar a.active, .sidebar a:hover { color: #fff; background: #334155; }
        .sidebar .nav-link { border-radius: .375rem; margin-bottom: 2px; }
    </style>
</head>
<body>
<?php $user = \App\Core\Auth::user(); ?>
<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="<?= BASE_URL ?>/dashboard">🏥 <?= htmlspecialchars(APP_NAME) ?></a>
    <div class="d-flex align-items-center text-light">
        <span class="me-3">
            <?= htmlspecialchars($user['full_name'] ?? '') ?>
            <span class="badge bg-secondary text-uppercase"><?= htmlspecialchars($user['role'] ?? '') ?></span>
        </span>
        <a href="<?= BASE_URL ?>/logout" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="d-flex">
    <div class="sidebar p-3" style="width: 230px;">
        <ul class="nav nav-pills flex-column">
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/dashboard">📊 Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/patients">🧑‍🤝‍🧑 Patients</a></li>
            <li class="nav-item"><a class="nav-link" href="#">🩺 Doctors</a></li>
            <li class="nav-item"><a class="nav-link" href="#">🏢 Departments</a></li>
            <li class="nav-item"><a class="nav-link" href="#">🛏️ Rooms</a></li>
            <li class="nav-item"><a class="nav-link" href="#">📅 Appointments</a></li>
            <li class="nav-item"><a class="nav-link" href="#">📋 Medical Records</a></li>
            <li class="nav-item"><a class="nav-link" href="#">🧪 Laboratory</a></li>
            <li class="nav-item"><a class="nav-link" href="#">💊 Pharmacy</a></li>
            <li class="nav-item"><a class="nav-link" href="#">📦 Inventory</a></li>
            <li class="nav-item"><a class="nav-link" href="#">💵 Billing</a></li>
            <li class="nav-item"><a class="nav-link" href="#">📈 Reports</a></li>
            <?php if (($user['role'] ?? '') === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="#">⚙️ Users</a></li>
            <?php endif; ?>
        </ul>
    </div>
    <div class="flex-fill p-4">
        <?= $content ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
