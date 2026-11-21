<?php
session_start();
include('reuse_front/header.php');

// Fetch all books
$book_sql = "SELECT * FROM books ORDER BY id DESC";
$book_result = mysqli_query($connection, $book_sql);
?>

<h1 class="fs-section-title">Explore Books</h1>

<form action="checkout.php" method="post">
  <div class="fs-book-grid">
    <?php while ($book = mysqli_fetch_assoc($book_result)) { ?>
      <div class="fs-book-card">
        
        <!-- Book Image -->
        <?php if (!empty($book['image'])) { ?>
          <img src="uploads/books/<?php echo htmlspecialchars($book['image']); ?>" class="fs-book-img">
        <?php } ?>

        <!-- Book Title -->
        <div class="fs-book-title"><?php echo htmlspecialchars($book['title']); ?></div>

        <!-- Book Price -->
        <div class="fs-book-price">Rs. <?php echo number_format($book['price'], 2); ?></div>

        <!-- Just text "Buy" -->
        <div class="fs-book-buy">Buy</div>

        <!--  Checkbox for selecting -->
        <label>
          <input type="checkbox" name="selected_books[]" value="<?php echo $book['id']; ?>"
            <?php if (isset($_SESSION['selected_books']) && in_array($book['id'], $_SESSION['selected_books'])) echo "checked"; ?>>
          Select to Checkout
        </label>

        <!--  Tick if already selected -->
        <?php if (isset($_SESSION['selected_books']) && in_array($book['id'], $_SESSION['selected_books'])) { ?>
          <span class="fs-book-tick">✅ Already Selected</span>
        <?php } ?>
      </div>
    <?php } ?>
  </div>

  <button type="submit" class="fs-view-btn">Proceed to Checkout</button>
</form>

<!-- for index About Section -->
<div class="about-service" style="margin:40px auto; padding:20px; max-width:900px; text-align:center; background:#f9f9f9; border-radius:8px;font-size:18px;">
  <h2>About An E-Book Shop</h2>
  <p>
    Welcome to our eBook shop — your trusted destination for novels, biographies, art, and science books. 
    
    Our mission is to make reading simple, affordable, and enjoyable for everyone.
  </p>
</div>


<?php include('reuse_front/footer.php'); ?>