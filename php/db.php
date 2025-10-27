<?php
// =============================================
// Student Management System - Database Helper
// =============================================

// ✅ Load config values
$cfg = include __DIR__ . '/config.php';

// ✅ Enable strict MySQLi error mode
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/**
 * ✅ Get database connection
 * Returns a ready-to-use mysqli connection object
 */
function getDBConnection() {
    global $cfg;
    try {
        $conn = new mysqli($cfg['host'], $cfg['user'], $cfg['pass'], $cfg['db']);
        $conn->set_charset('utf8mb4');
        return $conn;
    } catch (mysqli_sql_exception $e) {
        error_log("❌ DB Connection failed: " . $e->getMessage());
        die("<p style='color:red;'>Database connection failed. Check db.php or config.php settings.</p>");
    }
}

// ✅ Start session once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ Test Mode — if opened directly
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    echo "<h2>Database Connection Test</h2>";

    try {
        $conn = getDBConnection();
        echo "<p style='color:green;'>✅ Connected successfully to database: <strong>{$cfg['db']}</strong></p>";

        $result = $conn->query("SHOW TABLES");
        if ($result->num_rows > 0) {
            echo "<h3>📋 Tables Found:</h3><ul>";
            while ($row = $result->fetch_array()) {
                echo "<li>" . htmlspecialchars($row[0]) . "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>No tables found in <strong>{$cfg['db']}</strong>.</p>";
        }

        $conn->close();
    } catch (mysqli_sql_exception $e) {
        echo "<p style='color:red;'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}
?>

