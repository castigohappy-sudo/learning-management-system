<?php
require_once __DIR__ . '/db.php';
$conn = getDBConnection();



$isAdmin = !empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Student Management System</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
      body { font-family: Arial, sans-serif; margin: 0; padding: 0; background:#f4f4f9; }
      .container { max-width: 1200px; margin: auto; padding: 20px; }
      header { background:#005f73; color:white; padding:20px; text-align:center; }
      header h1 { margin:0; }
      nav { margin-top:10px; }
      nav a { color:white; margin: 0 10px; text-decoration:none; padding:5px 10px; border-radius:4px; background:#0a9396; }
      nav a:hover { background:#ee6c4d; }
      main { padding:20px; }
      .card { background:white; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); margin-top:20px; }
      .card ul { list-style-type: disc; padding-left:20px; }
      .card ul li { margin-bottom:10px; }
  </style>
</head>
<body class="container">
  <header>
    <h1>Student Registration & Academic Management</h1>
    <nav>
      <?php if($isAdmin): ?>
        <a href="register.php">Register Student</a>
        <a href="student_list.php">Student List</a>
        <a href="update_student.php">Update Student</a>
        <a href="student_profile.php">Student Profile</a>
        <a href="profile_report.php">Reports (Printable)</a>
      <?php endif; ?>
      <a href="../react_app/README.md" target="_blank">React Dashboard</a>
      <?php if($isAdmin): ?>
        <a href="logout.php">Logout (Admin)</a>
      <?php else: ?>
        <a href="admin_login.php">Admin Login</a>
      <?php endif; ?>
    </nav>
  </header>

  <main>
    <section class="card">
      <h2>Welcome</h2>
      <p>This application demonstrates a complete Student Registration & Academic Management system built with:</p>
      <ul>
        <li>HTML, CSS, PHP (MySQLi / PDO compatible), and MySQL database</li>
        <li>Student Registration (Admin only)</li>
        <li>View, Update, Delete students (Admin only)</li>
        <li>Student Profile Page</li>
        <li>Profile Report (Printable View)</li>
        <li>React Dashboard (Mock API integration)</li>
        <li>Database Table Structure visible in phpMyAdmin</li>
      </ul>

      <h3>Quick Links</h3>
      <ul>
        <?php if($isAdmin): ?>
          <li><a href="register.php">Register New Student</a></li>
          <li><a href="student_list.php">View All Students</a></li>
          <li><a href="update_student.php">Update Student</a></li>
          <li><a href="student_profile.php">View Student Profile</a></li>
          <li><a href="profile_report.php" target="_blank">Printable Reports</a></li>
        <?php endif; ?>
        <li><a href="../react_app/README.md" target="_blank">React Dashboard (Mock API)</a></li>
      </ul>
    </section>
  </main>
</body>
</html>
