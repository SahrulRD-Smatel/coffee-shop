@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-2"><i class="bi bi-receipt-cutoff"></i> Kelola Orders</h2>
        <p class="text-muted mb-0">Manajemen transaksi & pesanan</p>
    </div>
    <a href="{{ route('orders.create') }}" class="btn btn-lg" style="background: linear-gradient(135deg, var(--coffee-brown) 0%, #5a3e2b 100%); color: white; font-weight: 600;">
        <i class="bi bi-plus-circle-fill"></i> Buat Order
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background: linear-gradient(135deg, var(--dark-color) 0%, #2d2d2d 100%); color: white;">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="py-3">No. Order</th>
                        <th class="py-3">Customer</th>
                        <th class="py-3">Kasir</th>
                        <th class="py-3">Total</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Tanggal</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="px-4 align-middle">
                            <strong>{{ $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage() }}</strong>
                        </td>
                        <td class="align-middle">
                            <div class="d-flex align-items-center">
                                <div class="order-icon me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--coffee-brown) 0%, #5a3e2b 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-receipt text-white" style="font-size: 1.1rem;"></i>
                                </div>
                                <strong style="color: var(--coffee-brown);">{{ $order->order_number }}</strong>
                            </div>
                        </td>
                        <td class="align-middle">
                            <div>
                                <strong>{{ $order->customer->name }}</strong>
                                <br><small class="text-muted"><i class="bi bi-telephone-fill"></i> {{ $order->customer->phone }}</small>
                            </div>
                        </td>
                        <td class="align-middle">
                            <span class="badge" style="background: var(--cream); color: var(--dark-color); font-weight: 600;">
                                <i class="bi bi-person-badge"></i> {{ $order->user->name }}
                            </span>
                        </td>
                        <td class="align-middle">
                            <strong style="color: var(--primary-color); font-size: 1.15rem;">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </strong>
                        </td>
                        <td class="align-middle">
                            @if($order->status == 'pending')
                                <span class="badge" style="background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%); font-size: 0.9rem; padding: 8px 15px;">
                                    <i class="bi bi-clock-fill"></i> Pending
                                </span>
                            @elseif($order->status == 'completed')
                                <span class="badge bg-success" style="font-size: 0.9rem; padding: 8px 15px;">
                                    <i class="bi bi-check-circle-fill"></i> Selesai
                                </span>
                            @else
                                <span class="badge bg-danger" style="font-size: 0.9rem; padding: 8px 15px;">
                                    <i class="bi bi-x-circle-fill"></i> Dibatalkan
                                </span>
                            @endif
                        </td>
                        <td class="align-middle">
                            <small class="text-muted">
                                <i class="bi bi-calendar-event"></i> {{ $order->created_at->format('d M Y') }}<br>
                                <i class="bi bi-clock"></i> {{ $order->created_at->format('H:i') }}
                            </small>
                        </td>
                        <td class="align-middle text-center">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm" style="background: linear-gradient(135deg, var(--primary-color) 0%, #005a3c 100%); color: white; border-radius: 10px;">
                                <i class="bi bi-eye-fill"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: var(--text-muted);"></i>
                            <p class="text-muted mt-2 mb-0">Belum ada order</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($orders->hasPages())
        <div class="p-4">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection