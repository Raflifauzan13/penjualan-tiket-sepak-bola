@extends('layouts.master')
@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header text-white py-3 d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0 fw-semibold text-uppercase">Tambah Transaksi Membership Order</h3>
                <a href="{{ route('datamembershiporder.index') }}" class="btn btn-light btn-sm fw-semibold shadow-sm rounded-pill">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card-body">
                <form action="/membershiporder/simpan" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    @csrf

                    <div class="row g-3">
                        <!-- User -->
                        <div class="col-md-6">
                            <label for="id_user" class="form-label fw-semibold">User</label>
                            <select name="id_user" id="id_user" class="form-select shadow-sm" required>
                                <option value="" disabled selected>-- Pilih User --</option>
                                @if(isset($users) && $users->count())
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}" {{ old('id_user') == $u->id ? 'selected' : '' }}>
                                            {{ $u->name ?? ($u->email ?? 'User #'.$u->id) }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="">Tidak ada data user</option>
                                @endif
                            </select>
                            <div class="invalid-feedback">Silakan pilih user.</div>
                        </div>

                        <!-- Membership Plan -->
                        <div class="col-md-6">
                            <label for="id_mp" class="form-label fw-semibold">Membership Plan</label>
                            <select name="id_mp" id="id_mp" class="form-select shadow-sm" required>
                                <option value="" disabled selected>-- Pilih Plan --</option>
                                @if(isset($membership_plans) && $membership_plans->count())
                                    @foreach($membership_plans as $plan)
                                        <option value="{{ $plan->id }}" {{ old('id_mp') == $plan->id ? 'selected' : '' }}>
                                            {{ $plan->nama }} - Rp {{ number_format($plan->harga,0,',','.') }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="">Tidak ada plan</option>
                                @endif
                            </select>
                            <div class="invalid-feedback">Silakan pilih membership plan.</div>
                        </div>

                        <!-- Payment Method -->
                        <div class="col-md-6">
                            <label for="payment_method" class="form-label fw-semibold">Metode Pembayaran</label>
                            <select name="payment_method" id="payment_method" class="form-select shadow-sm" required>
                                <option value="" disabled selected>-- Pilih Metode --</option>
                                <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Kartu / Dompet Digital</option>
                                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Tunai</option>
                            </select>
                            <div class="invalid-feedback">Silakan pilih metode pembayaran.</div>
                        </div>

                        <!-- Payment Proof -->
                        <div class="col-md-6">
                            <label for="payment_proof" class="form-label fw-semibold">Bukti Pembayaran (opsional)</label>
                            <input type="file" name="payment_proof" id="payment_proof" class="form-control shadow-sm">
                            <div class="form-text">Hanya jika transfer bank. Tipe: jpeg,png,jpg,gif,svg. Maks 2MB.</div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold">Status</label>
                            <select name="status" id="status" class="form-select shadow-sm" required>
                                <option value="pending" {{ old('status','pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            <div class="invalid-feedback">Silakan pilih status.</div>
                        </div>

                        <!-- Order Date -->
                        <div class="col-md-6">
                            <label for="order_date" class="form-label fw-semibold">Tanggal Pesanan</label>
                <input type="datetime-local" name="order_date" id="order_date" class="form-control shadow-sm"
                    value="{{ old('order_date', now()->format('Y-m-d').'T'.now()->format('H:i')) }}" required>
                            <div class="invalid-feedback">Tanggal pesanan wajib diisi.</div>
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary px-4 fw-semibold rounded-pill shadow-sm">
                            <i class="fas fa-save me-1"></i> Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
@media (max-width: 768px) {
    .card { margin: 0.5rem; }
    form .form-label { font-size: 0.9rem; }
    button.btn { width: 100%; }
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
