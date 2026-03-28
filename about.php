<?php 
include 'config.php';
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>About Us - TechStore</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f8f9fa;}
.dark{background:#121212;color:white;}
.dark .card{background:#1e1e1e;color:white;}
.hero-about{
    background:url('images/about_hero.jpg') center/cover no-repeat;
    height:300px;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
}
.hero-about h1{font-size:3rem; font-weight:bold;}
</style>
</head>
<body>

<!-- Navbar -->
<?php include __DIR__ . '/navbar.php'; ?>

<!-- Hero Section -->
<div class="hero-about">
  <h1>About TechStore</h1>
</div>

<!-- Content Section -->
<div class="container mt-5">
    <h2>Who We Are</h2>
    <p>Welcome to TechStore! We are your one-stop online shop for the latest electronics and gadgets. From smartphones to laptops, headphones to smartwatches, we provide top-quality products at competitive prices.</p>
    
    <h2>Our Mission</h2>
    <p>Our mission is to make technology accessible to everyone. We strive to offer a smooth shopping experience with fast delivery, excellent customer support, and genuine products you can trust.</p>
    
    <h2>Why Choose Us?</h2>
    <ul>
        <li>Wide range of electronics</li>
        <li>Trusted and secure shopping</li>
        <li>Fast and reliable delivery</li>
        <li>Excellent customer service</li>
    </ul>
    
    <p>Thank you for choosing TechStore. We hope you enjoy your shopping experience!</p>
</div>

<script>
if(localStorage.getItem("darkMode")==="true") document.body.classList.add("dark");
</script>
</body>
</html>