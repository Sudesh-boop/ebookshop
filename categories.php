<?php include('reuse_front/header.php'); ?>

<h1 class="fs-section-title"><center>All Categories</h1>

<?php
$sql = "SELECT * FROM categories ORDER BY title ASC";
$result = mysqli_query($connection, $sql);
?>

<div class="fs-cat-grid">
  <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <div class="fs-cat-card">
      <a href="books.php?category_id=<?php echo $row['id']; ?>">
        <img src="uploads/categories/<?php echo $row['image']; ?>" class="fs-cat-img">
        <div class="fs-cat-title"><?php echo htmlspecialchars($row['title']); ?></div>
      </a>
    </div>
  <?php } ?>
</div>

<div class="about-service" style="margin:40px auto; padding:20px; max-width:900px; text-align:center; background:#f9f9f9; border-radius:8px;font-size:18px;">
  
</div>

<?php include('reuse_front/footer.php'); ?>
