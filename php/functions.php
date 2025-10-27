
<?php
// functions.php — Shared database and helper functions

// ✅ Include reusable DB connection
require_once "db.php"; // Make sure the path is correct
require_once __DIR__ . '/db.php';
$conn = getDBConnection();



// -----------------------------
// ✅ Student-related functions
// -----------------------------

/**
 * Fetch all students
 * @return array
 */
function get_all_students() {
    $conn = getDBConnection(); // Use db.php function
    try {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $result = $conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    } catch (mysqli_sql_exception $e) {
        error_log("Error fetching all students: " . $e->getMessage());
        return [];
    } finally {
        $conn->close();
    }
}

/**
 * Fetch a single student by ID
 * @param int $id
 * @return array|null
 */
function get_student_by_id($id) {
    if (!filter_var($id, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])) {
        return null;
    }

    $conn = getDBConnection();
    try {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    } catch (mysqli_sql_exception $e) {
        error_log("Error fetching student by ID: " . $e->getMessage());
        return null;
    } finally {
        $stmt->close();
        $conn->close();
    }
}

/**
 * Delete a student by ID
 * @param int $id
 * @return bool
 */
function delete_student_by_id($id) {
    if (!filter_var($id, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])) {
        return false;
    }

    $conn = getDBConnection();
    try {
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    } catch (mysqli_sql_exception $e) {
        error_log("Error deleting student: " . $e->getMessage());
        return false;
    } finally {
        $stmt->close();
        $conn->close();
    }
}
?>
