<?php include 'header.php'; ?>

<!-- Hero Section -->
<div class="hero" style="
    height: 300px; 
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1549298916-b41d501d3772?w=1200');
    background-size: cover;
    background-position: center;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    color: white;
    margin-bottom: 30px;
">
    <h1 style="font-size: 45px; margin: 0; text-transform: uppercase; letter-spacing: 2px; font-weight: 700;">Our Collection</h1>
    <p style="font-size: 18px; margin-top: 10px; font-weight: 300;">Browse the best bundle shoes in Malaysia</p>
</div>

<div class="container">
    <!-- Filter Links -->
    <div style="text-align: center; margin-bottom: 40px;">
        <span style="margin-right: 10px; font-weight: bold; text-transform: uppercase;">Filter By:</span>
        <a href="products.php" class="btn" style="margin:5px; padding: 10px 20px;">All</a>
        <a href="products.php?cat=Sports" class="btn" style="margin:5px; padding: 10px 20px;">Sports</a>
        <a href="products.php?cat=Office" class="btn" style="margin:5px; padding: 10px 20px;">Office</a>
        <a href="products.php?cat=Casual" class="btn" style="margin:5px; padding: 10px 20px;">Casual</a>
    </div>

    <div class="product-grid">
        <?php
        $category = isset($_GET['cat']) ? $_GET['cat'] : '';
        $sql = "SELECT * FROM products";
        if ($category) {
            $sql .= " WHERE category = '$category'";
        }

        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $img = !empty($row['image_url']) ? $row['image_url'] : 'https://via.placeholder.com/300x250?text=No+Image';
                $stock = $row['stock'];
                
                // --- LOGIC: Check if Out of Stock ---
                $is_out_of_stock = ($stock <= 0);
                
                // If Out of Stock, add blur style
                $img_style = $is_out_of_stock ? 'filter: blur(4px) grayscale(100%); opacity: 0.7;' : '';
                
                echo '<div class="product-card" style="position: relative;">';
                
                // Image Container
                echo '<div style="height: 250px; overflow: hidden; position: relative;">';
                echo '<img src="'.$img.'" alt="'.$row['name'].'" style="width:100%; height:100%; object-fit:cover; transition:0.3s; '.$img_style.'">';
                
                // Add SOLD OUT Badge if stock is 0
                if ($is_out_of_stock) {
                    echo '<div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: red; color: white; padding: 10px 20px; font-weight: bold; font-size: 18px; border-radius: 5px; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">SOLD OUT</div>';
                }
                echo '</div>';
                
                // Product Details
                echo '<div class="card-details">';
                echo '<div class="category">' . $row["category"] . '</div>';
                echo '<h3>' . $row["name"] . '</h3>';
                echo '<p style="font-size:13px; color:#666; min-height: 40px;">' . substr($row['description'], 0, 60) . '...</p>';
                echo '<div class="price">RM ' . $row["price"] . '</div>';
                
                // Stock Display
                if ($is_out_of_stock) {
                    echo '<p style="color:red; font-size:12px; font-weight:bold;">Out of Stock</p>';
                } else {
                    echo '<p style="color:green; font-size:12px;">Available Stock: ' . $stock . '</p>';
                }
                
                // --- 1. VIEW DETAILS BUTTON ---
                echo '<a href="product_details.php?id='.$row['id'].'" class="btn" style="width:100%; background-color: #555; margin-bottom: 5px;">View Details</a>';
                
                // --- 2. BUY NOW BUTTON ---
                if(isset($_SESSION['user_id'])) {
                    if ($is_out_of_stock) {
                        // Disabled Button
                        echo '<button class="btn" style="width:100%; background-color: #ccc; cursor: not-allowed;" disabled>Sold Out</button>';
                    } else {
                        // Active Buy Button
                        echo '<form action="order.php" method="POST">';
                        echo '<input type="hidden" name="product_id" value="'.$row['id'].'">';
                        echo '<button type="submit" class="btn" style="width:100%;">Buy Now</button>';
                        echo '</form>';
                    }
                } else {
                    echo '<a href="login.php" class="btn" style="background:#ccc; width:100%;">Login to Buy</a>';
                }
                
                echo '</div>'; // End details div
                echo '</div>'; // End card div
            }
        } else {
            echo "<p style='text-align:center; width:100%;'>No stock available.</p>";
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>