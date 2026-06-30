@extends('admin.layouts.app')

@section('title', 'Order #' . $order->id)

@section('breadcrumbs')
    <i class="fa-solid fa-house" style="margin-right:8px;"></i>
    <span>/</span>
    <span>Orders</span>
    <span>/</span>
    <span>#{{ $order->id }}</span>
@endsection

@section('content')
    <div class="section-title">
        <div>
            <h2 style="margin:0; font-size:18px;">Order #{{ $order->id }}</h2>
            <div class="help">View details and update order status.</div>
        </div>
        <a class="btn" href="{{ route('admin.orders.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
    </div>

    <div class="row">
        <div class="col-6 card">
            <div class="section-title">
                <div>
                    <div class="k">Customer</div>
                    <div class="v">{{ optional($order->user)->name ?? '—' }}</div>
                    <div class="help" style="margin-top:4px;">{{ optional($order->user)->email ?? '—' }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 card">
            <div class="section-title">
                <div>
                    <div class="k">Order Total</div>
                    <div class="v">${{ number_format((float) $order->total_amount, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card" style="margin-top:16px;">
        <div class="section-title">
            <div>
                <div class="k">Update Status</div>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.orders.status', $order->id) }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
            @csrf
            <select name="status" style="width:220px;">
                @foreach ($allowedStatuses as $s)
                    <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
            <button class="btn primary" type="submit"><i class="fa-solid fa-check"></i> Update</button>
        </form>
    </div>

    <div class="card" style="margin-top:16px;">
        <div class="section-title">
            <div>
                <div class="k">Items</div>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Line Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($order->items as $item)
                        <tr>
                            <td><strong>{{ optional($item->product)->name ?? '—' }}</strong></td>
                            <td style="color: var(--muted);">{{ optional(optional($item->product)->category)->name ?? '—' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format((float) $item->price, 2) }}</td>
                            <td>${{ number_format((float) ($item->quantity * $item->price), 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; color: var(--muted);">No items.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
