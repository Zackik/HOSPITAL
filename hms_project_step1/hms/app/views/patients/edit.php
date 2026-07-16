<h3>Edit Patient — <?= htmlspecialchars($patient['full_name']) ?></h3>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errors) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/patients/<?= (int) $patient['id'] ?>/update">
            <?= \App\Core\Csrf::field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="full_name" class="form-control" required
                           value="<?= htmlspecialchars($patient['full_name']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="dob" class="form-control" value="<?= htmlspecialchars((string) $patient['dob']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Gender *</label>
                    <select name="gender" class="form-select" required>
                        <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                            <option <?= $patient['gender'] === $g ? 'selected' : '' ?>><?= $g ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone *</label>
                    <input type="text" name="phone" class="form-control" required
                           value="<?= htmlspecialchars($patient['phone']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="<?= htmlspecialchars((string) $patient['email']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Blood Group</label>
                    <input type="text" name="blood_group" class="form-control"
                           value="<?= htmlspecialchars((string) $patient['blood_group']) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars((string) $patient['address']) ?></textarea>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Update Patient</button>
                <a href="<?= BASE_URL ?>/patients" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
