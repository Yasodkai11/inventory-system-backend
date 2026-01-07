<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics
     */
    public function index(Request $request)
    {
        // Total products
        $totalProducts = Product::where('status', 'active')->count();

        // Low stock count
        $lowStockCount = Product::whereColumn('quantity', '<=', 'low_stock_threshold')
            ->where('status', 'active')
            ->count();

        // Total categories
        $totalCategories = Category::count();

        // Today's sales
        $todaySales = Sale::whereDate('sale_date', today())->sum('total_amount');

        // This month's sales
        $monthSales = Sale::whereYear('sale_date', date('Y'))
            ->whereMonth('sale_date', date('m'))
            ->sum('total_amount');

        // Total sales
        $totalSales = Sale::sum('total_amount');

        // Recent sales (last 10)
        $recentSales = Sale::with(['user', 'saleItems.product'])
            ->orderBy('sale_date', 'desc')
            ->limit(10)
            ->get();

        // Top selling products
        $topProducts = DB::table('sale_items')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(sale_items.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'statistics' => [
                'total_products' => $totalProducts,
                'low_stock_count' => $lowStockCount,
                'total_categories' => $totalCategories,
                'today_sales' => $todaySales,
                'month_sales' => $monthSales,
                'total_sales' => $totalSales,
            ],
            'recent_sales' => $recentSales,
            'top_products' => $topProducts,
        ], 200);
    }
}