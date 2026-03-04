<?php $pageTitle = 'Manage Users'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>👥 User Management</h1>
        <a href="index.php?page=admin" class="btn btn-outline">← Back to Dashboard</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="data-table" id="usersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Streak</th>
                        <th>Logs</th>
                        <th>Last Active</th>
                        <th>Joined</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="9" class="empty-state">No users found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $u): ?>
                            <tr class="<?= $u['is_active'] ? '' : 'row-inactive' ?>">
                                <td>#<?= $u['id'] ?></td>
                                <td><strong><?= e($u['username']) ?></strong></td>
                                <td><?= e($u['email']) ?></td>
                                <td>🔥 <?= (int)$u['current_streak'] ?></td>
                                <td><?= (int)$u['log_count'] ?></td>
                                <td><?= $u['latest_log'] ? date('M d, Y', strtotime($u['latest_log'])) : 'Never' ?></td>
                                <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                                <td>
                                    <span class="status-badge <?= $u['is_active'] ? 'status-active' : 'status-inactive' ?>">
                                        <?= $u['is_active'] ? 'Active' : 'Inactive' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="index.php?page=admin/user/toggle&id=<?= $u['id'] ?>"
                                        class="btn btn-sm <?= $u['is_active'] ? 'btn-danger' : 'btn-success' ?>"
                                        onclick="return confirm('<?= $u['is_active'] ? 'Deactivate' : 'Activate' ?> this user?')">
                                        <?= $u['is_active'] ? 'Deactivate' : 'Activate' ?>
                                    </a>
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