<?php
// Home page
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Load every department for the cards below (SELECT)
$departments = $conn->query('SELECT name, description FROM departments ORDER BY name');

$page_title = 'Home';
require 'includes/header.php';
?>

<!-- Welcome box -->
<section class="hero mb-5 text-center">

    <h1 class="display-5 fw-bold">
        <?= $lang['welcome_title'] ?>
    </h1>

    <p class="lead">
        <?= $lang['welcome_text'] ?>
    </p>

    <a href="register.php" class="btn btn-light btn-lg me-2">
        <?= $lang['register_patient'] ?>
    </a>

    <a href="login.php" class="btn btn-outline-light btn-lg">
        <?= $lang['login'] ?>
    </a>

</section>

<!-- Types of users -->
<h2 class="mb-3">
    <?= $lang['who_is_website_for'] ?>
</h2>

<div class="row g-4 mb-5">

    <div class="col-md-4">
        <div class="card h-100 card-hover">
            <div class="card-body">
                <h5 class="card-title">&#129658; <?= $lang['patients'] ?></h5>
                <p class="card-text">
                    <?= $lang['patients_description'] ?>
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 card-hover">
            <div class="card-body">
                <h5 class="card-title">&#129658; <?= $lang['doctors'] ?></h5>
                <p class="card-text">
                    <?= $lang['doctors_description'] ?>
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 card-hover">
            <div class="card-body">
                <h5 class="card-title">&#128736; <?= $language === 'ar' ? 'المسؤولون' : 'Admins' ?></h5>
                <p class="card-text">
                    <?= $lang['admins_description'] ?>
                </p>
            </div>
        </div>
    </div>

</div>

<!-- Departments -->
<h2 class="mb-3">
    <?= $lang['our_departments'] ?>
</h2>

<div class="row g-4">

    <?php if ($departments->num_rows === 0): ?>
        <div class="col-12">
            <div class="alert alert-info"><?= e(t('no_departments')) ?></div>
        </div>
    <?php endif; ?>

    <!-- One card per department in the database -->
    <?php while ($dept = $departments->fetch_assoc()): ?>
        <div class="col-sm-6 col-lg-3">
            <div class="card h-100 border-primary card-hover">
                <div class="card-body">
                    <h5 class="card-title text-primary"><?= e($dept['name']) ?></h5>
                    <p class="card-text"><?= e($dept['description']) ?></p>
                </div>
            </div>
        </div>
    <?php endwhile; ?>

</div>

<?php require 'includes/footer.php'; ?>
