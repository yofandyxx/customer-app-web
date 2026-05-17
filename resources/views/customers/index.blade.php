{{-- resources/views/customers/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <h5 class="mb-0">Data Pelanggan</h5>
                <a href="{{ route('customers.create') }}" class="btn btn-light btn-sm">
                    + Tambah Pelanggan
                </a>
            </div>
            <div class="card-body">

                @if($customers->count())
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>No HP</th>
                                    <th>Alamat</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customers as $index => $customer)
                                    <tr>
                                        <td>{{ $customers->firstItem() + $index }}</td>
                                        <td>{{ $customer->name }}</td>
                                        <td>
                                            <span class="badge bg-info bg-gradient text-dark rounded-pill">
                                                {{ $customer->email }}
                                            </span>
                                        </td>
                                        <td>{{ $customer->phone ?? '-' }}</td>
                                        <td>{{ $customer->address ?? '-' }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-sm btn-warning">
                                                Edit
                                            </a>
                                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger" type="submit">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $customers->links() }}
                    </div>
                @else
                    <p class="text-center mb-0">Belum ada data pelanggan. Klik "Tambah Pelanggan".</p>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection
