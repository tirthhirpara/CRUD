<?php
include 'db.php';

// Drop table if exists (optional for fresh setup)
$conn->query("DROP TABLE IF EXISTS students");

// Create table
$sql = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    enroll VARCHAR(12) NOT NULL,
    mobile VARCHAR(10) NOT NULL,
    course VARCHAR(50) NOT NULL,
    previouscourse VARCHAR(50) NOT NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "Table created successfully!";
} else {
    echo "Error creating table: " . $conn->error;
}
?>
