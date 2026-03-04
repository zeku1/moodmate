<?php $pageTitle = 'Mood History'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>📋 Mood History</h1>
        <a href="index.php?page=dashboard" class="btn btn-outline">← Back to Dashboard</a>
    </div>

    <?php if (empty($logs)): ?>
        <div class="card empty-card">
            <div class="empty-state-large">
                <span class="empty-icon">📝</span>
                <h2>No entries yet</h2>
                <p>Start logging your mood from the dashboard!</p>
                <a href="index.php?page=dashboard" class="btn btn-primary">Go to Dashboard</a>
            </div>
        </div>
    <?php else: ?>
        <div class="history-list">
            <?php foreach ($logs as $log): ?>
                <div class="card history-card">
                    <div class="history-left">
                        <div class="history-emoji" style="background-color: <?= moodColor($log['mood_level']) ?>20; border-color: <?= moodColor($log['mood_level']) ?>">
                            <?= moodEmoji($log['mood_level']) ?>
                        </div>
                        <div class="history-info">
                            <div class="history-meta">
                                <span class="history-date"><?= date('F j, Y', strtotime($log['log_date'])) ?></span>
                                <span class="history-mood-label" style="color: <?= moodColor($log['mood_level']) ?>"><?= moodLabel($log['mood_level']) ?></span>
                                <span class="history-intensity">Intensity: <?= (int)$log['intensity'] ?>/10</span>
                            </div>
                            <?php if (!empty($log['note'])): ?>
                                <p class="history-note"><?= e($log['note']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($log['tags'])): ?>
                                <div class="history-tags">
                                    <?php foreach (explode(',', $log['tags']) as $tag): ?>
                                        <span class="tag-badge">#<?= e(trim($tag)) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="history-actions">
                        <a href="index.php?page=mood/edit&id=<?= $log['id'] ?>" class="btn btn-sm btn-outline" title="Edit">✏️ Edit</a>
                        <a href="index.php?page=mood/delete&id=<?= $log['id'] ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this entry?')">🗑️ Delete</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="index.php?page=mood/history&p=<?= $i ?>"
                        class="page-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>