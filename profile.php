<?php 
include 'header.php'; 

// 1. Security Check
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";

// 2. Handle Form Submission (Update Profile)
if (isset($_POST['update_profile'])) {
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    
    // Update Database
    $sql = "UPDATE users SET full_name='$full_name', phone='$phone', address='$address' WHERE id='$user_id'";
    
    if ($conn->query($sql) === TRUE) {
        $msg = "<p style='color:green; text-align:center;'>✅ Profile Saved Successfully!</p>";
    } else {
        $msg = "<p style='color:red; text-align:center;'>Error updating profile.</p>";
    }
}

// 3. Fetch Current Data
$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<div class="container" style="margin-top:50px; margin-bottom:50px;">
    <h2 class="section-title">My Profile & Shipping Info</h2>
    
    <?php echo $msg; ?>

    <div style="max-width: 600px; margin: 0 auto; background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        
        <p style="text-align:center; color:#666; margin-bottom:20px;">
            Please complete your details so we can ship your orders correctly.
        </p>

        <form method="post" action="">
            
            <!-- Username (Read Only) -->
            <label style="font-weight: 600; display:block; margin-bottom: 5px;">Username:</label>
            <input type="text" value="<?php echo $row['username']; ?>" disabled style="width: 100%; padding: 10px; margin-bottom: 15px; background: #eee; border: 1px solid #ccc; border-radius: 4px;">

            <!-- Full Name -->
            <label style="font-weight: 600; display:block; margin-bottom: 5px;">Full Name (Receiver Name):</label>
            <input type="text" name="full_name" value="<?php echo $row['full_name']; ?>" required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">

            <!-- Phone Number -->
            <label style="font-weight: 600; display:block; margin-bottom: 5px;">Phone Number:</label>
            <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required placeholder="012-3456789" style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">

            <!-- Shipping Address -->
            <label style="font-weight: 600; display:block; margin-bottom: 5px;">Full Shipping Address:</label>
            <textarea name="address" rows="4" required placeholder="No. 123, Jalan..." style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px; font-family: sans-serif;"><?php echo $row['address']; ?></textarea>

            <button type="submit" name="update_profile" class="btn" style="width: 100%; font-size: 16px;">Save My Details</button>
        
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>