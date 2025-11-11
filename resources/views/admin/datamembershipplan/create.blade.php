@extends('layouts.master')
@section('content')

<section class="content">
    <div class="container-fluid">
        <div class="card shadow-lg border-0 rounded-3">
            <!-- Header Card -->
            <div class="card-header  text-white py-3 d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0 fw-semibold text-uppercase">
                    Tambah Data membership plan
                </h3>
                <a href="/membershipplan" class="btn btn-light btn-sm fw-semibold shadow-sm" style="border-radius: 0.5rem;">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <!-- Body Form -->
            <div class="card-body">
                <form action="/membershipplan/simpan" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold text-dark">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control rounded-3 border-secondary" placeholder="Masukkan nama membership" required>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label fw-semibold text-dark">harga</label>
                        <input type="number" name="harga" id="harga" class="form-control rounded-3 border-secondary" placeholder="Masukkan harga membership" required>
                    </div>
                    <div class="mb-3">
                        <label for="durasi_perbulan" class="form-label fw-semibold text-dark">durasi_perbulan</label>
                        <input type="number" name="durasi_perbulan" id="durasi_perbulan" class="form-control rounded-3 border-secondary" placeholder="Masukkan durasi" required>
                    </div>
                    <div class="mb-3">
                        <label for="discount_percent" class="form-label fw-semibold text-dark">discount_percent</label>
                        <input type="number" name="discount_percent" id="discount_percent" class="form-control rounded-3 border-secondary" placeholder="Masukkan diskon" required>
                    </div>
                    <div class="mb-3">
                        <label for="early_access_day" class="form-label fw-semibold text-dark">early_access_day</label>
                        <input type="number" name="early_access_day" id="early_access_day" class="form-control rounded-3 border-secondary" placeholder="Masukkan early early_access_day" required>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary fw-semibold shadow-sm px-4" style="border-radius: 0.5rem;">
                            <i class="fas fa-save me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>


@endsection
