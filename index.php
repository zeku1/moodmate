<?php

/**
 * MoodMate - Front Controller / Router
 * All requests go through this file.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

// Load controllers
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/MoodController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/QuoteController.php';

// Get the requested page
$page = $_GET['page'] ?? '';

// If not logged in and not on an auth page, redirect to login
if (!isLoggedIn() && !in_array($page, ['login', 'register'])) {
    redirect('login');
}

// If logged in and on login/register page, redirect to dashboard
if (isLoggedIn() && in_array($page, ['login', 'register', ''])) {
    redirect('dashboard');
}

// Route the request
switch ($page) {
    // ------ Auth Routes ------
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AuthController::login($pdo);
        } else {
            AuthController::showLogin();
        }
        break;

    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AuthController::register($pdo);
        } else {
            AuthController::showRegister();
        }
        break;

    case 'logout':
        AuthController::logout();
        break;

    // ------ User Dashboard ------
    case 'dashboard':
        requireAuth();
        if (isAdmin()) {
            AdminController::dashboard($pdo);
        } else {
            DashboardController::index($pdo);
        }
        break;

    // ------ Mood Routes ------
    case 'mood/log':
        requireAuth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            MoodController::store($pdo);
        }
        break;

    case 'mood/history':
        requireAuth();
        MoodController::history($pdo);
        break;

    case 'mood/edit':
        requireAuth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            MoodController::update($pdo);
        } else {
            MoodController::edit($pdo);
        }
        break;

    case 'mood/delete':
        requireAuth();
        MoodController::delete($pdo);
        break;

    // ------ Admin Routes ------
    case 'admin':
        requireAdmin();
        AdminController::dashboard($pdo);
        break;

    case 'admin/users':
        requireAdmin();
        AdminController::users($pdo);
        break;

    case 'admin/user/toggle':
        requireAdmin();
        AdminController::toggleUser($pdo);
        break;

    case 'admin/quotes':
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            QuoteController::store($pdo);
        } else {
            QuoteController::index($pdo);
        }
        break;

    case 'admin/quote/edit':
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            QuoteController::update($pdo);
        } else {
            QuoteController::edit($pdo);
        }
        break;

    case 'admin/quote/delete':
        requireAdmin();
        QuoteController::delete($pdo);
        break;

    case 'admin/quote/toggle':
        requireAdmin();
        QuoteController::toggle($pdo);
        break;

    // ------ API Routes (AJAX) ------
    case 'api/mood-data':
        requireAuth();
        DashboardController::moodData($pdo);
        break;

    case 'api/community-pulse':
        requireAdmin();
        AdminController::communityPulse($pdo);
        break;

    // ------ Default ------
    default:
        if (isLoggedIn()) {
            redirect('dashboard');
        } else {
            redirect('login');
        }
        break;
}
