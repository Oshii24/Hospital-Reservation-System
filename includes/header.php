<?php

// Load the central language system
require_once __DIR__ . '/language.php';

// User information
$nav_role = $_SESSION['role'] ?? null;
$nav_name = $_SESSION['full_name'] ?? '';
$current_page = basename($_SERVER['PHP_SELF']);

// Tab icon (favicon): the small picture in the browser tab changes with who is looking
//   hospital_shi1.png = admin logo (tools)      hospital_shi2.png = pharmacy (pills)
//   hospital_shi3.png = general medicine        hospital_shi4.png = cardiology (heart)
//   hospital_shi5.png = hospital logo (red cross)
$tab_icon = 'hospital_shi5.png';                 // visitors: the hospital logo

if ($nav_role === 'admin') {
    $tab_icon = 'hospital_shi1.png';             // admins: the admin logo
} elseif ($nav_role === 'patient') {
    $tab_icon = 'hospital_shi2.png';             // patients: pharmacy
} elseif ($nav_role === 'doctor') {
    // Doctors see the icon of their own department
    require_once __DIR__ . '/db.php';
    $stmt = $conn->prepare(
        'SELECT dep.name FROM doctors d
         LEFT JOIN departments dep ON d.department_id = dep.id
         WHERE d.user_id = ?'
    );
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $dept = $stmt->get_result()->fetch_assoc()['name'] ?? '';

    if ($dept === 'Cardiology') {
        $tab_icon = 'hospital_shi4.png';         // heart
    } elseif ($dept === 'General Medicine') {
        $tab_icon = 'hospital_shi3.png';         // general medicine
    }                                            // other departments keep the hospital logo
}

// Navigation link function
function nav_link($file, $label)
{
    global $current_page;

    $active = ($file === $current_page) ? ' active' : '';

    echo '<li class="nav-item">
            <a class="nav-link' . $active . '" href="' . htmlspecialchars($file) . '">'
            . htmlspecialchars($label) .
            '</a>
          </li>';
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>" dir="<?= $direction ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($page_title ?? 'Home') ?> | City Hospital</title>

    <!-- Tab icon, chosen at the top of this file -->
    <link rel="icon" type="image/png" href="icons/<?= $tab_icon ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            &#127973; City Hospital
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="mainNav">

            <ul class="navbar-nav ms-auto">

                <?php

                // Admin navigation
                if ($nav_role === 'admin') {

                    nav_link('admin_dashboard.php', $lang['dashboard']);
                    nav_link('admin_doctors.php', $lang['doctors']);
                    nav_link('admin_departments.php', $lang['departments']);
                    nav_link('admin_patients.php', $lang['patients']);

                // Doctor navigation
                } elseif ($nav_role === 'doctor') {

                    nav_link('doctor_dashboard.php', $lang['my_appointments']);

                // Patient navigation
                } elseif ($nav_role === 'patient') {

                    nav_link('patient_dashboard.php', $lang['my_appointments']);

                }

                // Logged-in users
                if ($nav_role) {

                    nav_link('profile.php', $lang['profile']);
                    nav_link('logout.php', $lang['logout'] . ' (' . $nav_name . ')');

                } else {

                    // Visitors
                    nav_link('index.php', $lang['home']);
                    nav_link('login.php', $lang['login']);
                    nav_link('register.php', $lang['register']);

                }

                ?>

            </ul>

            <!-- Language selector -->
            <div class="dropdown ms-3">

                <button class="btn btn-outline-light dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown">

                    <?= htmlspecialchars($lang['language']) ?>

                </button>

                <ul class="dropdown-menu">

                    <li>
                        <a class="dropdown-item"
                           href="<?= htmlspecialchars($current_page) ?>?lang=en">
                            English
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item"
                           href="<?= htmlspecialchars($current_page) ?>?lang=ar">
                            العربية
                        </a>
                    </li>

                </ul>

            </div>

            <!-- Dark mode -->
            <button id="themeToggle" class="btn btn-outline-light ms-3">
                🌙 Dark Mode
            </button>

        </div>

    </div>

</nav>

<main class="container py-4 flex-grow-1">

<?php

// Display flash messages
if (function_exists('show_flash')) {
    show_flash();
}

?>