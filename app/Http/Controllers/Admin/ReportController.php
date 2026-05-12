<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Show sales reports.
     */
    public function index(Request $request)
    {
        // Date range filter
        $validated = $request->validate([
            'from' => 'nullable|date_format:Y-m-d',
            'to' => 'nullable|date_format:Y-m-d|after_or_equal:from',
        ]);

        $from = $validated['from'] ?? null;
        $to = $validated['to'] ?? null;
                $query = Sale::query();
        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }
        $sales = $query->with('cashier')->orderBy('created_at', 'desc')->paginate(10);

        // Daily total (today)
        $dailyTotal = Sale::whereDate('created_at', Carbon::today())->sum('total');
        // Monthly total (current month)
        $monthlyTotal = Sale::whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
            ->sum('total');

        // Top 5 selling products by quantity
        $topProducts = SaleDetail::select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->with('product')
            ->take(5)
            ->get();

        return view('admin.reports.index', compact('dailyTotal', 'monthlyTotal', 'topProducts', 'sales', 'from', 'to'));
    }
}
