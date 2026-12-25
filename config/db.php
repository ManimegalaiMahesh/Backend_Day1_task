<?php
// Database connection (XAMPP defaults). Run database/schema.sql first.
$conn = new mysqli("localhost", "root", "", "student_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
