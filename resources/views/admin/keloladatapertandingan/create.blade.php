@extends('layouts.master')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header  text-white">
                <h4 class="mb-0">Tambah Data Pertandingan</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('pertandingan.store') }}" method="POST">
                    @csrf

                    <div class="form-group mb-3">
                        <label for="tim_home" class="form-label">Tim Home</label>
                        <input type="text" name="tim_home" id="tim_home" class="form-control" placeholder="Masukkan nama tim home" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="tim_away" class="form-label">Tim Away</label>
                        <input type="text" name="tim_away" id="tim_away" class="form-control" placeholder="Masukkan nama tim away" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="nama_stadium" class="form-label">Nama Stadium</label>
                        <input type="text" name="nama_stadium" id="nama_stadium" class="form-control" placeholder="Masukkan nama stadium" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="tanggal_dan_waktu" class="form-label">Tanggal dan Waktu Pertandingan</label>
                        <input type="datetime-local" name="tanggal_dan_waktu" id="tanggal_dan_waktu" class="form-control" required>
                    </div>

                    <hr>
                    <h5 class="text-primary">🕒 Jadwal Penjualan Tiket</h5>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="early_bird_start" class="form-label">Early Bird Start</label>
                            <input type="datetime-local" name="early_bird_start" id="early_bird_start" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="early_bird_end" class="form-label">Early Bird End</label>
                            <input type="datetime-local" name="early_bird_end" id="early_bird_end" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="normal_sale_start" class="form-label">Normal Sale Start</label>
                            <input type="datetime-local" name="normal_sale_start" id="normal_sale_start" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="normal_sale_end" class="form-label">Normal Sale End</label>
                            <input type="datetime-local" name="normal_sale_end" id="normal_sale_end" class="form-control" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('pertandingan.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
