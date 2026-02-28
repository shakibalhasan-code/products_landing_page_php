<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->id }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; font-size: 14px; line-height: 22px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; }
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .header-table td { vertical-align: top; padding: 0; }
        .business-name { font-size: 22px; font-weight: bold; color: #1a8a00; margin-bottom: 4px; }
        .business-sub  { font-size: 12px; color: #666; }
        .invoice-meta  { text-align: right; }
        .invoice-meta h2 { font-size: 28px; color: #1a8a00; margin: 0 0 6px; letter-spacing: 2px; }
        .invoice-meta p  { margin: 2px 0; font-size: 13px; color: #555; }
        .divider { border: none; border-top: 2px solid #1a8a00; margin: 0 0 20px; }
        .customer-box { background: #f9f9f9; border-left: 4px solid #1a8a00; padding: 12px 16px; margin-bottom: 24px; }
        .customer-box h3 { margin: 0 0 6px; font-size: 13px; text-transform: uppercase; color: #888; letter-spacing: 1px; }
        .customer-box p  { margin: 2px 0; font-size: 14px; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        table.items th { background: #1a8a00; color: #fff; padding: 10px 12px; text-align: left; font-size: 13px; }
        table.items th:last-child { text-align: right; }
        table.items td { padding: 10px 12px; border-bottom: 1px solid #eee; font-size: 13px; vertical-align: top; }
        table.items td:last-child { text-align: right; font-weight: 600; }
        table.items tr:last-child td { border-bottom: none; }
        .totals-table { width: 280px; margin-left: auto; border-collapse: collapse; }
        .totals-table td { padding: 6px 10px; font-size: 13px; }
        .totals-table td:last-child { text-align: right; font-weight: 600; }
        .totals-table tr.grand td { background: #1a8a00; color: #fff; font-size: 15px; font-weight: bold; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .badge-pending   { background: #fff3cd; color: #856404; }
        .badge-completed { background: #d1fae5; color: #065f46; }
        .badge-cancelled { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 40px; text-align: center; font-size: 11px; color: #aaa; border-top: 1px solid #eee; padding-top: 12px; }
        .status-row { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="invoice-box">

        {{-- Header --}}
        <table class="header-table">
            <tr>
                <td>
                    <div class="business-name">{{ $settings['app_name'] ?? 'Your Business' }}</div>
                    @if(!empty($settings['whatsapp_number']))
                    <div class="business-sub">Tel: {{ $settings['whatsapp_number'] }}</div>
                    @endif
                </td>
                <td class="invoice-meta">
                    <h2>INVOICE</h2>
                    <p><strong>Invoice #:</strong> {{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                    <p><strong>Date:</strong> {{ $order->created_at->format('d M, Y') }}</p>
                    <p>
                        <span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                    </p>
                </td>
            </tr>
        </table>

        <hr class="divider">

        {{-- Bill To --}}
        <div class="customer-box">
            <h3>Bill To</h3>
            <p><strong>{{ $order->customer_name }}</strong></p>
            <p>{{ $order->phone }}</p>
            <p>{{ $order->address }}</p>
        </div>

        {{-- Items table --}}
        <table class="items">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Description</th>
                    <th style="text-align:right;">Qty</th>
                    <th style="text-align:right;">Unit Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $items    = json_decode($order->order_items ?? '[]', true) ?: [];
                    $hasItems = count($items) > 0;
                @endphp

                @if($hasItems)
                    @foreach($items as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item['name'] ?? 'Product' }}</td>
                        <td style="text-align:right;">{{ $item['qty'] ?? 1 }}</td>
                        <td style="text-align:right;">Tk. {{ number_format($item['unit_price'] ?? 0, 2) }}</td>
                        <td>Tk. {{ number_format($item['subtotal'] ?? 0, 2) }}</td>
                    </tr>
                    @endforeach
                @else
                    {{-- Legacy orders stored as text in order_note --}}
                    @foreach(array_filter(explode("\n", $order->order_note ?? '')) as $i => $line)
                    @if(!str_starts_with($line, 'Payment:'))
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td colspan="3">{{ $line }}</td>
                        <td>—</td>
                    </tr>
                    @endif
                    @endforeach
                @endif
            </tbody>
        </table>

        {{-- Totals --}}
        <table class="totals-table">
            <tr>
                <td>Subtotal</td>
                <td>Tk. {{ number_format($order->total_price - $order->shipping_charge, 2) }}</td>
            </tr>
            <tr>
                <td>Shipping Charge</td>
                <td>Tk. {{ number_format($order->shipping_charge, 2) }}</td>
            </tr>
            <tr class="grand">
                <td>Grand Total</td>
                <td>Tk. {{ number_format($order->total_price, 2) }}</td>
            </tr>
        </table>

        {{-- Payment method (from order_note) --}}
        @php
            $paymentLine = collect(explode("\n", $order->order_note ?? ''))->first(fn($l) => str_starts_with($l, 'Payment:'));
        @endphp
        @if($paymentLine)
        <p style="margin-top:12px; font-size:12px; color:#555;">{{ $paymentLine }}</p>
        @endif

        <div class="footer">
            Thank you for your order! &mdash; {{ $settings['app_name'] ?? 'Your Business' }}
        </div>

    </div>
</body>
</html>
