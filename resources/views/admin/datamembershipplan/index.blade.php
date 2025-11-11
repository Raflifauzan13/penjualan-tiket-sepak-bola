@extends('layouts.master')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 shadow-sm border-0 rounded-3">
                {{-- Header --}}
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="text-uppercase fw-bold mb-0 text-primary">Data Membership Plan</h6>
                    <a href="{{ route('datamembershipplan.create') }}" 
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
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Nama</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Harga</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Durasi (Bulan)</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Diskon (%)</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Early Access (Hari)</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($membership_plans as $mp)
                                    <tr>
                                        <td class="ps-4">
                                            <p class="text-sm font-weight-bold mb-0">{{ $loop->iteration }}</p>
                                        </td>
                                        <td>
                                            <p class="text-sm text-dark mb-0 fw-semibold text-capitalize">{{ $mp->nama }}</p>
                                        </td>
                                        <td>
                                            <p class="text-sm mb-0 text-dark">Rp {{ number_format($mp->harga, 0, ',', '.') }}</p>
                                        </td>
                                        <td>
                                            <p class="text-sm mb-0 text-dark">{{ $mp->durasi_perbulan }}</p>
                                        </td>
                                        <td>
                                            <p class="text-sm mb-0 text-dark">{{ $mp->discount_percent }}%</p>
                                        </td>
                                        <td>
                                            <p class="text-sm mb-0 text-dark">{{ $mp->early_access_day }}</p>
                                        </td>
                                        <td class="align-middle text-center">
                                            <a href="/membershipplan/{{ $mp->id }}/edit" 
                                               class="text-info font-weight-bold text-xs me-3" 
                                               data-toggle="tooltip" title="Edit">
                                                <i class="fas fa-edit me-1"></i>Edit
                                            </a>
                                            <form action="/membershipplan/{{ $mp->id }}/delete" 
                                                  method="POST" 
                                                  class="d-inline form-delete">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" 
                                                        class="btn btn-link text-danger text-xs p-0 m-0 border-0 bg-transparent btn-delete fw-bold"
                                                        data-name="{{ $mp->nama }}">
                                                    <i class="fas fa-trash me-1"></i>Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <p class="text-secondary mb-0">Belum ada data membership plan.</p>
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
