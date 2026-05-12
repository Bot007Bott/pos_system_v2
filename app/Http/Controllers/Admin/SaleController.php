<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    /**
     * Display a listing of the sales.
     */
    public function index()
    {
        $query = Sale::with(['cashier', 'saleDetails']);
        if ($from = request('from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = request('to')) {
            $query->whereDate('created_at', '<=', $to);
        }
        if ($cashier = request('cashier')) {
            $query->whereHas('cashier', function ($q) use ($cashier) {
                $q->where('name', 'like', "%{$cashier}%");
            });
        }
        $sales = $query->orderByDesc('created_at')->paginate(10);
        return view('admin.sales.index', compact('sales'));
    }
}
