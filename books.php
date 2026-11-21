<?php
session_start();
include('reuse_front/header.php');
require_once('config/config.php');

// Get category if passed
$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
$category_title = 'All Books';

if ($category_id > 0) {
    $cat_sql = "SELECT title FROM categories WHERE id = ?";
    $cat_stmt = mysqli_prepare($connection, $cat_sql);
    mysqli_stmt_bind_param($cat_stmt, "i", $category_id);
    mysqli_stmt_execute($cat_stmt);
    $cat_result = mysqli_stmt_get_result($cat_stmt);
    $cat = mysqli_fetch_assoc($cat_result);

    if ($cat) {
        $category_title = $cat['title'];
    }
}
?>

<h1 class="fs-section-title">
  Books <?php echo $category_id > 0 ? "in " . htmlspecialchars($category_title) : ""; ?>
</h1>

<?php
// Fetch books
if ($category_id > 0) {
    $book_sql = "SELECT * FROM books WHERE category_id = ?";
    $book_stmt = mysqli_prepare($connection, $book_sql);
    mysqli_stmt_bind_param($book_stmt, "i", $category_id);
    mysqli_stmt_execute($book_stmt);
    $book_result = mysqli_stmt_get_result($book_stmt);
} else {
    $book_sql = "SELECT * FROM books ORDER BY id DESC";
    $book_result = mysqli_query($connection, $book_sql);
}
?>

<!--  Multi-select form -->
<form action="checkout.php" method="post">
  <div class="fs-book-grid">
    <?php while ($book = mysqli_fetch_assoc($book_result)) { ?>
      <div class="fs-book-card">

        <!-- Book Image -->
        <?php if (!empty($book['image'])) { ?>
          <img src="uploads/books/<?php echo htmlspecialchars($book['image']); ?>" 
               alt="<?php echo htmlspecialchars($book['title']); ?>" 
               class="fs-book-img">
        <?php } else { ?>
          <span>No Image</span>
        <?php } ?>

        <!-- Book Title -->
        <div class="fs-book-title">
          <?php echo htmlspecialchars($book['title']); ?>
        </div>

        <!-- Book Author -->
        <?php if (!empty($book['author'])) { ?>
          <div class="fs-book-author">
            <?php echo htmlspecialchars($book['author']); ?>
          </div>
        <?php } ?>

        <!-- Book Price -->
        <div class="fs-book-price">
          Rs. <?php echo number_format($book['price'], 2); ?>
        </div>

        <!--  Buy + Checkbox -->
        <div class="fs-book-buy">Buy</div>
        <label>
          <input type="checkbox" name="selected_books[]" value="<?php echo $book['id']; ?>"
            <?php if (isset($_SESSION['selected_books']) && in_array($book['id'], $_SESSION['selected_books'])) echo "checked"; ?>>
          Select to Checkout
        </label>
        <?php if (isset($_SESSION['selected_books']) && in_array($book['id'], $_SESSION['selected_books'])) { ?>
          <span class="fs-book-tick">✅ Already Selected</span>
        <?php } ?>

        
        
      

      </div>
    <?php } ?>
  </div>

  <!--  Proceed button -->
  <button type="submit" class="fs-view-btn">Proceed to Checkout</button>
</form>

<?php include('reuse_front/footer.php'); ?>