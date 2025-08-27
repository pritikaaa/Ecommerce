<?php
include('connection.php'); // Using database connection file here
?>
<br><br>
<div class="container">
   <div class="row" style="padding 3px;">
   <?php
   $records = mysqli_query($dbconn,"select * from products"); // fetch data from database
    while($data = mysqli_fetch_assoc($records))
    {
   ?>
  <div class='col-lg-3 col-md-4' style='text-align: center; padding: 3px;'>
    <div class='card' style='width: 16rem; border: none; padding: 2px; background-color: #EBF5FB; border-radius: 5px;'>
    <img src='../admin/images/<?php echo $data['pimage']; ?>' class='card-img-top'height='200px'>
      <div class='card-body' style='text-align: center;'>
        <h4 class='card-title text-primary'><?php echo $data['pname']; ?></h4>
        <span class="text-info">Price: <?php echo $data['price']; ?></span>
        <p><?php echo $data['pdescription']; ?></p>
        <form method="post" action="cart.php">
    <input type="hidden" name="product_id" value="<?= $row['id']; ?>">
    <input type="hidden" name="product_name" value="<?= $row['name']; ?>">
    <input type="hidden" name="product_price" value="<?= $row['price']; ?>">
    <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
</form>

        <!-- <a href='index.php?page=order_page&productid=<?php echo $data['pid']; ?>' class='btn btn-info'>order now</a> -->
    </div>
</div>
</div>
<?php
}
?>
</div>
</div>