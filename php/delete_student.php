<?php
session_start();
require_once __DIR__ . '/db.php';

// Admin session check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    die('Access denied. Please log in as admin.');
}

// Check if ID is provided
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
    $studentId = $_POST['id'];

    try {
        $conn = getDBConnection();

        // Use prepared statement for safety
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param("i", $studentId);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $stmt->close();
            $conn->close();
            // Redirect back to student list with success message
            header("Location: student_list.php?msg=deleted");
            exit;
        } else {
            $stmt->close();
            $conn->close();
            die("❌ No student found with the provided ID.");
        }
    } catch (mysqli_sql_exception $e) {
        die("❌ Failed to delete student. Error: " . htmlspecialchars($e->getMessage()));
    }
} else {
    die("❌ Invalid request. No student ID provided.");
}
?>

