<?php
// Assume purchase_id, amount, and method are passed to this page after payment
$purchase_id = $_GET['purchase_id']; 
$amount = $_GET['amount']; 
$method = $_GET['method']; 
$status = "success"; 
$success_message = "Payment Successful via " . $method; 

$conn = new mysqli("localhost", "root", "", "ebookshop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert into payments table
$sql = "INSERT INTO payments (purchase_id, method, amount, status, success_message, created_at) 
        VALUES (?, ?, ?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isdss", $purchase_id, $method, $amount, $status, $success_message);

if ($stmt->execute()) {
    echo "<h2>$success_message</h2>";
    echo "<p>Your purchase ID is: $purchase_id</p>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>