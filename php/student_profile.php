<?php
session_start();
require_once 'functions.php';
require_once __DIR__ . '/db.php';
$conn = getDBConnection();



$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$student = get_student_by_id($id);

if (!$student) {
    exit("Student not found.");
}

// constants for status indicators
define('STATUS_ACTIVE', 'Active');
define('STATUS_PENDING', 'Pending');
define('STATUS_SUSPENDED', 'Suspended');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Profile - <?= htmlspecialchars($student['full_name']) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="container">
  <a href="student_list.php">&larr; Back to list</a>
  <section class="card">
    <h2>Student Profile</h2>
    <dl class="profile">
      <dt>Full Name</dt><dd><?= htmlspecialchars($student['full_name']) ?></dd>
      <dt>Student ID</dt><dd><?= htmlspecialchars($student['student_number']) ?></dd>
      <dt>Email</dt><dd><?= htmlspecialchars($student['email']) ?></dd>
      <dt>Date of Birth</dt><dd><?= htmlspecialchars($student['dob']) ?></dd>
      <dt>Course</dt><dd><?= htmlspecialchars($student['course']) ?></dd>
      <dt>Enrollment Date</dt><dd><?= htmlspecialchars($student['enrollment_date']) ?></dd>
      <dt>Status</dt>
      <dd>
        <?php
           $status = $student['status'];
           if ($status === STATUS_ACTIVE) echo '<span class="status active">Active</span>';
           elseif ($status === STATUS_PENDING) echo '<span class="status pending">Pending</span>';
           else echo '<span class="status suspended">Suspended</span>';
        ?>
      </dd>
    </dl>

    <div class="actions">
      <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
        <a href="update_student.php?id=<?= $student['id'] ?>">Edit</a>
      <?php endif; ?>
      <a href="profile_report.php?id=<?= $student['id'] ?>" target="_blank">Print / Download</a>
    </div>
  </section>
</body>
</html>
