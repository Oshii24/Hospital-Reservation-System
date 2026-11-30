
<?php
// Home page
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

    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 border-primary card-hover">
            <div class="card-body">
                <h5 class="card-title text-primary">
                    <?= $language === 'ar' ? 'أمراض القلب' : 'Cardiology' ?>
                </h5>
                <p class="card-text"><?= $lang['heart_care'] ?></p>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 border-primary card-hover">
            <div class="card-body">
                <h5 class="card-title text-primary">
                    <?= $language === 'ar' ? 'الطب العام' : 'General Medicine' ?>
                </h5>
                <p class="card-text"><?= $lang['general_care'] ?></p>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 border-primary card-hover">
            <div class="card-body">
                <h5 class="card-title text-primary">
                    <?= $language === 'ar' ? 'جراحة العظام' : 'Orthopedics' ?>
                </h5>
                <p class="card-text"><?= $lang['bone_care'] ?></p>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 border-primary card-hover">
            <div class="card-body">
                <h5 class="card-title text-primary">
                    <?= $language === 'ar' ? 'طب الأطفال' : 'Pediatrics' ?>
                </h5>
                <p class="card-text"><?= $lang['children_care'] ?></p>
            </div>
        </div>
    </div>

</div>

<?php require 'includes/footer.php'; ?>
