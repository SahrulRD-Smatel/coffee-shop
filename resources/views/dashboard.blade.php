@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="welcome-banner p-4 mb-4" style="background: linear-gradient(135deg, var(--primary-color) 0%, #005a3c 100%); border-radius: 20px; color: white;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h1 class="mb-2" style="color: white; font-weight: 700;">
                        <i class="bi bi-emoji-smile"></i> Selamat Datang, {{ auth()->user()->name }}!
                    </h1>
                    <p class="mb-0 opacity-75" style="font-size: 1.1rem;">
                        <i class="bi bi-award-fill text-warning"></i> Role: <strong>{{ auth()->user()->role->name }}</strong>
                    </p>
                </div>
                <div class="text-end">
                    <i class="bi bi-cup-hot-fill" style="font-size: 5rem; opacity: 0.2;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    @if(auth()->user()->isAdmin() || auth()->user()->isManager())
    <div class="col-md-4">
        <div class="card stats-card border-0" style="background: linear-gradient(135deg, #00704A 0%, #005a3c 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="mb-1 opacity-75" style="font-size: 0.9rem;">Total Products</p>
                        <h2 class="mb-0" style="color: white; font-weight: 700; font-size: 2.5rem;">
                            {{ \App\Models\Product::count() }}
                        </h2>
                    </div>
                    <div class="p-3" style="background: rgba(255, 255, 255, 0.2); border-radius: 15px;">
                        <i class="bi bi-box-seam" style="font-size: 2rem;"></i>
                    </div>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-light btn-sm w-100 mt-2" 
                   style="border-radius: 12px; font-weight: 600;">
                    Kelola Products <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    @endif

    <div class="col-md-4">
        <div class="card stats-card border-0" style="background: linear-gradient(135deg, #D4AF37 0%, #b8941f 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="mb-1 opacity-75" style="font-size: 0.9rem;">Total Customers</p>
                        <h2 class="mb-0" style="color: white; font-weight: 700; font-size: 2.5rem;">
                            {{ \App\Models\Customer::count() }}
                        </h2>
                    </div>
                    <div class="p-3" style="background: rgba(255, 255, 255, 0.2); border-radius: 15px;">
                        <i class="bi bi-people-fill" style="font-size: 2rem;"></i>
                    </div>
                </div>
                <a href="{{ route('customers.index') }}" class="btn btn-light btn-sm w-100 mt-2" 
                   style="border-radius: 12px; font-weight: 600;">
                    Lihat Customers <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    @if(auth()->user()->isAdmin() || auth()->user()->isKasir())
    <div class="col-md-4">
        <div class="card stats-card border-0" style="background: linear-gradient(135deg, #6F4E37 0%, #5a3e2b 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="mb-1 opacity-75" style="font-size: 0.9rem;">Total Orders</p>
                        <h2 class="mb-0" style="color: white; font-weight: 700; font-size: 2.5rem;">
                            {{ \App\Models\Order::count() }}
                        </h2>
                    </div>
                    <div class="p-3" style="background: rgba(255, 255, 255, 0.2); border-radius: 15px;">
                        <i class="bi bi-receipt" style="font-size: 2rem;"></i>
                    </div>
                </div>
                <a href="{{ route('orders.index') }}" class="btn btn-light btn-sm w-100 mt-2" 
                   style="border-radius: 12px; font-weight: 600;">
                    Lihat Orders <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

<div class="row mt-5">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="p-3 me-3" style="background: linear-gradient(135deg, var(--primary-color) 0%, #005a3c 100%); border-radius: 15px;">
                        <i class="bi bi-info-circle-fill text-white" style="font-size: 1.5rem;"></i>
                    </div>
                    <h5 class="mb-0">Informasi Role</h5>
                </div>
                
                @if(auth()->user()->isAdmin())
                    <div class="alert" style="background: #E8F5E9; color: #2E7D32; border-left: 4px solid #4CAF50;">
                        <strong><i class="bi bi-shield-check"></i> Administrator</strong>
                        <p class="mb-0 mt-2">Anda memiliki akses penuh ke seluruh fitur sistem manajemen Coffee Shop.</p>
                    </div>
                @elseif(auth()->user()->isManager())
                    <div class="alert" style="background: #FFF3E0; color: #E65100; border-left: 4px solid #FF9800;">
                        <strong><i class="bi bi-person-badge"></i> Manager</strong>
                        <p class="mb-0 mt-2">Anda dapat mengelola produk dan melihat informasi customer & order.</p>
                    </div>
                @elseif(auth()->user()->isKasir())
                    <div class="alert" style="background: #E3F2FD; color: #1565C0; border-left: 4px solid #2196F3;">
                        <strong><i class="bi bi-person-check"></i> Kasir</strong>
                        <p class="mb-0 mt-2">Anda dapat membuat order dan mengelola informasi customer.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="p-3 me-3" style="background: linear-gradient(135deg, var(--secondary-color) 0%, #b8941f 100%); border-radius: 15px;">
                        <i class="bi bi-star-fill text-white" style="font-size: 1.5rem;"></i>
                    </div>
                    <h5 class="mb-0">Quick Stats</h5>
                </div>
                
                <div class="d-flex justify-content-around text-center">
                    @if(auth()->user()->isAdmin() || auth()->user()->isKasir())
                    <div>
                        <h3 class="mb-0" style="color: var(--primary-color); font-weight: 700;">
                            {{ \App\Models\Order::where('status', 'pending')->count() }}
                        </h3>
                        <small class="text-muted">Pending Orders</small>
                    </div>
                    @endif
                    @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                    <div>
                        <h3 class="mb-0" style="color: var(--secondary-color); font-weight: 700;">
                            {{ \App\Models\Product::where('stock', '<', 10)->count() }}
                        </h3>
                        <small class="text-muted">Low Stock</small>
                    </div>
                    @endif
                    <div>
                        <h3 class="mb-0" style="color: var(--coffee-brown); font-weight: 700;">
                            {{ \App\Models\Order::whereDate('created_at', today())->count() }}
                        </h3>
                        <small class="text-muted">Today's Orders</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection