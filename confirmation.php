<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "pizzahub";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$order_id = $_GET['order_id'] ?? 0;

$query = $conn->query("
SELECT o.order_id, c.name, c.email, c.phone, c.address, o.order_date, o.total_amount, p.payment_method
FROM orders o
JOIN customers c ON o.customer_id = c.customer_id
JOIN payments p ON o.order_id = p.order_id
WHERE o.order_id = $order_id
");

$order = $query->fetch_assoc();

$items = $conn->query("
SELECT i.item_name, oi.quantity, i.price
FROM order_items oi
JOIN items i ON oi.item_id = i.item_id
WHERE oi.order_id = $order_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation - PizzaHub</title>
    <style>
        body { font-family: Arial; background: #fff8f0; padding: 40px; }
        .box { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px #ccc; width: 500px; margin: auto; }
        h2 { color: #d35400; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        td, th { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #e67e22; color: white; }
        .total { text-align: right; margin-top: 15px; font-weight: bold; }
        .home-btn { display: block; text-align: center; margin-top: 20px; }
        a { background: #e67e22; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
        a:hover { background: #d35400; }
    </style>
</head>
<body>
    <div class="box">
        <h2>✅ Order Confirmation</h2>
        <p><strong>Order ID:</strong> #<?php echo $order['order_id']; ?></p>
        <p><strong>Name:</strong> <?php echo $order['name']; ?></p>
        <p><strong>Email:</strong> <?php echo $order['email']; ?></p>
        <p><strong>Phone:</strong> <?php echo $order['phone']; ?></p>
        <p><strong>Address:</strong> <?php echo $order['address']; ?></p>
        <p><strong>Date:</strong> <?php echo $order['order_date']; ?></p>
        <p><strong>Payment Method:</strong> <?php echo $order['payment_method']; ?></p>

        <h3>Items Ordered:</h3>
        <table>
            <tr><th>Item</th><th>Qty</th><th>Price (₹)</th><th>Subtotal (₹)</th></tr>
            <?php $total = 0;
            while ($row = $items->fetch_assoc()) {
                $subtotal = $row['price'] * $row['quantity'];
                $total += $subtotal; ?>
                <tr>
                    <td><?= $row['item_name'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= $row['price'] ?></td>
                    <td><?= $subtotal ?></td>
                </tr>
            <?php } ?>
        </table>

        <p class="total">Grand Total: ₹<?php echo $total; ?></p>
        <div class="home-btn"><a href="order_form.php">Place Another Order</a></div>
    </div>
</body>
</html>