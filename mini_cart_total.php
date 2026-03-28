<?php
session_start();
include 'config.php';

$total = 0;

if(!empty($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $id => $qty){
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $p = $stmt->fetch();
        if($p){
            $total += $p['price'] * $qty;
        }
    }
}

echo $total; 