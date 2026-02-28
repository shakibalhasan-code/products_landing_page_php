<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function download(Order $order)
    {
        $settings = Setting::pluck('value', 'key_name')->toArray();

        $pdf = Pdf::loadView('pdf.invoice', compact('order', 'settings'));

        return $pdf->download("invoice-{$order->id}.pdf");
    }
}
