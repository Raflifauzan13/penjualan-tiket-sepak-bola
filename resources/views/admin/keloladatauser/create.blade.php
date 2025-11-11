@extends('layouts.master')
@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="card shadow-lg border-0 rounded-3">
            <!-- Header -->
            <div class="card-header text-white py-3 d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0 fw-semibold text-uppercase">
                    Tambah Data User / Membership Plan
                </h3>
                <a href="{{ route('user.index') }}" class="btn btn-light btn-sm fw-semibold shadow-sm rounded-pill">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <!-- Form Body -->
            <div class="card-body">
                <form action="/user/simpan" method="POST" class="needs-validation" novalidate>
                    @csrf
                    <div class="row g-3">
                        <!-- Nama -->
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" id="name" class="form-control shadow-sm" 
                                   placeholder="Masukkan nama lengkap" required>
                            <div class="invalid-feedback">Nama wajib diisi.</div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email (Opsional)</label>
                            <input type="email" name="email" id="email" class="form-control shadow-sm" 
                                   placeholder="Masukkan email (boleh dikosongkan)">
                            <div class="invalid-feedback">Format email tidak valid.</div>
                        </div>

                        <!-- Password -->
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" id="password" class="form-control shadow-sm" 
                                   placeholder="Masukkan password" required>
                            <div class="invalid-feedback">Password wajib diisi.</div>
                        </div>

                        <!-- Role -->
                        <div class="col-md-6">
                            <label for="role" class="form-label fw-semibold">Role</label>
                            <select name="role" id="role" class="form-select shadow-sm" required>
                                <option value="" disabled selected>-- Pilih Role --</option>
                                <option value="admin">Admin</option>
                                <option value="member">costumer</option>
                            </select>
                            <div class="invalid-feedback">Silakan pilih role.</div>
                        </div>
                    </div>

                    <!-- Tombol Simpan -->
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary px-4 fw-semibold rounded-pill shadow-sm">
                            <i class="fas fa-save me-1"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
/* Responsif dan estetika tambahan */
@media (max-width: 768px) {
    .card {
        margin: 0.5rem;
    }
    form .form-label {
        font-size: 0.9rem;
    }
    button.btn {
        width: 100%;
    }
}
</style>

<script>
    // Bootstrap form validation
    (() => {
        'use strict'
        const forms = document.querySelectorAll('.needs-validation')
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()
</script>
@endsection
