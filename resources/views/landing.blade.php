<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['site_title'] ?? 'প্রোডাক্ট ল্যান্ডিং পেজ' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --green:      #1a8a00;
            --green-dark: #146b00;
            --red:        #e00000;
            --red-dark:   #b80000;
            --text:       #222;
            --muted:      #555;
            --border:     #d0e8ca;
            --bg:         #f5faf3;
        }
        body { font-family: 'Hind Siliguri', sans-serif; background:#fff; color:var(--text); font-size:16px; line-height:1.6; }
        a { color:inherit; text-decoration:none; }
        .container { max-width:680px; margin:0 auto; padding:0 16px; }
        .text-center { text-align:center; }

        /* Section heading bar */
        .section-heading { background:var(--green); color:#fff; text-align:center; font-size:1.25rem; font-weight:700; padding:12px 20px; }

        /* Hero */
        #hero { background:var(--bg); padding:28px 16px 20px; text-align:center; }
        #hero h1 { font-size:1.65rem; font-weight:700; color:var(--green); margin-bottom:16px; }
        .hero-image { width:100%; max-width:480px; border:3px solid var(--green); border-radius:6px; display:block; margin:0 auto 20px; object-fit:cover; }
        .video-wrap { position:relative; padding-bottom:56.25%; height:0; overflow:hidden; max-width:480px; margin:0 auto 20px; border:3px solid var(--green); border-radius:6px; }
        .video-wrap iframe { position:absolute; top:0; left:0; width:100%; height:100%; }

        /* Countdown */
        .countdown-wrap { display:flex; justify-content:center; gap:8px; margin:18px 0; flex-wrap:wrap; }
        .countdown-box { background:var(--green); color:#fff; border-radius:6px; min-width:72px; padding:10px 8px 6px; text-align:center; }
        .countdown-box .num { font-size:2rem; font-weight:700; line-height:1; display:block; }
        .countdown-box .lbl { font-size:.72rem; opacity:.9; }

        /* Price */
        .price-row { display:flex; align-items:center; justify-content:center; gap:16px; flex-wrap:wrap; margin:10px 0 20px; font-size:1.1rem; font-weight:600; }
        .price-original { color:var(--muted); text-decoration:line-through; }
        .price-discount { color:var(--red); font-size:1.3rem; font-weight:700; border:2px solid var(--red); border-radius:50%; padding:4px 14px; }

        /* CTA */
        .btn-cta { display:inline-flex; align-items:center; gap:8px; background:var(--red); color:#fff; font-family:inherit; font-size:1.05rem; font-weight:700; padding:14px 36px; border:none; border-radius:6px; cursor:pointer; transition:background .2s; text-decoration:none; }
        .btn-cta:hover { background:var(--red-dark); }

        /* Content sections */
        .content-section { padding:24px 0; background:#fff; }
        .content-section.bg-light { background:var(--bg); }
        .why-intro { color:var(--red); font-size:.92rem; font-weight:500; text-align:center; padding:12px 20px; background:#fff9f9; }

        /* Benefit / trust lists */
        .benefit-list, .trust-list { list-style:none; padding:16px 20px; }
        .benefit-list li, .trust-list li { display:flex; align-items:flex-start; gap:10px; padding:6px 0; font-size:.95rem; border-bottom:1px solid #eee; }
        .benefit-list li:last-child, .trust-list li:last-child { border-bottom:none; }
        .benefit-list li .icon, .trust-list li .icon { color:var(--green); font-size:1rem; margin-top:3px; flex-shrink:0; }
        .kg-price { text-align:center; font-size:1.35rem; font-weight:700; color:var(--green); padding:16px 20px 8px; }

        /* Contact bar */
        .contact-bar { background:var(--green); color:#fff; text-align:center; font-size:1.05rem; font-weight:600; padding:14px 20px; }

        /* Order form */
        #order-section { padding:28px 16px; background:var(--bg); }
        #order-section h2 { text-align:center; font-size:1.3rem; font-weight:700; color:var(--green); margin-bottom:24px; }
        .order-grid { display:grid; grid-template-columns:1fr 1fr; gap:24px; }
        @media(max-width:580px) { .order-grid { grid-template-columns:1fr; } }
        .form-panel h3 { font-size:1rem; font-weight:700; color:var(--green); border-bottom:2px solid var(--green); padding-bottom:6px; margin-bottom:14px; }
        .form-group { margin-bottom:14px; }
        .form-group label { display:block; font-size:.85rem; font-weight:600; margin-bottom:4px; }
        .form-group label .req { color:var(--red); }
        .form-group input, .form-group textarea, .form-group select { width:100%; padding:9px 12px; border:1px solid #ccc; border-radius:5px; font-family:inherit; font-size:.93rem; background:#fff; transition:border-color .2s; }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { outline:none; border-color:var(--green); }
        .order-summary { background:#fff; border:1px solid var(--border); border-radius:8px; padding:16px; }
        .order-summary h3 { font-size:1rem; font-weight:700; border-bottom:2px solid var(--green); padding-bottom:6px; margin-bottom:14px; color:var(--green); }
        .order-table { width:100%; border-collapse:collapse; font-size:.88rem; }
        .order-table th { text-align:left; padding:6px 4px; border-bottom:1px solid #ddd; font-weight:700; }
        .order-table th:last-child { text-align:right; }
        .order-table td { padding:8px 4px; border-bottom:1px solid #eee; vertical-align:middle; }
        .order-table td:last-child { text-align:right; font-weight:600; }
        .product-row-check { display:flex; align-items:center; gap:8px; }
        .product-row-check input[type="checkbox"] { width:16px; height:16px; cursor:pointer; accent-color:var(--green); }
        .product-thumb { width:44px; height:44px; object-fit:cover; border-radius:4px; border:1px solid #ddd; }
        .qty-control { display:flex; align-items:center; gap:4px; }
        .qty-control button { width:26px; height:26px; border:1px solid #ccc; background:#f5f5f5; border-radius:4px; cursor:pointer; font-size:.9rem; font-weight:700; line-height:1; }
        .qty-control input { width:38px; text-align:center; border:1px solid #ccc; border-radius:4px; padding:3px 2px; font-size:.88rem; }
        .summary-totals { margin-top:10px; font-size:.9rem; }
        .summary-totals .row { display:flex; justify-content:space-between; padding:5px 0; border-bottom:1px solid #eee; }
        .summary-totals .row.total { font-weight:700; font-size:1rem; border-bottom:none; color:var(--green); }
        .payment-section { margin-top:16px; }
        .payment-section h4 { font-size:.88rem; font-weight:700; margin-bottom:8px; }
        .payment-method { display:flex; align-items:center; gap:10px; padding:8px 10px; border:1px solid #ddd; border-radius:6px; margin-bottom:6px; cursor:pointer; transition:border-color .2s, background .2s; }
        .payment-method:has(input:checked) { border-color:var(--green); background:#f0faf0; }
        .payment-method input[type="radio"] { accent-color:var(--green); }
        .payment-method .pm-label { font-size:.88rem; font-weight:500; flex:1; }
        .payment-method img { height:22px; object-fit:contain; }
        .cod-note { font-size:.78rem; color:var(--muted); margin-top:4px; padding-left:4px; }
        .btn-place-order { width:100%; margin-top:16px; padding:14px; background:#e67e22; color:#fff; border:none; border-radius:6px; font-family:inherit; font-size:1rem; font-weight:700; cursor:pointer; transition:background .2s; }
        .btn-place-order:hover { background:#cf6d17; }
        .privacy-note { font-size:.72rem; color:var(--muted); margin-top:8px; text-align:center; }
        footer { background:#f0f0f0; text-align:center; padding:16px; font-size:.8rem; color:#666; margin-top:10px; }
        .error-msg { color:var(--red); font-size:.78rem; margin-top:3px; }
        .is-invalid { border-color:var(--red) !important; }
    </style>
</head>
<body>

@php $hero = $products->first(); @endphp

@foreach($sections as $section)

    {{-- ══ HERO ══════════════════════════════════════════════════ --}}
    @if($section === 'hero' && ($lp['hero']['enabled'] ?? true))
    <section id="hero">
        <div class="container">
            <h1>{{ $lp['hero']['heading'] ?? ($settings['site_title'] ?? 'আমাদের পণ্য') }}</h1>

            @if(!empty($lp['hero']['badge_text']))
            <div style="margin-bottom:10px;">
                <span style="background:var(--green);color:#fff;font-size:.85rem;font-weight:600;padding:4px 14px;border-radius:4px;display:inline-block;">
                    {{ $lp['hero']['badge_text'] }}
                </span>
            </div>
            @endif

            @php
                $videoUrl = $lp['hero']['video_url'] ?? '';
                // Convert youtube watch URL to embed URL
                if ($videoUrl && preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\s]+)/', $videoUrl, $m)) {
                    $embedUrl = 'https://www.youtube.com/embed/' . $m[1] . '?autoplay=0&rel=0';
                } elseif ($videoUrl) {
                    $embedUrl = $videoUrl;
                } else {
                    $embedUrl = '';
                }
            @endphp

            @if($embedUrl)
            <div class="video-wrap">
                <iframe src="{{ $embedUrl }}" frameborder="0" allowfullscreen
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture">
                </iframe>
            </div>
            @elseif($hero && $hero->image)
            <img src="{{ asset('storage/' . $hero->image) }}" alt="{{ $hero->name }}" class="hero-image">
            @endif

            {{-- Timer rendered here (inside hero) if its sort is 2 and hero sort is 1 --}}
            @if(($lp['timer']['enabled'] ?? true) && ($lp['timer']['sort'] ?? 2) === (($lp['hero']['sort'] ?? 1) + 1))
            <div class="countdown-wrap">
                <div class="countdown-box"><span class="num" id="cd-days">00</span><span class="lbl">Days</span></div>
                <div class="countdown-box"><span class="num" id="cd-hours">00</span><span class="lbl">Hours</span></div>
                <div class="countdown-box"><span class="num" id="cd-minutes">00</span><span class="lbl">Minutes</span></div>
                <div class="countdown-box"><span class="num" id="cd-seconds">00</span><span class="lbl">Seconds</span></div>
            </div>
            @endif

            @if($hero)
            <div class="price-row">
                @if($hero->price)
                <span>{{ $lp['hero']['regular_price_label'] ?? 'রেগুলার মূল্য' }}
                    <span class="price-original">৳{{ number_format($hero->price, 0) }}</span>
                </span>
                @endif
                @if($hero->discount_price)
                <span>{{ $lp['hero']['discount_price_label'] ?? 'বর্তমান ডিসকাউন্ট মূল্য' }}
                    <span class="price-discount">৳{{ number_format($hero->discount_price, 0) }} টাকা</span>
                </span>
                @endif
            </div>
            @endif

            <a href="#order-section" class="btn-cta">
                <i class="fas fa-shopping-cart"></i> {{ $lp['hero']['cta_text'] ?? 'অর্ডার করতে চাই' }}
            </a>
        </div>
    </section>
    @endif

    {{-- ══ TIMER (standalone, only if not already rendered inside hero) ══ --}}
    @if($section === 'timer' && ($lp['timer']['enabled'] ?? true))
    @php $timerSort = $lp['timer']['sort'] ?? 2; $heroSort = $lp['hero']['sort'] ?? 1; @endphp
    @if(abs($timerSort - $heroSort) !== 1 || $timerSort < $heroSort)
    <div class="container" style="padding:18px 16px;">
        <div class="countdown-wrap">
            <div class="countdown-box"><span class="num" id="cd-days">00</span><span class="lbl">Days</span></div>
            <div class="countdown-box"><span class="num" id="cd-hours">00</span><span class="lbl">Hours</span></div>
            <div class="countdown-box"><span class="num" id="cd-minutes">00</span><span class="lbl">Minutes</span></div>
            <div class="countdown-box"><span class="num" id="cd-seconds">00</span><span class="lbl">Seconds</span></div>
        </div>
    </div>
    @endif
    @endif

    {{-- ══ WHY BUY ════════════════════════════════════════════════ --}}
    @if($section === 'why_buy' && ($lp['why_buy']['enabled'] ?? true))
    <div class="section-heading">{{ $lp['why_buy']['heading'] ?? 'কেন কিনবেন?' }}</div>
    <section class="content-section">
        <div class="container">
            @if(!empty($lp['why_buy']['intro']))
            <p class="why-intro">{{ $lp['why_buy']['intro'] }}</p>
            @endif

            @if(!empty($lp['why_buy']['items']))
            <ul class="benefit-list">
                @foreach($lp['why_buy']['items'] as $item)
                @php $text = is_array($item) ? ($item['text'] ?? '') : $item; @endphp
                @if($text)
                <li><i class="fas fa-check-circle icon"></i><span>{{ $text }}</span></li>
                @endif
                @endforeach
            </ul>
            @endif

            @if(!empty($lp['why_buy']['price_callout']))
            <p class="kg-price">{{ $lp['why_buy']['price_callout'] }}</p>
            @endif

            <div class="text-center" style="padding-bottom:20px;">
                <a href="#order-section" class="btn-cta">
                    <i class="fas fa-shopping-cart"></i> {{ $lp['why_buy']['cta_text'] ?? 'অর্ডার করতে চাই' }}
                </a>
            </div>
        </div>
    </section>
    @endif

    {{-- ══ TRUST ══════════════════════════════════════════════════ --}}
    @if($section === 'trust' && ($lp['trust']['enabled'] ?? true))
    <div class="section-heading">{{ $lp['trust']['heading'] ?? 'আমাদের কাছে কেনো কিনবেন?' }}</div>
    <section class="content-section bg-light">
        <div class="container">
            @if(!empty($lp['trust']['items']))
            <ul class="trust-list">
                @foreach($lp['trust']['items'] as $item)
                @php $text = is_array($item) ? ($item['text'] ?? '') : $item; @endphp
                @if($text)
                <li><i class="fas fa-check-circle icon"></i><span>{{ $text }}</span></li>
                @endif
                @endforeach
            </ul>
            @endif

            @if($hero && $hero->image)
            <div class="text-center" style="margin:12px 0;">
                <img src="{{ asset('storage/' . $hero->image) }}" alt="{{ $hero->name }}"
                     class="hero-image" style="max-width:380px;">
            </div>
            @endif
        </div>
    </section>
    @endif

    {{-- ══ CONTACT BAR ════════════════════════════════════════════ --}}
    @if($section === 'contact_bar' && ($lp['contact_bar']['enabled'] ?? true))
    <div class="contact-bar">
        {{ $lp['contact_bar']['text'] ?? 'যে কোন প্রয়োজনে যোগাযোগ করুন' }}
        {{ $settings['whatsapp_number'] ?? '' }}
    </div>
    @endif

    {{-- ══ ORDER FORM ═════════════════════════════════════════════ --}}
    @if($section === 'order_form' && ($lp['order_form']['enabled'] ?? true))
    <section id="order-section">
        <div class="container">
            <h2>{{ $lp['order_form']['heading'] ?? 'অর্ডার করতে নিচের ফর্মটি পূরণ করুন' }}</h2>

            @if($errors->any())
            <div style="background:#fff0f0;border:1px solid #ffc8c8;border-radius:6px;padding:12px 16px;margin-bottom:16px;color:var(--red);font-size:.88rem;">
                <strong>অনুগ্রহ করে নিচের ভুলগুলো ঠিক করুন:</strong>
                <ul style="margin-top:6px;padding-left:18px;">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('order.store') }}" method="POST" id="orderForm">
                @csrf
                <div class="order-grid">

                    {{-- LEFT — Billing --}}
                    <div class="form-panel">
                        <h3>Billing details</h3>
                        <div class="form-group">
                            <label>আপনার নাম <span class="req">*</span></label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                                   placeholder="আপনার পূর্ণ নাম লিখুন"
                                   class="{{ $errors->has('customer_name') ? 'is-invalid' : '' }}" required>
                            @error('customer_name')<p class="error-msg">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-group">
                            <label>Country / Region <span class="req">*</span></label>
                            <select disabled><option>Bangladesh</option></select>
                        </div>
                        <div class="form-group">
                            <label>আপনার ঠিকানা <span class="req">*</span></label>
                            <input type="text" name="address" value="{{ old('address') }}"
                                   placeholder="House number and street name"
                                   class="{{ $errors->has('address') ? 'is-invalid' : '' }}" required>
                            @error('address')<p class="error-msg">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-group">
                            <label>আপনার ফোন নাম্বার <span class="req">*</span></label>
                            <input type="tel" name="phone" value="{{ old('phone') }}"
                                   placeholder="01XXXXXXXXX"
                                   class="{{ $errors->has('phone') ? 'is-invalid' : '' }}" required>
                            @error('phone')<p class="error-msg">{{ $message }}</p>@enderror
                        </div>

                        {{-- Products --}}
                        <div class="form-panel" style="margin-top:16px;">
                            <h3>Your Products</h3>
                            <table class="order-table">
                                <thead>
                                    <tr><th>Product</th><th style="text-align:center;">Quantity</th><th>Price</th></tr>
                                </thead>
                                <tbody id="product-rows">
                                @foreach($products as $i => $product)
                                @php $unitPrice = $product->discount_price ?? $product->price; @endphp
                                <tr data-price="{{ $unitPrice }}" data-idx="{{ $i }}">
                                    <td>
                                        <div class="product-row-check">
                                            <input type="checkbox" name="items[{{ $i }}][product_id]"
                                                   value="{{ $product->id }}" class="prod-check"
                                                   data-idx="{{ $i }}" {{ $loop->first ? 'checked' : '' }}>
                                            @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                 alt="{{ $product->name }}" class="product-thumb">
                                            @endif
                                            <span style="font-size:.85rem;">{{ $product->name }}</span>
                                        </div>
                                    </td>
                                    <td style="text-align:center;">
                                        <div class="qty-control">
                                            <button type="button" class="qty-minus" data-idx="{{ $i }}">−</button>
                                            <input type="number" name="items[{{ $i }}][qty]"
                                                   class="qty-input" data-idx="{{ $i }}"
                                                   value="1" min="1" max="99">
                                            <button type="button" class="qty-plus" data-idx="{{ $i }}">+</button>
                                        </div>
                                    </td>
                                    <td class="line-total" data-idx="{{ $i }}">
                                        ৳{{ number_format($unitPrice, 2) }}
                                    </td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- RIGHT — Summary + Payment --}}
                    <div>
                        <div class="order-summary">
                            <h3>Your order</h3>
                            <table class="order-table">
                                <thead><tr><th>Product</th><th>Subtotal</th></tr></thead>
                                <tbody id="summary-rows">
                                @foreach($products as $i => $product)
                                @php $unitPrice = $product->discount_price ?? $product->price; @endphp
                                <tr class="summary-row" data-idx="{{ $i }}" {{ $loop->first ? '' : 'style=display:none' }}>
                                    <td style="font-size:.82rem;">
                                        {{ $product->name }} × <span class="summary-qty">1</span>
                                    </td>
                                    <td class="summary-line">৳{{ number_format($unitPrice, 2) }}</td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                            <div class="summary-totals">
                                <div class="row"><span>Subtotal</span><span id="subtotal-display">৳0.00</span></div>
                                @if(($settings['delivery_charge'] ?? 0) > 0)
                                <div class="row"><span>Shipping</span><span>৳{{ number_format($settings['delivery_charge'], 2) }}</span></div>
                                @endif
                                <div class="row total"><span>Total</span><span id="total-display">৳0.00</span></div>
                            </div>

                            <div class="payment-section">
                                <h4>Payment method</h4>
                                <label class="payment-method">
                                    <input type="radio" name="payment_method" value="cash_on_delivery" checked>
                                    <span class="pm-label">Cash on delivery</span>
                                </label>
                                <p class="cod-note">Pay with cash upon delivery.</p>
                                <label class="payment-method">
                                    <input type="radio" name="payment_method" value="bkash">
                                    <span class="pm-label">bKash</span>
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/b0/BKash_logo.png" alt="bKash" onerror="this.style.display='none'">
                                </label>
                                <label class="payment-method">
                                    <input type="radio" name="payment_method" value="rocket">
                                    <span class="pm-label">Rocket</span>
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/8/8e/Rocket_logo.png" alt="Rocket" onerror="this.style.display='none'">
                                </label>
                                <label class="payment-method">
                                    <input type="radio" name="payment_method" value="nagad">
                                    <span class="pm-label">Nagad</span>
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/2/2c/Nagad.png" alt="Nagad" onerror="this.style.display='none'">
                                </label>
                            </div>

                            <p class="privacy-note">Your personal data will be used to process your order and support your experience.</p>

                            <button type="submit" class="btn-place-order">
                                🔒 Place Order ৳<span id="btn-total">0.00</span>
                            </button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </section>
    @endif

@endforeach

<footer>
    Copyright &copy; {{ date('Y') }} {{ $settings['app_name'] ?? 'Your Business Name' }} |
    This website made with ❤️ by Online Bd Work
</footer>

<script>
(function () {
    /* ── Countdown ─────────────────────────────────────── */
    const deadline = new Date("{{ $lp['timer']['deadline'] ?? '' }}" || (Date.now() + 7*24*60*60*1000));
    function updateCountdown() {
        const diff = deadline - Date.now();
        if (diff <= 0) {
            ['cd-days','cd-hours','cd-minutes','cd-seconds'].forEach(id => {
                const el = document.getElementById(id); if (el) el.textContent = '00';
            });
            return;
        }
        const d = Math.floor(diff / 86400000);
        const h = Math.floor((diff % 86400000) / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = String(v).padStart(2,'0'); };
        set('cd-days', d); set('cd-hours', h); set('cd-minutes', m); set('cd-seconds', s);
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);

    /* ── Order totals ──────────────────────────────────── */
    const shipping = parseFloat('{{ $settings["delivery_charge"] ?? 0 }}') || 0;

    function getPrice(idx) {
        const row = document.querySelector(`#product-rows tr[data-idx="${idx}"]`);
        return row ? parseFloat(row.dataset.price) : 0;
    }
    function getQty(idx) {
        const inp = document.querySelector(`.qty-input[data-idx="${idx}"]`);
        return inp ? Math.max(1, parseInt(inp.value) || 1) : 1;
    }

    function recalculate() {
        let subtotal = 0;
        document.querySelectorAll('.prod-check').forEach(cb => {
            const idx = cb.dataset.idx;
            const summaryRow  = document.querySelector(`.summary-row[data-idx="${idx}"]`);
            const lineCell    = document.querySelector(`.line-total[data-idx="${idx}"]`);
            const qtyInput    = document.querySelector(`.qty-input[data-idx="${idx}"]`);
            const summaryQty  = summaryRow?.querySelector('.summary-qty');
            const summaryLine = summaryRow?.querySelector('.summary-line');

            if (cb.checked) {
                const qty  = getQty(idx);
                const line = getPrice(idx) * qty;
                subtotal  += line;
                if (lineCell)    lineCell.textContent    = '৳' + line.toFixed(2);
                if (summaryRow)  summaryRow.style.display = '';
                if (summaryQty)  summaryQty.textContent  = qty;
                if (summaryLine) summaryLine.textContent = '৳' + line.toFixed(2);
                if (qtyInput)    qtyInput.disabled       = false;
            } else {
                if (lineCell)   lineCell.textContent     = '৳' + getPrice(idx).toFixed(2);
                if (summaryRow) summaryRow.style.display = 'none';
                if (qtyInput)   qtyInput.disabled        = true;
            }
        });

        const total = subtotal + shipping;
        document.getElementById('subtotal-display').textContent = '৳' + subtotal.toFixed(2);
        document.getElementById('total-display').textContent    = '৳' + total.toFixed(2);
        document.getElementById('btn-total').textContent        = total.toFixed(2);
    }

    document.querySelectorAll('.qty-minus').forEach(btn =>
        btn.addEventListener('click', () => {
            const inp = document.querySelector(`.qty-input[data-idx="${btn.dataset.idx}"]`);
            if (inp && parseInt(inp.value) > 1) { inp.value--; recalculate(); }
        })
    );
    document.querySelectorAll('.qty-plus').forEach(btn =>
        btn.addEventListener('click', () => {
            const inp = document.querySelector(`.qty-input[data-idx="${btn.dataset.idx}"]`);
            if (inp) { inp.value++; recalculate(); }
        })
    );
    document.querySelectorAll('.qty-input').forEach(inp => inp.addEventListener('change', recalculate));
    document.querySelectorAll('.prod-check').forEach(cb => cb.addEventListener('change', recalculate));
    recalculate();

    /* ── Smooth scroll ─────────────────────────────────── */
    document.querySelectorAll('a[href="#order-section"]').forEach(a =>
        a.addEventListener('click', e => {
            e.preventDefault();
            document.getElementById('order-section')?.scrollIntoView({ behavior: 'smooth' });
        })
    );

    /* ── Validate at least one product ────────────────── */
    document.getElementById('orderForm')?.addEventListener('submit', function (e) {
        if (!document.querySelector('.prod-check:checked')) {
            e.preventDefault();
            alert('অনুগ্রহ করে অন্তত একটি পণ্য নির্বাচন করুন।');
        }
    });
})();
</script>

</body>
</html>
