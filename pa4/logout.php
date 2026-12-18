<?php
require_once __DIR__ . '/includes/auth.php';

// Following a link to this URL should never sign someone out.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method Not Allowed');
}

logoutUser();
header('Location: login.php');
exit;
