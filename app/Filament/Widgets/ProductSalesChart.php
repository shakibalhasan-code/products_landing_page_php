<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ProductSalesChart extends ChartWidget
{
    protected static ?int $sort = 3;
    protected static ?string $heading = 'Sales by Product';

    protected function getData(): array
    {
        // Parse the order_note to get product names and counts
        // This is a bit hacky because of the current schema, but let's try to aggregate
        // In a real system, we'd have a join table.
        $orders = Order::where('status', 'completed')->get();
        $productSales = [];

        foreach ($orders as $order) {
            $notes = explode(', ', $order->order_note);
            foreach ($notes as $note) {
                // Format is "Product Name (xQty)"
                if (preg_match('/^(.*) \(x(\d+)\)$/', $note, $matches)) {
                    $name = $matches[1];
                    $qty = (int)$matches[2];
                    $productSales[$name] = ($productSales[$name] ?? 0) + $qty;
                }
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Quantity Sold',
                    'data' => array_values($productSales),
                    'backgroundColor' => [
                        '#2ecc71', '#3498db', '#f1c40f', '#e67e22', '#e74c3c', '#9b59b6'
                    ],
                ],
            ],
            'labels' => array_keys($productSales),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
