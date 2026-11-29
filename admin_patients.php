
<?php

require_once 'includes/db.php';
require_once 'includes/auth.php';

// Only admins can access this page
require_login('admin');

$page_title = 'Patients';

$search = trim($_GET['search'] ?? '');

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


// Handle patient deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {

    $patient_id = filter_input(INPUT_POST, 'delete_id', FILTER_VALIDATE_INT);

    // Check CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {

        set_flash('Invalid request. Please try again.');

    } elseif (!$patient_id || $patient_id <= 0) {

        set_flash('Invalid patient ID.');

    } else {

        // Delete only patients, not doctors or admins
        $stmt = $conn->prepare(
            "DELETE FROM users WHERE id = ? AND role = 'patient'"
        );

        $stmt->bind_param('i', $patient_id);

        if ($stmt->execute()) {

            if ($stmt->affected_rows > 0) {
                set_flash('Patient deleted successfully.');
            } else {
                set_flash('Patient not found.');
            }

        } else {

            set_flash('Could not delete patient. Please try again.');
        }

        $stmt->close();
    }

    // Redirect after deletion
    header(
        'Location: admin_patients.php' .
        ($search !== '' ? '?search=' . urlencode($search) : '')
    );

    exit;
}


// Get patients from database
if ($search !== '') {

    $search_value = '%' . $search . '%';

    $stmt = $conn->prepare(
        "SELECT
            u.id,
            u.full_name,
            u.email,
            u.phone,
            u.gender,
            u.date_of_birth,
            u.created_at,
            COUNT(a.id) AS appointment_count

         FROM users u

         LEFT JOIN appointments a
         ON a.patient_id = u.id

         WHERE u.role = 'patient'
         AND (u.full_name LIKE ? OR u.email LIKE ?)

         GROUP BY
            u.id,
            u.full_name,
            u.email,
            u.phone,
            u.gender,
            u.date_of_birth,
            u.created_at

         ORDER BY u.created_at DESC"
    );

    $stmt->bind_param('ss', $search_value, $search_value);
    $stmt->execute();

    $patients = $stmt->get_result();

} else {

    $patients = $conn->query(
        "SELECT
            u.id,
            u.full_name,
            u.email,
            u.phone,
            u.gender,
            u.date_of_birth,
            u.created_at,
            COUNT(a.id) AS appointment_count

         FROM users u

         LEFT JOIN appointments a
         ON a.patient_id = u.id

         WHERE u.role = 'patient'

         GROUP BY
            u.id,
            u.full_name,
            u.email,
            u.phone,
            u.gender,
            u.date_of_birth,
            u.created_at

         ORDER BY u.created_at DESC"
    );
}


// Load shared header
require 'includes/header.php';

?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">

    <h2 class="mb-0">Patients</h2>

    <form method="GET" action="admin_patients.php" class="d-flex gap-2">

        <input
            class="form-control"
            type="search"
            name="search"
            placeholder="Search name or email"
            value="<?= e($search) ?>"
        >

        <button class="btn btn-outline-primary" type="submit">
            Search
        </button>

        <?php if ($search !== ''): ?>

            <a class="btn btn-outline-secondary" href="admin_patients.php">
                Clear
            </a>

        <?php endif; ?>

    </form>

</div>


<?php show_flash(); ?>


<div class="table-responsive">

    <table class="table table-striped align-middle">

        <thead class="table-dark">

            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Gender</th>
                <th>Date of birth</th>
                <th>Appointments</th>
                <th>Joined</th>
                <th>Action</th>
            </tr>

        </thead>

        <tbody>

            <?php if ($patients && $patients->num_rows > 0): ?>

                <?php while ($patient = $patients->fetch_assoc()): ?>

                    <tr>

                        <td><?= e($patient['full_name']) ?></td>

                        <td><?= e($patient['email']) ?></td>

                        <td><?= e($patient['phone']) ?></td>

                        <td>
                            <?= e(ucfirst($patient['gender'] ?? '')) ?>
                        </td>

                        <td>
                            <?= e($patient['date_of_birth'] ?? '—') ?>
                        </td>

                        <td>
                            <?= (int) $patient['appointment_count'] ?>
                        </td>

                        <td>
                            <?= e(date('d M Y', strtotime($patient['created_at']))) ?>
                        </td>

                        <td>

                            <form
                                method="POST"
                                action="admin_patients.php<?= $search !== '' ? '?search=' . urlencode($search) : '' ?>"
                                class="d-inline"
                                onsubmit="return confirm('Delete this patient? Their appointments will also be deleted.');"
                            >

                                <input
                                    type="hidden"
                                    name="delete_id"
                                    value="<?= (int) $patient['id'] ?>"
                                >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= e($_SESSION['csrf_token']) ?>"
                                >

                                <button
                                    class="btn btn-sm btn-danger"
                                    type="submit"
                                >
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8" class="text-center text-muted">
                        No patients found.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>


<?php require 'includes/footer.php'; ?>
