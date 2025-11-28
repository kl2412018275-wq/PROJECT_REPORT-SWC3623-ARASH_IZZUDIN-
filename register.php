<?php 
// 1. Logic First
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include 'db_connect.php'; 

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $check = "SELECT * FROM users WHERE username='$username'";
    $res = $conn->query($check);

    if ($res->num_rows > 0) {
        $error = "Username already taken!";
    } else {
        $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'user')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Registration Successful! Please Login.'); window.location='login.php';</script>";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>

<!-- 2. Design Second -->
<?php include 'header.php'; ?>

<div class="container" style="max-width: 400px; margin-top: 50px;">
    <h2 class="section-title">Register</h2>
    
    <?php if(isset($error)): ?>
        <p style="color: red; text-align: center;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label style="font-weight:bold;">Username:</label><br>
        <input type="text" name="username" required style="width:100%; padding:10px; margin-bottom:15px;"><br>
        
        <label style="font-weight:bold;">Password:</label><br>
        <input type="password" name="password" required style="width:100%; padding:10px; margin-bottom:15px;"><br>
        
        <button type="submit" name="register" class="btn" style="width:100%;">Create Account</button>
    </form>
</div>

<?php include 'footer.php'; ?>