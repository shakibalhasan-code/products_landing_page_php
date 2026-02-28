<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

$order_id = $_GET['id'] ?? null;
if (!$order_id) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অর্ডার সফল হয়েছে! - ধন্যবাদ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Hind Siliguri', sans-serif; background: #f3f4f6; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .success-card { background: #fff; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center; max-width: 500px; width: 90%; }
        .success-card i { color: #00a651; font-size: 5rem; margin-bottom: 20px; }
        .success-card h1 { color: #1f2937; margin-bottom: 10px; }
        .success-card p { color: #6b7280; margin-bottom: 30px; }
        .order-info { background: #f9fafb; padding: 20px; border-radius: 10px; text-align: left; margin-bottom: 30px; }
        .btn-home { background: #00a651; color: #fff; text-decoration: none; padding: 12px 30px; border-radius: 8px; font-weight: 700; display: inline-block; }
    </style>
</head>
<body>
    <div class="success-card">
        <i class="fas fa-check-circle"></i>
        <h1>অভিনন্দন!</h1>
        <p>আপনার অর্ডারটি সফলভাবে সম্পন্ন হয়েছে। আমাদের প্রতিনিধি শীঘ্রই আপনার সাথে যোগাযোগ করবেন।</p>
        
        <div class="order-info">
            <strong>অর্ডার আইডি:</strong> #<?php echo $order['id']; ?><br>
            <strong>নাম:</strong> <?php echo h($order['customer_name']); ?><br>
            <strong>মোট মূল্য:</strong> ৳<?php echo number_format($order['total_price'], 2); ?> (পণ্য + ডেলিভারি)
        </div>

        <a href="index.php" class="btn-home">আবার শপিং করুন</a>
    </div>
</body>
</html>
