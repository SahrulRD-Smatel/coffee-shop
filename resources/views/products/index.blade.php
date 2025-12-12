@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-2"><i class="bi bi-box-seam-fill"></i> Kelola Produk</h2>
        <p class="text-muted mb-0">Manajemen menu dan produk coffee shop</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary btn-lg">
        <i class="bi bi-plus-circle-fill"></i> Tambah Produk
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background: linear-gradient(135deg, var(--dark-color) 0%, #2d2d2d 100%); color: white;">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="py-3">Nama Produk</th>
                        <th class="py-3">Kategori</th>
                        <th class="py-3">Harga</th>
                        <th class="py-3">Stok</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td class="px-4 align-middle">
                            <strong>{{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}</strong>
                        </td>
                        <td class="align-middle">
                            <div class="d-flex align-items-center">
                                <div class="product-icon me-3" style="width: 45px; height: 45px; background: linear-gradient(135deg, var(--primary-color) 0%, #005a3c 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-cup-hot-fill text-white" style="font-size: 1.3rem;"></i>
                                </div>
                                <div>
                                    <strong>{{ $product->name }}</strong>
                                    @if($product->description)
                                        <br><small class="text-muted">{{ Str::limit($product->description, 40) }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="align-middle">
                            <span class="badge" style="background: linear-gradient(135deg, var(--secondary-color) 0%, #b8941f 100%); font-size: 0.85rem;">
                                {{ $product->category->name }}
                            </span>
                        </td>
                        <td class="align-middle">
                            <strong style="color: var(--primary-color); font-size: 1.1rem;">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </strong>
                        </td>
                        <td class="align-middle">
                            @if($product->stock > 10)
                                <span class="badge bg-success" style="font-size: 0.9rem; padding: 8px 12px;">
                                    <i class="bi bi-check-circle-fill"></i> {{ $product->stock }}
                                </span>
                            @elseif($product->stock > 0)
                                <span class="badge bg-warning text-dark" style="font-size: 0.9rem; padding: 8px 12px;">
                                    <i class="bi bi-exclamation-triangle-fill"></i> {{ $product->stock }}
                                </span>
                            @else
                                <span class="badge bg-danger" style="font-size: 0.9rem; padding: 8px 12px;">
                                    <i class="bi bi-x-circle-fill"></i> Habis
                                </span>
                            @endif
                        </td>
                        <td class="align-middle text-center">
                            <div class="btn-group">
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm" style="border-radius: 10px 0 0 10px;">
                                    <i class="bi bi-pencil-fill"></i> Edit
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" 
                                      onsubmit="return confirm('Yakin hapus produk ini?')" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="border-radius: 0 10px 10px 0;">
                                        <i class="bi bi-trash-fill"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: var(--text-muted);"></i>
                            <p class="text-muted mt-2 mb-0">Belum ada produk</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($products->hasPages())
        <div class="p-4">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>
@endsection