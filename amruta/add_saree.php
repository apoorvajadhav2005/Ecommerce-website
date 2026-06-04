<?php
// =============================================
// STEP 5: add_saree.php
// This runs when owner submits the admin form
// Save as: C:/xampp/htdocs/AmrutaSaree/add_saree.php
// NOTE: rename STEP5_add_saree.php to add_saree.php
// Also update STEP4 form action to: action="add_saree.php"
// =============================================

require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form values
    $name        = trim($_POST['name']);
    $category    = trim($_POST['category']);
    $price       = floatval($_POST['price']);
    $cost_price  = floatval($_POST['cost_price'] ?? 0);
    $stock       = intval($_POST['stock'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    // --- Handle photo upload ---
    $photo = "";
    if (!empty($_FILES['photo']['name'])) {

        // Create uploads folder if it doesn't exist
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Make a unique filename using time + original name
        $original   = basename($_FILES['photo']['name']);
        $filename   = time() . "_" . preg_replace('/\s+/', '_', $original);
        $target     = $upload_dir . $filename;

        // Only allow safe image types
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext     = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            die("Error: Only JPG, PNG, WEBP images are allowed.");
        }

        // Move the uploaded file to uploads folder
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
            $photo = $filename;
        } else {
            die("Error: Could not save photo. Check uploads/ folder permissions.");
        }
    }

    // --- Save to database ---
    $stmt = $conn->prepare(
        "INSERT INTO sarees (name, category, photo, price, cost_price, stock, description)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param(
        "sssddis",
        $name, $category, $photo, $price, $cost_price, $stock, $description
    );

    if ($stmt->execute()) {
        // Go back to admin panel with success message
        header("Location: admin_panel.html?added=1");
    } else {
        echo "Database error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>