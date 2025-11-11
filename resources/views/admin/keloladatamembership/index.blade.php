@extends('layouts.master')

@section('content')
<section class="content">
    <div class="container-fluid">

        <div class="card shadow-lg border-0 rounded-3 mt-3">
            <!-- Header -->
            <div class="card-header text-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold text-uppercase">Daftar Membership</h5>
                <a href="{{ route('membership.create') }}" class="btn btn-light btn-sm fw-semibold shadow-sm rounded-pill">
                    <i class="fas fa-plus me-1"></i> Tambah Membership
                </a>
            </div>

            <!-- Body -->
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">User</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Membership Plan</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tanggal Mulai</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tanggal Berakhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($memberships as $membership)
                            <tr>
                                <!-- Kolom User -->
                                <td>
                                    <div class="d-flex px-2 py-1 align-items-center">
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="mb-0 text-sm">{{ $membership->user->name ?? 'Tidak Diketahui' }}</h6>
                                            <p class="text-xs text-secondary mb-0">{{ $membership->user->email ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Kolom Membership Plan -->
                                <td>
                                    <p class="text-xs font-weight-bold mb-0">{{ $membership->membership_plan->nama ?? '-' }}</p>
                                    <p class="text-xs text-secondary mb-0">{{ $membership->membership_plan->deskripsi ?? '' }}</p>
                                </td>

                                <!-- Tanggal Mulai -->
                                <td class="align-middle text-center">
                                    <span class="text-secondary text-xs font-weight-bold">
                                        {{ \Carbon\Carbon::parse($membership->start_date)->format('d M Y') }}
                                    </span>
                                </td>

                                <!-- Tanggal Berakhir -->
                                <td class="align-middle text-center">
                                    <span class="text-secondary text-xs font-weight-bold">
                                        {{ \Carbon\Carbon::parse($membership->end_date)->format('d M Y') }}
                                    </span>
                                </td>

                                <!-- Aksi -->
                                
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada data membership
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

<style>
/* Avatar size & style */
.avatar {
    width: 40px;
    height: 40px;
    object-fit: cover;
}

/* Responsive card padding */
@media (max-width: 768px) {
    .card-body {
        padding: 1rem !important;
    }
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
