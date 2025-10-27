<?php
require_once __DIR__ . '/db.php';
$conn = getDBConnection();




// ✅ Simple admin login credentials (for Student Management System demo)
$ADMIN_USERNAME = 'admin';
$ADMIN_PASSWORD = 'Password123'; // plain text for testing only

// ✅ Redirect to dashboard if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index.php");
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === $ADMIN_USERNAME && $password === $ADMIN_PASSWORD) {
        // ✅ Set session variables
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;

        // ✅ Redirect to admin home (index.php)
        header("Location: index.php");
        exit;
    } else {
        $errors[] = "Invalid username or password. Please try again.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Login - Student Management System</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f3f6f9;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .login-card {
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 350px;
      text-align: center;
    }
    h2 {
      color: #007BFF;
      margin-bottom: 15px;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 10px;
      text-align: left;
    }
    label {
      font-weight: bold;
      font-size: 14px;
    }
    input {
      width: 100%;
      padding: 8px 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button {
      margin-top: 10px;
      padding: 10px;
      background: #007BFF;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 15px;
      font-weight: bold;
    }
    button:hover {
      background: #0056b3;
    }
    .error {
      color: red;
      font-size: 14px;
      margin-bottom: 10px;
    }
    .demo-info {
      font-size: 13px;
      color: #555;
      margin-top: 10px;
      border-top: 1px solid #eee;
      padding-top: 8px;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h2>Admin Login</h2>
    <?php if ($errors): ?>
      <div class="error"><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <label>Username:</label>
      <input type="text" name="username" placeholder="admin" required>

      <label>Password:</label>
      <input type="password" name="password" placeholder="Password123" required>

      <button type="submit">Login</button>
    </form>

    <div class="demo-info">
      <p><strong>Demo Credentials:</strong><br>
      Username: <code>admin</code><br>
      Password: <code>Password123</code></p>
    </div>
  </div>
</body>
</html>
