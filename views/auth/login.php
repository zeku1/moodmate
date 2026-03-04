<?php $pageTitle = 'Login'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <img src="assets/images/moodmatelogo.png" alt="MoodMate" class="auth-logo">
            <h1>Welcome Back</h1>
            <p class="auth-subtitle">Log in to track your mood journey</p>
        </div>

        <form method="POST" action="index.php?page=login" class="auth-form">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrapper">
                    <!-- <span class="input-icon">👤</span> -->
                    <input type="text" id="username" name="username" placeholder="Enter your username" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <!-- <span class="input-icon">🔒</span> -->
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                Sign In
                <span class="btn-arrow">→</span>
            </button>
        </form>

        <div class="auth-footer">
            <p>Don't have an account? <a href="index.php?page=register">Create one</a></p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>