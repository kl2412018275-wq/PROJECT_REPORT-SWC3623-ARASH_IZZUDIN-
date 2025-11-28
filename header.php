<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include 'db_connect.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHOES BUNDLE | Official Store</title>
    <!-- Google Fonts for Professional Look -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-red: #D32F2F;
            --dark-black: #111111;
            --grey: #f4f4f4;
            --white: #ffffff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--grey);
            color: #333;
        }

        /* --- Navigation Bar --- */
        nav {
            background-color: var(--dark-black);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        nav .logo {
            color: var(--white);
            font-size: 24px;
            font-weight: 700;
            text-decoration: none;
            letter-spacing: 2px;
        }
        nav .logo span { color: var(--primary-red); }
        
        nav ul { list-style: none; margin: 0; padding: 0; display: flex; gap: 25px; align-items: center; }
        nav a {
            color: var(--white);
            text-decoration: none;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 14px;
            transition: 0.3s;
        }
        nav a:hover { color: var(--primary-red); }

        /* --- Notification Bar --- */
        .alert-bar {
            background-color: var(--primary-red);
            color: white;
            text-align: center;
            padding: 8px;
            font-size: 14px;
            font-weight: 500;
        }

        /* --- Layout & Grid --- */
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px;
        }

        .section-title {
            text-align: center;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 30px;
            color: var(--dark-black);
            text-transform: uppercase;
            border-bottom: 3px solid var(--primary-red);
            display: inline-block;
            padding-bottom: 5px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            padding-bottom: 50px;
        }

        /* --- Product Card Design --- */
        .product-card {
            background: var(--white);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .product-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        .card-details { padding: 20px; text-align: center; }
        .card-details h3 { margin: 10px 0; font-size: 18px; color: #333; }
        .card-details .category { color: #777; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
        .card-details .price { font-size: 20px; font-weight: 700; color: var(--primary-red); margin: 10px 0; }

        /* --- Buttons --- */
        .btn {
            background-color: var(--dark-black);
            color: white;
            padding: 12px 25px;
            border: none;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
            text-transform: uppercase;
            font-weight: 600;
            font-size: 13px;
            letter-spacing: 1px;
            transition: 0.3s;
            cursor: pointer;
        }
        .btn:hover { background-color: var(--primary-red); }
        
        .footer { background: var(--dark-black); color: #777; text-align: center; padding: 20px; margin-top: 50px; }
    </style>
</head>
<body>

<nav>
    <a href="index.php" class="logo">SHOES <span>BUNDLE</span></a>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Shop All</a></li>
        
        <!-- LOGIC: If User is Logged In -->
        <?php if(isset($_SESSION['user_id'])): ?>
            
            <!-- NEW: My Profile Link -->
            <li><a href="profile.php" style="color: #fff;">My Profile</a></li>
            
            <!-- My Orders Link -->
            <li><a href="my_orders.php" style="color: #00d2d3;">My Orders</a></li>

            <!-- Admin Link (Only if Admin) -->
            <?php if($_SESSION['role'] == 'admin'): ?>
                <li><a href="admin.php" style="color: #f1c40f;">Admin</a></li>
            <?php endif; ?>
            
            <li><a href="logout.php">Logout</a></li>
            
        <!-- LOGIC: If Guest (Not Logged In) -->
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
        <?php endif; ?>
    </ul>
</nav>