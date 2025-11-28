<?php 
include 'header.php'; 

// 1. Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

$msg = "";

// --- LOGIC 1: DELETE ORDER ---
if (isset($_POST['delete_order'])) {
    $order_id_to_delete = $_POST['order_id'];
    $del_sql = "DELETE FROM orders WHERE id = '$order_id_to_delete'";
    if ($conn->query($del_sql) === TRUE) {
        $msg = "<p style='color:red; text-align:center;'>🗑️ Order #$order_id_to_delete deleted.</p>";
    } else {
        $msg = "<p style='color:red; text-align:center;'>Error deleting order.</p>";
    }
}

// --- LOGIC 2: RESTOCK PRODUCT ---
if (isset($_POST['restock_item'])) {
    $pid = $_POST['product_id'];
    $qty_to_add = $_POST['quantity'];
    $conn->query("UPDATE products SET stock = stock + $qty_to_add WHERE id = '$pid'");
    $msg = "<p style='color:green; text-align:center;'>✅ Stock updated successfully!</p>";
}

// --- LOGIC 3: UPDATE ORDER STATUS ---
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    $conn->query("UPDATE orders SET status = '$new_status' WHERE id = '$order_id'");
    $msg = "<p style='color:green; text-align:center;'>✅ Order #$order_id updated!</p>";
}

// --- LOGIC 4: ADD NEW PRODUCT ---
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $cat = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $desc = $_POST['description'];
    
    $target_dir = "uploads/";
    $image_path = "https://via.placeholder.com/500?text=No+Image"; 

    if (!empty($_FILES["product_image"]["name"])) {
        $filename = time() . "_" . basename($_FILES["product_image"]["name"]);
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
            $image_path = $target_file; 
        }
    }

    $sql = "INSERT INTO products (name, category, price, stock, description, image_url) 
            VALUES ('$name', '$cat', '$price', '$stock', '$desc', '$image_path')";
    
    if ($conn->query($sql) === TRUE) {
        $msg = "<p style='color:green; text-align:center;'>✅ New Product Added!</p>";
    }
}
?>

<div class="container">
    <h2 class="section-title">Admin Dashboard</h2>
    <?php echo $msg; ?>

    <!-- SECTION 1: ADD PRODUCT -->
    <div style="max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 50px;">
        <h3 style="text-align: center; margin-top: 0; color: var(--dark-black);">Add New Product</h3>
        <hr style="border: 0; border-top: 1px solid #eee; margin-bottom: 20px;">
        <form method="post" action="" enctype="multipart/form-data">
            <div style="display:flex; gap:15px;">
                <input type="text" name="name" placeholder="Shoe Name" required style="flex:1; padding:10px; border:1px solid #ccc;">
                <select name="category" style="padding:10px; border:1px solid #ccc;">
                    <option value="Sports">Sports</option>
                    <option value="Office">Office</option>
                    <option value="Casual">Casual</option>
                </select>
            </div>
            <br>
            <div style="display:flex; gap:15px;">
                <input type="number" step="0.01" name="price" placeholder="Price (RM)" required style="flex:1; padding:10px; border:1px solid #ccc;">
                <input type="number" name="stock" placeholder="Qty" value="10" required style="width:80px; padding:10px; border:1px solid #ccc;">
            </div>
            <br>
            <label>Image:</label>
            <input type="file" name="product_image" accept="image/*" required style="width:100%; padding:5px; background:#f9f9f9; border:1px solid #ccc;">
            <br><br>
            <textarea name="description" placeholder="Description" rows="2" style="width:100%; padding:10px; border:1px solid #ccc;"></textarea>
            <br><br>
            <button type="submit" name="add_product" class="btn" style="width:100%;">Add Product</button>
        </form>
    </div>

    <style>
        .admin-table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .admin-table th, .admin-table td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; vertical-align: middle; }
        .admin-table th { background-color: var(--dark-black); color: white; }
    </style>

    <!-- SECTION 2: INVENTORY / RESTOCK -->
    <h3 class="section-title">Inventory & Restock</h3>
    <table class="admin-table" style="margin-bottom: 50px;">
        <thead>
            <tr>
                <th>Product</th>
                <th>Category</th>
                <th>Current Stock</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $prod_sql = "SELECT * FROM products ORDER BY stock ASC"; 
            $prod_res = $conn->query($prod_sql);

            if ($prod_res->num_rows > 0) {
                while($row = $prod_res->fetch_assoc()) {
                    $stock = $row['stock'];
                    $bg_color = ($stock == 0) ? "#ffebee" : (($stock < 5) ? "#fff3e0" : "transparent");
                    $status_text = ($stock == 0) ? "<span style='color:red; font-weight:bold;'>OUT OF STOCK</span>" : "";

                    echo "<tr style='background-color: $bg_color;'>";
                    echo "<td><div style='display:flex; align-items:center; gap:10px;'><img src='".$row['image_url']."' width='40' height='40' style='border-radius:4px; object-fit:cover;'><strong>" . $row['name'] . "</strong></div></td>";
                    echo "<td>" . $row['category'] . "</td>";
                    echo "<td>" . $stock . " " . $status_text . "</td>";
                    echo "<td>
                            <form method='POST' style='display:flex; gap:5px; align-items:center;'>
                                <input type='hidden' name='product_id' value='".$row['id']."'>
                                <input type='number' name='quantity' value='10' min='1' style='width:60px; padding:5px; border:1px solid #ccc;'>
                                <button type='submit' name='restock_item' class='btn' style='padding:5px 10px; font-size:12px; background-color:#2ecc71; border:none;'>+ Restock</button>
                            </form>
                          </td>";
                    echo "</tr>";
                }
            }
            ?>
        </tbody>
    </table>

    <!-- SECTION 3: MANAGE ORDERS (UPDATED WITH ADDRESS) -->
    <h3 class="section-title">Manage Customer Orders</h3>
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Item</th>
                <th>Shipping Info</th> <!-- NEW COLUMN -->
                <th>Status</th>
                <th>Action</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Updated SQL to fetch address, phone, full_name
            $order_sql = "SELECT orders.id, orders.status, 
                                 users.username, users.full_name, users.phone, users.address, 
                                 products.name 
                          FROM orders 
                          JOIN users ON orders.user_id = users.id 
                          JOIN products ON orders.product_id = products.id 
                          ORDER BY orders.id DESC";
            $order_res = $conn->query($order_sql);

            if ($order_res->num_rows > 0) {
                while($row = $order_res->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>#" . $row['id'] . "</td>";
                    echo "<td>" . $row['name'] . "</td>";
                    
                    // --- DISPLAY SHIPPING INFO ---
                    echo "<td style='font-size: 13px;'>
                            <strong>Name:</strong> " . ($row['full_name'] ? $row['full_name'] : $row['username']) . "<br>
                            <strong>Phone:</strong> " . ($row['phone'] ? $row['phone'] : '<span style="color:red">Not set</span>') . "<br>
                            <strong>Addr:</strong> " . ($row['address'] ? $row['address'] : '<span style="color:red">Not set</span>') . "
                          </td>";
                    
                    // Status Color
                    $color = ($row['status'] == 'Completed') ? 'green' : (($row['status'] == 'Pending') ? 'orange' : (($row['status'] == 'Pre-order') ? 'blue' : 'black'));
                    echo "<td style='color:$color; font-weight:bold;'>" . $row['status'] . "</td>";
                    
                    // Update Status Form
                    echo "<td>
                            <form method='POST' style='display:flex; gap:5px;'>
                                <input type='hidden' name='order_id' value='".$row['id']."'>
                                <select name='status' style='padding:5px;'>
                                    <option value='Pending' ".($row['status']=='Pending'?'selected':'').">Pending</option>
                                    <option value='Pre-order' ".($row['status']=='Pre-order'?'selected':'').">Pre-order</option>
                                    <option value='Shipped' ".($row['status']=='Shipped'?'selected':'').">Shipped</option>
                                    <option value='Completed' ".($row['status']=='Completed'?'selected':'').">Completed</option>
                                    <option value='Cancelled' ".($row['status']=='Cancelled'?'selected':'').">Cancelled</option>
                                </select>
                                <button type='submit' name='update_status' class='btn' style='padding:5px 10px; font-size:12px;'>Update</button>
                            </form>
                          </td>";

                    // DELETE BUTTON
                    echo "<td>";
                    if ($row['status'] == 'Completed' || $row['status'] == 'Cancelled') {
                        echo "<form method='POST' onsubmit='return confirm(\"Are you sure you want to delete this order?\");'>
                                <input type='hidden' name='order_id' value='".$row['id']."'>
                                <button type='submit' name='delete_order' class='btn' style='background-color:#c0392b; padding:5px 10px; font-size:12px; border:none;'>🗑️</button>
                              </form>";
                    }
                    echo "</td>";

                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center;'>No orders found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
    <br><br>
</div>

<?php include 'footer.php'; ?>