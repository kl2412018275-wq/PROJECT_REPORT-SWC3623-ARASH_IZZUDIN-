<?php 
include 'header.php'; 

// 1. Get the Product ID
if(isset($_GET['id'])){
    $product_id = intval($_GET['id']); 
    $sql = "SELECT * FROM products WHERE id = '$product_id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
} else {
    echo "<script>window.location.href='products.php';</script>";
    exit();
}

// 2. Stock Logic
$stock = $row['stock'];
$is_out_of_stock = ($stock <= 0);
$img = !empty($row['image_url']) ? $row['image_url'] : 'https://via.placeholder.com/500?text=No+Image';
?>

<div class="container" style="margin-top: 50px; margin-bottom: 50px;">
    <a href="products.php" class="btn" style="background: #777; font-size: 14px; margin-bottom: 20px;">&larr; Back to Shop</a>

    <div style="display: flex; flex-wrap: wrap; gap: 40px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        
        <!-- LEFT COLUMN: Image -->
        <div style="flex: 1; min-width: 300px; position: relative;">
            <img src="<?php echo $img; ?>" style="width: 100%; border-radius: 8px; object-fit: cover;">
            
            <?php if ($is_out_of_stock): ?>
                <div style="position: absolute; top: 20px; right: 20px; background: orange; color: white; padding: 10px 20px; font-weight: bold; font-size: 18px; border-radius: 5px; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">PRE-ORDER</div>
            <?php endif; ?>
        </div>

        <!-- RIGHT COLUMN: Details -->
        <div style="flex: 1; min-width: 300px;">
            <p style="color: #777; text-transform: uppercase; letter-spacing: 1px; font-size: 14px; margin-bottom: 5px;">
                Category: <?php echo $row['category']; ?>
            </p>
            
            <h1 style="margin-top: 0; font-size: 36px; color: var(--dark-black);"><?php echo $row['name']; ?></h1>
            <h2 style="color: var(--primary-red); font-size: 28px; margin-top: 10px;">RM <?php echo $row['price']; ?></h2>
            
            <?php if(!$is_out_of_stock): ?>
                <p style="color: green; font-weight: bold;">In Stock: <?php echo $stock; ?> units available</p>
            <?php else: ?>
                <p style="color: orange; font-weight: bold;">Currently Out of Stock (Pre-Order Available)</p>
            <?php endif; ?>

            <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

            <h3 style="font-size: 18px;">Product Description:</h3>
            <p style="line-height: 1.6; color: #555; font-size: 16px;">
                <?php echo nl2br($row['description']); ?>
            </p>

            <br>

            <!-- ACTION BUTTONS -->
            <?php if(isset($_SESSION['user_id'])): ?>
                <form action="order.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                    
                    <?php if ($is_out_of_stock): ?>
                        <button type="submit" class="btn" style="width: 100%; padding: 15px; font-size: 18px; background-color: orange;">Pre-Order Now</button>
                    <?php else: ?>
                        <button type="submit" class="btn" style="width: 100%; padding: 15px; font-size: 18px;">Buy Now</button>
                    <?php endif; ?>
                
                </form>
            <?php else: ?>
                <a href="login.php" class="btn" style="width: 100%; padding: 15px; font-size: 18px; background: #333; text-align: center;">Login to Purchase</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>