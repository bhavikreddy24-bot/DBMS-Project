<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "pizzahub";

$conn = new mysqli('127.0.0.1',$servername, $username, $password, $database, 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Check if the customer already exists
    $check = $conn->query("SELECT * FROM customers WHERE email='$email' AND phone='$phone'");

    if ($check->num_rows > 0) {
        // Existing customer → log them in
        $user = $check->fetch_assoc();
        $_SESSION['customer_id'] = $user['customer_id'];
        $_SESSION['customer_name'] = $user['name'];
        header("Location: order_form.php");
        exit();
    } else {
        // New customer → register & log in
        $conn->query("INSERT INTO customers (name, email, phone, address)
                      VALUES ('$name', '$email', '$phone', '$address')");
        $customer_id = $conn->insert_id;
        $_SESSION['customer_id'] = $customer_id;
        $_SESSION['customer_name'] = $name;
        header("Location: order_form.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PizzaHub - Login / Register</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fff8f0; text-align: center; padding: 50px; }
        form { display: inline-block; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
        h2 { color: #d35400; }
        input { margin: 10px; padding: 10px; width: 250px; }
        button { background: #e67e22; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 5px; }
        button:hover { background: #d35400; }
        p { color: red; }
    </style>
</head>
<body>
    <h2>🍕 PizzaHub Login / Registration</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Enter Full Name" required><br>
        <input type="email" name="email" placeholder="Enter Email" required><br>
        <input type="text" name="phone" placeholder="Enter Phone Number" required><br>
        <input type="text" name="address" placeholder="Enter Address" required><br>
        <button type="submit">Continue</button>
        <p><?php echo $message; ?></p>
    </form>
</body>
</html>