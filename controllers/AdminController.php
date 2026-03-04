<?php

/**
 * MoodMate - Admin Controller
 * Admin dashboard, user management, community pulse.
 */

class AdminController
{
    /**
     * Admin Dashboard — metrics and community pulse.
     */
    public static function dashboard(PDO $pdo): void
    {
        // Metrics
        $totalUsers  = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
        $logsToday   = $pdo->query("SELECT COUNT(*) FROM mood_logs WHERE log_date = CURDATE()")->fetchColumn();
        $activeQuotes = $pdo->query("SELECT COUNT(*) FROM quotes WHERE is_active = 1")->fetchColumn();
        $totalLogs   = $pdo->query("SELECT COUNT(*) FROM mood_logs")->fetchColumn();

        // Average mood today
        $avgMood = $pdo->query("SELECT ROUND(AVG(mood_level), 1) FROM mood_logs WHERE log_date = CURDATE()")->fetchColumn();
        $avgMood = $avgMood ?: 'N/A';

        // Community Pulse — mood distribution (last 7 days)
        $stmt = $pdo->query("
            SELECT mood_level, COUNT(*) as count 
            FROM mood_logs 
            WHERE log_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            GROUP BY mood_level 
            ORDER BY mood_level
        ");
        $moodDistribution = $stmt->fetchAll();

        // Daily average mood (last 30 days) for trend chart
        $stmt = $pdo->query("
            SELECT log_date, ROUND(AVG(mood_level), 1) as avg_mood, COUNT(*) as log_count
            FROM mood_logs 
            WHERE log_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            GROUP BY log_date 
            ORDER BY log_date
        ");
        $dailyAverage = $stmt->fetchAll();

        // Quote of the Day
        $quote = $pdo->query("SELECT * FROM quotes WHERE is_active = 1 ORDER BY RAND() LIMIT 1")->fetch();

        require __DIR__ . '/../views/admin/dashboard.php';
    }

    /**
     * User Management.
     */
    public static function users(PDO $pdo): void
    {
        $stmt = $pdo->query("
            SELECT u.*, 
                   (SELECT COUNT(*) FROM mood_logs WHERE user_id = u.id) as log_count,
                   (SELECT MAX(log_date) FROM mood_logs WHERE user_id = u.id) as latest_log
            FROM users u 
            WHERE u.role = 'user'
            ORDER BY u.created_at DESC
        ");
        $users = $stmt->fetchAll();

        require __DIR__ . '/../views/admin/users.php';
    }

    /**
     * Toggle user active/inactive.
     */
    public static function toggleUser(PDO $pdo): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        $stmt = $pdo->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ? AND role = 'user'");
        $stmt->execute([$id]);

        setFlash('success', 'User status updated.');
        redirect('admin/users');
    }

    /**
     * API: Community Pulse data as JSON.
     */
    public static function communityPulse(PDO $pdo): void
    {
        $stmt = $pdo->query("
            SELECT log_date, ROUND(AVG(mood_level), 1) as avg_mood, COUNT(*) as log_count
            FROM mood_logs 
            WHERE log_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            GROUP BY log_date 
            ORDER BY log_date
        ");
        $data = $stmt->fetchAll();

        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
