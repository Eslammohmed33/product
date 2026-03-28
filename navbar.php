<nav class="navbar navbar-dark bg-dark navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand text-warning" href="index.php">🔥 TechStore</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">about</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php">Cart (<?php echo count($_SESSION['cart'] ?? []); ?>)</a></li> 
        <button onclick="toggleDark()" class="btn btn-warning ms-3"> color themes🔁</button>
      </ul>
    </div>
  </div>
</nav>