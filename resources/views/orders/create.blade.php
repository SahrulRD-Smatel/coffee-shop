@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="mb-4">
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        
        <div class="card">
            <div class="card-header text-white" style="background: linear-gradient(135deg, var(--secondary-color) 0%, #b8941f 100%); padding: 1.5rem;">
                <h4 class="mb-0" style="color: white;"><i class="bi bi-plus-circle-fill"></i> Buat Order Baru</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                    @csrf
                    
                    <div class="mb-4 p-4" style="background: var(--cream); border-radius: 15px;">
                        <label for="customer_id" class="form-label">
                            <i class="bi bi-person-fill"></i> Pilih Customer
                        </label>
                        <select class="form-select @error('customer_id') is-invalid @enderror" 
                                id="customer_id" name="customer_id" required 
                                style="font-size: 1.05rem; padding: 14px;">
                            <option value="">-- Pilih Customer --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }} - {{ $customer->phone }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0"><i class="bi bi-cart-fill"></i> Item Pesanan</h5>
                        <button type="button" class="btn btn-success" id="addItem">
                            <i class="bi bi-plus-circle-fill"></i> Tambah Item
                        </button>
                    </div>
                    
                    <div id="orderItems">
                        <div class="order-item mb-3 p-3" style="background: white; border: 2px solid #e0e0e0; border-radius: 15px;">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Produk</label>
                                    <select class="form-select product-select" name="products[0][product_id]" required>
                                        <option value="">-- Pilih Produk --</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}" 
                                                    data-price="{{ $product->price }}" 
                                                    data-stock="{{ $product->stock }}">
                                                {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }} 
                                                (Stok: {{ $product->stock }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Jumlah</label>
                                    <input type="number" class="form-control quantity-input" 
                                           name="products[0][quantity]" min="1" value="1" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">Subtotal</label>
                                    <input type="text" class="form-control subtotal-display" readonly value="Rp 0" 
                                           style="background: var(--cream); font-weight: 600;">
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">&nbsp;</label>
                                    <button type="button" class="btn btn-danger w-100 remove-item">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-8"></div>
                        <div class="col-md-4">
                            <div class="card" style="background: linear-gradient(135deg, var(--primary-color) 0%, #005a3c 100%); color: white; border: none;">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0" style="color: white;">Total Bayar:</h5>
                                        <h3 id="totalAmount" class="mb-0" style="color: white; font-weight: 700;">Rp 0</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-grid">
                        <button type="submit" class="btn btn-lg" style="background: linear-gradient(135deg, var(--secondary-color) 0%, #b8941f 100%); color: white; font-weight: 600; padding: 15px;">
                            <i class="bi bi-check-circle-fill"></i> Buat Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let itemCount = 1;

function formatRupiah(number) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
}

function updateSubtotal(row) {
    const select = row.querySelector('.product-select');
    const qtyInput = row.querySelector('.quantity-input');
    const subtotalDisplay = row.querySelector('.subtotal-display');
    
    const selectedOption = select.options[select.selectedIndex];
    const price = parseFloat(selectedOption.dataset.price || 0);
    const qty = parseInt(qtyInput.value || 0);
    const subtotal = price * qty;
    
    subtotalDisplay.value = formatRupiah(subtotal);
    updateTotal();
}

function updateTotal() {
    let total = 0;
    document.querySelectorAll('.order-item').forEach(row => {
        const select = row.querySelector('.product-select');
        const qtyInput = row.querySelector('.quantity-input');
        const selectedOption = select.options[select.selectedIndex];
        const price = parseFloat(selectedOption.dataset.price || 0);
        const qty = parseInt(qtyInput.value || 0);
        total += price * qty;
    });
    
    document.getElementById('totalAmount').textContent = formatRupiah(total);
}

document.getElementById('addItem').addEventListener('click', function() {
    const container = document.getElementById('orderItems');
    const newItem = container.querySelector('.order-item').cloneNode(true);
    
    newItem.querySelectorAll('input, select').forEach(input => {
        if (input.name) {
            input.name = input.name.replace(/\[\d+\]/, `[${itemCount}]`);
        }
        if (input.classList.contains('quantity-input')) {
            input.value = 1;
        }
        if (input.classList.contains('subtotal-display')) {
            input.value = 'Rp 0';
        }
        if (input.tagName === 'SELECT') {
            input.selectedIndex = 0;
        }
    });
    
    container.appendChild(newItem);
    itemCount++;
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-item') || e.target.closest('.remove-item')) {
        const items = document.querySelectorAll('.order-item');
        if (items.length > 1) {
            e.target.closest('.order-item').remove();
            updateTotal();
        } else {
            alert('Minimal satu item diperlukan');
        }
    }
});

document.addEventListener('change', function(e) {
    if (e.target.classList.contains('product-select') || e.target.classList.contains('quantity-input')) {
        updateSubtotal(e.target.closest('.order-item'));
    }
});

document.addEventListener('input', function(e) {
    if (e.target.classList.contains('quantity-input')) {
        updateSubtotal(e.target.closest('.order-item'));
    }
});
</script>
@endpush