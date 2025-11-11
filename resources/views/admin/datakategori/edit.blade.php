@extends('layouts.master')
@section('content')

<section class="content">
    <div class="container-fluid">
        <div class="card shadow-lg border-0 rounded-3">
            <!-- Header Card -->
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0 fw-semibold text-uppercase">
                    Edit Data Kategori Tempat Duduk
                </h3>
                <a href="/datakategori" class="btn btn-light btn-sm fw-semibold shadow-sm" style="border-radius: 0.5rem;">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <!-- Body Form -->
            <div class="card-body">
                <form action="/datakategori/{{ $kategoris->id }}/update" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold text-dark">Nama Kategori</label>
                        <input
                            type="text"
                            name="nama"
                            id="nama"
                            class="form-control rounded-3 border-secondary @error('nama') is-invalid @enderror"
                            placeholder="Masukkan nama kategori"
                            value="{{ old('nama', $kategoris->nama) }}"
                            required
                        >
                        @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary fw-semibold shadow-sm px-4" style="border-radius: 0.5rem;">
                            <i class="fas fa-save me-1"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
