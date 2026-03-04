<?php

/**
 * MoodMate - Mood Controller
 * CRUD for mood log entries, streak management.
 */

class MoodController
{
    /**
     * Store a new mood log entry.
     */
    public static function store(PDO $pdo): void
    {
        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('dashboard');
        }

        $userId    = currentUserId();
        $moodLevel = (int) ($_POST['mood_level'] ?? 3);
        $intensity = (int) ($_POST['intensity'] ?? 5);
        $note      = trim($_POST['note'] ?? '');
        $tags      = $_POST['tags'] ?? [];

        // Validate
        $moodLevel = max(1, min(5, $moodLevel));
        $intensity = max(1, min(10, $intensity));
        $tagsStr   = is_array($tags) ? implode(',', array_map('trim', $tags)) : '';

        // Insert mood log
        $stmt = $pdo->prepare("
            INSERT INTO mood_logs (user_id, mood_level, intensity, note, tags, log_date) 
            VALUES (?, ?, ?, ?, ?, CURDATE())
        ");
        $stmt->execute([$userId, $moodLevel, $intensity, $note, $tagsStr]);

        // Update streak
        self::updateStreak($pdo, $userId);

        setFlash('success', 'Mood logged successfully! Keep it up! 🎉');
        redirect('dashboard');
    }

    /**
     * Show mood history.
     */
    public static function history(PDO $pdo): void
    {
        $userId = currentUserId();

        $page  = max(1, (int) ($_GET['p'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        // Total count
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM mood_logs WHERE user_id = ?");
        $stmt->execute([$userId]);
        $total = $stmt->fetchColumn();
        $totalPages = max(1, ceil($total / $limit));

        // Fetch logs
        $stmt = $pdo->prepare("
            SELECT * FROM mood_logs 
            WHERE user_id = ? 
            ORDER BY log_date DESC 
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$userId, $limit, $offset]);
        $logs = $stmt->fetchAll();

        require __DIR__ . '/../views/mood/history.php';
    }

    /**
     * Show edit form for a mood entry.
     */
    public static function edit(PDO $pdo): void
    {
        $id     = (int) ($_GET['id'] ?? 0);
        $userId = currentUserId();

        $stmt = $pdo->prepare("SELECT * FROM mood_logs WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);
        $log = $stmt->fetch();

        if (!$log) {
            setFlash('error', 'Entry not found.');
            redirect('mood/history');
        }

        $availableTags = ['Work', 'Sleep', 'Exercise', 'Family', 'Social', 'Health', 'Study', 'Hobbies', 'Finance', 'Travel'];

        require __DIR__ . '/../views/mood/edit.php';
    }

    /**
     * Update a mood entry.
     */
    public static function update(PDO $pdo): void
    {
        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('mood/history');
        }

        $id        = (int) ($_POST['id'] ?? 0);
        $userId    = currentUserId();
        $moodLevel = max(1, min(5, (int) ($_POST['mood_level'] ?? 3)));
        $intensity = max(1, min(10, (int) ($_POST['intensity'] ?? 5)));
        $note      = trim($_POST['note'] ?? '');
        $tags      = $_POST['tags'] ?? [];
        $tagsStr   = is_array($tags) ? implode(',', array_map('trim', $tags)) : '';

        $stmt = $pdo->prepare("
            UPDATE mood_logs 
            SET mood_level = ?, intensity = ?, note = ?, tags = ? 
            WHERE id = ? AND user_id = ?
        ");
        $stmt->execute([$moodLevel, $intensity, $note, $tagsStr, $id, $userId]);

        setFlash('success', 'Entry updated successfully!');
        redirect('mood/history');
    }

    /**
     * Delete a mood entry.
     */
    public static function delete(PDO $pdo): void
    {
        $id     = (int) ($_GET['id'] ?? 0);
        $userId = currentUserId();

        $stmt = $pdo->prepare("DELETE FROM mood_logs WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);

        setFlash('success', 'Entry deleted.');
        redirect('mood/history');
    }

    /**
     * Update the user's streak based on log dates.
     */
    private static function updateStreak(PDO $pdo, int $userId): void
    {
        $stmt = $pdo->prepare("SELECT last_log_date, current_streak FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        $today    = date('Y-m-d');
        $lastLog  = $user['last_log_date'];
        $streak   = (int) $user['current_streak'];

        if ($lastLog === $today) {
            // Already logged today, no change
            return;
        }

        $yesterday = date('Y-m-d', strtotime('-1 day'));

        if ($lastLog === $yesterday) {
            // Consecutive day — increment streak
            $streak++;
        } else {
            // Streak broken — reset to 1
            $streak = 1;
        }

        $stmt = $pdo->prepare("UPDATE users SET current_streak = ?, last_log_date = ? WHERE id = ?");
        $stmt->execute([$streak, $today, $userId]);

        // Update session
        $_SESSION['streak'] = $streak;
    }
}
