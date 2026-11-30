<?php
// Patient books an appointment with a doctor

require_once 'includes/db.php';
require_once 'includes/auth.php';
require_login('patient');
require_once 'includes/language.php';

// Flash helper
if (!function_exists('set_flash')) {
    function set_flash($msg) {
        $_SESSION['flash'] = $msg;
    }
}

if (!function_exists('e')) {
    function e($s) {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }
}

$times = [
    '09:00','09:30','10:00','10:30','11:00','11:30','12:00','12:30',
    '13:00','13:30','14:00','14:30','15:00','15:30','16:00','16:30'
];

$errors = [];
$doctor_id = 0;
$date = '';
$time = '';
$reason = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $doctor_id = (int) ($_POST['doctor_id'] ?? 0);
    $date = trim($_POST['appointment_date'] ?? '');
    $time = trim($_POST['appointment_time'] ?? '');
    $reason = trim($_POST['reason'] ?? '');

    // 1. Check doctor
    $stmt = $conn->prepare('SELECT id FROM doctors WHERE id = ?');
    $stmt->bind_param('i', $doctor_id);
    $stmt->execute();

    if ($stmt->get_result()->num_rows === 0) {
        $errors[] = t('choose_doctor_error');
    }

    // 2. Check date
    $d = DateTime::createFromFormat('Y-m-d', $date);

    if (!$d || $d->format('Y-m-d') !== $date) {
        $errors[] = t('valid_date_error');
    } elseif ($date < date('Y-m-d')) {
        $errors[] = t('future_date_error');
    }

    // 3. Check time
    if (!in_array($time, $times, true)) {
        $errors[] = t('choose_time_error');
    }

    // 4. Check reason
    $len = mb_strlen($reason);

    if ($len < 5 || $len > 255) {
        $errors[] = t('reason_length_error');
    }

    // 5. Prevent double booking
    if (empty($errors)) {

        $stmt = $conn->prepare(
            "SELECT id FROM appointments
             WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ?
               AND status <> 'cancelled'"
        );

        $stmt->bind_param('iss', $doctor_id, $date, $time);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = t('slot_booked_error');
        }
    }

    // 6. Insert appointment
    if (empty($errors)) {

        $patient_id = (int) $_SESSION['user_id'];

        $stmt = $conn->prepare(
            "INSERT INTO appointments
             (patient_id, doctor_id, appointment_date, appointment_time, reason, status)
             VALUES (?, ?, ?, ?, ?, 'pending')"
        );

        $stmt->bind_param('iisss', $patient_id, $doctor_id, $date, $time, $reason);
        $stmt->execute();

        set_flash(t('appointment_booked_success'));

        header('Location: patient_dashboard.php');
        exit;
    }
}

// Get doctors
$doctors = $conn->query(
    "SELECT d.id, u.full_name, d.specialization, dep.name AS department_name
     FROM doctors d
     JOIN users u ON d.user_id = u.id
     LEFT JOIN departments dep ON d.department_id = dep.id
     ORDER BY u.full_name"
);

$page_title = t('book_appointment');
require 'includes/header.php';
?>

<div class="form-box">

    <div class="card shadow-sm">

        <div class="card-body p-4">

            <h2 class="mb-4 text-center">
                <?= e(t('book_appointment_title')) ?>
            </h2>

            <?php if (!empty($errors)): ?>

                <div class="alert alert-danger">
                    <ul class="mb-0">

                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>

                    </ul>
                </div>

            <?php endif; ?>

            <form method="POST" action="book_appointment.php">

                <div class="mb-3">

                    <label class="form-label" for="doctor_id">
                        <?= e(t('doctor')) ?>
                    </label>

                    <select class="form-select" id="doctor_id" name="doctor_id" required>

                        <option value="">
                            <?= e(t('choose_doctor')) ?>
                        </option>

                        <?php while ($doc = $doctors->fetch_assoc()): ?>

                            <option value="<?= (int) $doc['id'] ?>"
                                <?= $doctor_id === (int) $doc['id'] ? 'selected' : '' ?>>

                                <?= e($doc['full_name']) ?> &mdash;

                                <?= e($doc['department_name'] ?? t('no_department')) ?>

                                (<?= e($doc['specialization']) ?>)

                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>

                <div class="row">

                    <div class="col-6 mb-3">

                        <label class="form-label" for="appointment_date">
                            <?= e(t('date')) ?>
                        </label>

                        <input
                            class="form-control"
                            type="date"
                            id="appointment_date"
                            name="appointment_date"
                            min="<?= date('Y-m-d') ?>"
                            value="<?= e($date) ?>"
                            required
                        >

                    </div>

                    <div class="col-6 mb-3">

                        <label class="form-label" for="appointment_time">
                            <?= e(t('time')) ?>
                        </label>

                        <select class="form-select" id="appointment_time" name="appointment_time" required>

                            <option value="">
                                <?= e(t('choose_time')) ?>
                            </option>

                            <?php foreach ($times as $t): ?>

                                <option value="<?= e($t) ?>" <?= $time === $t ? 'selected' : '' ?>>
                                    <?= e($t) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                </div>

                <div class="mb-4">

                    <label class="form-label" for="reason">
                        <?= e(t('visit_reason')) ?>
                    </label>

                    <textarea
                        class="form-control"
                        id="reason"
                        name="reason"
                        rows="3"
                        required
                        minlength="5"
                        maxlength="255"
                    ><?= e($reason) ?></textarea>

                    <!-- Character counter, updated by js/main.js -->
                    <div id="reasonCounter" class="form-text text-end"></div>

                </div>

                <button class="btn btn-success w-100" type="submit">
                    <?= e(t('book')) ?>
                </button>

            </form>

        </div>

    </div>

</div>

<?php require 'includes/footer.php'; ?>