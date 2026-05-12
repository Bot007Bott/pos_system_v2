@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Admin Dashboard')

@section('content')
<div class="row">
    <!-- Total Products -->
    <div class="col-md-3 mb-4">
        <div class="glass-card p-4 d-flex align-items-center">
            <i class="bi bi-box-seam stat-icon text-primary me-3"></i>
            <div>
                <h5 class="mb-1 text-white">Total Products</h5>
                <h3 class="mb-0 text-white">{{ $totalProducts }}</h3>
                <small class="text-success">+0 from last month</small>
            </div>
        </div>
    </div>
    <!-- Total Sales -->
    <div class="col-md-3 mb-4">
        <div class="glass-card p-4 d-flex align-items-center">
            <i class="bi bi-currency-dollar stat-icon text-purple me-3"></i>
            <div>
                <h5 class="mb-1 text-white">Total Sales</h5>
                <h3 class="mb-0 text-white">${{ $totalSales }}</h3>
                <small class="text-success">+0% from yesterday</small>
            </div>
        </div>
    </div>
    <!-- Today's Orders -->
    <div class="col-md-3 mb-4">
        <div class="glass-card p-4 d-flex align-items-center">
            <i class="bi bi-basket stat-icon text-warning me-3"></i>
            <div>
                <h5 class="mb-1 text-white">Today's Orders</h5>
                <h3 class="mb-0 text-white">{{ $totalOrders }}</h3>
                <small style="color:rgba(255,255,255,0.6);">No orders yet</small>
            </div>
        </div>
    </div>
    <!-- Active Cashiers -->
    <div class="col-md-3 mb-4">
        <div class="glass-card p-4 d-flex align-items-center">
            <i class="bi bi-person-workspace stat-icon text-info me-3"></i>
            <div>
                <h5 class="mb-1 text-white">Active Cashiers</h5>
                <h3 class="mb-0 text-white">{{ $totalUsers }}</h3>
                <small style="color:rgba(255,255,255,0.6);">All cashiers offline</small>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mt-4">
    <!-- Sales Last 7 Days Line Chart -->
    <div class="col-md-8 mb-4">
        <div class="glass-card p-4">
            <h5 class="mb-4 text-white">Sales Last 7 Days</h5>
            <canvas id="salesChart"></canvas>
        </div>
    </div>
    <!-- Top Products Doughnut Chart -->
    <div class="col-md-4 mb-4">
        <div class="glass-card p-4">
            <h5 class="mb-4 text-white">Top Products</h5>
            <canvas id="topProductsChart"></canvas>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Sales -->
    <div class="col-md-8 mb-4">
        <div class="glass-card p-4">
            <h5 class="mb-4 text-white">Recent Sales</h5>
            <table class="table table-sm text-white bg-dark bg-opacity-50">
                <thead>
                    <tr class="text-white">
                        <th>Date</th>
                        <th>Cashier</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentSales as $sale)
                    <tr class="text-white">
                        <td>{{ $sale->created_at->format('Y-m-d') }}</td>
                        <td>{{ $sale->cashier->name ?? 'N/A' }}</td>
                        <td>${{ number_format($sale->total, 2) }}</td>
                    </tr>
                    @empty
                    <tr class="text-center text-muted"><td colspan="3">No recent sales</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <!-- Low Stock Alerts -->
    <div class="col-md-4 mb-4">
        <div class="glass-card p-4">
            <h5 class="mb-4 text-white">Low Stock Alerts</h5>
            <table class="table table-sm text-white bg-dark bg-opacity-50">
                <thead>
                    <tr class="text-white">
                        <th>Product</th>
                        <th>Stock</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lowStock as $product)
                    <tr class="text-white">
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->stock }}</td>
                    </tr>
                    @empty
                    <tr class="text-center text-muted"><td colspan="2">All products well stocked</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Sales Last 7 Days - Line Chart
    const salesLabels = @json($last7Days->pluck('date'));
    const salesData = @json($last7Days->pluck('total'));

    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: salesLabels,
            datasets: [{
                label: 'Sales ($)',
                data: salesData,
                borderColor: '#6c63ff',
                backgroundColor: 'rgba(108,99,255,0.2)',
                fill: true,
                tension: 0.4,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { labels: { color: '#fff' } } },
            scales: {
                x: { ticks: { color: '#fff' }, grid: { color: 'rgba(255,255,255,0.1)' } },
                y: { ticks: { color: '#fff' }, grid: { color: 'rgba(255,255,255,0.1)' } }
            }
        }
    });

    // Top Products - Doughnut Chart
    const productLabels = @json(collect($topProductsChart)->pluck('name'));
    const productData = @json(collect($topProductsChart)->pluck('quantity'));

    new Chart(document.getElementById('topProductsChart'), {
        type: 'doughnut',
        data: {
            labels: productLabels,
            datasets: [{
                data: productData,
                backgroundColor: ['#6c63ff','#00d4ff','#28a745','#ffc107','#dc3545'],
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { labels: { color: '#fff' } } }
        }
    });
</script>
@endsection

@push('scripts')
<script src="https://kit.fontawesome.com/your-kit-id.js" crossorigin="anonymous"></script>
@endpush