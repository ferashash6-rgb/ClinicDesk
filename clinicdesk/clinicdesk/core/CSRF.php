<?php

/**
 * CSRF – Cross-Site Request Forgery Protection
 *
 * Every POST form includes a hidden token.
 * Every POST handler validates it before processing.
 *
 * Usage in view:
 *   <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
 *
 * Usage in controller:
 *   if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
 *       setFlash('danger', 'Invalid request. Please try again.');
 *       redirect('auth', 'login');
 *   }
 */
class CSRF
{
    private const SESSION_KEY = 'csrf_token';

    // ─── generateToken ───────────────────────────────────────────
    /**
     * Creates a cryptographically random token, stores in session, returns it.
     * If a token already exists in the session, returns it without regenerating.
     */
    public static function generateToken(): string
    {
        if (empty($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::SESSION_KEY];
    }

    // ─── validateToken ───────────────────────────────────────────
    /**
     * Compares submitted token against session token using hash_equals()
     * to prevent timing attacks.
     * Returns false if session key is missing.
     */
    public static function validateToken(string $submittedToken): bool
    {
        if (empty($_SESSION[self::SESSION_KEY])) {
            return false;
        }

        $valid = hash_equals($_SESSION[self::SESSION_KEY], $submittedToken);

        // Rotate token after each use to prevent replay attacks
        if ($valid) {
            unset($_SESSION[self::SESSION_KEY]);
        }

        return $valid;
    }

    // ─── tokenField ──────────────────────────────────────────────
    // Returns a ready-to-echo hidden input field
    public static function tokenField(): string
    {
        return '<input type="hidden" name="csrf_token" value="'
            . htmlspecialchars(self::generateToken(), ENT_QUOTES, 'UTF-8')
            . '">';
    }
}
