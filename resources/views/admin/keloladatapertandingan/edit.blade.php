@extends('layouts.master')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header text-white">
                <h4 class="mb-0">Edit Data Pertandingan</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('pertandingan.update', $pertandingan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label for="tim_home" class="form-label">Tim Home</label>
                        <input type="text" name="tim_home" id="tim_home"
                            class="form-control @error('tim_home') is-invalid @enderror"
                            value="{{ old('tim_home', $pertandingan->tim_home) }}" required>
                        @error('tim_home')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="tim_away" class="form-label">Tim Away</label>
                        <input type="text" name="tim_away" id="tim_away"
                            class="form-control @error('tim_away') is-invalid @enderror"
                            value="{{ old('tim_away', $pertandingan->tim_away) }}" required>
                        @error('tim_away')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="nama_stadium" class="form-label">Nama Stadium</label>
                        <input type="text" name="nama_stadium" id="nama_stadium"
                            class="form-control @error('nama_stadium') is-invalid @enderror"
                            value="{{ old('nama_stadium', $pertandingan->nama_stadium) }}" required>
                        @error('nama_stadium')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="tanggal_dan_waktu" class="form-label">Tanggal dan Waktu Pertandingan</label>
                        <input type="datetime-local" name="tanggal_dan_waktu" id="tanggal_dan_waktu"
                            class="form-control @error('tanggal_dan_waktu') is-invalid @enderror"
                            value="{{ old('tanggal_dan_waktu', date('Y-m-d\TH:i', strtotime($pertandingan->tanggal_dan_waktu))) }}" required>
                        @error('tanggal_dan_waktu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>
                    <h5 class="text-primary">🕒 Jadwal Penjualan Tiket</h5>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="early_bird_start" class="form-label">Early Bird Start</label>
                            <input type="datetime-local" name="early_bird_start" id="early_bird_start"
                                class="form-control"
                                value="{{ old('early_bird_start', date('Y-m-d\TH:i', strtotime($pertandingan->early_bird_start))) }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="early_bird_end" class="form-label">Early Bird End</label>
                            <input type="datetime-local" name="early_bird_end" id="early_bird_end"
                                class="form-control"
                                value="{{ old('early_bird_end', date('Y-m-d\TH:i', strtotime($pertandingan->early_bird_end))) }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="normal_sale_start" class="form-label">Normal Sale Start</label>
                            <input type="datetime-local" name="normal_sale_start" id="normal_sale_start"
                                class="form-control"
                                value="{{ old('normal_sale_start', date('Y-m-d\TH:i', strtotime($pertandingan->normal_sale_start))) }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="normal_sale_end" class="form-label">Normal Sale End</label>
                            <input type="datetime-local" name="normal_sale_end" id="normal_sale_end"
                                class="form-control"
                                value="{{ old('normal_sale_end', date('Y-m-d\TH:i', strtotime($pertandingan->normal_sale_end))) }}" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('pertandingan.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
