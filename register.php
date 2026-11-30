<?php

// Connect to database and start session
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/language.php';

$error = '';

$name = '';
$email = '';
$phone = '';
$gender = '';
$dob = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form information
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $dob = $_POST['date_of_birth'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Check empty fields
    if (
        empty($name) || empty($email) || empty($phone) ||
        empty($gender) || empty($dob) ||
        empty($password) || empty($confirm)
    ) {
        $error = 'fill_required';
    }

    // Check name
    elseif (strlen($name) < 3) {
        $error = 'name_min';
    }

    // Check email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'invalid_email';
    }

    // Check phone
    elseif (!preg_match("/^[0-9]{8,15}$/", $phone)) {
        $error = 'invalid_phone';
    }

    // Check gender
    elseif ($gender != "male" && $gender != "female") {
        $error = 'valid_gender';
    }

    // Check date
    elseif ($dob > date("Y-m-d")) {
        $error = 'invalid_dob';
    }

    // Check password
    elseif (strlen($password) < 6) {
        $error = 'password_min';
    }

    // Confirm password
    elseif ($password != $confirm) {
        $error = 'passwords_mismatch';
    }

    else {

        // Check if email already exists
        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $error = 'email_exists';

        } else {

            // Hash password
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt->close();

            // Insert patient into database
            $stmt = $conn->prepare(
                "INSERT INTO users
                (full_name, email, phone, gender, date_of_birth, password, role)
                VALUES (?, ?, ?, ?, ?, ?, 'patient')"
            );

            $stmt->bind_param(
                "ssssss",
                $name,
                $email,
                $phone,
                $gender,
                $dob,
                $hashed_password
            );

            if ($stmt->execute()) {

                set_flash(t('account_created'));

                header("Location: login.php");
                exit();

            } else {

                $error = 'registration_failed';
            }
        }

        $stmt->close();
    }
}

$page_title = 'Register';
require 'includes/header.php';
?>

<div class="form-box">
    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h2 class="mb-4 text-center">
                <?= htmlspecialchars(t('create_patient_account')) ?>
            </h2>

            <?php if ($error != ''): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars(t($error)) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php">

                <div class="mb-3">
                    <label class="form-label" for="full_name">
                        <?= htmlspecialchars(t('full_name')) ?>
                    </label>

                    <input class="form-control" type="text"
                           id="full_name" name="full_name"
                           value="<?= e($name) ?>" required minlength="3">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="email">
                        <?= htmlspecialchars(t('email')) ?>
                    </label>

                    <input class="form-control" type="email"
                           id="email" name="email"
                           value="<?= e($email) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="phone">
                        <?= htmlspecialchars(t('phone')) ?>
                    </label>

                    <input class="form-control" type="tel"
                           id="phone" name="phone"
                           value="<?= e($phone) ?>" required
                           pattern="[0-9]{8,15}"
                           placeholder="<?= htmlspecialchars(t('numbers_only')) ?>">
                </div>

                <div class="row">

                    <div class="col-6 mb-3">
                        <label class="form-label" for="gender">
                            <?= htmlspecialchars(t('gender')) ?>
                        </label>

                        <select class="form-select" id="gender"
                                name="gender" required>

                            <option value="">
                                <?= htmlspecialchars(t('choose_option')) ?>
                            </option>

                            <option value="male"
                                <?= $gender === 'male' ? 'selected' : '' ?>>
                                <?= htmlspecialchars(t('male')) ?>
                            </option>

                            <option value="female"
                                <?= $gender === 'female' ? 'selected' : '' ?>>
                                <?= htmlspecialchars(t('female')) ?>
                            </option>

                        </select>
                    </div>

                    <div class="col-6 mb-3">
                        <label class="form-label" for="date_of_birth">
                            <?= htmlspecialchars(t('date_of_birth')) ?>
                        </label>

                        <input class="form-control" type="date"
                               id="date_of_birth"
                               name="date_of_birth"
                               value="<?= e($dob) ?>"
                               max="<?= date('Y-m-d') ?>" required>
                    </div>

                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">
                        <?= htmlspecialchars(t('password')) ?>
                    </label>

                    <input class="form-control" type="password"
                           id="password" name="password"
                           required minlength="6">
                </div>

                <div class="mb-4">
                    <label class="form-label" for="confirm_password">
                        <?= htmlspecialchars(t('confirm_password')) ?>
                    </label>

                    <input class="form-control" type="password"
                           id="confirm_password"
                           name="confirm_password"
                           required minlength="6">

                    <!-- Filled in live by js/main.js while the user types -->
                    <div id="passwordMatch" class="form-text"
                         data-ok="<?= htmlspecialchars(t('passwords_match')) ?>"
                         data-bad="<?= htmlspecialchars(t('passwords_mismatch')) ?>"></div>
                </div>

                <button class="btn btn-primary w-100" type="submit">
                    <?= htmlspecialchars(t('register')) ?>
                </button>

            </form>

            <p class="text-center mt-3 mb-0">
                <?= htmlspecialchars(t('already_have_account')) ?>

                <a href="login.php">
                    <?= htmlspecialchars(t('log_in')) ?>
                </a>
            </p>

        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>