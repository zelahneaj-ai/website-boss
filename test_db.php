<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db.php';

if ($conn && !$conn->connect_error) {
    echo "<h2>SUCCESS: Connected to database successfully!</h2>";
    $result = $conn->query("SHOW TABLES");
    echo "<h3>Existing Tables in Database:</h3><ul>";
    while ($row = $result->fetch_array()) {
        echo "<li>" . $row[0] . "</li>";
    }
    echo "</ul>";
} else {
    echo "<h2>ERROR: Connection failed: " . ($conn->connect_error ?? 'Unknown error') . "</h2>";
}
?>
