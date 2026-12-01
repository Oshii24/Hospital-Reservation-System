<?php
// admin_departments.php - add, edit and delete departments
// Uses ALL FOUR database actions: INSERT, SELECT, UPDATE, DELETE.

require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/language.php';

// Only admins may open this page
require_login('admin');

$page_title = t('departments');
$errors = [];

// Values shown in the form (empty = "Add" mode)
$form_id          = 0;
$form_name        = '';
$form_description = '';

// ---------- 1. A form was sent (POST): save or delete ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id     = (int) ($_POST['id'] ?? 0);

    // ----- DELETE -----
    if ($action === 'delete') {
        if ($id > 0) {
            $stmt = $conn->prepare('DELETE FROM departments WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            set_flash(t('department_deleted'));
        }
        header('Location: admin_departments.php');
        exit;
    }

    // ----- SAVE (INSERT when id = 0, UPDATE when id > 0) -----
    if ($action === 'save') {
        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        // Validation
        if (strlen($name) < 2 || strlen($name) > 100) {
            $errors[] = t('department_name_length');
        }
        if (strlen($description) > 500) {
            $errors[] = t('department_description_length');
        }

        // Name must not be used by ANOTHER department
        if (empty($errors)) {
            $stmt = $conn->prepare('SELECT id FROM departments WHERE name = ? AND id <> ?');
            $stmt->bind_param('si', $name, $id);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $errors[] = t('department_name_exists');
            }
            $stmt->close();
        }

        if (empty($errors)) {
            if ($id === 0) {
                $stmt = $conn->prepare('INSERT INTO departments (name, description) VALUES (?, ?)');
                $stmt->bind_param('ss', $name, $description);
                $message = t('department_added');
            } else {
                $stmt = $conn->prepare('UPDATE departments SET name = ?, description = ? WHERE id = ?');
                $stmt->bind_param('ssi', $name, $description, $id);
                $message = t('department_updated');
            }
            $stmt->execute();
            $stmt->close();

            set_flash($message);
            header('Location: admin_departments.php');
            exit;
        }

        // Errors: keep what the admin typed so they can fix it
        $form_id          = $id;
        $form_name        = $name;
        $form_description = $description;
    }
}

// ---------- 2. Opened as ?edit=3: fill the form with that department ----------
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];

    $stmt = $conn->prepare('SELECT id, name, description FROM departments WHERE id = ?');
    $stmt->bind_param('i', $edit_id);
    $stmt->execute();
    $dept = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($dept) {
        $form_id          = (int) $dept['id'];
        $form_name        = $dept['name'];
        $form_description = $dept['description'];
    }
}

// ---------- 3. Load all departments + how many doctors each has (SELECT) ----------
$departments = $conn->query(
    'SELECT d.id, d.name, d.description, COUNT(doc.id) AS doctor_count
     FROM departments d
     LEFT JOIN doctors doc ON doc.department_id = d.id
     GROUP BY d.id, d.name, d.description
     ORDER BY d.name'
);

$editing = ($form_id > 0);

require 'includes/header.php';
?>

    <h2 class="mb-4"><?= e(t('departments')) ?></h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- ===== Left: Add / Edit form ===== -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5><?= e($editing ? t('edit_department') : t('add_department')) ?></h5>
                    <form method="POST" action="admin_departments.php">
                        <input type="hidden" name="action" value="save">
                        <!-- id = 0 means "new". When editing, it holds the department's id -->
                        <input type="hidden" name="id" value="<?= $form_id ?>">
                        <div class="mb-3">
                            <label class="form-label" for="name"><?= e(t('name')) ?></label>
                            <input class="form-control" id="name" name="name" required minlength="2" maxlength="100"
                                   value="<?= e($form_name) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="description"><?= e(t('description')) ?></label>
                            <textarea class="form-control" id="description" name="description" rows="3" maxlength="500"><?= e($form_description) ?></textarea>
                        </div>
                        <button class="btn btn-primary" type="submit"><?= e($editing ? t('save') : t('add')) ?></button>
                        <?php if ($editing): ?>
                            <a href="admin_departments.php" class="btn btn-outline-secondary"><?= e(t('cancel')) ?></a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- ===== Right: list of departments ===== -->
        <div class="col-lg-8">
            <div class="table-responsive">
                <table class="table table-striped bg-white align-middle">
                    <thead class="table-dark">
                        <tr><th><?= e(t('name')) ?></th><th><?= e(t('description')) ?></th><th><?= e(t('doctors')) ?></th><th></th></tr>
                    </thead>
                    <tbody>
                        <?php if ($departments->num_rows === 0): ?>
                            <tr><td colspan="4" class="text-center text-muted"><?= e(t('no_departments')) ?></td></tr>
                        <?php endif; ?>
                        <?php while ($row = $departments->fetch_assoc()): ?>
                        <tr>
                            <td><?= e($row['name']) ?></td>
                            <td><?= e($row['description']) ?></td>
                            <td><?= (int) $row['doctor_count'] ?></td>
                            <td class="text-nowrap">
                                <a href="admin_departments.php?edit=<?= (int) $row['id'] ?>" class="btn btn-sm btn-outline-primary"><?= e(t('edit')) ?></a>
                                <form method="POST" action="admin_departments.php" class="d-inline"
                                      data-confirm="<?= e(t('delete_department_confirmation')) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                    <button class="btn btn-sm btn-danger" type="submit"><?= e(t('delete')) ?></button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php require 'includes/footer.php'; ?>
