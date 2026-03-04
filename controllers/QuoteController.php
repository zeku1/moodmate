<?php

/**
 * MoodMate - Quote Controller
 * CRUD for motivational quotes (Admin only).
 */

class QuoteController
{
    /**
     * List all quotes.
     */
    public static function index(PDO $pdo): void
    {
        $quotes = $pdo->query("SELECT * FROM quotes ORDER BY updated_at DESC")->fetchAll();
        require __DIR__ . '/../views/admin/quotes.php';
    }

    /**
     * Store a new quote.
     */
    public static function store(PDO $pdo): void
    {
        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('admin/quotes');
        }

        $content  = trim($_POST['content'] ?? '');
        $author   = trim($_POST['author'] ?? 'Anonymous');
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if (empty($content)) {
            setFlash('error', 'Quote content is required.');
            redirect('admin/quotes');
        }

        $stmt = $pdo->prepare("INSERT INTO quotes (content, author, is_active) VALUES (?, ?, ?)");
        $stmt->execute([$content, $author ?: 'Anonymous', $isActive]);

        setFlash('success', 'Quote added successfully!');
        redirect('admin/quotes');
    }

    /**
     * Show edit form.
     */
    public static function edit(PDO $pdo): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT * FROM quotes WHERE id = ?");
        $stmt->execute([$id]);
        $quote = $stmt->fetch();

        if (!$quote) {
            setFlash('error', 'Quote not found.');
            redirect('admin/quotes');
        }

        // Load the quotes view with edit mode
        $quotes = $pdo->query("SELECT * FROM quotes ORDER BY updated_at DESC")->fetchAll();
        $editQuote = $quote;
        require __DIR__ . '/../views/admin/quotes.php';
    }

    /**
     * Update a quote.
     */
    public static function update(PDO $pdo): void
    {
        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('admin/quotes');
        }

        $id       = (int) ($_POST['id'] ?? 0);
        $content  = trim($_POST['content'] ?? '');
        $author   = trim($_POST['author'] ?? 'Anonymous');
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if (empty($content)) {
            setFlash('error', 'Quote content is required.');
            redirect('admin/quotes');
        }

        $stmt = $pdo->prepare("UPDATE quotes SET content = ?, author = ?, is_active = ? WHERE id = ?");
        $stmt->execute([$content, $author ?: 'Anonymous', $isActive, $id]);

        setFlash('success', 'Quote updated!');
        redirect('admin/quotes');
    }

    /**
     * Delete a quote.
     */
    public static function delete(PDO $pdo): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        $stmt = $pdo->prepare("DELETE FROM quotes WHERE id = ?");
        $stmt->execute([$id]);

        setFlash('success', 'Quote deleted.');
        redirect('admin/quotes');
    }

    /**
     * Toggle quote active status.
     */
    public static function toggle(PDO $pdo): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        $stmt = $pdo->prepare("UPDATE quotes SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$id]);

        setFlash('success', 'Quote status toggled.');
        redirect('admin/quotes');
    }
}
