<?php $pageTitle = 'Register'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <img src="assets/images/moodmatelogo.png" alt="MoodMate" class="auth-logo">
            <h1>Create Account</h1>
            <p class="auth-subtitle">Start your mood tracking journey today</p>
        </div>

        <form method="POST" action="index.php?page=register" class="auth-form">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrapper">
                    <!-- <span class="input-icon">👤</span> -->
                    <input type="text" id="username" name="username" placeholder="Choose a username" required minlength="3" maxlength="50" autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-wrapper">
                    <!-- <span class="input-icon">📧</span> -->
                    <input type="email" id="email" name="email" placeholder="your@email.com" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <!-- <span class="input-icon">🔒</span> -->
                    <input type="password" id="password" name="password" placeholder="Min. 6 characters" required minlength="6">
                </div>
            </div>

            <div class="form-group">
                <label for="password_confirm">Confirm Password</label>
                <div class="input-wrapper">
                    <!-- <span class="input-icon">🔒</span> -->
                    <input type="password" id="password_confirm" name="password_confirm" placeholder="Repeat your password" required minlength="6">
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                Create Account
                <span class="btn-arrow">→</span>
            </button>
        </form>

        <div class="auth-footer">
            <p>Already have an account? <a href="index.php?page=login">Sign in</a></p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>