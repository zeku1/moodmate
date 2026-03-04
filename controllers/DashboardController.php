<?php

/**
 * MoodMate - Dashboard Controller
 * Handles the user dashboard with mood data, streaks, insights, and quotes.
 */

class DashboardController
{
    public static function index(PDO $pdo): void
    {
        $userId = currentUserId();

        // Get user info (streak)
        $stmt = $pdo->prepare("SELECT current_streak, last_log_date FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        $streak = $user['current_streak'] ?? 0;

        // Get today's log (to check if already logged)
        $stmt = $pdo->prepare("SELECT id FROM mood_logs WHERE user_id = ? AND log_date = CURDATE()");
        $stmt->execute([$userId]);
        $loggedToday = $stmt->fetch() ? true : false;

        // Get recent logs (last 7)
        $stmt = $pdo->prepare("SELECT * FROM mood_logs WHERE user_id = ? ORDER BY log_date DESC LIMIT 7");
        $stmt->execute([$userId]);
        $recentLogs = $stmt->fetchAll();

        // Calendar month for heatmap (supports pagination)
        $calYear  = isset($_GET['calYear']) ? (int) $_GET['calYear'] : (int) date('Y');
        $calMonth = isset($_GET['calMonth']) ? (int) $_GET['calMonth'] : (int) date('n');
        // Clamp values
        if ($calMonth < 1) {
            $calMonth = 12;
            $calYear--;
        }
        if ($calMonth > 12) {
            $calMonth = 1;
            $calYear++;
        }

        $calStart = sprintf('%04d-%02d-01', $calYear, $calMonth);
        $calEnd   = date('Y-m-t', strtotime($calStart)); // last day of month

        // Get mood data for the calendar month
        $stmt = $pdo->prepare("
            SELECT mood_level, intensity, tags, log_date 
            FROM mood_logs 
            WHERE user_id = ? AND log_date >= ? AND log_date <= ?
            ORDER BY log_date ASC
        ");
        $stmt->execute([$userId, $calStart, $calEnd]);
        $monthData = $stmt->fetchAll();

        // Tag frequency for word cloud
        $stmt = $pdo->prepare("SELECT tags FROM mood_logs WHERE user_id = ? AND tags IS NOT NULL AND tags != ''");
        $stmt->execute([$userId]);
        $allTags = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $tagFrequency = [];
        foreach ($allTags as $tagString) {
            $tags = array_map('trim', explode(',', $tagString));
            foreach ($tags as $tag) {
                if (!empty($tag)) {
                    $tagFrequency[$tag] = ($tagFrequency[$tag] ?? 0) + 1;
                }
            }
        }

        // Trigger Analysis — correlate tags with mood
        $triggerInsights = self::computeTriggerInsights($pdo, $userId);

        // Crisis check — 3 consecutive awful (mood_level = 1) days
        $stmt = $pdo->prepare("
            SELECT mood_level FROM mood_logs 
            WHERE user_id = ? 
            ORDER BY log_date DESC 
            LIMIT 3
        ");
        $stmt->execute([$userId]);
        $lastThree = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $crisisMode = (count($lastThree) === 3 && max($lastThree) <= 1);

        // Quote of the Day
        $quote = null;
        if (!$crisisMode) {
            $stmt = $pdo->query("SELECT * FROM quotes WHERE is_active = 1 ORDER BY RAND() LIMIT 1");
            $quote = $stmt->fetch();
        }

        // Available tags for the quick-log form
        $availableTags = ['Work', 'Sleep', 'Exercise', 'Family', 'Social', 'Health', 'Study', 'Hobbies', 'Finance', 'Travel'];

        require __DIR__ . '/../views/dashboard/index.php';
    }

    /**
     * API endpoint: return mood data as JSON for Chart.js
     */
    public static function moodData(PDO $pdo): void
    {
        $userId = currentUserId();
        $range  = $_GET['range'] ?? '7';

        $stmt = $pdo->prepare("
            SELECT mood_level, intensity, log_date 
            FROM mood_logs 
            WHERE user_id = ? AND log_date >= DATE_SUB(CURDATE(), INTERVAL ? DAY) 
            ORDER BY log_date ASC
        ");
        $stmt->execute([$userId, (int) $range]);
        $data = $stmt->fetchAll();

        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Compute trigger insights: correlate tags with mood levels.
     */
    private static function computeTriggerInsights(PDO $pdo, int $userId): array
    {
        $stmt = $pdo->prepare("SELECT mood_level, tags FROM mood_logs WHERE user_id = ? AND tags IS NOT NULL AND tags != ''");
        $stmt->execute([$userId]);
        $rows = $stmt->fetchAll();

        $tagMoods = [];
        $overallSum = 0;
        $overallCount = 0;

        foreach ($rows as $row) {
            $tags = array_map('trim', explode(',', $row['tags']));
            foreach ($tags as $tag) {
                if (!empty($tag)) {
                    $tagMoods[$tag][] = (int) $row['mood_level'];
                }
            }
            $overallSum += (int) $row['mood_level'];
            $overallCount++;
        }

        if ($overallCount === 0) return [];

        $overallAvg = $overallSum / $overallCount;
        $insights = [];

        foreach ($tagMoods as $tag => $moods) {
            if (count($moods) < 2) continue;
            $tagAvg = array_sum($moods) / count($moods);
            $diff = round((($tagAvg - $overallAvg) / $overallAvg) * 100);
            if (abs($diff) >= 10) {
                $insights[] = [
                    'tag'  => $tag,
                    'diff' => $diff,
                    'text' => $diff > 0
                        ? "You are usually {$diff}% happier on days you tag #{$tag}."
                        : "Your mood tends to drop " . abs($diff) . "% on days tagged #{$tag}."
                ];
            }
        }

        return $insights;
    }
}
