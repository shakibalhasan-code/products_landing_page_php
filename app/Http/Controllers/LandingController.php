<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    private function settings(): array
    {
        return Setting::pluck('value', 'key_name')->toArray();
    }

    /** Decode a JSON-encoded settings key into an array */
    private function lpConfig(array $raw, string $key): array
    {
        $val = $raw[$key] ?? '{}';
        return is_string($val) ? (json_decode($val, true) ?? []) : (array) $val;
    }

    public function index()
    {
        $raw = $this->settings();

        $lp = [
            'hero'        => $this->lpConfig($raw, 'lp_hero'),
            'timer'       => $this->lpConfig($raw, 'lp_timer'),
            'why_buy'     => $this->lpConfig($raw, 'lp_why_buy'),
            'trust'       => $this->lpConfig($raw, 'lp_trust'),
            'contact_bar' => $this->lpConfig($raw, 'lp_contact_bar'),
            'order_form'  => $this->lpConfig($raw, 'lp_order_form'),
        ];

        // Sort sections by their admin-assigned 'sort' number
        $sections = collect($lp)->sortBy(fn($s) => $s['sort'] ?? 99)->keys()->toArray();

        $settings = $raw;

        $products = Product::where('is_active', true)
            ->where('show_on_landing', true)
            ->get();

        if ($products->isEmpty()) {
            $products = Product::where('is_active', true)->take(1)->get();
        }

        return view('landing', compact('settings', 'products', 'lp', 'sections'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'      => 'required|string|max:255',
            'phone'              => 'required|string|max:20',
            'address'            => 'required|string',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty'        => 'required|integer|min:1',
            'payment_method'     => 'nullable|string|max:50',
        ]);

        $settings       = $this->settings();
        $shippingCharge = (float) ($settings['delivery_charge'] ?? 0);

        $total     = 0;
        $orderNote = [];

        foreach ($validated['items'] as $item) {
            $product   = Product::findOrFail($item['product_id']);
            $unitPrice = $product->discount_price ?? $product->price;
            $lineTotal = $unitPrice * $item['qty'];
            $total    += $lineTotal;
            $orderNote[] = $product->name . ' × ' . $item['qty'] . ' = ৳' . number_format($lineTotal, 2);
        }

        $orderNote[] = 'Payment: ' . ($validated['payment_method'] ?? 'Cash on delivery');

        $order = Order::create([
            'customer_name'   => $validated['customer_name'],
            'phone'           => $validated['phone'],
            'address'         => $validated['address'],
            'total_price'     => $total + $shippingCharge,
            'shipping_charge' => $shippingCharge,
            'order_note'      => implode("\n", $orderNote),
            'status'          => 'pending',
        ]);

        return redirect()->route('order.success', $order->id);
    }

    public function success(Order $order)
    {
        $settings = $this->settings();
        return view('success', compact('order', 'settings'));
    }
}
