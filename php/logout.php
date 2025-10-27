<?php
require_once __DIR__ . '/db.php';
$conn = getDBConnection();


// ✅ logout.php — Secure admin logout

session_start();

// ✅ Unset all session variables
$_SESSION = [];

// ✅ Delete session cookie (for full logout)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, 
        $params["path"], 
        $params["domain"], 
        $params["secure"], 
        $params["httponly"]
    );
}

// ✅ Destroy the session
session_destroy();

// ✅ Redirect back to login page
header("Location: admin_login.php");
exit;

// ✅ Fallback message (in case redirect fails)
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Logging out...</title>
  <meta http-equiv="refresh" content="2;url=admin_login.php">
</head>
<body style="font-family:Arial; text-align:center; padding-top:50px;">
  <h2>You have been logged out successfully.</h2>
  <p>Redirecting to <a href="admin_login.php">Admin Login</a>...</p>
</body>
</html>
