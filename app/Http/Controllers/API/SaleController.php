<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Display all sales
     */
    public function index(Request $request)
    {
        $query = Sale::with(['user', 'saleItems.product']);

        // Filter by date range
        if ($request->has('from_date') && $request->has('to_date')) {
            $query->whereBetween('sale_date', [$request->from_date, $request->to_date]);
        }

        // Filter by user
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $sales = $query->orderBy('sale_date', 'desc')->get();

        return response()->json([
            'success' => true,
            'sales' => $sales,
        ], 200);
    }

    /**
     * Store a new sale
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sale_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            // Create sale
            $sale = Sale::create([
                'sale_date' => $validated['sale_date'],
                'total_amount' => 0,
                'user_id' => $request->user()->id,
            ]);

            $totalAmount = 0;

            // Process each sale item
            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                // Check stock availability
                if ($product->quantity < $item['quantity']) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => "Insufficient stock for product: {$product->name}. Available: {$product->quantity}",
                    ], 400);
                }

                // Calculate subtotal
                $subtotal = $product->price * $item['quantity'];
                $totalAmount += $subtotal;

                // Create sale item
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                // Reduce product stock
                $product->reduceStock($item['quantity']);
            }

            // Update sale total
            $sale->update(['total_amount' => $totalAmount]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sale created successfully',
                'sale' => $sale->load(['saleItems.product', 'user']),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create sale: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display a specific sale
     */
    public function show($id)
    {
        $sale = Sale::with(['user', 'saleItems.product'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'sale' => $sale,
        ], 200);
    }

    /**
     * Delete sale (with stock restoration)
     */
    public function destroy($id)
    {
        $sale = Sale::with('saleItems')->findOrFail($id);

        DB::beginTransaction();

        try {
            // Restore stock for each item
            foreach ($sale->saleItems as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->quantity += $item->quantity;
                    $product->save();
                }
            }

            $sale->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sale deleted and stock restored successfully',
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete sale: ' . $e->getMessage(),
            ], 500);
        }
    }
}