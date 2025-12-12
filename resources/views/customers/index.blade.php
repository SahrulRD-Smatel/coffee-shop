@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-2"><i class="bi bi-people-fill"></i> Kelola Customers</h2>
        <p class="text-muted mb-0">Manajemen data pelanggan coffee shop</p>
    </div>
    <a href="{{ route('customers.create') }}" class="btn btn-lg" style="background: linear-gradient(135deg, var(--secondary-color) 0%, #b8941f 100%); color: white; font-weight: 600;">
        <i class="bi bi-plus-circle-fill"></i> Tambah Customer
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background: linear-gradient(135deg, var(--dark-color) 0%, #2d2d2d 100%); color: white;">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="py-3">Nama Customer</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Telepon</th>
                        <th class="py-3">Total Orders</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td class="px-4 align-middle">
                            <strong>{{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}</strong>
                        </td>
                        <td class="align-middle">
                            <div class="d-flex align-items-center">
                                <div class="customer-icon me-3" style="width: 45px; height: 45px; background: linear-gradient(135deg, var(--secondary-color) 0%, #b8941f 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-person-fill text-white" style="font-size: 1.3rem;"></i>
                                </div>
                                <div>
                                    <strong>{{ $customer->name }}</strong>
                                    @if($customer->address)
                                        <br><small class="text-muted">{{ Str::limit($customer->address, 40) }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="align-middle">
                            <i class="bi bi-envelope-fill text-muted"></i> {{ $customer->email }}
                        </td>
                        <td class="align-middle">
                            <i class="bi bi-telephone-fill text-muted"></i> {{ $customer->phone }}
                        </td>
                        <td class="align-middle">
                            <span class="badge" style="background: linear-gradient(135deg, var(--primary-color) 0%, #005a3c 100%); font-size: 0.9rem; padding: 8px 12px;">
                                <i class="bi bi-receipt"></i> {{ $customer->orders_count }} orders
                            </span>
                        </td>
                        <td class="align-middle text-center">
                            <div class="btn-group">
                                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning btn-sm" style="border-radius: 10px 0 0 10px;">
                                    <i class="bi bi-pencil-fill"></i> Edit
                                </a>
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" 
                                      onsubmit="return confirm('Yakin hapus customer ini?')" style="display: inline;">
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
                            <i class="bi bi-person-x" style="font-size: 3rem; color: var(--text-muted);"></i>
                            <p class="text-muted mt-2 mb-0">Belum ada customer</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($customers->hasPages())
        <div class="p-4">
            {{ $customers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection