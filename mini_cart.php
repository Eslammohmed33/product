<?php
include 'config.php';
if(!empty($_SESSION['cart'])){
  foreach($_SESSION['cart'] as $id=>$qty){
    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([$id]);
    $p = $stmt->fetch();
    if(!$p) continue;
    $subtotal = $p['price'] * $qty;
    echo "<div class='item'>
            <span>{$p['name']} (x$qty)</span>
            <div>
              <span>$subtotal EGP</span>
              <a href='remove_from_cart.php?id={$p['id']}' class='btn btn-sm btn-danger' onclick='removeItem({$p['id']});return false;'>X</a>
            </div>
          </div>";
  }
}else{
  echo "<p style='padding:5px;'>Cart is empty.</p>";//علشان اعمل استيل 
}