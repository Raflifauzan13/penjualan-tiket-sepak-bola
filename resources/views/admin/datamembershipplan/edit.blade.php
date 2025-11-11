@extends('layouts.master')
@section('content')

<section class="content">
    <div class="container-fluid">
        <div class="card shadow-lg border-0 rounded-3">
            
            <!-- Header -->
            <div class="card-header text-white py-3 d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0 fw-semibold text-uppercase">
                    Edit Data Membership Plan
                </h3>
                <a href="{{ route('datamembershipplan.index') }}" 
                   class="btn btn-light btn-sm fw-semibold shadow-sm rounded-pill">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <!-- Body -->
            <div class="card-body">
                <form action="/membershipplan/{{ $membership_plans->id }}/update" 
                      method="POST" class="mx-auto" style="max-width: 700px;">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold text-dark">Nama Plan</label>
                        <input type="text" name="nama" id="nama" 
                               class="form-control rounded-3 border-secondary shadow-sm" 
                               value="{{ old('nama', $membership_plans->nama) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label fw-semibold text-dark">Harga</label>
                        <input type="number" name="harga" id="harga" 
                               class="form-control rounded-3 border-secondary shadow-sm" 
                               value="{{ old('harga', $membership_plans->harga) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="durasi_perbulan" class="form-label fw-semibold text-dark">Durasi (Perbulan)</label>
                        <input type="number" name="durasi_perbulan" id="durasi_perbulan" 
                               class="form-control rounded-3 border-secondary shadow-sm" 
                               value="{{ old('durasi_perbulan', $membership_plans->durasi_perbulan) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="discount_percent" class="form-label fw-semibold text-dark">Discount (%)</label>
                        <input type="number" name="discount_percent" id="discount_percent" 
                               class="form-control rounded-3 border-secondary shadow-sm" 
                               value="{{ old('discount_percent', $membership_plans->discount_percent) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="early_access_day" class="form-label fw-semibold text-dark">Early Access Day</label>
                        <input type="number" name="early_access_day" id="early_access_day" 
                               class="form-control rounded-3 border-secondary shadow-sm" 
                               value="{{ old('early_access_day', $membership_plans->early_access_day) }}" required>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary fw-semibold shadow-sm px-4 rounded-pill">
                            <i class="fas fa-save me-1"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
@media (max-width: 768px) {
    form { width: 100% !important; }
    .btn { width: 100%; }
}
</style>
@endsection
