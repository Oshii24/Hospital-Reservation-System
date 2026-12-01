<?php

require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/language.php';

require_login('admin');

$page_title = t('doctors');
$error = '';


// ==========================================
// ADD OR DELETE DOCTOR
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    // ======================================
    // ADD DOCTOR
    // ======================================

    if ($action === 'add') {

        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $gender = $_POST['gender'] ?? '';
        $department_id = filter_input(INPUT_POST, 'department_id', FILTER_VALIDATE_INT);
        $specialization = trim($_POST['specialization'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validate information
        if (
            strlen($full_name) < 3 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !preg_match('/^[0-9]{8,15}$/', $phone) ||
            !in_array($gender, ['male', 'female'], true) ||
            !$department_id ||
            strlen($specialization) < 3 ||
            strlen($password) < 6
        ) {
            $error = t('valid_doctor_information');
        } else {

            // Check if email already exists
            $stmt = $conn->prepare(
                "SELECT id FROM users WHERE email = ?"
            );

            $stmt->bind_param('s', $email);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows > 0) {

                $error = t('email_already_registered');

            } else {

                // Check if department exists
                $stmt = $conn->prepare(
                    "SELECT id FROM departments WHERE id = ?"
                );

                $stmt->bind_param('i', $department_id);
                $stmt->execute();

                $department = $stmt->get_result();

                if ($department->num_rows === 0) {

                    $error = t('valid_department_error');

                } else {

                    try {

                        $conn->begin_transaction();

                        // Hash the password
                        $hashed_password = password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );

                        // Insert doctor into users table
                        $stmt = $conn->prepare(
                            "INSERT INTO users
                            (full_name, email, password, phone, gender, role)
                            VALUES (?, ?, ?, ?, ?, 'doctor')"
                        );

                        $stmt->bind_param(
                            'sssss',
                            $full_name,
                            $email,
                            $hashed_password,
                            $phone,
                            $gender
                        );

                        $stmt->execute();

                        $user_id = $conn->insert_id;

                        // Insert doctor into doctors table
                        $stmt = $conn->prepare(
                            "INSERT INTO doctors
                            (user_id, department_id, specialization)
                            VALUES (?, ?, ?)"
                        );

                        $stmt->bind_param(
                            'iis',
                            $user_id,
                            $department_id,
                            $specialization
                        );

                        $stmt->execute();

                        $conn->commit();

                        set_flash(t('doctor_added_successfully'));

                        header('Location: admin_doctors.php');
                        exit;

                    } catch (Exception $e) {

                        $conn->rollback();

                        $error = t('doctor_add_failed');
                    }
                }
            }

            $stmt->close();
        }
    }


    // ======================================
    // DELETE DOCTOR
    // ======================================

    if ($action === 'delete') {

        $user_id = filter_input(
            INPUT_POST,
            'user_id',
            FILTER_VALIDATE_INT
        );

        if ($user_id) {

            $stmt = $conn->prepare(
                "DELETE FROM users
                 WHERE id = ? AND role = 'doctor'"
            );

            $stmt->bind_param('i', $user_id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                set_flash(t('doctor_deleted_successfully'));
            } else {
                set_flash(t('doctor_not_found'));
            }

            $stmt->close();

        }

        header('Location: admin_doctors.php');
        exit;
    }
}


// ==========================================
// GET DEPARTMENTS
// ==========================================

$departments = $conn->query(
    "SELECT id, name FROM departments ORDER BY name"
);


// ==========================================
// GET DOCTORS
// ==========================================

$doctors = $conn->query(
    "SELECT
        u.id AS user_id,
        u.full_name,
        u.email,
        u.phone,
        d.id AS doctor_id,
        d.specialization,
        dep.name AS department_name,
        COUNT(a.id) AS appointment_count

    FROM doctors d

    JOIN users u ON d.user_id = u.id

    LEFT JOIN departments dep ON d.department_id = dep.id   -- LEFT: keep doctors whose department was deleted

    LEFT JOIN appointments a ON a.doctor_id = d.id

    WHERE u.role = 'doctor'

    GROUP BY
        u.id,
        u.full_name,
        u.email,
        u.phone,
        d.id,
        d.specialization,
        dep.name

    ORDER BY u.full_name"
);


// ==========================================
// PAGE HTML
// ==========================================

require 'includes/header.php';

?>

<h2 class="mb-4"><?= t('doctors') ?></h2>

<?php if ($error !== ''): ?>

    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>

<?php endif; ?>


<div class="row g-4">

    <!-- ADD DOCTOR FORM -->

    <div class="col-lg-4">

        <div class="card shadow-sm">

            <div class="card-body">

                <h5><?= t('add_doctor') ?></h5>

                <form method="POST" action="admin_doctors.php">

                    <input type="hidden" name="action" value="add">

                    <div class="mb-2">

                        <label class="form-label"><?= t('full_name') ?></label>

                        <input
                            class="form-control"
                            name="full_name"
                            required
                            minlength="3"
                            placeholder="<?= t('doctor_name_placeholder') ?>"
                        >

                    </div>


                    <div class="mb-2">

                        <label class="form-label"><?= t('email') ?></label>

                        <input
                            class="form-control"
                            type="email"
                            name="email"
                            required
                        >

                    </div>


                    <div class="mb-2">

                        <label class="form-label"><?= t('phone') ?></label>

                        <input
                            class="form-control"
                            type="tel"
                            name="phone"
                            required
                            pattern="[0-9]{8,15}"
                        >

                    </div>


                    <div class="mb-2">

                        <label class="form-label"><?= t('gender') ?></label>

                        <select class="form-select" name="gender" required>

                            <option value=""><?= t('choose') ?></option>
                            <option value="male"><?= t('male') ?></option>
                            <option value="female"><?= t('female') ?></option>

                        </select>

                    </div>


                    <div class="mb-2">

                        <label class="form-label"><?= t('department') ?></label>

                        <select
                            class="form-select"
                            name="department_id"
                            required
                        >

                            <option value=""><?= t('choose') ?></option>

                            <?php if ($departments): ?>

                                <?php while ($department = $departments->fetch_assoc()): ?>

                                    <option value="<?= (int)$department['id'] ?>">

                                        <?= e($department['name']) ?>

                                    </option>

                                <?php endwhile; ?>

                            <?php endif; ?>

                        </select>

                    </div>


                    <div class="mb-2">

                        <label class="form-label"><?= t('specialization') ?></label>

                        <input
                            class="form-control"
                            name="specialization"
                            required
                            minlength="3"
                            placeholder="<?= t('specialization_placeholder') ?>"
                        >

                    </div>


                    <div class="mb-3">

                        <label class="form-label"><?= t('starting_password') ?></label>

                        <input
                            class="form-control"
                            type="password"
                            name="password"
                            required
                            minlength="6"
                        >

                    </div>


                    <button
                        class="btn btn-success w-100"
                        type="submit"
                    >
                        <?= t('add_doctor') ?>
                    </button>

                </form>

            </div>

        </div>

    </div>


    <!-- DOCTORS TABLE -->

    <div class="col-lg-8">

        <div class="table-responsive">

            <table class="table table-striped align-middle">

                <thead class="table-dark">

                    <tr>
                        <th><?= t('name') ?></th>
                        <th><?= t('department') ?></th>
                        <th><?= t('contact') ?></th>
                        <th><?= t('appointments') ?></th>
                        <th><?= t('action') ?></th>
                    </tr>

                </thead>


                <tbody>

                    <?php if ($doctors && $doctors->num_rows > 0): ?>

                        <?php while ($doctor = $doctors->fetch_assoc()): ?>

                            <tr>

                                <td>

                                    <?= e($doctor['full_name']) ?>

                                    <br>

                                    <small class="text-muted">
                                        <?= e($doctor['specialization']) ?>
                                    </small>

                                </td>


                                <td>
                                    <?= e($doctor['department_name'] ?? t('no_department')) ?>
                                </td>


                                <td>

                                    <small>

                                        <?= e($doctor['email']) ?>

                                        <br>

                                        <?= e($doctor['phone']) ?>

                                    </small>

                                </td>


                                <td>
                                    <?= (int)$doctor['appointment_count'] ?>
                                </td>


                                <td>

                                    <form
                                        method="POST"
                                        action="admin_doctors.php"
                                        data-confirm="<?= htmlspecialchars(t('delete_doctor_confirmation')) ?>"
                                    >

                                        <input
                                            type="hidden"
                                            name="action"
                                            value="delete"
                                        >

                                        <input
                                            type="hidden"
                                            name="user_id"
                                            value="<?= (int)$doctor['user_id'] ?>"
                                        >

                                        <button
                                            class="btn btn-sm btn-danger"
                                            type="submit"
                                        >
                                            <?= t('delete') ?>
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5" class="text-center text-muted">

                                <?= t('no_doctors_found') ?>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<?php require 'includes/footer.php'; ?>