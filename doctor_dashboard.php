<?php
// doctor_dashboard.php - the doctor sees appointments booked with them,
//                        changes the status and writes notes

require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/language.php';

// Only logged-in doctors may open this page
require_login('doctor');

$page_title = t('doctor_dashboard');
$errors = [];
$allowed_statuses = ['pending', 'confirmed', 'completed', 'cancelled'];

// ---------- 1. Find THIS doctor's id (users.id is NOT the same as doctors.id) ----------
$stmt = $conn->prepare('SELECT id FROM doctors WHERE user_id = ?');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$doctor = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$doctor) {
    // This user has role "doctor" but no row in the doctors table
    die(e(t('no_doctor_profile')));
}
$doctor_id = (int) $doctor['id'];

// ---------- 2. Save button was pressed (UPDATE) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_id = (int) ($_POST['appointment_id'] ?? 0);
    $status         = trim($_POST['status'] ?? '');
    $notes          = trim($_POST['doctor_notes'] ?? '');

    // Validation
    if ($appointment_id <= 0) {
        $errors[] = t('invalid_appointment');
    }
    if (!in_array($status, $allowed_statuses, true)) {
        $errors[] = t('invalid_status');
    }
    if (strlen($notes) > 1000) {
        $errors[] = t('notes_too_long');
    }

    if (empty($errors)) {
        // "AND doctor_id = ?" stops a doctor editing another doctor's appointment
        $stmt = $conn->prepare(
            'UPDATE appointments SET status = ?, doctor_notes = ? WHERE id = ? AND doctor_id = ?'
        );
        $stmt->bind_param('ssii', $status, $notes, $appointment_id, $doctor_id);
        $stmt->execute();
        $stmt->close();

        set_flash(t('appointment_updated'));
        header('Location: doctor_dashboard.php');   // redirect so F5 doesn't resend the form
        exit;
    }
}

// ---------- 3. Load this doctor's appointments (SELECT + JOIN) ----------
$stmt = $conn->prepare(
    'SELECT a.id, a.appointment_date, a.appointment_time, a.reason, a.status, a.doctor_notes,
            u.full_name, u.gender, u.date_of_birth, u.phone
     FROM appointments a
     JOIN users u ON a.patient_id = u.id
     WHERE a.doctor_id = ?
     ORDER BY a.appointment_date, a.appointment_time'
);
$stmt->bind_param('i', $doctor_id);
$stmt->execute();
$appointments = $stmt->get_result();
$stmt->close();

// Badge colour for each status
$badge_colors = [
    'pending'   => 'bg-warning',
    'confirmed' => 'bg-primary',
    'completed' => 'bg-success',
    'cancelled' => 'bg-secondary',
];

require 'includes/header.php';
?>

    <h2 class="mb-3"><?= e(t('appointments_booked_with_me')) ?></h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($appointments->num_rows === 0): ?>
        <div class="alert alert-info"><?= e(t('no_appointments')) ?></div>
    <?php else: ?>
    <div class="row g-4">
        <?php while ($row = $appointments->fetch_assoc()): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header d-flex justify-content-between">
                    <strong><?= e($row['appointment_date']) ?> &middot; <?= e(substr($row['appointment_time'], 0, 5)) ?></strong>
                    <span class="badge <?= $badge_colors[$row['status']] ?? 'bg-secondary' ?>"><?= e(t($row['status'])) ?></span>
                </div>
                <div class="card-body">
                    <h5 class="card-title"><?= e($row['full_name']) ?></h5>
                    <p class="mb-1"><small class="text-muted">
                        <?= e(t($row['gender'] ?? '')) ?> &middot; <?= e(t('born')) ?> <?= e($row['date_of_birth'] ?? '-') ?> &middot; &#128222; <?= e($row['phone']) ?>
                    </small></p>
                    <p><strong><?= e(t('reason')) ?>:</strong> <?= e($row['reason']) ?></p>

                    <form method="POST" action="doctor_dashboard.php">
                        <input type="hidden" name="appointment_id" value="<?= (int) $row['id'] ?>">
                        <div class="mb-2">
                            <select class="form-select form-select-sm" name="status">
                                <?php foreach ($allowed_statuses as $s): ?>
                                    <option value="<?= $s ?>" <?= $row['status'] === $s ? 'selected' : '' ?>><?= e(t($s)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-2">
                            <textarea class="form-control form-control-sm" name="doctor_notes" rows="2" maxlength="1000" placeholder="<?= e(t('notes_for_patient')) ?>"><?= e($row['doctor_notes']) ?></textarea>
                        </div>
                        <button class="btn btn-sm btn-primary w-100" type="submit"><?= e(t('save')) ?></button>
                    </form>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>

<?php require 'includes/footer.php'; ?>
