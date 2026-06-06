<?php

/**
 * AuthController – Login / Logout /
 *
 * No registration page — admin creates all accounts.
 * Logout is POST with CSRF (not GET) to prevent CSRF logout attacks.
 */
class AuthController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // ─── GET: login page ─────────────────────────────────────────
    public function login(): void
    {
        // Already logged in — go to dashboard
        if (Auth::check()) {
            redirect('dashboard', 'index');
        }

        $pageTitle = 'Sign In – ' . APP_NAME;
        require_once __DIR__ . '/../views/auth/login.php';
    }

    // ─── POST: authenticate ──────────────────────────────────────
    public function authenticate(): void
    {
        // 1. CSRF first
        csrfCheck();

        // 2. Sanitize email — filter_var as specified in PDF
        $email    = filter_var(sanitize($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            setFlash('danger', 'Please enter your email and password.');
            redirect('auth', 'login');
        }

        // 3. Find user — generic error (never say which field is wrong)
        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            setFlash('danger', 'Invalid credentials.');
            redirect('auth', 'login');
        }

        // 4. Check account is active
        if ((int) $user['is_active'] !== 1) {
            setFlash('warning', 'Account suspended. Contact admin.');
            redirect('auth', 'login');
        }

        // 5. Verify password
        if (!password_verify($password, $user['password'])) {
            setFlash('danger', 'Invalid credentials.');
            redirect('auth', 'login');
        }

        // 6. All good — create session
        Auth::login($user);

        redirect('dashboard', 'index');
    }

    // ─── POST: logout ────────────────────────────────────────────
    // Must be POST with CSRF — not a GET link (prevents logout CSRF via <img src>)
    public function logout(): void
    {
        csrfCheck();
        Auth::logout(); // destroys session and redirects to login
    }






}
