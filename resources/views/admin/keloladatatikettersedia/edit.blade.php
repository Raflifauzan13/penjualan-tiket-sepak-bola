@extends('layouts.master')

@section('content')
<section class="content">
    <div class="container-fluid">

        <div class="card shadow-lg border-0 rounded-3 mt-4">
            <!-- Header -->
            <div class="card-header text-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-semibold text-uppercase">Edit Tiket Tersedia</h5>
                <a href="{{ route('tikettersedia.index') }}" class="btn btn-light btn-sm fw-semibold rounded-pill shadow-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <!-- Body -->
            <div class="card-body px-4 py-4">
                <form action="{{ route('tikettersedia.update', $tiket_tersedias->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <!-- Pertandingan -->
                        <div class="col-md-6">
                              <label for="id_pertandingan" class="form-label fw-semibold">Pertandingan</label>
                              <select name="id_pertandingan" id="id_pertandingan" class="form-select @error('id_pertandingan') is-invalid @enderror" required>
                                  <option value="">-- Pilih Pertandingan --</option>
                                  @foreach($pertandingans as $pertandingan)
                                      <option value="{{ $pertandingan->id }}" 
                                          {{ $pertandingan->id == $tiket_tersedias->id_pertandingan ? 'selected' : '' }}>
                                          {{ $pertandingan->tim_home }} vs {{ $pertandingan->tim_away }}
                                      </option>
                                  @endforeach
                              </select>
                              @error('id_pertandingan')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>

                        <!-- Kategori Tempat Duduk -->
                        <div class="col-md-6">
                            <label for="id_kategori" class="form-label fw-semibold">Kategori Tempat Duduk</label>
                            <select name="id_kategori" id="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" 
                                        {{ $kategori->id == $tiket_tersedias->id_kategori ? 'selected' : '' }}>
                                        {{ $kategori->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Harga -->
                        <div class="col-md-6">
                            <label for="harga" class="form-label fw-semibold">Harga Tiket (Rp)</label>
                            <input type="number" step="0.01" min="0" name="harga" id="harga" 
                                   value="{{ old('harga', $tiket_tersedias->harga) }}" 
                                   class="form-control @error('harga') is-invalid @enderror" required>
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Stok -->
                        <div class="col-md-6">
                            <label for="stok" class="form-label fw-semibold">Jumlah Stok</label>
                            <input type="number" min="0" name="stok" id="stok" 
                                   value="{{ old('stok', $tiket_tersedias->stok) }}" 
                                   class="form-control @error('stok') is-invalid @enderror" required>
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tombol Simpan -->
                        <div class="col-12 text-end mt-3">
                            <button type="submit" class="btn btn-success px-4 rounded-pill fw-semibold shadow-sm">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</section>

<style>
.form-label {
    color: #2d3748;
}
.form-control, .form-select {
    border-radius: 0.5rem;
}
</style>
@endsection
