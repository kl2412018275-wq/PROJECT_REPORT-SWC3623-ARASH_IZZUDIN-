<?php 
include 'header.php'; 

// --- CONTACT FORM LOGIC ---
$contact_msg = "";
if (isset($_POST['send_message'])) {
    $contact_msg = "<script>alert('Thank you! Your message has been sent to our team.');</script>";
}
echo $contact_msg;
?>

<!-- ==========================
     POP-UP MODAL (NEW FEATURE)
     ========================== -->
<style>
    /* The Background Overlay */
    .popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 9999;
        display: none; /* Hidden by default */
        justify-content: center;
        align-items: center;
    }

    /* The White Box */
    .popup-box {
        background: white;
        width: 500px;
        max-width: 90%;
        padding: 0;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        text-align: center;
        position: relative;
        overflow: hidden;
        animation: slideDown 0.5s ease;
    }

    @keyframes slideDown {
        from { transform: translateY(-50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    /* Close 'X' Button */
    .close-popup {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 24px;
        font-weight: bold;
        color: #333;
        cursor: pointer;
    }
    .close-popup:hover { color: #D32F2F; }

    /* Popup Content Styling */
    .popup-header {
        background: #D32F2F;
        color: white;
        padding: 20px;
    }
    .popup-body {
        padding: 30px;
    }
</style>

<!-- The HTML Structure of the Popup -->
<div id="salePopup" class="popup-overlay">
    <div class="popup-box">
        <span class="close-popup" onclick="closePopup()">&times;</span>
        
        <div class="popup-header">
            <h2 style="margin:0; text-transform: uppercase; letter-spacing: 2px;">Flash Sale Alert!</h2>
        </div>
        
        <div class="popup-body">
            <h3 style="color: #333;">New Winter Collection Dropping Soon!</h3>
            <p style="color: #666; line-height: 1.6;">
                Get ready! A huge shipment of <strong>Nike</strong> and <strong>Adidas</strong> bundles is arriving next Monday.
            </p>
            <hr style="border:0; border-top:1px solid #eee; margin: 20px 0;">
            <p style="font-weight: bold; color: #D32F2F; font-size: 18px;">Up to 50% OFF on Casual Wear</p>
            <br>
            <button class="btn" onclick="closePopup()" style="width: 100%; background: #333;">Start Browsing Now</button>
        </div>
    </div>
</div>

<script>
    // Show Popup after 1 second
    window.onload = function() {
        setTimeout(function() {
            document.getElementById('salePopup').style.display = 'flex';
        }, 1000); // 1000ms = 1 second delay
    };

    // Close Popup Function
    function closePopup() {
        document.getElementById('salePopup').style.display = 'none';
    }
</script>

<!-- ==========================
     END POP-UP
     ========================== -->


<!-- Notification Bar -->
<div class="alert-bar" style="display: flex; justify-content: center; align-items: center; gap: 10px; font-size: 15px;">
    <span>❄️</span> 
    <span><strong>NOTICE:</strong> New Winter Collection arriving next week! Huge sales coming soon.</span>
</div>

<!-- Hero Section -->
<div class="hero" style="
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('banner.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 500px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
    background-color: #333;
">
    <div>
        <h1 style="font-size: 60px; margin: 0; text-transform: uppercase; font-weight: 700; letter-spacing: 2px;">
            Welcome to <span style="color: #D32F2F;">SHOES BUNDLE</span>
        </h1>
        <p style="font-size: 20px; font-weight: 300; margin-top: 15px; opacity: 0.9;">
            Premium Quality. Authentic Brands. Unbeatable Prices.
        </p>
        <br>
        <a href="products.php" class="btn" style="background: #D32F2F; padding: 15px 30px; font-size: 16px; border: none; color: white;">Shop Now</a>
    </div>
</div>

<!-- NEW ARRIVALS SECTION -->
<div class="container" style="margin-bottom: 80px;">
    <div style="text-align: center;">
        <h2 class="section-title">New Arrivals</h2>
    </div>

    <div class="product-grid">
        <?php
        $sql = "SELECT * FROM products ORDER BY id DESC LIMIT 3";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $img = !empty($row['image_url']) ? $row['image_url'] : 'https://via.placeholder.com/300x250?text=No+Image';
                
                echo '<div class="product-card">';
                echo '<img src="'.$img.'" alt="'.$row['name'].'">';
                echo '<div class="card-details">';
                echo '<div class="category">' . $row["category"] . '</div>';
                echo '<h3>' . $row["name"] . '</h3>';
                echo '<div class="price">RM ' . $row["price"] . '</div>';
                echo '<a href="product_details.php?id='.$row['id'].'" class="btn" style="background-color: #555;">View Details</a>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo "<p style='text-align:center'>No products loaded yet.</p>";
        }
        ?>
    </div>
    
    <div style="text-align:center;">
        <a href="products.php" class="btn">View All Products</a>
    </div>
</div>

<!-- ABOUT US SECTION -->
<div style="background-color: white; padding: 80px 0;">
    <div class="container">
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 50px;">
            <div style="flex: 1; min-width: 300px;">
                <h2 style="font-size: 32px; color: var(--dark-black); margin-bottom: 20px;">About <span style="color: #D32F2F;">Us</span></h2>
                <p style="font-size: 16px; line-height: 1.8; color: #555;">
                    Welcome to <strong>SHOES BUNDLE</strong>, your number one source for premium branded footwear at bundle prices. We search the globe to bring you the best condition shoes from top brands.
                </p>
                <div style="margin-top: 20px; display: flex; gap: 40px;">
                    <div style="border-left: 3px solid #D32F2F; padding-left: 15px;">
                        <h3 style="margin:0; font-size: 24px; color: #D32F2F;">5k+</h3>
                        <p style="margin:0; font-size: 14px; color: #777;">Sold Pairs</p>
                    </div>
                    <div style="border-left: 3px solid #D32F2F; padding-left: 15px;">
                        <h3 style="margin:0; font-size: 24px; color: #D32F2F;">100%</h3>
                        <p style="margin:0; font-size: 14px; color: #777;">Authentic</p>
                    </div>
                </div>
            </div>
            <div style="flex: 1; min-width: 300px;">
                <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=800" 
                     style="width: 100%; height: 400px; object-fit: cover; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            </div>
        </div>
    </div>
</div>

<!-- CONTACT US SECTION -->
<div style="background-color: #111; color: white; padding: 80px 0;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 50px;">
            <h2 style="font-size: 32px; margin-bottom: 10px;">Contact <span style="color: #D32F2F;">Us</span></h2>
            <p style="color: #888;">Have questions? Get in touch with our team.</p>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 50px;">
            <div style="flex: 1; min-width: 300px;">
                <div style="margin-bottom: 30px;">
                    <h3 style="color: #D32F2F; margin-bottom: 10px;">Visit Store</h3>
                    <p style="color: #ccc;">123 Jalan Bundle, Kuala Lumpur,<br>50450, Malaysia.</p>
                </div>
                <div style="margin-bottom: 30px;">
                    <h3 style="color: #D32F2F; margin-bottom: 10px;">Email Us</h3>
                    <p style="color: #ccc;">support@shoesbundle.com.my</p>
                </div>
                <div style="margin-bottom: 30px;">
                    <h3 style="color: #D32F2F; margin-bottom: 10px;">Call Us</h3>
                    <p style="color: #ccc;">+60 12-345 6789</p>
                </div>
            </div>

            <div style="flex: 1; min-width: 300px; background: #222; padding: 30px; border-radius: 8px;">
                <form method="POST" action="">
                    <label style="color: #fff;">Your Name</label>
                    <input type="text" name="name" required style="width: 100%; padding: 10px; margin: 10px 0 20px 0; background: #333; border: 1px solid #444; color: white; border-radius: 4px;">
                    
                    <label style="color: #fff;">Your Email</label>
                    <input type="email" name="email" required style="width: 100%; padding: 10px; margin: 10px 0 20px 0; background: #333; border: 1px solid #444; color: white; border-radius: 4px;">
                    
                    <label style="color: #fff;">Message</label>
                    <textarea name="message" rows="4" required style="width: 100%; padding: 10px; margin: 10px 0 20px 0; background: #333; border: 1px solid #444; color: white; border-radius: 4px;"></textarea>
                    
                    <button type="submit" name="send_message" class="btn" style="width: 100%; background: #D32F2F; border: none; font-size: 16px;">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>