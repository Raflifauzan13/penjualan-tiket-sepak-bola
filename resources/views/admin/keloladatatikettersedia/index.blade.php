@extends('layouts.master')

@section('content')
<section class="content">
    <div class="container-fluid">

        <div class="card shadow-lg border-0 rounded-3 mt-4">
            <div class="card-header d-flex justify-content-between align-items-center border-0 pb-0">
                <h5 class="text-dark fw-bold mb-0">Daftar Tiket Tersedia</h5>
                <a href="{{ route('tikettersedia.create') }}" class="btn btn-sm btn-dark">
                    <i class="fas fa-plus me-1"></i> Tambah Tiket
                </a>
            </div>

            <div class="card-body px-0 pt-3 pb-2">
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">No</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Pertandingan</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kategori</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Harga</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Stok</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tiket_tersedias as $tiket)
                                <tr>
                                    <td class="ps-4">
                                        <p class="text-sm mb-0">{{ $loop->iteration }}</p>
                                    </td>

                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div>
                                                <i class="fas fa-futbol text-secondary me-2"></i>
                                            </div>
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">
                                                    {{ $tiket->pertandingan->tim_home ?? 'N/A' }} 
                                                    vs 
                                                    {{ $tiket->pertandingan->tim_away ?? '' }}
                                                </h6>
                                                <p class="text-xs text-secondary mb-0">
                                                    {{ \Carbon\Carbon::parse($tiket->pertandingan->tanggal ?? '')->format('d M Y') }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <p class="text-sm mb-0">{{ $tiket->kategori->nama ?? '-' }}</p>
                                    </td>

                                    <td>
                                        <span class="badge bg-success text-white">
                                            Rp {{ number_format($tiket->harga, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td>
                                        <p class="text-sm mb-0">{{ $tiket->stok }}</p>
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('tikettersedia.edit', $tiket->id) }}" class="btn btn-sm btn-info me-2">
                                            <i class="fas fa-edit">edit</i>
                                        </a>
                                        <form action="/tikettersedia/{{ $tiket->id }}/delete" method="POST" class="d-inline form-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" 
                                                class="btn btn-sm btn-danger btn-delete"
                                                data-name="{{ $tiket->pertandingan->tim_home ?? '' }} vs {{ $tiket->pertandingan->tim_away ?? ''}}">
                                                <i class="fas fa-trash">hapus</i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach

                            @if ($tiket_tersedias->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">
                                        <em>Tidak ada tiket tersedia</em>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
