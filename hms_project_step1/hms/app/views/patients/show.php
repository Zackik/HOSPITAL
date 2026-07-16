<h3><?= htmlspecialchars($patient['full_name']) ?></h3>
<p class="text-muted">Patient ID #<?= (int) $patient['id'] ?> · Registered <?= htmlspecialchars(substr($patient['created_at'], 0, 10)) ?></p>

<div class="card">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Gender</dt><dd class="col-sm-9"><?= htmlspecialchars($patient['gender']) ?></dd>
            <dt class="col-sm-3">Date of Birth</dt><dd class="col-sm-9"><?= htmlspecialchars((string) $patient['dob']) ?></dd>
            <dt class="col-sm-3">Phone</dt><dd class="col-sm-9"><?= htmlspecialchars($patient['phone']) ?></dd>
            <dt class="col-sm-3">Email</dt><dd class="col-sm-9"><?= htmlspecialchars((string) $patient['email']) ?></dd>
            <dt class="col-sm-3">Blood Group</dt><dd class="col-sm-9"><?= htmlspecialchars((string) $patient['blood_group']) ?></dd>
            <dt class="col-sm-3">Address</dt><dd class="col-sm-9"><?= htmlspecialchars((string) $patient['address']) ?></dd>
        </dl>
    </div>
</div>

<div class="mt-3">
    <a href="<?= BASE_URL ?>/patients/<?= (int) $patient['id'] ?>/edit" class="btn btn-secondary">Edit</a>
    <a href="<?= BASE_URL ?>/patients" class="btn btn-outline-secondary">Back to list</a>
</div>
