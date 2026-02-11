<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Shipping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Lista az összes rendelésről
     * GET /api/orders
     */
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'orderItems.product', 'payment', 'shipping'])
            ->orderBy('order_date', 'desc');

        // Szűrés vásárló név alapján
        if ($request->has('customer_name') && $request->customer_name) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->customer_name . '%');
            });
        }

        // Szűrés dátum alapján
        if ($request->has('date_from')) {
            $query->where('order_date', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->where('order_date', '<=', $request->date_to);
        }

        $orders = $query->get();

        // Kiegészítjük extra adatokkal
        $orders = $orders->map(function ($order) {
            return [
                'id' => $order->id,
                'order_date' => $order->order_date->format('Y-m-d H:i:s'),
                'customer_name' => $order->customer ? $order->customer->name : 'Ismeretlen vásárló',
                'items_count' => $order->orderItems->count(),
                'total_amount' => $order->total_amount,
                'status' => $order->status,
                'payment_status' => $order->payment ? $order->payment->status : 'Nincs fizetés',
                'shipping_status' => $order->shipping ? $order->shipping->status : 'Nincs szállítás',
            ];
        });

        return response()->json($orders);
    }

    /**
     * Egy rendelés részletei
     * GET /api/orders/{id}
     */
    public function show(string $id)
    {
        $order = Order::with(['customer', 'orderItems.product', 'payment', 'shipping'])
            ->findOrFail($id);

        return response()->json($order);
    }

    /**
     * Új rendelés létrehozása (vásárló frontend-ről)
     * POST /api/orders
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_city' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:255',
            'shipping_postal_code' => 'nullable|string|max:20',
            'payment_method' => 'nullable|string|max:50',
        ]);

        try {
            DB::beginTransaction();

            // 1. Vásárló keresése vagy létrehozása
            $customer = \App\Models\Customer::firstOrCreate(
                ['email' => $validated['customer_email']],
                [
                    'name' => $validated['customer_name'],
                    'city' => $validated['customer_city'] ?? null,
                ]
            );

            // 2. Teljes összeg számítása
            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                $product = \App\Models\Product::findOrFail($item['product_id']);
                $totalAmount += $product->price * $item['quantity'];
            }

            // 3. Rendelés létrehozása
            $order = Order::create([
                'customer_id' => $customer->id,
                'total_amount' => $totalAmount,
                'status' => 'pending',
            ]);

            // 4. Rendelési tételek létrehozása
            foreach ($validated['items'] as $item) {
                $product = \App\Models\Product::findOrFail($item['product_id']);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);
            }

            // 5. Fizetés létrehozása
            Payment::create([
                'order_id' => $order->id,
                'amount' => $totalAmount,
                'payment_method' => $validated['payment_method'] ?? 'card',
                'status' => 'completed',
            ]);

            // 6. Szállítás létrehozása
            Shipping::create([
                'order_id' => $order->id,
                'address' => $validated['shipping_address'],
                'city' => $validated['shipping_city'],
                'postal_code' => $validated['shipping_postal_code'] ?? null,
                'status' => 'pending',
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Rendelés sikeresen leadva!',
                'order' => $order->load(['customer', 'orderItems.product', 'payment', 'shipping']),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Hiba történt a rendelés leadása során.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
