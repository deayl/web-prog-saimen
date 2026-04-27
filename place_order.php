<?php
include "includes/db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode([
        "success" => false,
        "message" => "No order data received."
    ]);
    exit();
}

$customer_name = $data["customer_name"];
$customer_phone = $data["customer_phone"];
$cart = $data["cart"];

if ($customer_name == "" || $customer_phone == "" || count($cart) == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Please fill in your name, phone number, and cart items."
    ]);
    exit();
}

$subtotal = 0;

foreach ($cart as $item) {
    $price = $item["price"];
    $quantity = $item["quantity"];
    $subtotal += $price * $quantity;
}

/* Insert order */
$order_sql = "INSERT INTO orders (customer_name, customer_phone, subtotal, order_status)
              VALUES ('$customer_name', '$customer_phone', '$subtotal', 'Pending')";

if (mysqli_query($conn, $order_sql)) {
    $order_id = mysqli_insert_id($conn);

    foreach ($cart as $item) {
        $product_id = $item["id"];
        $product_name = $item["name"];
        $price = $item["price"];
        $quantity = $item["quantity"];

        /* Save order item */
        $item_sql = "INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
                     VALUES ('$order_id', '$product_id', '$product_name', '$quantity', '$price')";

        mysqli_query($conn, $item_sql);

        /* Reduce stock */
        $stock_sql = "UPDATE products 
                      SET stock = stock - $quantity
                      WHERE product_id = '$product_id'";

        mysqli_query($conn, $stock_sql);
    }

    echo json_encode([
        "success" => true,
        "message" => "Order placed successfully."
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Failed to place order."
    ]);
}
?>