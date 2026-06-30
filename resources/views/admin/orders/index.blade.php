@extends('admin.layouts.app')

@section('title', 'Orders')

@section('breadcrumbs')
    <i class="fa-solid fa-house" style="margin-right:8px;"></i>
    <span>/</span>
    <span>Orders</span>
@endsection

@section('content')
    <div class="section-title">
        <div>
            <h2 style="margin:0; font-size:18px;">Orders</h2>
            <div class="help">Browse and manage customer orders.</div>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:80px;">ID</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Date</th>
                        <th style="width:220px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ optional($order->user)->name ?? '—' }}</td>
                            <td>
                                @php($status = $order->status)
                                <span class="badge {{ $status === 'Completed' ? 'completed' : ($status === 'Pending' ? 'pending' : ($status === 'Cancelled' ? 'cancelled' : ($status === 'Processing' ? 'processing' : 'shipping'))) }}">{{ $status }}</span>
                            </td>
                            <td>${{ number_format((float) $order->total_amount, 2) }}</td>
                            <td style="color: var(--muted);">{{ $order->created_at?->format('Y-m-d') }}</td>
                            <td>
                                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                                    <a class="btn" href="{{ route('admin.orders.show', $order->id) }}"><i class="fa-solid fa-eye"></i> View</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="color: var(--muted); text-align:center;">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $orders->links() }}
        </div>
    </div>
@endsection
