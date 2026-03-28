<?php 
session_start();
include 'config.php';
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>TechStore</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
/* Dark Mode */
.dark{background:#121212;color:white;}
.dark .card{background:#1e1e1e;color:white;}
.dark .btn-dark{background:#333;color:white;}

/* Mini Cart */
#mini-cart{
  position: fixed; top:70px; right:20px; width:300px; max-height:400px; overflow-y:auto;
  background:white; border:1px solid #ccc; z-index:1000; padding:5px; display:none;
}
#mini-cart h5{margin:0;padding:10px;border-bottom:1px solid #ddd;}
#mini-cart .item{display:flex; justify-content:space-between; align-items:center; padding:5px; border-bottom:1px solid #eee;}
#mini-cart .item span{margin-left:5px;}
.dark #mini-cart{background:#1e1e1e;color:white;border:1px solid #555;}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand text-warning" href="#"> TechStore</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">about</a></li>
        <li class="nav-item">
          <a class="nav-link" href="#" id="cart-btn">Cart (<span id="cart-counter"><?php echo array_sum($_SESSION['cart'] ?? []); ?></span>)</a>
        </li>
        <button onclick="toggleDark()" class="btn btn-warning ms-3">🎨</button>
      </ul>
    </div>
  </div>
</nav>

<div id="mini-cart">
  <h5>🛒 Your Cart</h5>
  <div id="cart-items"></div>
  <div id="cart-total" style="padding:10px;font-weight:bold;"></div>
  <button class="btn btn-primary w-100 mb-2" onclick="checkout()">Checkout</button>
</div>


<div class="container mt-4">
  <input type="text" id="search" class="form-control mb-4" placeholder="Search products...">
</div>


<div class="container">
<div class="row" id="product-container">
<?php
$products = $conn->query("SELECT * FROM products LIMIT 10"); 
foreach($products as $porduct){ ?>
<div class="col-md-3 mb-4 product-card">
  <div class="card shadow animate__animated animate__fadeInUp">
    <img src="<?php echo $porduct['image']; ?>" class="card-img-top" height="150">
    <div class="card-body">
      <h6><?php echo $porduct['name']; ?></h6>
      <p><?php echo $porduct['price']; ?> EGP</p>
      <button class="btn btn-success w-100 add-cart-btn" data-id="<?php echo $porduct['id']; ?>">Add to Cart</button>
    </div>
  </div>
</div>
<?php } ?>
</div>
</div>

<script>
// Dark Mode
function toggleDark(){
 document.body.classList.toggle("dark");
 localStorage.setItem("darkMode", document.body.classList.contains("dark"));
}
if(localStorage.getItem("darkMode")==="true") document.body.classList.add("dark");

// Search
document.getElementById('search').addEventListener('keyup', ()=>{
  const filter = document.getElementById('search').value.toLowerCase();
  document.querySelectorAll('.product-card').forEach(card=>{
    const text = card.innerText.toLowerCase();
    card.style.display = text.includes(filter)? 'block':'none';
  });
});

// Toggle Mini Cart
document.getElementById('cart-btn').addEventListener('click', (e)=>{
  e.preventDefault();
  const mini = document.getElementById('mini-cart');
  mini.style.display = mini.style.display==='block'?'none':'block';
});

// AJAX Add to Cart
document.querySelectorAll('.add-cart-btn').forEach(btn=>{
  btn.addEventListener('click', ()=>{
    let id = btn.dataset.id;
    fetch('add_to_cart.php?id='+id)
    .then(()=>loadCart());
  });
});

// Load Cart Items
function loadCart(){
  fetch('mini_cart.php')
  .then(res=>res.text())
  .then(html=>{
    document.getElementById('cart-items').innerHTML = html;
  });
  fetch('mini_cart_total.php')
  .then(res=>res.text())
  .then(total=>{
    document.getElementById('cart-total').innerText = "Total: "+total+" EGP";
  });
  fetch('mini_cart_count.php')
  .then(res=>res.text())
  .then(count=>{
    document.getElementById('cart-counter').innerText = count;
  });
}

// Checkout redirect
function checkout(){window.location='checkout.php';}

// Load cart on page load
loadCart();
</script>

</body>
</html>