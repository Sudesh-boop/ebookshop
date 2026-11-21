<?php
require_once('config/config.php'); // session_start() inside config.php

// Always reset cart when new books are posted
if (!empty($_POST['selected_books'])) {
    $_SESSION['selected_books'] = []; // clear old selections
    foreach ($_POST['selected_books'] as $book_id) {
        $book_id = (int)$book_id;
        if ($book_id > 0) {
            $_SESSION['selected_books'][] = $book_id;
        }
    }
}

// If no books selected at all
if (empty($_SESSION['selected_books'])) {
    header("Location: index.php?error=No books selected for checkout");
    exit;
}

// Require login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=checkout.php");
    exit;
}

include('reuse_front/header.php');
?>

<style>
  .fs-checkout-box {
    max-width: 600px;
    margin: 60px auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    font-family: "Segoe UI", Arial, sans-serif;
  }
  h2 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 24px;
    color: #333;
  }
  ul {
    padding-left: 20px;
    margin-bottom: 15px;
  }
  ul li {
    margin: 8px 0;
    font-size: 15px;
    color: #444;
  }
  label {
    font-weight: bold;
    display: block;
    margin-top: 20px;
    margin-bottom: 5px;
    color: #333;
  }
  select, button {
    width: 100%;
    padding: 12px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
  }
  select:focus {
    border-color: #007BFF;
    outline: none;
    box-shadow: 0 0 5px rgba(0,123,255,0.4);
  }
  .fs-total {
    font-weight: bold;
    margin-top: 20px;
    text-align: right;
    font-size: 18px;
    color: #222;
  }
  .fs-view-btn {
    background: #007BFF;
    color: white;
    font-weight: bold;
    border: none;
    margin-top: 25px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
  }
  .fs-view-btn:hover {
    background: #0056b3;
    transform: translateY(-2px);
  }
  .fs-error {
    color: #d9534f;
    text-align: center;
    margin-bottom: 15px;
    font-size: 14px;
  }
</style>

<div class="fs-checkout-box">
  <h2>Checkout</h2>

  <?php if (!empty($_GET['error'])): ?>
    <p class="fs-error"><?= htmlspecialchars($_GET['error']) ?></p>
  <?php endif; ?>

  <p>You are buying the following books:</p>
  <ul>
    <?php
    $total_price = 0;
    foreach ($_SESSION['selected_books'] as $book_id) {
        $sql = "SELECT title, price FROM books WHERE id = ?";
        $stmt = mysqli_prepare($connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $book_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($result && ($book = mysqli_fetch_assoc($result))) {
            echo "<li>" . htmlspecialchars($book['title']) . " - Rs. " . number_format($book['price'], 2) . "</li>";
            $total_price += $book['price'];
        }
    }
    ?>
  </ul>

  <div class="fs-total">Total: Rs. <?= number_format($total_price, 2) ?></div>

  <form action="process_payment.php" method="post">
    <label>Choose Payment Method:</label>
    <select name="payment_method" required>
      <option value="">--Select--</option>
      <option value="esewa">eSewa</option>
      <!-- add other gateways if needed -->
    </select>
    <button type="submit" class="fs-view-btn">Confirm and Pay</button>
  </form>
</div>

<?php include('reuse_front/footer.php'); ?>