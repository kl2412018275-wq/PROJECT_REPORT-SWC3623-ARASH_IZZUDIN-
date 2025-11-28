<?php 
include 'header.php'; 

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<div class="container">
    <h2 class="section-title">My Purchase History</h2>

    <style>
        /* Table Styling for Official Look */
        .order-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        .order-table th, .order-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .order-table th {
            background-color: var(--dark-black);
            color: white;
            text-transform: uppercase;
            font-size: 14px;
        }
        .order-table tr:hover { background-color: #f9f9f9; }
        .status-badge {
            background-color: #2ecc71;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>

    <table class="order-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Product</th>
                <th>Details</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Join Orders table with Products table to get names and images
            $sql = "SELECT orders.id as order_id, orders.order_date, orders.status, 
                           products.name, products.price, products.image_url 
                    FROM orders 
                    JOIN products ON orders.product_id = products.id 
                    WHERE orders.user_id = '$user_id' 
                    ORDER BY orders.id DESC";
            
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    // Fix Image Link if missing
                    $img = !empty($row['image_url']) ? $row['image_url'] : 'https://via.placeholder.com/100';
                    
                    echo "<tr>";
                    echo "<td>#" . $row['order_id'] . "</td>";
                    
                    echo "<td>
                            <div style='display:flex; align-items:center; gap:10px;'>
                                <img src='".$img."' width='60' height='60' style='border-radius:5px; object-fit:cover;'>
                            </div>
                          </td>";
                          
                    echo "<td>
                            <strong>" . $row['name'] . "</strong><br>
                            <span style='color: #D32F2F;'>RM " . $row['price'] . "</span>
                          </td>";
                          
                    echo "<td>" . date('d M Y, h:i A', strtotime($row['order_date'])) . "</td>";
                    
                    echo "<td><span class='status-badge'>" . $row['status'] . "</span></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center; padding:30px;'>No purchases found yet. <a href='products.php'>Go Shopping</a></td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>