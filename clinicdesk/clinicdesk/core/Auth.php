<?php

/**
 * Auth – Session Authentication & Role Authorization
 *
 * All methods are static — called directly without instantiation.
 * Auth::requireRole() must be the FIRST line of every controller action.
 */
class Auth
{
    // ─── login ───────────────────────────────────────────────────
    /**
     * Stores user data in session after successful authentication.
     * Regenerates session ID to prevent session fixation attacks.
     */
    public static function login(array $user): void
    {
        // Prevent session fixation — attacker cannot pre-set our session ID
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'          => $user['id'],
            'name'        => $user['name'],
            'email'       => $user['email'],
            'role'        => $user['role'],
            'avatar'      => $user['avatar'] ?? null,
            'first_login' => $user['first_login'] ?? 0,
        ];
    }

    // ─── logout ──────────────────────────────────────────────────
    public static function logout(): void
    {
        session_unset();
        session_destroy();

        redirect('auth', 'login');
    }

    // ─── check ───────────────────────────────────────────────────
    // Returns true if a user session exists
    public static function check(): bool
    {
        return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
    }

    // ─── currentUser ─────────────────────────────────────────────
    public static function currentUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    // ─── id ──────────────────────────────────────────────────────
    public static function id(): ?int
    {
        return isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
    }

    // ─── role ────────────────────────────────────────────────────
    public static function role(): string
    {
        return $_SESSION['user']['role'] ?? '';
    }

    // ─── requireRole ─────────────────────────────────────────────
    /**
     * Guards every controller action.
     * Call as: Auth::requireRole('admin') or Auth::requireRole('doctor', 'admin')
     *
     * If not logged in  → redirect to login page.
     * If wrong role     → redirect to 403 page.
     */
    public static function requireRole(string ...$roles): void
    {
        if (!self::check()) {
            redirect('auth', 'login');
        }

        if (!in_array(self::role(), $roles, true)) {
            http_response_code(403);
            require_once __DIR__ . '/../views/errors/403.php';
            exit;
        }
    }

    // ─── refreshSession ──────────────────────────────────────────
    // Updates session data after profile changes (name, avatar)
    public static function refreshSession(array $user): void
    {
        $_SESSION['user']['name']   = $user['name'];
        $_SESSION['user']['avatar'] = $user['avatar'] ?? null;
    }
}
