<?php
header("Content-Type: application/json; charset=UTF-8");

// ✅ Include database connection
require_once "../db.php"; // Adjust path if needed
require_once __DIR__ . '/db.php';
$conn = getDBConnection();



// ✅ Validate student ID
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid or missing student ID"]);
    exit;
}

$id = intval($_GET['id']);

// ✅ Get database connection
$conn = getDBConnection();

try {
    // ✅ Prepare and execute query
    $stmt = $conn->prepare("SELECT full_name, email, dob, course, courseinfor, status, enrollment_date FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode($row, JSON_PRETTY_PRINT);
    } else {
        http_response_code(404);
        echo json_encode(["error" => "Student not found"]);
    }

    $stmt->close();
} catch (mysqli_sql_exception $e) {
    error_log("Fetch student failed: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["error" => "Database query error"]);
} finally {
    $conn->close();
}
?>
