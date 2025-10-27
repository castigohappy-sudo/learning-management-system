<?php
session_start();
require_once "functions.php";
require_once __DIR__ . '/db.php';
$conn = getDBConnection();

// Admin session check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    die("Access denied. Please log in as admin.");
}

$message = "";
$student = null;

// Get student ID from GET
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $student = get_student_by_id($id);
    if (!$student) {
        die("Student not found.");
    }
} else {
    die("No student ID provided.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $student_number = trim($_POST['student_number'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $enrollment_date = trim($_POST['enrollment_date'] ?? '');
    $status = $_POST['status'] ?? 'Active';

    if (empty($full_name) || empty($student_number) || empty($email)) {
        $message = "❌ Full Name, Student ID, and Email are required.";
    } else {
        try {
            $stmt = $conn->prepare("
                UPDATE students 
                SET full_name=?, student_number=?, email=?, dob=?, course=?, enrollment_date=?, status=? 
                WHERE id=?
            ");
            $stmt->bind_param(
                "sssssssi",
                $full_name,
                $student_number,
                $email,
                $dob,
                $course,
                $enrollment_date,
                $status,
                $id
            );

            if ($stmt->execute()) {
                $message = "✅ Student updated successfully!";
                $student = get_student_by_id($id); // Reload updated info
            } else {
                $message = "❌ Update failed: " . htmlspecialchars($stmt->error);
            }

            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            $message = "❌ Database error: " . htmlspecialchars($e->getMessage());
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Update Student</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body { font-family: Arial, sans-serif; background:#f4f4f9; padding:20px; }
    .container { max-width:600px; margin:auto; }
    .card { background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
    label { display:block; margin-top:10px; }
    input, select { width:100%; padding:8px; margin-top:4px; border:1px solid #ccc; border-radius:4px; }
    button { margin-top:15px; padding:10px 20px; background:#005f73; color:white; border:none; border-radius:4px; cursor:pointer; }
    button:hover { background:#0a9396; }
    .success { color:green; margin-bottom:10px; }
    .error { color:red; margin-bottom:10px; }
    a { display:inline-block; margin-bottom:15px; text-decoration:none; color:#007BFF; }
    a:hover { text-decoration:underline; }
  </style>
</head>
<body class="container">
  <a href="student_list.php">&larr; Back to List</a>
  <section class="card">
    <h2>Update Student</h2>

    <?php if (!empty($message)): ?>
      <div class="<?= strpos($message,'✅')!==false ? 'success' : 'error' ?>">
        <?= htmlspecialchars($message) ?>
      </div>
    <?php endif; ?>

    <form method="post" action="">
      <label>Full Name
        <input type="text" name="full_name" value="<?= htmlspecialchars($student['full_name']) ?>" required>
      </label>

      <label>Student ID
        <input type="text" name="student_number" value="<?= htmlspecialchars($student['student_number']) ?>" required>
      </label>

      <label>Email
        <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
      </label>

      <label>Date of Birth
        <input type="date" name="dob" value="<?= htmlspecialchars($student['dob']) ?>" required>
      </label>

      <label>Course
        <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" required>
      </label>

      <label>Enrollment Date
        <input type="date" name="enrollment_date" value="<?= htmlspecialchars($student['enrollment_date']) ?>" required>
      </label>

      <label>Status
        <select name="status">
          <option value="Active" <?= $student['status']==='Active'?'selected':'' ?>>Active</option>
          <option value="Pending" <?= $student['status']==='Pending'?'selected':'' ?>>Pending</option>
          <option value="Suspended" <?= $student['status']==='Suspended'?'selected':'' ?>>Suspended</option>
        </select>
      </label>

      <button type="submit">Update</button>
    </form>
  </section>
</body>
</html>


