<?php
require_once("./product.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="row g-4">
    <?php foreach($products as $product):?>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="<?=$product->image?>"  class="card-img-top" alt="iPhone 14">
        <div class="card-body">
          <h5 class="card-title"><?=$product->name?></h5>
          <p class="card-text"><?=$product->description?></p>
          <p><strong>Brand :</strong> <?=$product->brand?></p>
          <p><strong>Price :</strong> <?=$product->price?> EGP</p>
          <p><strong>Tax :</strong> <?=$product->tax?>%</p>
          <p><strong>Discount : </strong> 5%</p>
          <p><strong>Price After Discount : </strong><?=$product->priceAfterDiscount(5)?> EGP</p>
          <p><strong>Total Price : </strong><?=$product->getFinalPrice()?> EGP</p>
        </div>
      </div>
    </div>
    <?php endforeach;?>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>