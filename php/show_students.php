 <?php
 
require_once __DIR__ . '/db.php';
$conn = getDBConnection();




// Database connection details
$servername = "localhost";
$username = "root"; // default in XAMPP
$password = ""; // no password by default
$database = "student_management";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to get data
$sql = "SELECT * FROM students";
$result = $conn->query($sql);

// Display data in an HTML table
if ($result->num_rows > 0) {
    echo "<h2>Student List</h2>";
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>full_name</th><th>student_id</th><th>email</th><th>course</th></tr>";

    // Output rows
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["ID"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["full_name"]) . "</td>";
		echo "<td>" . htmlspecialchars($row["student_id"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["course"]) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "No students found.";
}

$conn->close();
?>