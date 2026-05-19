<?php
declare(strict_types=1);
require_once 'includes/config.php';

$_SESSION = [];  // Töm sessionen först

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy(); //tar bort sessions-ID från webläsaren
header('Location: welcome.php?logged_out=success');
exit;
?>
