@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('breadcrumbs')
    <i class="fa-solid fa-house" style="margin-right:8px;"></i>
    <span>/</span>
    <span>Dashboard</span>
@endsection

@section('content')
    <div class="grid">
        <div class="card col-4">
            <div class="k">Total Categories</div>
            <div class="v">{{ $totalCategories ?? 0 }}</div>
        </div>
        <div class="card col-4">
            <div class="k">Total Products</div>
            <div class="v">{{ $totalProducts ?? 0 }}</div>
        </div>
        <div class="card col-4">
            <div class="k">Total Orders</div>
            <div class="v">{{ $totalOrders ?? 0 }}</div>
        </div>

        <div class="card col-4">
            <div class="k">Total Users</div>
            <div class="v">{{ $totalUsers ?? 0 }}</div>
        </div>
        <div class="card col-4">
            <div class="k">Pending Orders</div>
            <div class="v" style="color:#fbbf24;">{{ $pendingOrders ?? 0 }}</div>
        </div>
        <div class="card col-4">
            <div class="k">Completed Orders</div>
            <div class="v" style="color:#86efac;">{{ $completedOrders ?? 0 }}</div>
        </div>

        <div class="card col-6">
            <div class="section-title">
                <div>
                    <div class="k">Total Revenue (Completed)</div>
                    <div class="v">${{ number_format((float)($totalRevenue ?? 0), 2) }}</div>
                </div>
            </div>

            <div style="margin-top:12px; color: var(--muted); font-size: 13px;">
                Revenue is calculated from <strong>completed</strong> orders.
            </div>
        </div>

        <div class="card col-6">
            <div class="section-title">
                <div>
                    <div class="k">Orders Status</div>
                    <div style="font-weight:900; font-size:16px; margin-top:8px;">Overview</div>
                </div>
            </div>

            {{-- Chart.js --}}
            <div style="position:relative; height:240px;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <div class="card col-12" style="padding:0; overflow:hidden;">
            <div style="padding:16px 16px 0 16px;">
                <div class="section-title" style="margin-bottom:8px;">
                    <div>
                        <div style="font-weight:900; font-size:16px;">Recent Orders</div>
                        <div class="help">Latest 7 orders.</div>
                    </div>
                    <a class="btn" href="/admin/orders"><i class="fa-solid fa-arrow-right"></i> View All</a>
                </div>
            </div>

            <div class="table-wrap" style="padding: 0 16px 16px 16px;">
                <table style="min-width: 680px;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders ?? [] as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ optional($order->user)->name ?? '—' }}</td>
                                <td>
                                    @php($status = $order->status)
                                    <span class="badge {{ $status === 'Completed' ? 'completed' : ($status === 'Pending' ? 'pending' : ($status === 'Cancelled' ? 'cancelled' : ($status === 'Processing' ? 'processing' : 'shipping'))) }}">{{ $status }}</span>
                                </td>
                                <td style="color: var(--muted);">—</td>
                                <td>${{ number_format((float)$order->total_amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; color: var(--muted); padding: 22px 10px;">No orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card col-12" style="padding:0; overflow:hidden;">
            <div style="padding:16px 16px 0 16px;">
                <div class="section-title" style="margin-bottom:8px;">
                    <div>
                        <div style="font-weight:900; font-size:16px;">Low Stock Products</div>
                        <div class="help">Threshold: {{ $lowStockThreshold ?? 5 }}.</div>
                    </div>
                </div>
            </div>

            <div class="table-wrap" style="padding: 0 16px 16px 16px;">
                <table style="min-width: 680px;">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>SKU</th>
                            <th>Stock</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStockProducts ?? [] as $p)
                            <tr>
                                <td><strong>{{ $p->name }}</strong></td>
                                <td style="color: var(--muted);">{{ optional($p->category)->name ?? '—' }}</td>
                                <td style="color: var(--muted);">{{ $p->sku ?? '—' }}</td>
                                <td style="font-weight:900; color:#fbbf24;">{{ $p->stock }}</td>
                                <td>
                                    @if($p->status)
                                        <span class="badge processing">Active</span>
                                    @else
                                        <span class="badge cancelled">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; color: var(--muted); padding: 22px 10px;">No low-stock products.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const ctx = document.getElementById('statusChart');
        if (ctx) {
            const data = {
                Pending: {{ (int)($pendingOrders ?? 0) }},
                Processing: 0,
                Shipping: 0,
                Completed: {{ (int)($completedOrders ?? 0) }},
                Cancelled: 0
            };
            const labels = Object.keys(data);
            const values = Object.values(data);

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label: 'Orders',
                        data: values,
                        backgroundColor: [
                            'rgba(245, 158, 11, .35)',
                            'rgba(59, 130, 246, .35)',
                            'rgba(167, 139, 250, .35)',
                            'rgba(34, 197, 94, .35)',
                            'rgba(239, 68, 68, .35)'
                        ],
                        borderColor: 'rgba(255,255,255,.2)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, ticks: { color: '#94a3b8' } },
                        x: { ticks: { color: '#94a3b8' } }
                    },
                    plugins: { legend: { labels: { color: '#94a3b8' } } }
                }
            });
        }
    </script>
@endsection

