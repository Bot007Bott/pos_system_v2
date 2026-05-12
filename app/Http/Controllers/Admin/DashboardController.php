<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalSales = number_format(Sale::sum('total'), 2);
        $totalOrders = Sale::count();
        $totalUsers = User::where('role', 'cashier')->count();
        $recentSales = Sale::with('cashier')->latest()->take(5)->get();
        $lowStock = Product::where('stock', '<', 10)->get();

        // Sales totals for each of the last 7 days
        $last7Days = Sale::selectRaw("DATE(created_at) as date, SUM(total) as total")
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top 5 products by quantity sold
        $topProductsChart = \App\Models\SaleDetail::select('product_id', \DB::raw('SUM(quantity) as quantity'))
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->groupBy('product_id')
            ->orderByDesc('quantity')
            ->take(5)
            ->with('product')
            ->get()
            ->map(function($item) {
                return ['name' => $item->product->name, 'quantity' => $item->quantity];
            });

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalSales',
            'totalOrders',
            'totalUsers',
            'recentSales',
            'lowStock',
            'last7Days',
            'topProductsChart'
        ));
    }
}
