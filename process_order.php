<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['customer_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $shipping = floatval($_POST['shipping'] ?? 0);
    $product_ids = $_POST['product_ids'] ?? [];
    $qtys = $_POST['qtys'] ?? [];

    if (empty($name) || empty($phone) || empty($address) || empty($product_ids)) {
        die("Please fill all required fields and select at least one product.");
    }

    // Calculate total and prepare order note
    $subtotal = 0;
    $order_details = [];
    
    // Fetch product details from DB for selected ones
    $ids_placeholder = implode(',', array_fill(0, count($product_ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($ids_placeholder)");
    $stmt->execute($product_ids);
    $selected_products = $stmt->fetchAll();

    foreach ($selected_products as $p) {
        $qty = intval($qtys[$p['id']] ?? 1);
        $price = floatval($p['discount_price'] ?: $p['price']);
        $subtotal += ($price * $qty);
        $order_details[] = $p['name'] . " (x$qty)";
    }

    $total_price = $subtotal + $shipping;
    $order_note = implode(', ', $order_details);

    try {
        $stmt = $pdo->prepare("INSERT INTO orders (customer_name, phone, address, total_price, shipping_charge, order_note, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([$name, $phone, $address, $total_price, $shipping, $order_note]);
        
        $order_id = $pdo->lastInsertId();
        
        // Redirect to success page
        header("Location: success.php?id=$order_id");
        exit();
    } catch (\Exception $e) {
        die("Error placing order: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit();
}
