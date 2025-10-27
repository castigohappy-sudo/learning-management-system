<?php
session_start();
require_once __DIR__ . '/db.php';
$conn = getDBConnection();

// Admin session check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    die('Access denied. Please log in as admin.');
}

// Fetch all students (order by id descending)
$students = [];
try {
    $result = $conn->query("SELECT * FROM students ORDER BY id DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
        $result->free();
    }
} catch (mysqli_sql_exception $e) {
    die("Error fetching students: " . htmlspecialchars($e->getMessage()));
}

$conn->close();
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Student List</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body { font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0; }
    .container { max-width: 1200px; margin:50px auto; padding:20px; }
    table { width:100%; border-collapse: collapse; background:#fff; box-shadow:0 0 10px rgba(0,0,0,0.1); }
    th, td { padding:12px; text-align:left; border-bottom:1px solid #ddd; }
    th { background:#007BFF; color:white; cursor:pointer; }
    tr:hover { background:#f1f1f1; }
    .toolbar { margin-bottom:20px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px; }
    input, select { padding:8px; border:1px solid #ccc; border-radius:4px; }
    a { color:#007BFF; text-decoration:none; }
    a:hover { text-decoration:underline; }
    .msg { margin-bottom:15px; padding:10px; border-radius:5px; }
    .success { background:#d4edda; color:#155724; }
    .error { background:#f8d7da; color:#721c24; }
  </style>
  <script>
    function filterTable() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#studentsTable tbody tr');
        rows.forEach(row => {
            row.style.display = Array.from(row.cells)
                .some(td => td.textContent.toLowerCase().includes(input))
                ? ''
                : 'none';
        });
    }

    function sortTable() {
        const table = document.getElementById('studentsTable');
        const tbody = table.tBodies[0];
        const rows = Array.from(tbody.rows);
        const column = document.getElementById('sortSelect').value;

        rows.sort((a, b) => {
            let valA, valB;
            if (column === 'full_name') {
                valA = a.cells[1].textContent.toLowerCase();
                valB = b.cells[1].textContent.toLowerCase();
            } else if (column === 'student_number') {
                valA = a.cells[2].textContent;
                valB = b.cells[2].textContent;
            } else { // newest
                valA = parseInt(a.cells[0].textContent);
                valB = parseInt(b.cells[0].textContent);
                return valB - valA; // descending newest first
            }

            return valA > valB ? 1 : valA < valB ? -1 : 0;
        });

        rows.forEach(row => tbody.appendChild(row));
    }

    function confirmDelete(id, name) {
        if (confirm(`Are you sure you want to delete student: ${name}?`)) {
            document.getElementById('deleteId').value = id;
            document.getElementById('deleteForm').submit();
        }
    }
  </script>
</head>
<body class="container">
  <a href="index.php">&larr; Back</a>

  <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <div class="msg success">✅ Student deleted successfully!</div>
  <?php endif; ?>

  <section class="card">
    <h2>Student List</h2>

    <div class="toolbar">
      <input id="searchInput" placeholder="Search by name, student ID, email..." oninput="filterTable()">
      <label>Sort:
        <select id="sortSelect" onchange="sortTable()">
          <option value="id">Newest</option>
          <option value="full_name">Name (A-Z)</option>
          <option value="student_number">Student ID</option>
        </select>
      </label>
    </div>

    <table id="studentsTable">
      <thead>
        <tr>
          <th>#</th>
          <th>Full Name</th>
          <th>Student ID</th>
          <th>Email</th>
          <th>Course</th>
          <th>Enrollment</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($students as $i => $s): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($s['full_name']) ?></td>
            <td><?= htmlspecialchars($s['student_number']) ?></td>
            <td><?= htmlspecialchars($s['email']) ?></td>
            <td><?= htmlspecialchars($s['course']) ?></td>
            <td><?= htmlspecialchars($s['enrollment_date']) ?></td>
            <td>
              <a href="student_profile.php?id=<?= $s['id'] ?>">View</a>
              <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                | <a href="update_student.php?id=<?= $s['id'] ?>">Update</a>
                | <a href="#" onclick="confirmDelete(<?= $s['id'] ?>, <?= json_encode($s['full_name']) ?>)">Delete</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>

  <form id="deleteForm" method="post" action="delete_student.php" style="display:none;">
    <input type="hidden" name="id" id="deleteId">
  </form>
</body>
</html>

