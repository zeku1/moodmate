<?php

/**
 * MoodMate - Auth Controller
 * Handles login, registration, and logout.
 */

class AuthController
{
    public static function showLogin(): void
    {
        if (isLoggedIn()) redirect('dashboard');
        require __DIR__ . '/../views/auth/login.php';
    }

    public static function login(PDO $pdo): void
    {
        if (!validateCsrf()) {
            setFlash('error', 'Invalid request. Please try again.');
            redirect('login');
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            setFlash('error', 'Please fill in all fields.');
            redirect('login');
        }

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND is_active = 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            setFlash('error', 'Invalid username or password.');
            redirect('login');
        }

        // Set session variables
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        setFlash('success', 'Welcome back, ' . $user['username'] . '!');
        redirect('dashboard');
    }

    public static function showRegister(): void
    {
        if (isLoggedIn()) redirect('dashboard');
        require __DIR__ . '/../views/auth/register.php';
    }

    public static function register(PDO $pdo): void
    {
        if (!validateCsrf()) {
            setFlash('error', 'Invalid request. Please try again.');
            redirect('register');
        }

        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['password_confirm'] ?? '';

        // Validation
        if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
            setFlash('error', 'All fields are required.');
            redirect('register');
        }

        if (strlen($username) < 3 || strlen($username) > 50) {
            setFlash('error', 'Username must be between 3 and 50 characters.');
            redirect('register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Please enter a valid email address.');
            redirect('register');
        }

        if (strlen($password) < 6) {
            setFlash('error', 'Password must be at least 6 characters.');
            redirect('register');
        }

        if ($password !== $confirm) {
            setFlash('error', 'Passwords do not match.');
            redirect('register');
        }

        // Check uniqueness
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            setFlash('error', 'Username or email already exists.');
            redirect('register');
        }

        // Insert user
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, 'user')");
        $stmt->execute([$username, $email, $hash]);

        setFlash('success', 'Account created! Please log in.');
        redirect('login');
    }

    public static function logout(): void
    {
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }
}
