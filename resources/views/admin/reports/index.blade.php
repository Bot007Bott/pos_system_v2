@extends('layouts.admin')

@section('title', 'Reports')
@section('page_title', 'Sales Reports')

@section('content')
    <div class="glass-card p-4 mb-4">
        <form method="GET" action="{{ route('admin.reports') }}" class="row g-3">
            <div class="col-auto">
                <label class="form-label text-white">From</label>
                <input type="date" name="from" class="form-control" value="{{ $from ?? '' }}">
            </div>
            <div class="col-auto">
                <label class="form-label text-white">To</label>
                <input type="date" name="to" class="form-control" value="{{ $to ?? '' }}">
            </div>
            <div class="col-auto align-self-end">
                <button type="submit" class="btn btn-logout">Filter</button>
            </div>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="glass-card p-4 text-center">
                <h5 class="text-white mb-2">Today's Sales Total</h5>
                <h3 class="mb-0 text-white">₱{{ number_format($dailyTotal, 2) }}</h3>
            </div>
        </div>
        <div class="col-md-6">
            <div class="glass-card p-4 text-center">
                <h5 class="text-white mb-2">This Month's Sales Total</h5>
                <h3 class="mb-0 text-white">₱{{ number_format($monthlyTotal, 2) }}</h3>
            </div>
        </div>
    </div>

    <div class="glass-card p-4 mb-4">
        <h5 class="mb-3 text-white">Top 5 Selling Products</h5>
        @if ($topProducts->isEmpty())
            <p style="color:rgba(255,255,255,0.6);">No sales data available.</p>
        @else
            <div class="table-responsive">
                <table class="table text-white">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th class="text-end">Quantity Sold</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($topProducts as $item)
                            <tr>
                                <td>{{ $item->product->name ?? 'Unknown' }}</td>
                                <td class="text-end">{{ $item->total_qty }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="glass-card p-4">
        <h5 class="mb-3 text-white">Recent Sales</h5>
        @if ($sales->isEmpty())
            <p style="color:rgba(255,255,255,0.6);">No recent sales.</p>
        @else
            <div class="table-responsive">
                <table class="table text-white">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Cashier</th>
                            <th class="text-end">Total</th>
                            <th>Payment</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sales as $sale)
                            <tr>
                                <td>{{ $sale->created_at->format('Y-m-d H:i') }}</td>
                                <td>{{ $sale->cashier->name ?? 'N/A' }}</td>
                                <td class="text-end">₱{{ number_format($sale->total, 2) }}</td>
                                <td>{{ ucfirst($sale->payment_method) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $sales->appends(request()->query())->links() }}
        @endif
    </div>
@endsection
