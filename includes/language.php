<?php

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user selected a language
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

// Default language
$language = $_SESSION['lang'] ?? 'en';

// Load the translation file
$lang = require __DIR__ . '/../languages/' . $language . '.php';

// Set page direction
$direction = ($language === 'ar') ? 'rtl' : 'ltr';

// Translation function
function t($key)
{
    global $lang;

    return $lang[$key] ?? $key;
}

?>