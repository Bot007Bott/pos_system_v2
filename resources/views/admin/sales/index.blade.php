@extends('layouts.admin')

@section('title', 'Sales')
@section('page_title', 'Sales')

@section('content')
    <div class="glass-card p-4">
        <!-- Filter Form -->
        <form method="GET" action="{{ route('admin.sales') }}" class="row g-3 mb-4">
            <div class="col-md-3">
                <label class="form-label text-white" for="from">From</label>
                <input type="date" class="form-control" name="from" id="from" value="{{ request('from') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label text-white" for="to">To</label>
                <input type="date" class="form-control" name="to" id="to" value="{{ request('to') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label text-white" for="cashier">Cashier Name</label>
                <input type="text" class="form-control" name="cashier" id="cashier" placeholder="Cashier name" value="{{ request('cashier') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-logout w-100">Filter</button>
            </div>
        </form>
        <h5 class="mb-4">Sales List</h5>
        <div class="table-responsive">
            <table class="table text-white">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Cashier</th>
                        <th>Items</th>
                        <th class="text-end">Total</th>
                        <th>Payment</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                        <tr>
                            <td>{{ $sale->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ $sale->cashier->name ?? 'N/A' }}</td>
                            <td>{{ $sale->saleDetails->count() }}</td>
                            <td class="text-end">₱{{ number_format($sale->total, 2) }}</td>
                            <td>{{ ucfirst($sale->payment_method) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No sales yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $sales->links() }}
    </div>
@endsection
