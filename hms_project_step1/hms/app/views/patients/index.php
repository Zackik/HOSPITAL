<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Patients</h3>
    <a href="<?= BASE_URL ?>/patients/create" class="btn btn-primary">+ Register Patient</a>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form method="GET" action="<?= BASE_URL ?>/patients" class="mb-3">
    <div class="input-group" style="max-width:400px;">
        <input type="text" name="q" class="form-control" placeholder="Search name, phone, email..."
               value="<?= htmlspecialchars($term) ?>">
        <button class="btn btn-outline-secondary" type="submit">Search</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover mb-0 align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Gender</th>
                    <th>Phone</th>
                    <th>Blood Group</th>
                    <th>Registered</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($patients)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No patients found.</td></tr>
                <?php endif; ?>
                <?php foreach ($patients as $p): ?>
                <tr>
                    <td><?= (int) $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['full_name']) ?></td>
                    <td><?= htmlspecialchars($p['gender']) ?></td>
                    <td><?= htmlspecialchars($p['phone']) ?></td>
                    <td><?= htmlspecialchars($p['blood_group'] ?? '-') ?></td>
                    <td><?= htmlspecialchars(substr($p['created_at'], 0, 10)) ?></td>
                    <td class="text-end">
                        <a href="<?= BASE_URL ?>/patients/<?= (int) $p['id'] ?>" class="btn btn-sm btn-outline-info">View</a>
                        <a href="<?= BASE_URL ?>/patients/<?= (int) $p['id'] ?>/edit" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form action="<?= BASE_URL ?>/patients/<?= (int) $p['id'] ?>/delete" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this patient record permanently?');">
                            <?= \App\Core\Csrf::field() ?>
                            <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
