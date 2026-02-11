<?php

namespace App\Http\Controllers;

use App\Models\BankCard;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BankCardController extends Controller
{
    /**
     * Display a listing of the customer's bank cards.
     */
    public function index($customerId)
    {
        $cards = BankCard::where('customer_id', $customerId)->get();
        return response()->json($cards);
    }

    /**
     * Store a newly created bank card.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'card_number' => 'required|string|size:16',
            'card_holder' => 'required|string|max:255',
            'expiry_month' => 'required|string|size:2',
            'expiry_year' => 'required|string|size:2',
            'card_type' => 'required|in:visa,mastercard,amex',
            'is_default' => 'boolean'
        ]);

        // If this is set as default, unset all other default cards for this customer
        if ($validated['is_default'] ?? false) {
            BankCard::where('customer_id', $validated['customer_id'])
                ->update(['is_default' => false]);
        }

        $card = BankCard::create($validated);

        return response()->json($card, 201);
    }

    /**
     * Display the specified bank card.
     */
    public function show($id)
    {
        $card = BankCard::findOrFail($id);
        return response()->json($card);
    }

    /**
     * Update the specified bank card.
     */
    public function update(Request $request, $id)
    {
        $card = BankCard::findOrFail($id);

        $validated = $request->validate([
            'card_holder' => 'sometimes|string|max:255',
            'expiry_month' => 'sometimes|string|size:2',
            'expiry_year' => 'sometimes|string|size:2',
            'is_default' => 'sometimes|boolean'
        ]);

        // If setting as default, unset all other default cards
        if (isset($validated['is_default']) && $validated['is_default']) {
            BankCard::where('customer_id', $card->customer_id)
                ->where('id', '!=', $id)
                ->update(['is_default' => false]);
        }

        $card->update($validated);

        return response()->json($card);
    }

    /**
     * Remove the specified bank card.
     */
    public function destroy($id)
    {
        $card = BankCard::findOrFail($id);
        $card->delete();

        return response()->json(['message' => 'Bank card deleted successfully']);
    }

    /**
     * Set a bank card as default.
     */
    public function setDefault($id)
    {
        $card = BankCard::findOrFail($id);

        // Unset all other default cards for this customer
        BankCard::where('customer_id', $card->customer_id)
            ->update(['is_default' => false]);

        $card->update(['is_default' => true]);

        return response()->json($card);
    }
}
