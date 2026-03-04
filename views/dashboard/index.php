<?php $pageTitle = 'Dashboard'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="dashboard-container">
    <!-- Welcome Bar -->
    <div class="welcome-bar">
        <div class="welcome-left">
            <h1>Hey, <?= e(currentUsername()) ?>! 👋</h1>
            <p class="welcome-sub">How are you feeling today?</p>
        </div>
        <div class="welcome-right">
            <div class="streak-badge <?= $streak >= 5 ? 'streak-fire' : '' ?>">
                <span class="streak-icon">🔥</span>
                <span class="streak-count"><?= (int)$streak ?></span>
                <span class="streak-label">Day Streak</span>
            </div>
        </div>
    </div>

    <!-- Quick-Log Section -->
    <?php if (!$loggedToday): ?>
        <section class="card quick-log-card" id="quickLog">
            <div class="card-header">
                <h2>✨ Quick Mood Check-In</h2>
            </div>
            <form method="POST" action="index.php?page=mood/log" id="moodForm">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="mood_level" id="moodLevelInput" value="">

                <!-- Emoji Grid -->
                <div class="emoji-grid">
                    <button type="button" class="emoji-btn" data-mood="1" title="Awful">
                        <span class="emoji">😢</span>
                        <span class="emoji-label">Awful</span>
                    </button>
                    <button type="button" class="emoji-btn" data-mood="2" title="Bad">
                        <span class="emoji">😟</span>
                        <span class="emoji-label">Bad</span>
                    </button>
                    <button type="button" class="emoji-btn" data-mood="3" title="Okay">
                        <span class="emoji">😐</span>
                        <span class="emoji-label">Okay</span>
                    </button>
                    <button type="button" class="emoji-btn" data-mood="4" title="Good">
                        <span class="emoji">😊</span>
                        <span class="emoji-label">Good</span>
                    </button>
                    <button type="button" class="emoji-btn" data-mood="5" title="Great">
                        <span class="emoji">😄</span>
                        <span class="emoji-label">Great</span>
                    </button>
                </div>

                <!-- Intensity Slider -->
                <div class="form-group slider-group">
                    <label for="intensity">Intensity Level: <span id="intensityValue" class="intensity-value">5</span>/10</label>
                    <input type="range" id="intensity" name="intensity" min="1" max="10" value="5" class="slider">
                </div>

                <!-- Context Tags -->
                <div class="form-group">
                    <label>Context Tags</label>
                    <div class="tag-grid">
                        <?php foreach ($availableTags as $tag): ?>
                            <label class="tag-pill">
                                <input type="checkbox" name="tags[]" value="<?= e($tag) ?>">
                                <span class="tag-text">#<?= e($tag) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Reflective Note -->
                <div class="form-group">
                    <label for="note">Reflective Note <span class="optional">(optional)</span></label>
                    <textarea id="note" name="note" rows="3" placeholder="What's on your mind today..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-full" id="submitMood" disabled>
                    Log My Mood
                    <span class="btn-arrow">→</span>
                </button>
            </form>
        </section>
    <?php else: ?>
        <div class="card logged-today-card">
            <div class="logged-today">
                <span class="check-icon">✅</span>
                <div>
                    <h3>You've already logged today!</h3>
                    <p>Great job keeping your streak going. Come back tomorrow!</p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Insights Row -->
    <div class="insights-row">
        <section class="card insight-card">
            <div class="card-header">
                <h2>📅 Mood Calendar</h2>
            </div>
            <div class="calendar-container" id="moodCalendar">
                <?php
                // Build heatmap data
                $heatmapData = [];
                foreach ($monthData as $d) {
                    $heatmapData[$d['log_date']] = (int) $d['mood_level'];
                }

                // Calendar calculations
                $firstDay = new DateTime("$calYear-$calMonth-01");
                $daysInMonth = (int) $firstDay->format('t');
                $startDow = (int) $firstDay->format('w'); // 0=Sun, 6=Sat
                $monthName = $firstDay->format('F Y');
                $today = date('Y-m-d');

                // Prev/Next month links
                $prevMonth = $calMonth - 1;
                $prevYear  = $calYear;
                if ($prevMonth < 1) {
                    $prevMonth = 12;
                    $prevYear--;
                }
                $nextMonth = $calMonth + 1;
                $nextYear  = $calYear;
                if ($nextMonth > 12) {
                    $nextMonth = 1;
                    $nextYear++;
                }

                $isCurrentMonth = ($calYear == (int)date('Y') && $calMonth == (int)date('n'));
                ?>

                <!-- Month Navigation -->
                <div class="calendar-nav">
                    <a href="index.php?page=dashboard&calMonth=<?= $prevMonth ?>&calYear=<?= $prevYear ?>" class="cal-nav-btn" title="Previous month">‹</a>
                    <span class="cal-month-label"><?= $monthName ?></span>
                    <?php if (!$isCurrentMonth): ?>
                        <a href="index.php?page=dashboard&calMonth=<?= $nextMonth ?>&calYear=<?= $nextYear ?>" class="cal-nav-btn" title="Next month">›</a>
                    <?php else: ?>
                        <span class="cal-nav-btn cal-nav-disabled">›</span>
                    <?php endif; ?>
                </div>

                <!-- Day-of-week headers -->
                <div class="calendar-grid">
                    <div class="cal-dow-header">Sun</div>
                    <div class="cal-dow-header">Mon</div>
                    <div class="cal-dow-header">Tue</div>
                    <div class="cal-dow-header">Wed</div>
                    <div class="cal-dow-header">Thu</div>
                    <div class="cal-dow-header">Fri</div>
                    <div class="cal-dow-header">Sat</div>

                    <!-- Empty cells for days before the 1st -->
                    <?php for ($i = 0; $i < $startDow; $i++): ?>
                        <div class="cal-cell cal-empty"></div>
                    <?php endfor; ?>

                    <!-- Day cells -->
                    <?php for ($day = 1; $day <= $daysInMonth; $day++):
                        $dateStr = sprintf('%04d-%02d-%02d', $calYear, $calMonth, $day);
                        $mood    = $heatmapData[$dateStr] ?? 0;
                        $color   = $mood > 0 ? moodColor($mood) : 'var(--heatmap-empty)';
                        $label   = $mood > 0 ? moodLabel($mood) : 'No log';
                        $isToday = ($dateStr === $today);
                        $emoji   = $mood > 0 ? moodEmoji($mood) : '';
                    ?>
                        <div class="cal-cell <?= $isToday ? 'cal-today' : '' ?> <?= $mood > 0 ? 'cal-has-mood' : '' ?>"
                            style="background-color: <?= $color ?>"
                            title="<?= date('M d', strtotime($dateStr)) ?>: <?= $label ?>">
                            <span class="cal-day-num"><?= $day ?></span>
                            <?php if ($emoji): ?>
                                <span class="cal-emoji"><?= $emoji ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>

                <!-- Legend -->
                <div class="heatmap-legend">
                    <span>😢 Awful</span>
                    <span>😟 Bad</span>
                    <span>😐 Okay</span>
                    <span>😊 Good</span>
                    <span>😄 Great</span>
                </div>
            </div>
        </section>

        <!-- Trend Chart -->
        <section class="card insight-card">
            <div class="card-header">
                <h2>📈 Mood Trend</h2>
                <div class="chart-controls">
                    <button class="btn btn-sm btn-outline active" data-range="7">7 Days</button>
                    <button class="btn btn-sm btn-outline" data-range="30">30 Days</button>
                </div>
            </div>
            <div class="chart-wrapper">
                <canvas id="moodTrendChart"></canvas>
            </div>
        </section>
    </div>

    <!-- Smart Row -->
    <div class="smart-row">
        <!-- Word Cloud -->
        <section class="card insight-card">
            <div class="card-header">
                <h2>☁️ Tag Cloud</h2>
            </div>
            <div class="wordcloud-container" id="wordCloud">
                <?php if (!empty($tagFrequency)):
                    $maxFreq = max($tagFrequency);
                    foreach ($tagFrequency as $tag => $freq):
                        $size = max(0.8, min(2.5, ($freq / $maxFreq) * 2.5));
                        $opacity = max(0.5, $freq / $maxFreq);
                ?>
                        <span class="cloud-tag" style="font-size: <?= $size ?>rem; opacity: <?= $opacity ?>">
                            #<?= e($tag) ?>
                        </span>
                    <?php endforeach;
                else: ?>
                    <p class="empty-state">Log moods with tags to see your word cloud!</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- Trigger Analysis -->
        <section class="card insight-card">
            <div class="card-header">
                <h2>🧪 Smart Insights</h2>
            </div>
            <div class="insights-list">
                <?php if (!empty($triggerInsights)): ?>
                    <?php foreach ($triggerInsights as $insight): ?>
                        <div class="insight-item <?= $insight['diff'] > 0 ? 'insight-positive' : 'insight-negative' ?>">
                            <span class="insight-icon"><?= $insight['diff'] > 0 ? '📈' : '📉' ?></span>
                            <p><?= e($insight['text']) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-state">Keep logging moods with tags to unlock personalized insights!</p>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <!-- Inspiration Corner -->
    <section class="card inspiration-card">
        <?php if ($crisisMode): ?>
            <div class="crisis-section">
                <div class="crisis-header">
                    <span class="crisis-icon">💙</span>
                    <h2>We Care About You</h2>
                </div>
                <p>We noticed you've been going through a tough time. You're not alone — help is available.</p>
                <div class="crisis-resources">
                    <a href="https://www.opencounseling.com/hotlines-ph" class="crisis-link" target="_blank">
                        <span>📞</span> Crisis Hotline Philippines
                    </a>
                    <a href="https://findahelpline.com/" class="crisis-link" target="_blank">
                        <span>🌍</span> Find a Helpline Near You
                    </a>
                    <a href="https://www.who.int/health-topics/mental-health" class="crisis-link" target="_blank">
                        <span>📖</span> Mental Health Resources (WHO)
                    </a>
                </div>
            </div>
        <?php elseif ($quote): ?>
            <div class="quote-section">
                <span class="quote-icon">💡</span>
                <blockquote class="quote-text">"<?= e($quote['content']) ?>"</blockquote>
                <cite class="quote-author">— <?= e($quote['author']) ?></cite>
            </div>
        <?php else: ?>
            <div class="quote-section">
                <span class="quote-icon">💡</span>
                <p class="empty-state">No quotes available yet. Check back soon!</p>
            </div>
        <?php endif; ?>
    </section>
</div>

<!-- Pass data to JS -->
<script>
    window.moodChartData = <?= json_encode($monthData) ?>;
</script>
<script src="assets/js/charts.js"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>