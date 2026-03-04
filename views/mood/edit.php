<?php $pageTitle = 'Edit Mood Entry'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>✏️ Edit Mood Entry</h1>
        <a href="index.php?page=mood/history" class="btn btn-outline">← Back to History</a>
    </div>

    <div class="card">
        <form method="POST" action="index.php?page=mood/edit" class="mood-edit-form">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <input type="hidden" name="id" value="<?= (int)$log['id'] ?>">
            <input type="hidden" name="mood_level" id="moodLevelInput" value="<?= (int)$log['mood_level'] ?>">

            <div class="form-group">
                <label>How were you feeling?</label>
                <div class="emoji-grid">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <button type="button" class="emoji-btn <?= $log['mood_level'] == $i ? 'selected' : '' ?>" data-mood="<?= $i ?>">
                            <span class="emoji"><?= moodEmoji($i) ?></span>
                            <span class="emoji-label"><?= moodLabel($i) ?></span>
                        </button>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="form-group slider-group">
                <label for="intensity">Intensity Level: <span id="intensityValue" class="intensity-value"><?= (int)$log['intensity'] ?></span>/10</label>
                <input type="range" id="intensity" name="intensity" min="1" max="10" value="<?= (int)$log['intensity'] ?>" class="slider">
            </div>

            <div class="form-group">
                <label>Context Tags</label>
                <?php $selectedTags = array_map('trim', explode(',', $log['tags'] ?? '')); ?>
                <div class="tag-grid">
                    <?php foreach ($availableTags as $tag): ?>
                        <label class="tag-pill">
                            <input type="checkbox" name="tags[]" value="<?= e($tag) ?>" <?= in_array($tag, $selectedTags) ? 'checked' : '' ?>>
                            <span class="tag-text">#<?= e($tag) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-group">
                <label for="note">Reflective Note</label>
                <textarea id="note" name="note" rows="4"><?= e($log['note'] ?? '') ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="index.php?page=mood/history" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script src="assets/js/app.js"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>