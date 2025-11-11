@extends('layouts.master')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="card shadow-lg border-0 rounded-3 mt-4">
            {{-- Header --}}
            <div class="card-header text-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-uppercase fw-semibold">Data Kategori Tempat Duduk</h5>
                <a href="{{ route('datakategori.create') }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                    <i class="fas fa-plus me-1"></i> Tambah Data
                </a>
            </div>

            {{-- Body --}}
            <div class="card-body px-4 py-3">
                <div class="table-responsive">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center" style="width: 80px;">No</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama Kategori</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kategoris as $k)
                                <tr>
                                    <td class="align-middle text-center">
                                        <p class="text-xs font-weight-bold mb-0">{{ $loop->iteration }}</p>
                                    </td>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $k->nama }}</h6>
                                                <p class="text-xs text-secondary mb-0">Kategori Tempat Duduk</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle text-center">
                                        <a href="{{ route('datakategori.edit', $k->id) }}" class="text-info font-weight-bold text-xs me-3" title="Edit">
                                            <i class="fas fa-edit me-1"></i>Edit
                                        </a>
                                        <form action="{{ route('datakategori.destroy', $k->id) }}" method="POST" class="d-inline form-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-danger font-weight-bold text-xs border-0 bg-transparent btn-delete" data-name="{{ $k->nama }}" title="Hapus">
                                                <i class="fas fa-trash me-1"></i>Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4">
                                        <span class="text-secondary text-sm">Belum ada data kategori.</span>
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
    .card-header {
        border-bottom: none;
    }
    .table thead th {
        border-bottom: 2px solid #e9ecef;
    }
    .avatar {
        border-radius: 50%;
        background-color: #f1f5f9;
    }
</style>
@endsection
