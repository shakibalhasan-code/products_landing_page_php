<?php
require_once '../inc/db.php';
require_once '../inc/functions.php';
secure_session_start();
require_admin_login();

// Handle Form Submission (Add/Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $discount_price = $_POST['discount_price'] ?: null;
    $description = $_POST['description'] ?? '';
    $show_on_landing = isset($_POST['show_on_landing']) ? 1 : 0;

    // Handle Image upload
    $image_name = $_POST['existing_image'] ?? null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = time() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $image_name);
    }

    if ($action === 'add') {
        $stmt = $pdo->prepare("INSERT INTO products (name, price, discount_price, image, description, show_on_landing) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $price, $discount_price, $image_name, $description, $show_on_landing]);
    } elseif ($action === 'edit' && $id) {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, discount_price = ?, image = ?, description = ?, show_on_landing = ? WHERE id = ?");
        $stmt->execute([$name, $price, $discount_price, $image_name, $description, $show_on_landing, $id]);
    } elseif ($action === 'delete' && $id) {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
    }
    
    redirect('products.php');
}

$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products - Admin</title>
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
        <div class="card">
            <div class="card-header">
                <h2>Product Management</h2>
                <button class="btn btn-primary" onclick="toggleForm('add')">Add New Product</button>
            </div>

            <!-- Add/Edit Form (Hidden by default) -->
            <div id="product-form" class="card" style="display: none; border: 1px solid #ddd; margin-top: 10px;">
                <h3 id="form-title">Add Product</h3>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" id="form-action" value="add">
                    <input type="hidden" name="id" id="product-id">
                    <input type="hidden" name="existing_image" id="existing-image">
                    
                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="name" id="p-name" class="form-control" required>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Base Price</label>
                            <input type="number" step="0.01" name="price" id="p-price" class="form-control" required>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Discount Price</label>
                            <input type="number" step="0.01" name="discount_price" id="p-discount" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Product Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="show_on_landing" id="p-show-landing">
                            Show on Landing Page Product Grid
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" id="p-desc" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Save Product</button>
                    <button type="button" class="btn btn-danger" onclick="toggleForm()">Cancel</button>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Landing Page?</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $p): ?>
                    <tr>
                        <td>
                            <?php if($p['image']): ?>
                                <img src="<?php echo uploads($p['image']); ?>" width="50" alt="">
                            <?php else: ?>
                                No Image
                            <?php endif; ?>
                        </td>
                        <td><?php echo h($p['name']); ?></td>
                        <td>
                            <?php if($p['discount_price']): ?>
                                <span style="text-decoration: line-through;"><?php echo h($p['price']); ?></span> <b><?php echo h($p['discount_price']); ?></b>
                            <?php else: ?>
                                <?php echo h($p['price']); ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($p['show_on_landing']): ?>
                                <span class="badge" style="background: #e1f5fe; color: #01579b;">Visible</span>
                            <?php else: ?>
                                <span style="color: #ccc;">Hidden</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-info" onclick="editProduct(<?php echo htmlspecialchars(json_encode($p)); ?>)"><i class="fas fa-edit"></i></button>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function toggleForm(action = '') {
    const form = document.getElementById('product-form');
    if (action === '') {
        form.style.display = 'none';
        return;
    }
    form.style.display = 'block';
    document.getElementById('form-title').innerText = action === 'add' ? 'Add Product' : 'Edit Product';
    document.getElementById('form-action').value = action;
    if (action === 'add') {
        document.getElementById('product-id').value = '';
        document.getElementById('p-name').value = '';
        document.getElementById('p-price').value = '';
        document.getElementById('p-discount').value = '';
        document.getElementById('p-desc').value = '';
        document.getElementById('existing-image').value = '';
        document.getElementById('p-show-landing').checked = false;
    }
}

function editProduct(p) {
    toggleForm('edit');
    document.getElementById('product-id').value = p.id;
    document.getElementById('p-name').value = p.name;
    document.getElementById('p-price').value = p.price;
    document.getElementById('p-discount').value = p.discount_price || '';
    document.getElementById('p-desc').value = p.description;
    document.getElementById('existing-image').value = p.image;
    document.getElementById('p-show-landing').checked = p.show_on_landing == 1;
}
</script>
</body>
</html>
