@extends('layouts.master')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 shadow-sm border-0 rounded-3">
                {{-- Header --}}
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="text-uppercase fw-bold mb-0 text-primary">Data Tiket yang Sudah Terjual</h6>
                    <a href="" 
                       class="btn btn-sm bg-gradient-warning text-white px-3 shadow-sm rounded-pill">
                        <i class="fas fa-plus me-1"></i> Tambah Data
                    </a>
                </div>

                {{-- Table --}}
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 ps-4">No</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">ID Order</th>                                                                        <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">pertandingan</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Tanggal Pembelian</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Harga Dibayarkan</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tikets as $t)
                                    <tr>
                                        <td class="ps-4 text-sm font-weight-bold">{{ $t->id }}</td>
                                        <td>
                                                    <p class="text-sm text-dark mb-0">
                                                        {{ $t->tiket_order->user->name ?? 'Tidak Diketahui' }}
                                                    </p>
                                                </td>
                                        <td>
                                            {{-- Jika sudah ada relasi ke model tiket_tersedia --}}
                                            <p class="text-sm text-dark mb-0">
                                                {{ $t->tiket_tersedia->pertandingan->tim_home ?? 'N/A' }} 
                                                vs
                                                {{ $t->tiket_tersedia->pertandingan->tim_away ?? '' }}
                                            </p>
                                        </td>
                                        <td>
                                            <p class="text-sm text-dark mb-0">{{ $t->tanggal_pembelian }}</p>
                                        </td>
                                        <td>
                                            <p class="text-sm text-dark mb-0">Rp {{ number_format($t->harga_yang_dibayarkan, 0, ',', '.') }}</p>
                                        </td>
                                        <td>
                                            @if ($t->status)
                                                <span class="badge bg-gradient-warning">{{ $t->status }}</span>
                                            @else
                                                <span class="badge bg-gradient-danger">Belum Bayar</span>
                                            @endif
</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <p class="text-secondary mb-0">Belum ada tiket yang terjual.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
