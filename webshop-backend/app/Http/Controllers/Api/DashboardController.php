<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Dashboard statisztikák
     * GET /api/dashboard
     */
    public function index()
    {
        // 1. Regisztrált vásárlók száma
        $customersCount = Customer::count();

        // 2. Rendelések száma
        $ordersCount = Order::count();

        // 3. Teljes bevétel (sikeres fizetések összege)
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');

        // 4. Legutóbbi 5 rendelés
        $recentOrders = Order::with(['customer', 'payment'])
            ->orderBy('order_date', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'customer_name' => $order->customer ? $order->customer->name : 'Ismeretlen vásárló',
                    'order_date' => $order->order_date->format('Y-m-d H:i:s'),
                    'total_amount' => $order->total_amount,
                    'payment_status' => $order->payment ? $order->payment->status : 'Nincs fizetés',
                    'is_paid' => $order->payment && $order->payment->status === 'completed',
                ];
            });

        return response()->json([
            'total_customers' => $customersCount,
            'total_orders' => $ordersCount,
            'total_revenue' => number_format($totalRevenue, 2, '.', ''),
            'recent_orders' => $recentOrders,
        ]);
    }
}
