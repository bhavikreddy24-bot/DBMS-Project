<?php
// --- Database connection ---
$servername = "localhost";
$username = "root";
$password = "";
$database = "pizzahub";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Fetch menu items ---
$items = $conn->query("SELECT i.item_id, i.item_name, i.price, c.category_name 
                       FROM items i 
                       JOIN categories c ON i.category_id = c.category_id 
                       ORDER BY c.category_name, i.item_name");

// --- Handle form submission ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $selected_items = $_POST['item']; // array of item IDs
    $quantities = $_POST['quantity']; // array of quantities
    $payment_method = $_POST['payment_method'];

    // Insert customer (or find existing one by email)
    $checkCustomer = $conn->query("SELECT customer_id FROM customers WHERE email='$email'");
    if ($checkCustomer->num_rows > 0) {
        $customer = $checkCustomer->fetch_assoc();
        $customer_id = $customer['customer_id'];
    } else {
        $conn->query("INSERT INTO customers (name, email, phone, address) 
                      VALUES ('$name', '$email', '$phone', '$address')");
        $customer_id = $conn->insert_id;
    }

    // Calculate total
    $total = 0;
    foreach ($selected_items as $item_id) {
        $qty = (int)$quantities[$item_id];
        $priceResult = $conn->query("SELECT price FROM items WHERE item_id=$item_id");
        $price = $priceResult->fetch_assoc()['price'];
        $total += $price * $qty;
    }

    // Insert into orders
    $order_date = date("Y-m-d");
    $conn->query("INSERT INTO orders (customer_id, order_date, total_amount) 
                  VALUES ($customer_id, '$order_date', $total)");
    $order_id = $conn->insert_id;

    // Insert into order_items
    foreach ($selected_items as $item_id) {
        $qty = (int)$quantities[$item_id];
        $conn->query("INSERT INTO order_items (order_id, item_id, quantity) 
                      VALUES ($order_id, $item_id, $qty)");
    }

    // Insert into payments
    $conn->query("INSERT INTO payments (order_id, payment_date, amount, payment_method)
                  VALUES ($order_id, '$order_date', $total, '$payment_method')");

    header("Location: confirmation.php?order_id=$order_id");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PizzaHub - Place Order</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fff8f0; margin: 40px; }
        h2 { color: #d35400; }
        .menu { display: flex; flex-wrap: wrap; gap: 15px; }
        .item { background: #fff; border: 1px solid #ccc; padding: 10px; width: 220px; border-radius: 6px; }
        .item h4 { margin: 5px 0; }
        .item input[type='number'] { width: 60px; }
        form { background: #fff; padding: 20px; border-radius: 8px; }
        label { display: block; margin-top: 10px; }
        button { background: #e67e22; color: white; border: none; padding: 10px 20px; margin-top: 15px; cursor: pointer; border-radius: 5px; }
        button:hover { background: #d35400; }
    </style>
</head>
<body>
    <h2>🍕 Place Your Order</h2>

    <form method="POST">
        <h3>Customer Details</h3>
        <label>Name: <input type="text" name="name" required></label>
        <label>Email: <input type="email" name="email" required></label>
        <label>Phone: <input type="text" name="phone" required></label>
        <label>Address: <input type="text" name="address" required></label>

        <h3>Menu</h3>
        <div class="menu">
            <?php while ($row = $items->fetch_assoc()) { ?>
                <div class="item">
                    <h4><?= $row['item_name'] ?></h4>
                    <p>Category: <?= $row['category_name'] ?></p>
                    <p>Price: ₹<?= $row['price'] ?></p>
                    <label>
                        <input type="checkbox" name="item[]" value="<?= $row['item_id'] ?>"> Select
                    </label>
                    <label>
                        Quantity: <input type="number" name="quantity[<?= $row['item_id'] ?>]" min="1" value="1">
                    </label>
                </div>
            <?php } ?>
        </div>

        <h3>Payment Method</h3>
        <label><input type="radio" name="payment_method" value="UPI" required> UPI</label>
        <label><input type="radio" name="payment_method" value="Card"> Card</label>
        <label><input type="radio" name="payment_method" value="Cash"> Cash</label>

        <button type="submit">Place Order</button>
    </form>
</body>
</html>