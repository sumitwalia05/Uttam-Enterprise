<?php
include 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $pincode = $_POST['pincode'];
    $total = $_POST['total'];
    $cartData = $_POST['cart_data'];

    // VALIDATION
    if (!preg_match("/^[A-Za-z ]+$/", $name)) {
        die("Invalid Name");
    }

    // 👉 INSERT ORDER
    $stmt = $conn->prepare("INSERT INTO orders (name, phone, address, city, pincode, total) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $name, $phone, $address, $city, $pincode, $total);

    if ($stmt->execute()) {

        $order_id = $stmt->insert_id;

        // 👉 INSERT ITEMS
        $cart = json_decode($cartData, true);

        foreach ($cart as $item) {

            $pname = $item['name'];
            $price = $item['price'];
            $qty = $item['qty'];

            $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_name, price, qty) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("isii", $order_id, $pname, $price, $qty);
            $stmt2->execute();
        }

        // 👉 CLEAR CART AFTER SUCCESS
        echo "<script>
                localStorage.removeItem('cart');
                alert('Order placed successfully ✅');
                window.location.href='index.html';
              </script>";

    } else {
        echo "Error: " . $conn->error;
    }
}
?>