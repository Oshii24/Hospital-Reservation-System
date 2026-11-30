<?php
// Admin dashboard

require_once 'includes/db.php';
require_once 'includes/language.php';

// TODO: Enable admin authentication when ready
// require_once 'includes/auth.php';
// require_login('admin');

// Delete appointment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {

    $id = (int) $_POST['delete_id'];

    $stmt = $conn->prepare('DELETE FROM appointments WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();

    header('Location: admin_dashboard.php');
    exit;
}

// Count statistics
$count_patients = $conn->query(
    "SELECT COUNT(*) AS c FROM users WHERE role = 'patient'"
)->fetch_assoc()['c'];

$count_doctors = $conn->query(
    'SELECT COUNT(*) AS c FROM doctors'
)->fetch_assoc()['c'];

$count_departments = $conn->query(
    'SELECT COUNT(*) AS c FROM departments'
)->fetch_assoc()['c'];

$count_appointments = $conn->query(
    'SELECT COUNT(*) AS c FROM appointments'
)->fetch_assoc()['c'];

// Get all appointments
$appointments = $conn->query(
    'SELECT a.id, a.appointment_date, a.appointment_time, a.reason, a.status,
            p.full_name AS patient_name,
            du.full_name AS doctor_name
     FROM appointments a
     JOIN users p ON a.patient_id = p.id
     JOIN doctors d ON a.doctor_id = d.id
     JOIN users du ON d.user_id = du.id
     ORDER BY a.appointment_date DESC, a.appointment_time DESC'
);

// Status badge colours
$badge = [
    'pending'   => 'warning',
    'confirmed' => 'primary',
    'completed' => 'success',
    'cancelled' => 'secondary',
];

$page_title = t('admin_dashboard');
require 'includes/header.php';
?>

<h2 class="mb-4"><?= htmlspecialchars(t('admin_dashboard')) ?></h2>

<!-- Statistics -->
<div class="row g-4 mb-5 text-center">

    <div class="col-6 col-lg-3">
        <a href="admin_patients.php" class="text-decoration-none">
            <div class="card card-hover border-primary">
                <div class="card-body">
                    <div class="stat-number text-primary">
                        <?= $count_patients ?>
                    </div>
                    <?= htmlspecialchars(t('patients')) ?>
                </div>
            </div>
        </a>
    </div>

    <div class="col-6 col-lg-3">
        <a href="admin_doctors.php" class="text-decoration-none">
            <div class="card card-hover border-success">
                <div class="card-body">
                    <div class="stat-number text-success">
                        <?= $count_doctors ?>
                    </div>
                    <?= htmlspecialchars(t('doctors')) ?>
                </div>
            </div>
        </a>
    </div>

    <div class="col-6 col-lg-3">
        <a href="admin_departments.php" class="text-decoration-none">
            <div class="card card-hover border-warning">
                <div class="card-body">
                    <div class="stat-number text-warning">
                        <?= $count_departments ?>
                    </div>
                    <?= htmlspecialchars(t('departments')) ?>
                </div>
            </div>
        </a>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card card-hover border-danger">
            <div class="card-body">
                <div class="stat-number text-danger">
                    <?= $count_appointments ?>
                </div>
                <?= htmlspecialchars(t('appointments')) ?>
            </div>
        </div>
    </div>

</div>

<!-- All appointments -->
<h3 class="mb-3"><?= htmlspecialchars(t('all_appointments')) ?></h3>

<?php if ($appointments->num_rows === 0): ?>

    <div class="alert alert-info">
        <?= htmlspecialchars(t('no_appointments')) ?>
    </div>

<?php else: ?>

    <div class="table-responsive">

        <table class="table table-striped table-hover bg-white align-middle">

            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th><?= htmlspecialchars(t('date')) ?></th>
                    <th><?= htmlspecialchars(t('time')) ?></th>
                    <th><?= htmlspecialchars(t('patient')) ?></th>
                    <th><?= htmlspecialchars(t('doctor')) ?></th>
                    <th><?= htmlspecialchars(t('reason')) ?></th>
                    <th><?= htmlspecialchars(t('status')) ?></th>
                    <th></th>
                </tr>
            </thead>

            <tbody>

                <?php while ($row = $appointments->fetch_assoc()): ?>

                    <tr>

                        <td><?= (int) $row['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($row['appointment_date']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(substr($row['appointment_time'], 0, 5)) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['patient_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['doctor_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['reason']) ?>
                        </td>

                        <td>
                            <span class="badge bg-<?= $badge[$row['status']] ?? 'secondary' ?>">
                                <?= htmlspecialchars(t($row['status'])) ?>
                            </span>
                        </td>

                        <td>

                            <form method="POST" action="admin_dashboard.php" class="d-inline"
                                  data-confirm="<?= htmlspecialchars(t('delete_appointment_confirmation')) ?>">

                                <input
                                    type="hidden"
                                    name="delete_id"
                                    value="<?= (int) $row['id'] ?>"
                                >

                                <button class="btn btn-sm btn-danger" type="submit">
                                    <?= htmlspecialchars(t('delete')) ?>
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

<?php endif; ?>

<?php require 'includes/footer.php'; ?>