<?php
// START LOGIN LOGIC (Must be at the very top)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';

// Check if form is submitted
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role']; 
        
        // Redirect based on role
        if($row['role'] == 'admin') {
            header("Location: admin.php");
            exit(); // Stop loading this page
        } else {
            header("Location: index.php");
            exit(); // Stop loading this page
        }
    } else {
        $error_msg = "Invalid Username or Password!";
    }
}
// END LOGIN LOGIC
?>

<!-- NOW we load the design -->
<?php include 'header.php'; ?>

<div class="container" style="max-width: 400px; margin-top: 50px;">
    <h2 class="section-title">Login</h2>
    
    <?php if(isset($error_msg)): ?>
        <p style="color: red; text-align: center;"><?php echo $error_msg; ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label style="font-weight:bold;">Username:</label><br>
        <input type="text" name="username" required style="width:100%; padding:10px; margin-bottom:15px;"><br>
        
        <label style="font-weight:bold;">Password:</label><br>
        <input type="password" name="password" required style="width:100%; padding:10px; margin-bottom:15px;"><br>
        
        <button type="submit" name="login" class="btn" style="width:100%;">Login</button>
    </form>
    
    <p style="text-align:center; margin-top:15px;">
        Don't have an account? <a href="register.php" style="color:red;">Register here</a>
    </p>
</div>

<?php include 'footer.php'; ?>