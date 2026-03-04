<?php

/**
 * MoodMate - Helper Functions
 * Authentication, CSRF, sanitization, and utility functions.
 */

/**
 * Check if user is logged in.
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Check if the logged-in user is an admin.
 */
function isAdmin(): bool
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Get current user ID.
 */
function currentUserId(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current username.
 */
function currentUsername(): ?string
{
    return $_SESSION['username'] ?? null;
}

/**
 * Redirect to a given page.
 */
function redirect(string $page): void
{
    header("Location: index.php?page=" . urlencode($page));
    exit;
}

/**
 * Redirect to a URL.
 */
function redirectUrl(string $url): void
{
    header("Location: " . $url);
    exit;
}

/**
 * Generate a CSRF token and store it in session.
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate the CSRF token from a form submission.
 */
function validateCsrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    // Regenerate after validation
    unset($_SESSION['csrf_token']);
    return true;
}

/**
 * Sanitize output for XSS prevention.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Set a flash message.
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get and clear flash message.
 */
function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Require authentication — redirect to login if not logged in.
 */
function requireAuth(): void
{
    if (!isLoggedIn()) {
        setFlash('error', 'Please log in to continue.');
        redirect('login');
    }
}

/**
 * Require admin role.
 */
function requireAdmin(): void
{
    requireAuth();
    if (!isAdmin()) {
        setFlash('error', 'Access denied.');
        redirect('dashboard');
    }
}

/**
 * Get the mood emoji for a mood level (1-5).
 */
function moodEmoji(int $level): string
{
    return match ($level) {
        1 => '😢',  // Awful
        2 => '😟',  // Bad
        3 => '😐',  // Okay
        4 => '😊',  // Good
        5 => '😄',  // Great
        default => '❓',
    };
}

/**
 * Get mood label for a mood level.
 */
function moodLabel(int $level): string
{
    return match ($level) {
        1 => 'Awful',
        2 => 'Bad',
        3 => 'Okay',
        4 => 'Good',
        5 => 'Great',
        default => 'Unknown',
    };
}

/**
 * Get mood color class for a mood level.
 */
function moodColor(int $level): string
{
    return match ($level) {
        1 => '#e74c3c',
        2 => '#e67e22',
        3 => '#f1c40f',
        4 => '#2ecc71',
        5 => '#27ae60',
        default => '#95a5a6',
    };
}
