<?php
// =============================================
// STEP 1: db_connect.php
// Save as: C:/xampp/htdocs/AmrutaSaree/db_connect.php
// =============================================

$host     = "localhost";       // Do not change this
$db_name  = "amruta_sarees";  // Your database name
$username = "root";            // XAMPP default
$password = "";                // XAMPP default = empty

$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>