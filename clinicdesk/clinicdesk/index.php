<?php

/**
 * ClinicDesk – Front Controller
 *
 * Every request enters here.
 * Routes via $_GET['page'] and $_GET['action'] to the correct controller.
 */

declare(strict_types=1);

// ─── 1. Load Config ───────────────────────────────────────────────
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

// ─── 2. Load Core (explicit — order matters) ──────────────────────
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Paginator.php';
require_once __DIR__ . '/core/helpers.php';

// ─── 3. Autoload Models & Controllers ────────────────────────────
spl_autoload_register(function (string $class): void {
    $dirs = [
        __DIR__ . '/models/',
        __DIR__ . '/controllers/',
    ];

    foreach ($dirs as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// ─── 4. Start Session ────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 3600,
        'path'     => '/',
        'secure'   => false,   // set true in production (HTTPS)
        'httponly' => true,    // block JS access to session cookie
        'samesite' => 'Strict',
    ]);
    session_start();
}

// ─── 5. Read & Sanitize Routing Params ───────────────────────────
$page   = preg_replace('/[^a-zA-Z0-9_]/', '', $_GET['page']   ?? 'auth');
$action = preg_replace('/[^a-zA-Z0-9_]/', '', $_GET['action'] ?? 'login');



// ─── 7. Route to Controller ──────────────────────────────────────
$controllerName = ucfirst($page) . 'Controller';
$controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(404);
    require_once __DIR__ . '/views/errors/404.php';
    exit;
}

require_once $controllerFile;
$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    http_response_code(404);
    require_once __DIR__ . '/views/errors/404.php';
    exit;
}

$controller->$action();
