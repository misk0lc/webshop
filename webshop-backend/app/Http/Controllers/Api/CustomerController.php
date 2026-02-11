<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Lista az összes vásárlóról
     * GET /api/customers
     */
    public function index()
    {
        $customers = Customer::orderBy('created_at', 'desc')->get();
        return response()->json($customers);
    }

    /**
     * Új vásárló létrehozása
     * POST /api/customers
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'city' => 'nullable|string|max:255',
        ]);

        $customer = Customer::create($validated);

        return response()->json([
            'message' => 'Vásárló sikeresen létrehozva.',
            'customer' => $customer,
        ], 201);
    }

    /**
     * Egy vásárló részletei
     * GET /api/customers/{id}
     */
    public function show(string $id)
    {
        $customer = Customer::findOrFail($id);
        return response()->json($customer);
    }

    /**
     * Vásárló adatainak frissítése
     * PUT /api/customers/{id}
     */
    public function update(Request $request, string $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:customers,email,' . $id,
            'city' => 'nullable|string|max:255',
        ]);

        $customer->update($validated);

        return response()->json([
            'message' => 'Vásárló sikeresen frissítve.',
            'customer' => $customer,
        ]);
    }

    /**
     * Vásárló törlése
     * DELETE /api/customers/{id}
     */
    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return response()->json([
            'message' => 'Vásárló sikeresen törölve.',
        ]);
    }
}
