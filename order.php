<?php
// 1. Start Session & Connect Database
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';

// 2. Check if user is logged in and product_id is sent
if (isset($_SESSION['user_id']) && isset($_POST['product_id'])) {
    
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    
    // 3. Insert the Order into Database
    $sql = "INSERT INTO orders (user_id, product_id) VALUES ('$user_id', '$product_id')";
    
    if ($conn->query($sql) === TRUE) {
        // 4. Reduce Stock by 1
        $conn->query("UPDATE products SET stock = stock - 1 WHERE id = '$product_id'");
        
        // 5. Success Message & Redirect
        echo "<script>
                alert('Thank you! Your order has been placed successfully.');
                window.location.href = 'products.php';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }

} else {
    // If not logged in or accessed directly, go to login
    header("Location: login.php");
    exit();
}
?>