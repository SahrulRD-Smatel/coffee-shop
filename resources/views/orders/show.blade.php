@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Orders
    </a>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header text-white" style="background: linear-gradient(135deg, var(--coffee-brown) 0%, #5a3e2b 100%); padding: 1.5rem;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1" style="color: white;"><i class="bi bi-receipt-cutoff"></i> Detail Order</h4>
                        <p class="mb-0 opacity-75" style="font-size: 0.95rem;">{{ $order->order_number }}</p>
                    </div>
                    <div class="text-end">
                        @if($order->status == 'pending')
                            <span class="badge" style="background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%); font-size: 1rem; padding: 10px 20px;">
                                <i class="bi bi-clock-fill"></i> Pending
                            </span>
                        @elseif($order->status == 'completed')
                            <span class="badge bg-success" style="font-size: 1rem; padding: 10px 20px;">
                                <i class="bi bi-check-circle-fill"></i> Selesai
                            </span>
                        @else
                            <span class="badge bg-danger" style="font-size: 1rem; padding: 10px 20px;">
                                <i class="bi bi-x-circle-fill"></i> Dibatalkan
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="p-3" style="background: var(--cream); border-radius: 12px;">
                            <h6 class="text-muted mb-2"><i class="bi bi-person-fill"></i> Informasi Customer</h6>
                            <h5 class="mb-1">{{ $order->customer->name }}</h5>
                            <p class="mb-1 text-muted"><i class="bi bi-telephone-fill"></i> {{ $order->customer->phone }}</p>
                            <p class="mb-0 text-muted"><i class="bi bi-envelope-fill"></i> {{ $order->customer->email }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3" style="background: var(--cream); border-radius: 12px;">
                            <h6 class="text-muted mb-2"><i class="bi bi-info-circle-fill"></i> Informasi Order</h6>
                            <p class="mb-1"><strong>Kasir:</strong> {{ $order->user->name }}</p>
                            <p class="mb-1"><strong>Tanggal:</strong> {{ $order->created_at->format('d F Y') }}</p>
                            <p class="mb-0"><strong>Waktu:</strong> {{ $order->created_at->format('H:i') }} WIB</p>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <h5 class="mb-3"><i class="bi bi-cart-fill"></i> Item Pesanan</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead style="background: var(--cream);">
                            <tr>
                                <th class="px-3 py-3">#</th>
                                <th class="py-3">Produk</th>
                                <th class="py-3 text-center">Harga</th>
                                <th class="py-3 text-center">Qty</th>
                                <th class="py-3 text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td class="px-3 align-middle">{{ $loop->iteration }}</td>
                                <td class="align-middle">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary-color) 0%, #005a3c 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-cup-hot-fill text-white"></i>
                                        </div>
                                        <strong>{{ $item->product->name }}</strong>
                                    </div>
                                </td>
                                <td class="align-middle text-center">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="align-middle text-center">
                                    <span class="badge" style="background: var(--secondary-color); font-size: 0.9rem; padding: 6px 12px;">
                                        {{ $item->quantity }}x
                                    </span>
                                </td>
                                <td class="align-middle text-end">
                                    <strong style="color: var(--primary-color);">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background: linear-gradient(135deg, var(--primary-color) 0%, #005a3c 100%); color: white;">
                            <tr>
                                <td colspan="4" class="text-end px-3 py-3">
                                    <h5 class="mb-0" style="color: white;">TOTAL PEMBAYARAN</h5>
                                </td>
                                <td class="text-end py-3">
                                    <h4 class="mb-0" style="color: white; font-weight: 700;">
                                        Rp {{ number_format($order->total, 0, ',', '.') }}
                                    </h4>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card" style="position: sticky; top: 20px;">
            <div class="card-header text-white" style="background: linear-gradient(135deg, var(--secondary-color) 0%, #b8941f 100%); padding: 1.5rem;">
                <h5 class="mb-0" style="color: white;"><i class="bi bi-gear-fill"></i> Kelola Status</h5>
            </div>
            <div class="card-body p-4">
                <div class="mb-4 text-center p-4" style="background: var(--cream); border-radius: 15px;">
                    <p class="mb-2 text-muted">Status Saat Ini</p>
                    @if($order->status == 'pending')
                        <h4 class="mb-0" style="color: #ff9800;"><i class="bi bi-clock-fill"></i> Pending</h4>
                    @elseif($order->status == 'completed')
                        <h4 class="mb-0 text-success"><i class="bi bi-check-circle-fill"></i> Selesai</h4>
                    @else
                        <h4 class="mb-0 text-danger"><i class="bi bi-x-circle-fill"></i> Dibatalkan</h4>
                    @endif
                </div>

                @if($order->status == 'pending')
                <hr class="my-4">
                <div>
                    <p class="mb-3"><strong>Update Status Order:</strong></p>
                    <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="d-grid gap-3">
                            <button type="submit" name="status" value="completed" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle-fill"></i> Tandai Selesai
                            </button>
                            <button type="submit" name="status" value="cancelled" class="btn btn-danger btn-lg"
                                    onclick="return confirm('Yakin membatalkan order ini?')">
                                <i class="bi bi-x-circle-fill"></i> Batalkan Order
                            </button>
                        </div>
                    </form>
                </div>
                @else
                <div class="alert" style="background: #E8F5E9; border-left: 4px solid #4CAF50; color: #2E7D32;">
                    <i class="bi bi-info-circle-fill"></i> Order sudah diproses dan tidak dapat diubah.
                </div>
                @endif
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body p-4 text-center">
                <i class="bi bi-printer-fill" style="font-size: 2.5rem; color: var(--text-muted);"></i>
                <h6 class="mt-3 mb-2">Cetak Struk</h6>
                <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                    <i class="bi bi-printer"></i> Print Receipt
                </button>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .btn, .card:not(:first-child), nav, .alert {
        display: none !important;
    }
}
</style>
@endsection