<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অর্ডার সফল হয়েছে — {{ $settings['site_title'] ?? 'ধন্যবাদ' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Hind Siliguri', sans-serif;
            background: #f5faf3;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,.1);
            max-width: 480px;
            width: 100%;
            padding: 40px 32px;
            text-align: center;
        }
        .icon { font-size: 64px; color: #1a8a00; margin-bottom: 16px; }
        h1 { font-size: 1.6rem; font-weight: 700; color: #1a8a00; margin-bottom: 8px; }
        .sub { color: #555; font-size: .95rem; margin-bottom: 24px; }
        .details {
            background: #f5faf3;
            border-radius: 10px;
            padding: 16px 20px;
            text-align: left;
            margin-bottom: 24px;
            font-size: .9rem;
        }
        .details .row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid #d0e8ca;
        }
        .details .row:last-child { border-bottom: none; }
        .details .label { color: #555; }
        .details .value { font-weight: 600; }
        .btn {
            display: inline-block;
            background: #1a8a00;
            color: #fff;
            padding: 12px 32px;
            border-radius: 8px;
            font-size: .95rem;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s;
        }
        .btn:hover { background: #146b00; }
        .whatsapp {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #25d366;
            color: #fff;
            padding: 10px 24px;
            border-radius: 8px;
            font-size: .9rem;
            font-weight: 600;
            text-decoration: none;
            margin-top: 10px;
            transition: background .2s;
        }
        .whatsapp:hover { background: #1da851; }
    </style>
</head>
<body>
<div class="card">
    <div class="icon"><i class="fas fa-check-circle"></i></div>
    <h1>অর্ডার সফল হয়েছে!</h1>
    <p class="sub">আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে।<br>শীঘ্রই আমাদের টিম আপনার সাথে যোগাযোগ করবে।</p>

    <div class="details">
        <div class="row">
            <span class="label">অর্ডার নং</span>
            <span class="value">#{{ $order->id }}</span>
        </div>
        <div class="row">
            <span class="label">নাম</span>
            <span class="value">{{ $order->customer_name }}</span>
        </div>
        <div class="row">
            <span class="label">ফোন</span>
            <span class="value">{{ $order->phone }}</span>
        </div>
        <div class="row">
            <span class="label">ঠিকানা</span>
            <span class="value">{{ $order->address }}</span>
        </div>
        <div class="row">
            <span class="label">মোট মূল্য</span>
            <span class="value">৳{{ number_format($order->total_price, 2) }}</span>
        </div>
        <div class="row">
            <span class="label">স্ট্যাটাস</span>
            <span class="value" style="color:#e67e22;">Pending</span>
        </div>
    </div>

    <a href="{{ route('home') }}" class="btn">
        <i class="fas fa-arrow-left"></i> হোমে ফিরুন
    </a>

    @if(!empty($settings['whatsapp_number']))
    <br>
    <a href="https://wa.me/88{{ $settings['whatsapp_number'] }}" target="_blank" class="whatsapp">
        <i class="fab fa-whatsapp"></i> WhatsApp এ যোগাযোগ করুন
    </a>
    @endif
</div>
</body>
</html>
