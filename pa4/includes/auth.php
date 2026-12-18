<?php

// Start before any HTML. A separate cookie keeps PA4 apart from other localhost apps.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('PA4SESSID');
    session_start([
        'use_strict_mode' => true,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax'
    ]);
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function isLoggedIn(): bool
{
    return currentUser() !== null;
}

function loginUser(array $user): void
{
    // Retire the guest ID and keep only the account details the app needs.
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role']
    ];
}

function requireLogin(): void
{
    if (isLoggedIn()) {
        return;
    }

    // Remember a local page and its query (such as ?id=2). Never replay a POST.
    $page = basename($_SERVER['SCRIPT_NAME']);
    $pages = ['index.php', 'detail.php', 'create.php'];
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && in_array($page, $pages, true)) {
        $query = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
        $_SESSION['intended_url'] = $page . ($query ? '?' . $query : '');
    }

    header('Location: login.php');
    exit;
}

function requireRole(string $requiredRole): void
{
    requireLogin();

    // Check the signed-in account even if someone submits a request by hand.
    if (currentUser()['role'] !== $requiredRole) {
        http_response_code(403);
        exit('Access denied.');
    }
}

function setFlash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function getFlash(): ?string
{
    // Copy the message before removing it so a refresh won't show it again.
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

function logoutUser(): void
{
    $_SESSION = [];

    // Expire the browser cookie using the same settings PHP used to send it.
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600,
            $params['path'], $params['domain'], $params['secure'], $params['httponly']
        );
    }

    session_destroy();
}
