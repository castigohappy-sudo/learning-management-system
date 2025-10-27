<?php
session_start();
require_once __DIR__ . '/db.php';
$conn = getDBConnection();

// ✅ Optional admin session check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    die('Access denied. Please log in as admin.');
}

$successMsg = "";
$errorMsg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize form data
    $full_name       = trim($_POST['full_name'] ?? '');
    $student_number  = trim($_POST['student_id'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $dob             = trim($_POST['dob'] ?? '');
    $course          = trim($_POST['course'] ?? '');
    $enrollment_date = trim($_POST['enrollment_date'] ?? '');
    $status          = "Active";

    // ✅ Validate required fields
    if (empty($full_name) || empty($student_number) || empty($email)) {
        $errorMsg = "Please fill in all required fields (Full Name, Student ID, Email).";
    } else {
        try {
            $conn = getDBConnection();

            // ✅ Prepared statement with 7 placeholders (including status)
            $stmt = $conn->prepare("
                INSERT INTO students (full_name, student_number, email, dob, course, enrollment_date, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param(
                "sssssss",
                $full_name,
                $student_number,
                $email,
                $dob,
                $course,
                $enrollment_date,
                $status
            );
            $stmt->execute();

            $successMsg = "✅ Student registered successfully!";
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            $errorMsg = "❌ Failed to register student. Error: " . htmlspecialchars($e->getMessage());
            error_log("Student Registration Error: " . $e->getMessage());
        } finally {
            if (isset($conn) && $conn instanceof mysqli) {
                $conn->close();
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Register Student</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body { background:#f4f4f4; font-family: Arial, sans-serif; }
    .error { color:red; margin-bottom:10px; }
    .success { color:green; margin-bottom:10px; }
    form label { display:block; margin-bottom:10px; }
    form input { width:100%; padding:8px; margin-top:4px; }
    button { padding:10px 20px; margin-top:10px; background:#007BFF; color:white; border:none; border-radius:5px; cursor:pointer; }
    button:hover { background:#0056b3; }
    .card { background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); max-width:500px; margin:50px auto; }
    a { text-decoration:none; display:inline-block; margin-bottom:10px; }
  </style>
</head>
<body class="container">
  <a href="index.php">&larr; Back</a>

  <section class="card">
    <h2>Register Student (Admin)</h2>

    <?php if (!empty($errorMsg)): ?>
      <div class="error"><?= $errorMsg ?></div>
    <?php endif; ?>
    <?php if (!empty($successMsg)): ?>
      <div class="success"><?= $successMsg ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <label>Full Name
        <input name="full_name" placeholder="Enter full name" required value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
      </label>

      <label>Student ID
        <input name="student_id" placeholder="e.g. S1001" required value="<?= htmlspecialchars($_POST['student_id'] ?? '') ?>">
      </label>

      <label>Email
        <input name="email" type="email" placeholder="e.g. student@example.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </label>

      <label>Date of Birth
        <input name="dob" type="date" required value="<?= htmlspecialchars($_POST['dob'] ?? '') ?>">
      </label>

      <label>Course of Study
        <input name="course" placeholder="e.g. Computer Science" required value="<?= htmlspecialchars($_POST['course'] ?? '') ?>">
      </label>

      <label>Enrollment Date
        <input name="enrollment_date" type="date" required value="<?= htmlspecialchars($_POST['enrollment_date'] ?? '') ?>">
      </label>

      <button type="submit">Register</button>
    </form>
  </section>
</body>
</html>
