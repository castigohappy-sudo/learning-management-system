<?php
session_start();
require_once __DIR__ . '/db.php';

$conn = getDBConnection();

// Admin session check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    die("Access denied. Please log in as admin.");
}

// Fetch all students
$students = [];
try {
    $result = $conn->query("SELECT full_name, student_number, email, course, enrollment_date, status FROM students ORDER BY id DESC");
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

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=student_report_' . date('Ymd_His') . '.csv');

// Open output stream
$output = fopen('php://output', 'w');

// CSV Column Headers
fputcsv($output, ['Full Name', 'Student ID', 'Email', 'Course', 'Enrollment Date', 'Status']);

// Output data rows
foreach ($students as $student) {
    fputcsv($output, [
        $student['full_name'],
        $student['student_number'],
        $student['email'],
        $student['course'],
        $student['enrollment_date'],
        $student['status']
    ]);
}

fclose($output);
exit;
