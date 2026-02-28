<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

// Fetch sections by name for easy access
$stmt = $pdo->query("SELECT * FROM landing_page_sections");
$sections_raw = $stmt->fetchAll();
$sections = [];
foreach($sections_raw as $s) {
    $sections[$s['section_name']] = $s;
}

// Fetch products for the form
$stmt = $pdo->query("SELECT * FROM products WHERE is_active = 1");
$products = $stmt->fetchAll();

// Fetch settings
$stmt = $pdo->query("SELECT * FROM settings");
$raw_settings = $stmt->fetchAll();
$settings = [];
foreach($raw_settings as $s) {
    $settings[$s['key_name']] = $s['value'];
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($settings['site_title'] ?? 'আঙ্গুর গাছ'); ?></title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>

<div class="container">
    <!-- 1. Top Header -->
    <?php if(isset($sections['header_banner']) && $sections['header_banner']['is_visible']): ?>
    <header class="top-header">
        <?php echo h($sections['header_banner']['title']); ?>
    </header>
    <?php endif; ?>

    <!-- 2. Main Product Image -->
    <?php if(isset($sections['header_banner']) && $sections['header_banner']['image_path']): ?>
    <div class="hero-section text-center">
        <img src="<?php echo uploads($sections['header_banner']['image_path']); ?>" class="banner-image" alt="Product">
        <a href="#order" class="cta-button">অর্ডার করতে ক্লিক করুন</a>
    </div>
    <?php endif; ?>

    <!-- 3. Benefits Section -->
    <?php if(isset($sections['features']) && $sections['features']['is_visible']): ?>
    <div class="section-title-banner">
        <?php echo h($sections['features']['title']); ?>
    </div>
    <div class="benefits-grid">
        <?php echo $sections['features']['content']; ?>
    </div>
    <a href="#order" class="cta-button">অর্ডার করতে ক্লিক করুন</a>
    <?php endif; ?>

    <!-- NEW: Featured Products Selection Section -->
    <?php 
    $stmt = $pdo->query("SELECT * FROM products WHERE is_active = 1 AND show_on_landing = 1");
    $featured_products = $stmt->fetchAll();
    if($featured_products):
    ?>
    <div class="section-title-banner">
        আমাদের জনপ্রিয় পণ্যসমূহ
    </div>
    <div class="featured-products-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; padding: 20px;">
        <?php foreach($featured_products as $fp): ?>
        <div class="product-card" style="border: 1px solid #eee; border-radius: 10px; overflow: hidden; background: #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.05); text-align: center; padding: 15px;">
            <?php if($fp['image']): ?>
                <img src="<?php echo uploads($fp['image']); ?>" style="width: 100%; height: 200px; object-fit: contain; margin-bottom: 15px;">
            <?php endif; ?>
            <h3 style="font-size: 1.1rem; margin-bottom: 10px;"><?php echo h($fp['name']); ?></h3>
            <div class="price" style="color: var(--primary-color); font-weight: 700; font-size: 1.2rem; margin-bottom: 15px;">
                <?php if($fp['discount_price']): ?>
                    <span style="color: #888; text-decoration: line-through; font-size: 0.9rem; font-weight: 400;">৳<?php echo h($fp['price']); ?></span> 
                <?php endif; ?>
                ৳<?php echo h($fp['discount_price'] ?: $fp['price']); ?>
            </div>
            <button type="button" class="cta-button buy-now-btn" data-id="<?php echo $fp['id']; ?>" style="width: 100%; border: none; cursor: pointer; border-radius: 5px; padding: 10px; font-size: 0.95rem;">অর্ডার করুন</button>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- 4. Usage Section -->
    <?php if(isset($sections['footer_promo']) && $sections['footer_promo']['is_visible']): ?>
    <div class="section-title-banner">
        <?php echo h($sections['footer_promo']['title']); ?>
    </div>
    <div class="usage-box">
        <?php echo nl2br(h($sections['footer_promo']['subtitle'])); ?>
    </div>
    <?php endif; ?>

    <!-- 5. Pricing Section -->
    <?php if(isset($sections['pricing']) && $sections['pricing']['is_visible']): ?>
    <div class="section-title-banner">
        মূল্য
    </div>
    <div class="pricing-box">
        <div class="old-price">রেগুলার মূল্য <?php echo h($sections['pricing']['title']); ?></div>
        <div class="new-price">অফার মূল্য <?php echo h($sections['pricing']['subtitle']); ?></div>
        <div class="delivery-note"><?php echo h($sections['pricing']['button_text'] ?? 'ডেলিভারি চার্জ সম্পূর্ণ ফ্রি'); ?></div>
    </div>
    <?php endif; ?>

    <!-- 6. Order Form Section -->
    <section id="order" class="order-section">
        <div class="section-title-banner" style="margin-top: 0;">
            অর্ডার করতে সঠিক তথ্য দিয়ে নিচের ফরমটি পূরণ করুন
        </div>
        
        <form id="order-form" method="POST" action="process_order.php">
            <div class="form-container">
                <!-- Left: Billing Details -->
                <div class="billing-details">
                    <h3>Billing details</h3>
                    <div class="form-group">
                        <label>নাম লিখুন *</label>
                        <input type="text" name="customer_name" class="form-control" placeholder="Md. Tanzim" required>
                    </div>
                    <div class="form-group">
                        <label>সম্পূর্ণ ঠিকানা লিখুন *</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="সম্পূর্ণ ঠিকানা লিখুন" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>ফোন নাম্বার লিখুন *</label>
                        <input type="tel" name="phone" class="form-control" placeholder="ফোন নাম্বার লিখুন" required>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <h4>Your Products</h4>
                        <table style="width: 100%; font-size: 0.9rem; border-collapse: collapse;">
                            <thead>
                                <tr style="border-bottom: 2px solid #eee; text-align: left;">
                                    <th style="padding: 10px 0;">Product</th>
                                    <th>Quantity</th>
                                    <th style="text-align: right;">Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($products as $p): ?>
                                <tr class="product-selection-row" data-id="<?php echo $p['id']; ?>" data-price="<?php echo $p['discount_price'] ?: $p['price']; ?>">
                                    <td style="padding: 10px 0;">
                                        <input type="checkbox" name="product_ids[]" value="<?php echo $p['id']; ?>" class="product-check"> 
                                        <?php echo h($p['name']); ?>
                                    </td>
                                    <td>
                                        <div class="qty-control">
                                            <button type="button" class="qty-btn minus">-</button>
                                            <input type="number" name="qtys[<?php echo $p['id']; ?>]" value="1" min="1" readonly style="width: 30px; text-align: center; border: none;">
                                            <button type="button" class="qty-btn plus">+</button>
                                        </div>
                                    </td>
                                    <td style="text-align: right;">৳<?php echo h($p['discount_price'] ?: $p['price']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right: Order Summary -->
                <div class="order-summary">
                    <h3>Your order</h3>
                    <div id="summary-items">
                        <!-- Dynamic items -->
                    </div>
                    
                    <div class="shipping-options">
                        <h4>Shipping</h4>
                        <div class="shipping-item">
                            <input type="radio" name="shipping" value="120" id="outside" checked>
                            <label for="outside">Outside Dhaka: ৳120.00</label>
                        </div>
                        <div class="shipping-item">
                            <input type="radio" name="shipping" value="60" id="inside">
                            <label for="inside">Inside Dhaka: ৳60.00</label>
                        </div>
                    </div>

                    <div class="total-row">
                        <span>Total:</span>
                        <span>৳<span id="grand-total">0.00</span></span>
                    </div>

                    <div style="background: #fdf2f2; padding: 15px; border-radius: 5px; margin-top: 15px; font-size: 0.85rem;">
                        <strong>Cash on delivery</strong><br>
                        Pay with cash upon delivery.
                    </div>

                    <button type="submit" class="place-order-btn">
                        <i class="fas fa-lock"></i> PLACE ORDER ৳<span id="btn-total">0.00</span>
                    </button>
                </div>
            </div>
        </form>
    </section>

    <footer style="background: #000; color: #fff; padding: 15px; text-align: center; font-size: 0.8rem;">
        Design & Developed By tmtstore.com
    </footer>
</div>

<script>
    const productRows = document.querySelectorAll('.product-selection-row');
    const grandTotalEl = document.getElementById('grand-total');
    const btnTotalEl = document.getElementById('btn-total');
    const shippingRadios = document.querySelectorAll('input[name="shipping"]');

    function calculateTotal() {
        let subtotal = 0;
        productRows.forEach(row => {
            const checkbox = row.querySelector('.product-check');
            if (checkbox.checked) {
                const price = parseFloat(row.dataset.price);
                const qty = parseInt(row.querySelector('input[type="number"]').value);
                subtotal += price * qty;
            }
        });

        const shipping = parseFloat(document.querySelector('input[name="shipping"]:checked').value);
        const total = subtotal + (subtotal > 0 ? shipping : 0);
        
        grandTotalEl.innerText = total.toFixed(2);
        btnTotalEl.innerText = total.toFixed(2);
    }

    productRows.forEach(row => {
        const plus = row.querySelector('.plus');
        const minus = row.querySelector('.minus');
        const qtyInput = row.querySelector('input[type="number"]');
        const checkbox = row.querySelector('.product-check');

        plus.onclick = () => { qtyInput.value = parseInt(qtyInput.value) + 1; calculateTotal(); };
        minus.onclick = () => { if(qtyInput.value > 1) qtyInput.value = parseInt(qtyInput.value) - 1; calculateTotal(); };
        checkbox.onchange = calculateTotal;
    });

    shippingRadios.forEach(r => r.onchange = calculateTotal);

    // Buy Now Logic
    document.querySelectorAll('.buy-now-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const productId = btn.dataset.id;
            const targetRow = document.querySelector(`.product-selection-row[data-id="${productId}"]`);
            if (targetRow) {
                // Check the product
                targetRow.querySelector('.product-check').checked = true;
                calculateTotal();
                
                // Scroll to order form
                document.getElementById('order').scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Fade in animation
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) entry.target.classList.add('visible');
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.animate').forEach(el => observer.observe(el));
</script>

</body>
</html>
