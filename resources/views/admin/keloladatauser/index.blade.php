@extends('layouts.master')
@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="card shadow-lg border-0 rounded-3 mt-4">

            <!-- Header -->
            <div class="card-header border-0 d-flex justify-content-between align-items-center pb-0">
                <h5 class="text-dark fw-bold mb-0 text-uppercase">Data Membership Plan</h5>
                <a href="{{ route('user.create') }}" class="btn btn-sm btn-dark shadow-sm rounded-pill">
                    <i class="fas fa-plus me-1"></i> Tambah Data
                </a>
            </div>

            <!-- Table -->
            <div class="card-body px-0 pt-3 pb-2">
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">No</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Role</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $s)
                                <tr>
                                    <td class="ps-4">
                                        <p class="text-sm mb-0">{{ $loop->iteration }}</p>
                                    </td>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $s->name }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-sm mb-0 text-secondary">{{ $s->email }}</p>
                                    </td>
                                    <td>
                                        @if ($s->role === 'admin')
                                            <span class="badge bg-gradient-danger">Admin</span>
                                        @elseif ($s->role === 'member')
                                            <span class="badge bg-gradient-success">Member</span>
                                        @else
                                            <span class="badge bg-gradient-secondary">{{ ucfirst($s->role) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <form action="/user/{{ $s->id }}/delete" method="POST" class="d-inline form-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger btn-delete" data-name="{{ $s->name }}">
                                                <i class="fas fa-trash">hapus</i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-4">
                                        <em>Tidak ada data membership plan</em>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Responsif versi mobile --}}
<style>
@media (max-width: 768px) {
    table thead {
        display: none;
    }
    table tbody tr {
        display: block;
        margin-bottom: 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 0.75rem;
    }
    table tbody td {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 1rem;
        border: none;
    }
    table tbody td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #4a5568;
    }
}
</style>
@endsection
