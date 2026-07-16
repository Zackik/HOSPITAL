<h2>Welcome, <?= htmlspecialchars($user['full_name']) ?> 👋</h2>
<p class="text-muted">Role: <?= htmlspecialchars($user['role']) ?></p>

<div class="row g-3 mt-2">
    <div class="col-md-3">
        <div class="card text-bg-primary">
            <div class="card-body">
                <h6>Total Patients</h6>
                <h3>—</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success">
            <div class="card-body">
                <h6>Today's Appointments</h6>
                <h3>—</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-warning">
            <div class="card-body">
                <h6>Pending Lab Tests</h6>
                <h3>—</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-danger">
            <div class="card-body">
                <h6>Low Stock Medicines</h6>
                <h3>—</h3>
            </div>
        </div>
    </div>
</div>

<p class="mt-4 text-muted">Dashboard widgets will be wired to live data (Report module) in a later step.</p>
