<?php
session_start();
require_once __DIR__ . '/db.php';
$conn = getDBConnection();



// ✅ Admin access check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    die("Access denied. Please log in as admin.");
}

// ✅ Get student ID from GET
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("No valid student ID provided.");
}

$id = intval($_GET['id']);
$student = get_student_by_id($id);
if (!$student) {
    die("Student not found.");
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Profile</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
body { font-family: Arial, sans-serif; background:#f4f4f9; padding:20px; }
.container { max-width:700px; margin:auto; }
.card { background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); margin-top:20px; }
h2 { margin-top:0; }
button { padding:8px 16px; margin-top:10px; background:#0a9396; color:white; border:none; border-radius:4px; cursor:pointer; }
button:hover { background:#ee6c4d; }
.info { margin-bottom:10px; }
.info strong { width:150px; display:inline-block; }
.actions a { text-decoration:none; margin-right:10px; color:#005f73; font-weight:bold; }
.actions a:hover { color:#ee6c4d; }
</style>
<script>
function printProfile() {
    window.print();
}
</script>
</head>
<body class="container">
<a href="student_list.php">&larr; Back to Student List</a>

<section class="card">
    <h2>Student Profile</h2>

    <div class="info"><strong>Full Name:</strong> <?= htmlspecialchars($student['full_name']) ?></div>
    <div class="info"><strong>Student ID:</strong> <?= htmlspecialchars($student['student_number']) ?></div>
    <div class="info"><strong>Email:</strong> <?= htmlspecialchars($student['email']) ?></div>
    <div class="info"><strong>Date of Birth:</strong> <?= htmlspecialchars($student['dob']) ?></div>
    <div class="info"><strong>Course:</strong> <?= htmlspecialchars($student['course']) ?></div>
    <div class="info"><strong>Enrollment Date:</strong> <?= htmlspecialchars($student['enrollment_date']) ?></div>
    <div class="info"><strong>Status:</strong> <?= htmlspecialchars($student['status']) ?></div>

    <div class="actions">
        <a href="update_student.php?id=<?= $student['id'] ?>">✏️ Update</a>
        <a href="profile_report.php?id=<?= $student['id'] ?>" target="_blank">🖨️ Print Report</a>
    </div>
</section>

</body>
</html>


