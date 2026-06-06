<?php

/**
 * helpers.php – Global Utility Functions
 *
 * Loaded once in index.php — available everywhere.
 * Functions, not a class, because they are used in views too.
 */

// ─── redirect ────────────────────────────────────────────────────
/**
 * Redirects to index.php?page=...&action=...
 * Terminates execution after redirect.
 */
function redirect(string $page, string $action = 'index', array $params = []): never
{
    $url = BASE_URL . '/index.php?page=' . rawurlencode($page) . '&action=' . rawurlencode($action);

    foreach ($params as $key => $value) {
        $url .= '&' . rawurlencode($key) . '=' . rawurlencode($value);
    }

    header('Location: ' . $url);
    exit;
}

// ─── sanitize ────────────────────────────────────────────────────
/**
 * Trims and strips tags from input.
 * Use htmlspecialchars() separately when echoing into HTML.
 */
function sanitize(string $value): string
{
    return trim(strip_tags($value));
}

// ─── e ───────────────────────────────────────────────────────────
/**
 * Short alias for htmlspecialchars — use in every view echo.
 * e($user['name']) instead of htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8')
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// ─── setFlash ────────────────────────────────────────────────────
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// ─── getFlash ────────────────────────────────────────────────────
function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

// ─── formatDate ──────────────────────────────────────────────────
function formatDate(string $date): string
{
    return date('M d, Y', strtotime($date));
}

// ─── formatTime ──────────────────────────────────────────────────
function formatTime(string $time): string
{
    return date('h:i A', strtotime($time));
}

// ─── statusBadge ─────────────────────────────────────────────────
// Returns Bootstrap badge HTML for appointment status
function statusBadge(string $status): string
{
    $colors = [
        'pending'   => 'warning',
        'confirmed' => 'info',
        'completed' => 'success',
        'cancelled' => 'danger',
    ];

    $color = $colors[$status] ?? 'secondary';
    return '<span class="badge badge-' . $color . '">' . ucfirst(e($status)) . '</span>';
}

// ─── isPost ──────────────────────────────────────────────────────
function isPost(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

// ─── csrfCheck ───────────────────────────────────────────────────
// Validates CSRF token or redirects with error — use at top of every POST handler
function csrfCheck(): void
{
    if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid request token. Please try again.');
        redirect('auth', 'login');
    }
}
