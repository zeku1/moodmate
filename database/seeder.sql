-- ============================================
-- MoodMate Database Seeder
-- Run this AFTER migration.sql
-- ============================================

USE moodmate;

-- -----------------------------------------
-- Seed Admin User
-- Password: admin123 (hashed with password_hash)
-- -----------------------------------------
INSERT INTO users (username, email, password_hash, role, current_streak, created_at) VALUES
('admin', 'admin@moodmate.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 0, NOW());

-- -----------------------------------------
-- Seed Sample Users
-- Password for both: password123
-- -----------------------------------------
INSERT INTO users (username, email, password_hash, role, current_streak, created_at) VALUES
('john_doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 3, NOW()),
('jane_smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 7, NOW());

-- -----------------------------------------
-- Seed Motivational Quotes
-- -----------------------------------------
INSERT INTO quotes (content, author, is_active) VALUES
('The only way to do great work is to love what you do.', 'Steve Jobs', 1),
('Happiness is not something ready-made. It comes from your own actions.', 'Dalai Lama', 1),
('You don''t have to control your thoughts. You just have to stop letting them control you.', 'Dan Millman', 1),
('Mental health is not a destination, but a process.', 'Noam Shpancer', 1),
('Self-care is how you take your power back.', 'Lalah Delia', 1),
('It''s okay to not be okay, as long as you are not giving up.', 'Karen Salmansohn', 0),
('Your mental health is a priority. Your happiness is essential.', 'Anonymous', 0),
('Almost everything will work again if you unplug it for a few minutes, including you.', 'Anne Lamott', 0),
('You are allowed to be both a masterpiece and a work in progress simultaneously.', 'Sophia Bush', 0),
('Breathe. It''s just a bad day, not a bad life.', 'Johnny Depp', 0);

-- -----------------------------------------
-- Seed Sample Mood Logs for john_doe (user_id = 2)
-- -----------------------------------------
INSERT INTO mood_logs (user_id, mood_level, intensity, note, tags, log_date) VALUES
(2, 4, 7, 'Had a productive day at work!', 'Work,Exercise', DATE_SUB(CURDATE(), INTERVAL 6 DAY)),
(2, 3, 5, 'Average day, nothing special.', 'Work', DATE_SUB(CURDATE(), INTERVAL 5 DAY)),
(2, 5, 9, 'Got promoted! Feeling amazing!', 'Work,Family', DATE_SUB(CURDATE(), INTERVAL 4 DAY)),
(2, 2, 3, 'Didn''t sleep well last night.', 'Sleep', DATE_SUB(CURDATE(), INTERVAL 3 DAY)),
(2, 4, 6, 'Nice workout session and dinner with friends.', 'Exercise,Social', DATE_SUB(CURDATE(), INTERVAL 2 DAY)),
(2, 3, 5, 'Quiet day at home.', 'Family', DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
(2, 4, 7, 'Fresh start to a new week.', 'Work,Exercise', CURDATE());

-- -----------------------------------------
-- Seed Sample Mood Logs for jane_smith (user_id = 3)
-- -----------------------------------------
INSERT INTO mood_logs (user_id, mood_level, intensity, note, tags, log_date) VALUES
(3, 5, 8, 'Started a new journal habit!', 'Health,Exercise', DATE_SUB(CURDATE(), INTERVAL 7 DAY)),
(3, 4, 6, 'Meditation really helped today.', 'Health', DATE_SUB(CURDATE(), INTERVAL 6 DAY)),
(3, 4, 7, 'Good study session.', 'Work,Sleep', DATE_SUB(CURDATE(), INTERVAL 5 DAY)),
(3, 5, 9, 'Weekend getaway was refreshing!', 'Social,Family', DATE_SUB(CURDATE(), INTERVAL 4 DAY)),
(3, 3, 4, 'Monday blues hitting hard.', 'Work', DATE_SUB(CURDATE(), INTERVAL 3 DAY)),
(3, 4, 6, 'Caught up with old friends.', 'Social', DATE_SUB(CURDATE(), INTERVAL 2 DAY)),
(3, 5, 8, 'Feeling grateful today.', 'Family,Health', DATE_SUB(CURDATE(), INTERVAL 1 DAY));
