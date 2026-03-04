<?php $pageTitle = 'Manage Quotes'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>💬 Quote Manager</h1>
        <a href="index.php?page=admin" class="btn btn-outline">← Back to Dashboard</a>
    </div>

    <!-- Add / Edit Quote Form -->
    <div class="card" id="quoteForm">
        <div class="card-header">
            <h2><?= isset($editQuote) ? '✏️ Edit Quote' : '➕ Add New Quote' ?></h2>
        </div>
        <form method="POST" action="index.php?page=<?= isset($editQuote) ? 'admin/quote/edit' : 'admin/quotes' ?>">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <?php if (isset($editQuote)): ?>
                <input type="hidden" name="id" value="<?= (int)$editQuote['id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="content">Quote Content</label>
                <textarea id="content" name="content" rows="3" required placeholder="Enter the motivational quote..."><?= isset($editQuote) ? e($editQuote['content']) : '' ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group flex-1">
                    <label for="author">Author</label>
                    <input type="text" id="author" name="author" placeholder="Anonymous" value="<?= isset($editQuote) ? e($editQuote['author']) : '' ?>">
                </div>
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" <?= (isset($editQuote) && $editQuote['is_active']) || !isset($editQuote) ? 'checked' : '' ?>>
                        <span>Active</span>
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?= isset($editQuote) ? 'Update Quote' : 'Add Quote' ?>
                </button>
                <?php if (isset($editQuote)): ?>
                    <a href="index.php?page=admin/quotes" class="btn btn-outline">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Quotes List -->
    <div class="card">
        <div class="card-header">
            <h2>📚 All Quotes (<?= count($quotes) ?>)</h2>
        </div>
        <div class="table-responsive">
            <table class="data-table" id="quotesTable">
                <thead>
                    <tr>
                        <th>Quote</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($quotes)): ?>
                        <tr>
                            <td colspan="5" class="empty-state">No quotes yet. Add your first quote above!</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($quotes as $q): ?>
                            <tr>
                                <td class="quote-cell"><?= e(mb_strimwidth($q['content'], 0, 80, '...')) ?></td>
                                <td><?= e($q['author']) ?></td>
                                <td>
                                    <span class="status-badge <?= $q['is_active'] ? 'status-active' : 'status-inactive' ?>">
                                        <?= $q['is_active'] ? 'Active' : 'Inactive' ?>
                                    </span>
                                </td>
                                <td><?= date('M d, Y', strtotime($q['updated_at'])) ?></td>
                                <td class="actions-cell">
                                    <a href="index.php?page=admin/quote/toggle&id=<?= $q['id'] ?>" class="btn btn-sm btn-outline" title="Toggle">
                                        <?= $q['is_active'] ? '🔴 Disable' : '🟢 Enable' ?>
                                    </a>
                                    <a href="index.php?page=admin/quote/edit&id=<?= $q['id'] ?>" class="btn btn-sm btn-outline" title="Edit">✏️</a>
                                    <a href="index.php?page=admin/quote/delete&id=<?= $q['id'] ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Delete this quote?')">🗑️</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>