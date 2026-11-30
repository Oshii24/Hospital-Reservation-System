<?php

// Connect to database and start session
require_once 'includes/db.php';
require_once 'includes/auth.php';

$page_title = 'Login';

$error = '';
$email = '';

// Load language system before processing the form
require_once 'includes/language.php';

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {

        $error = 'enter_email_password';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = 'valid_email';

    } else {

        $stmt = $conn->prepare(
            "SELECT id, full_name, password, role FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {

                header('Location: admin_dashboard.php');

            } elseif ($user['role'] === 'doctor') {

                header('Location: doctor_dashboard.php');

            } else {

                header('Location: patient_dashboard.php');
            }

            exit;

        } else {

            $error = 'wrong_credentials';
        }

        $stmt->close();
    }
}

require 'includes/header.php';
?>

<div class="form-box">
    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h2 class="mb-4 text-center">
                <?= htmlspecialchars(t('Login')) ?>
            </h2>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars(t($error)) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">

                <div class="mb-3">
                    <label class="form-label" for="email">
                        <?= htmlspecialchars(t('email')) ?>
                    </label>

                    <input
                        class="form-control"
                        type="email"
                        id="email"
                        name="email"
                        value="<?= e($email) ?>"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label" for="password">
                        <?= htmlspecialchars(t('password')) ?>
                    </label>

                    <input
                        class="form-control"
                        type="password"
                        id="password"
                        name="password"
                        required
                    >
                </div>

                <button class="btn btn-primary w-100" type="submit">
                    <?= htmlspecialchars(t('login')) ?>
                </button>

            </form>

            <p class="text-center mt-3 mb-0">
                <?= htmlspecialchars(t('new_patient')) ?>

                <a href="register.php">
                    <?= htmlspecialchars(t('create_account')) ?>
                </a>
            </p>

        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>