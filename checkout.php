<?php 
include 'config.php';
session_start();

$orderPlaced = false;
$orderDetails = [];
$total = 0;

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'] ?? '';
    $address = $_POST['address'] ?? '';
    $phone = $_POST['phone'] ?? '';

    if(!empty($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $id=>$qty){
            $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
            $stmt->execute([$id]);
            $p = $stmt->fetch();
            if(!$p) continue;
            $subtotal = $p['price'] * $qty;
            $total += $subtotal;
            $orderDetails[] = [
                'name'=>$p['name'],
                'qty'=>$qty,
                'price'=>$p['price'],
                'subtotal'=>$subtotal
            ];
        }
        $orderPlaced = true;
        $_SESSION['cart'] = [];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Checkout</title>
</head>
<body>
<?php include __DIR__ . '/navbar.php'; ?>

<div class="container mt-5">
<h2>Checkout</h2>

<?php if(!$orderPlaced): ?>
<form method="post">
    <input name="name" class="form-control mb-2" placeholder="Name" required>
    <input name="address" class="form-control mb-2" placeholder="Address" required>
    <input name="phone" class="form-control mb-2" placeholder="Phone" required>
    <button class="btn btn-success">Place Order</button>
</form>
<?php else: ?>
<div class="alert alert-success">✅ Your order has been placed!</div>
<h4>Order Details:</h4>
<table class="table table-bordered">
<thead>
<tr>
<th>Product</th>
<th>Qty</th>
<th>Price</th>
<th>Subtotal</th>
</tr>
</thead>
<tbody>
<?php foreach($orderDetails as $item): ?>
<tr>
<td><?php echo $item['name']; ?></td>
<td><?php echo $item['qty']; ?></td>
<td><?php echo $item['price']; ?> EGP</td>
<td><?php echo $item['subtotal']; ?> EGP</td>
</tr>
<?php endforeach; ?>
<tr>
<td colspan="3" class="text-end"><strong>Total:</strong></td>
<td><strong><?php echo $total; ?> EGP</strong></td>
</tr>
</tbody>
</table>
<a href="index.php" class="btn btn-primary">Back to Store</a>
<?php endif; ?>

</div>

<script>
if(localStorage.getItem("darkMode") === "true"){
 document.body.classList.add("dark");
}
</script>
<style>
.dark{background:#121212;color:white;}
.dark .card{background:#1e1e1e;color:white;}
</style>
</body>
</html>