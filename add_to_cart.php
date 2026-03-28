<?php
session_start();
$id = (int)$_GET['id'];
$_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;