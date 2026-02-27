<?php
require_once '../inc/db.php';
require_once '../inc/functions.php';
secure_session_start();
require_admin_login();

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach($_POST['settings'] as $key => $value) {
        $stmt = $pdo->prepare("UPDATE settings SET value = ? WHERE key_name = ?");
        $stmt->execute([$value, $key]);
    }
    $message = "Settings updated successfully!";
}

$stmt = $pdo->query("SELECT * FROM settings");
$settings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>General Settings - Admin</title>
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<div class="admin-wrapper">
    <div class="sidebar">
        <h2>Landing Admin</h2>
        <ul>
            <li><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="products.php"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="sections.php"><i class="fas fa-layer-group"></i> Landing Sections</a></li>
            <li><a href="settings.php" class="active"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="settings.php" class="active"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>General Settings</h1>
        <?php if(isset($message)): ?>
            <div class="card" style="background: #d4edda; color: #155724;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <form method="POST">
                <?php foreach($settings as $s): ?>
                <div class="form-group">
                    <label><?php echo h($s['description']); ?> (<?php echo h($s['key_name']); ?>)</label>
                    <input type="text" name="settings[<?php echo h($s['key_name']); ?>]" class="form-control" value="<?php echo h($s['value']); ?>">
                </div>
                <?php endforeach; ?>
                <button type="submit" class="btn btn-primary">Save Settings</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
