<?php include('reuse_front/header.php'); ?>

<?php
$query = trim($_GET['query'] ?? '');
?>

<h2 class="fs-section-title">Search Results for "<?php echo htmlspecialchars($query); ?>"</h2>

<?php
if ($query !== '') {
    $sql = "SELECT * FROM books WHERE title LIKE ? OR author LIKE ? ORDER BY id DESC";
    $like = '%' . $query . '%';
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = [];
}
?>
<form method="post" action="checkout.php">
  <div class="fs-book-grid">
    <?php while ($book = mysqli_fetch_assoc($result)) { ?>
      <div class="fs-book-card">
        <img src="uploads/books/<?php echo $book['image']; ?>" class="fs-book-img">
        <div class="fs-book-title"><?= htmlspecialchars($book['title']) ?></div>
        <div class="fs-book-price">Rs. <?= number_format($book['price'], 2) ?></div>

        <!-- ✅ Checkbox -->
        <label>
          <input type="checkbox" name="selected_books[]" value="<?= $book['id'] ?>">
          Select to Checkout
        </label>
      </div>
    <?php } ?>
  </div>

  <!-- ✅ Proceed button -->
  <div style="text-align:center; margin-top:20px;">
    <button type="submit" name="action" value="proceed"
      style="padding:10px 16px; background:#28a745; color:#fff; border:none; border-radius:5px; font-weight:bold;">
      Proceed
    </button>
  </div>
</form>

<?php include('reuse_front/footer.php'); ?>