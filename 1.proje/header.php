<?php
session_start();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Staj Projesi</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 0; 
            background-color: #f4f4f4; }
        header { 
            background-color: #000000ff; 
            color: white; 
            padding: 15px; 
            text-align: center; }
        nav a { 
            color: white; 
            margin: 0 10px; 
            text-decoration: none; }
        table { 
            border-collapse: collapse;
            width: 80%; margin: 20px auto; 
            background-color: white; }

        th, td { 
            padding: 10px; 
            border: 1px solid #ddd; 
            text-align: center; }
        th { 
            background-color: #030303ff; 
            color: white; }
        form { 
            width: 50%; 
            margin: 20px auto; 
            background-color: white; 
            padding: 20px; 
            border: 1px solid #ccc; }
        input, textarea, select, button { 
            width: 100%; 
            padding: 10px; 
            margin: 5px 0; }
        button { 
            background-color: #080809ff; 
            color: white; 
            border: none; 
            cursor: pointer; }
        button:hover { 
            background-color: #070809ff; }
    </style>
</head>
<body>
<header>
    <h1>Staj Projesi</h1>
    <?php if(isset($_SESSION['username'])): ?>
        <nav>
            <a href="dashboard.php">Panel</a>
            <a href="add_product.php">Yeni Ürün</a>
            <a href="logout.php">Çıkış Yap</a>
        </nav>
    <?php endif; ?>
</header>
<main>
