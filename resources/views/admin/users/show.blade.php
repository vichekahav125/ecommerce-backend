@extends('admin.layouts.app')

@section('title', 'User #' . $user->id)

@section('breadcrumbs')
    <i class="fa-solid fa-house" style="margin-right:8px;"></i>
    <span>/</span>
    <a href="{{ route('admin.users.index') }}" style="color:inherit;text-decoration:none;">Users</a>
    <span>/</span>
    <span>#{{ $user->id }}</span>
@endsection

@section('content')
    <div class="section-title">
        <div>
            <h2 style="margin:0; font-size:18px;">User #{{ $user->id }}</h2>
            <div class="help">Customer details and recent activity.</div>
        </div>
        <a class="btn" href="{{ route('admin.users.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
    </div>

    <div class="card">
        <div class="section-title">
            <div>
                <div class="k">Name</div>
                <div class="v">{{ $user->name }}</div>
            </div>
            <div>
                <div class="k">Email</div>
                <div class="v" style="font-size:18px;">{{ $user->email }}</div>
            </div>
        </div>

        <div style="margin-top:10px; color: var(--muted); font-size:13px;">
            Registered {{ $user->created_at?->diffForHumans() }}
        </div>
    </div>

    <div class="card" style="margin-top:16px;">
        <div class="section-title">
            <div>
                <div class="k">Recent Orders</div>
                <div class="help">Latest orders placed by this customer.</div>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($user->orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>
                                @php($status = $order->status)
                                <span class="badge {{ $status === 'Completed' ? 'completed' : ($status === 'Pending' ? 'pending' : ($status === 'Cancelled' ? 'cancelled' : ($status === 'Processing' ? 'processing' : 'shipping'))) }}">{{ $status }}</span>
                            </td>
                            <td>${{ number_format((float) $order->total_amount, 2) }}</td>
                            <td style="color: var(--muted);">{{ $order->created_at?->format('Y-m-d') }}</td>
                            <td><a class="btn" href="{{ route('admin.orders.show', $order->id) }}"><i class="fa-solid fa-eye"></i> View</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; color: var(--muted);">No orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
