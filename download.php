<?php
require_once('config/config.php'); // session_start() is inside config.php

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=download.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];

include('reuse_front/header.php');
?>

<div class="download-box">
    <h2>Your Purchased Books</h2>

    <?php
    // Handle direct download
    if (isset($_GET['download']) && isset($_GET['book_id'])) {
        $book_id = (int)$_GET['book_id'];

        $sql = "SELECT b.pdf 
                FROM purchases p
                JOIN books b ON p.book_id = b.id
                WHERE p.user_id = ? AND p.book_id = ? LIMIT 1";
        $stmt = mysqli_prepare($connection, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $book_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        if ($row && !empty($row['pdf'])) {
            $pdfFile = __DIR__ . "/bpdf/" . $row['pdf'];
            if (file_exists($pdfFile)) {
                header('Content-Type: application/pdf');
                header('Content-Disposition: attachment; filename="' . basename($pdfFile) . '"');
                header('Content-Length: ' . filesize($pdfFile));
                readfile($pdfFile);
                exit;
            } else {
                echo "<p>File not found.</p>";
            }
        } else {
            echo "<p>You have not purchased this book or PDF not available.</p>";
        }
    }

    
    // Fetch only the latest purchase batch for this user
$sql = "SELECT b.id, b.title, b.pdf, p.purchased_at, p.payment_method
        FROM purchases p
        JOIN books b ON p.book_id = b.id
        WHERE p.user_id = ?
          AND p.purchased_at = (
              SELECT MAX(p2.purchased_at)
              FROM purchases p2
              WHERE p2.user_id = ?
          )";
$stmt = mysqli_prepare($connection, $sql);
mysqli_stmt_bind_param($stmt, "ii", $user_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        echo "<ul>";
        while ($book = mysqli_fetch_assoc($result)) {
            echo "<li>" . htmlspecialchars($book['title']) .
                 " (Paid via " . htmlspecialchars($book['payment_method']) .
                 " at " . $book['purchased_at'] . ")" .
                 " - <a href='download.php?download=1&book_id=" . $book['id'] . "'>Download PDF</a></li>";
        }
        echo "</ul>";
    } else {
        echo "<p>You have not purchased any books yet.</p>";
    }
    ?>
    <br><br>
    <div class="back-btn">
        <a href="books.php">⬅ Back to Shop</a>
    </div>
</div>
<style>
    li{
        font-size:20px;
        
    }
    li a{
        text-decoration:none;
        color:red;
    }
    .back-btn{
        font-size:20px; 
        
    }
    .back-btn a hover:{
        text-decoration:none;
        
    }
    </style>
<?php include('reuse_front/footer.php'); ?>