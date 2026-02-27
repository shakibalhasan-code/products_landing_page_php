<?php
require_once '../inc/db.php';
require_once '../inc/functions.php';
secure_session_start();
require_admin_login();

// Handle Status Update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $status = $_GET['action'];
    if (in_array($status, ['pending', 'completed', 'cancelled'])) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }
    redirect('orders.php');
}

$stmt = $pdo->query("SELECT o.*, p.name as product_name FROM orders o LEFT JOIN products p ON o.product_id = p.id ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders - Admin</title>
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .status-pending { background: #ffeeba; color: #856404; }
        .status-completed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
<div class="admin-wrapper">
    <div class="sidebar">
        <h2>Landing Admin</h2>
        <ul>
            <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="products.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="sections.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'sections.php' ? 'active' : ''; ?>"><i class="fas fa-layer-group"></i> Landing Sections</a></li>
            <li><a href="settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>"><i class="fas fa-shopping-cart"></i> Orders</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="card">
            <div class="card-header">
                <h2>All Orders</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer Details</th>
                        <th>Ordered Items</th>
                        <th>Pricing</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $o): ?>
                    <tr>
                        <td>#<?php echo $o['id']; ?></td>
                        <td>
                            <strong><?php echo h($o['customer_name']); ?></strong><br>
                            <a href="tel:<?php echo h($o['phone']); ?>"><?php echo h($o['phone']); ?></a><br>
                            <small><?php echo h($o['address']); ?></small>
                        </td>
                        <td>
                            <?php if($o['order_note']): ?>
                                <small><?php echo h($o['order_note']); ?></small>
                            <?php else: ?>
                                <?php echo h($o['product_name']); ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small>Shipping: ৳<?php echo h($o['shipping_charge'] ?? '0'); ?></small><br>
                            <strong>Total: ৳<?php echo h($o['total_price']); ?></strong>
                        </td>
                        <td><span class="badge status-<?php echo $o['status']; ?>"><?php echo ucfirst($o['status']); ?></span></td>
                        <td>
                            <?php if($o['status'] === 'pending'): ?>
                            <a href="orders.php?action=completed&id=<?php echo $o['id']; ?>" class="btn btn-success btn-sm" title="Mark Completed"><i class="fas fa-check"></i></a>
                            <a href="orders.php?action=cancelled&id=<?php echo $o['id']; ?>" class="btn btn-danger btn-sm" title="Cancel Order"><i class="fas fa-times"></i></a>
                            <?php endif; ?>
                            <a href="https://wa.me/<?php echo h($o['phone']); ?>" target="_blank" class="btn btn-info btn-sm" title="WhatsApp Customer"><i class="fab fa-whatsapp"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
