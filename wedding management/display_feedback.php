<?php
// Database connection (replace with your own details)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dbwedding";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch feedback from database
$sql = "SELECT * FROM feedback ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output each feedback
    while($row = $result->fetch_assoc()) {
        echo "<div class='feedback-item'>";
        echo "<h4>" . $row['name'] . " (Rating: " . $row['rating'] . "/5)</h4>";
        echo "<p>" . $row['feedback'] . "</p>";
        echo "<p><strong>Email:</strong> " . $row['email'] . "</p>";
        echo "<p><i>Posted on " . $row['created_at'] . "</i></p>";
        echo "</div>";
    }
} else {
    echo "No feedback available.";
}

$conn->close();
?>