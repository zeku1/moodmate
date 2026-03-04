<?php $pageTitle = 'Admin Dashboard'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="dashboard-container admin-dashboard">
    <div class="welcome-bar">
        <div class="welcome-left">
            <h1>Admin Dashboard 🛡️</h1>
            <p class="welcome-sub">Platform overview and management</p>
        </div>
    </div>

    <!-- Metric Cards -->
    <div class="metrics-row">
        <div class="metric-card">
            <div class="metric-icon" style="background: linear-gradient(135deg, #667eea, #764ba2)">👥</div>
            <div class="metric-info">
                <span class="metric-value"><?= (int)$totalUsers ?></span>
                <span class="metric-label">Total Users</span>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon" style="background: linear-gradient(135deg, #f093fb, #f5576c)">📝</div>
            <div class="metric-info">
                <span class="metric-value"><?= (int)$logsToday ?></span>
                <span class="metric-label">Logs Today</span>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe)">💬</div>
            <div class="metric-info">
                <span class="metric-value"><?= (int)$activeQuotes ?></span>
                <span class="metric-label">Active Quotes</span>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon" style="background: linear-gradient(135deg, #43e97b, #38f9d7)">📊</div>
            <div class="metric-info">
                <span class="metric-value"><?= $avgMood ?></span>
                <span class="metric-label">Avg Mood Today</span>
            </div>
        </div>
    </div>

    <!-- Community Pulse -->
    <div class="insights-row">
        <section class="card insight-card">
            <div class="card-header">
                <h2>💓 Community Pulse — Mood Distribution (7 Days)</h2>
            </div>
            <div class="chart-wrapper">
                <canvas id="moodDistChart"></canvas>
            </div>
        </section>

        <section class="card insight-card">
            <div class="card-header">
                <h2>📈 Community Mood Trend (30 Days)</h2>
            </div>
            <div class="chart-wrapper">
                <canvas id="communityTrendChart"></canvas>
            </div>
        </section>
    </div>

    <!-- Quick Links -->
    <div class="admin-links">
        <a href="index.php?page=admin/users" class="card admin-link-card">
            <span class="admin-link-icon">👥</span>
            <h3>Manage Users</h3>
            <p>View and moderate user accounts</p>
        </a>
        <a href="index.php?page=admin/quotes" class="card admin-link-card">
            <span class="admin-link-icon">💬</span>
            <h3>Manage Quotes</h3>
            <p>Create and curate motivational quotes</p>
        </a>
    </div>

    <!-- Inspiration Corner -->
    <?php if ($quote): ?>
        <section class="card inspiration-card">
            <div class="quote-section">
                <span class="quote-icon">💡</span>
                <blockquote class="quote-text">"<?= e($quote['content']) ?>"</blockquote>
                <cite class="quote-author">— <?= e($quote['author']) ?></cite>
            </div>
        </section>
    <?php endif; ?>
</div>

<script>
    window.moodDistribution = <?= json_encode($moodDistribution) ?>;
    window.dailyAverage = <?= json_encode($dailyAverage) ?>;
</script>
<script src="assets/js/charts.js"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>