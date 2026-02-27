<?php
require_once '../inc/db.php';
require_once '../inc/functions.php';
secure_session_start();
require_admin_login();

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $title = $_POST['title'] ?? '';
    $subtitle = $_POST['subtitle'] ?? '';
    $content = $_POST['content'] ?? '';
    $is_visible = isset($_POST['is_visible']) ? 1 : 0;
    
    $image_path = $_POST['existing_image'] ?? '';

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $upload_dir = '../uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        $file_ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $file_name = 'section_' . uniqid() . '.' . $file_ext;
        $target_file = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $file_name;
        }
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE landing_page_sections SET title = ?, subtitle = ?, content = ?, image_path = ?, is_visible = ? WHERE id = ?");
        $stmt->execute([$title, $subtitle, $content, $image_path, $is_visible, $id]);
    }
    redirect('sections.php');
}

$stmt = $pdo->query("SELECT * FROM landing_page_sections");
$sections = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Sections - Admin</title>
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
        <h1>Landing Page Sections</h1>
        <?php foreach($sections as $s): ?>
        <div class="card">
            <div class="card-header">
                <h2>Section: <?php echo h(str_replace('_', ' ', $s['section_name'])); ?></h2>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
                <input type="hidden" name="existing_image" value="<?php echo h($s['image_path'] ?? ''); ?>">
                
                <div class="form-group">
                    <label>Title / Main Text</label>
                    <input type="text" name="title" class="form-control" value="<?php echo h($s['title']); ?>">
                </div>
                <div class="form-group">
                    <label>Subtitle / Secondary Text</label>
                    <textarea name="subtitle" class="form-control" rows="2"><?php echo h($s['subtitle']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Content (HTML allowed for lists/rich text)</label>
                    <textarea name="content" class="form-control" rows="4"><?php echo h($s['content']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Section Image</label>
                    <?php if($s['image_path']): ?>
                        <div style="margin-bottom: 10px;">
                            <img src="<?php echo uploads($s['image_path']); ?>" width="100" style="border-radius: 5px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_visible" <?php echo $s['is_visible'] ? 'checked' : ''; ?>>
                        Visible on Landing Page
                    </label>
                </div>
                <button type="submit" class="btn btn-success">Update Section</button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
