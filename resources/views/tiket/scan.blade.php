@extends('layouts.master')

@section('content')
<div class="container-fluid py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-5">

          <h3 class="mb-4 text-primary fw-bold d-flex align-items-center">
            <i class="ni ni-credit-card me-2 text-warning"></i>
            Verifikasi Tiket
          </h3>

          <p class="text-muted mb-4">
            Pindai barcode tiket menggunakan scanner untuk memverifikasi keasliannya.
          </p>

          {{-- Notifikasi --}}
          @if(session('success'))
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                  ✅ {{ session('success') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
          @endif
          @if(session('error'))
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  ⚠️ {{ session('error') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
          @endif

          {{-- Form Verifikasi --}}
          <form id="formScan" method="POST" action="{{ url('/tiket/scan/verify') }}" class="d-flex mb-4">
            @csrf
            <input 
              type="text" 
              name="kode" 
              id="kode" 
              class="form-control form-control-lg me-2" 
              placeholder="Scan barcode tiket di sini..." 
              required 
              autofocus>
            <button type="submit" class="btn btn-lg btn-primary d-flex align-items-center px-4">
              <i class="ni ni-zoom-split-in me-1"></i> Verifikasi
            </button>
          </form>

          <h5 class="text-muted fw-semibold mb-2">Daftar Tiket (Debug Mode)</h5>
          <div class="table-responsive">
            <table class="table align-items-center mb-0">
              <tbody>
                @foreach($tikets as $tiket)
                <tr>
                  <td class="fw-semibold">{{ $tiket->kode_tiket }}</td>
                  <td class="text-end">
                    <span class="badge bg-{{ $tiket->status == 'terpakai' ? 'danger' : 'success' }}">
                      {{ strtoupper($tiket->status) }}
                    </span>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

{{-- ===== Script agar scan otomatis submit ===== --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
  const input = document.getElementById('kode');
  const form = document.getElementById('formScan');

  // Fokus ke input saat halaman dibuka
  input.focus();

  // Jika scanner menekan Enter setelah mengetik kode
  input.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
      e.preventDefault(); // Jangan reload halaman
      form.submit(); // Langsung kirim form
    }
  });

  // Pastikan setelah submit, input fokus lagi (biar siap scan tiket berikutnya)
  form.addEventListener('submit', function() {
    setTimeout(() => input.focus(), 500);
  });
});
</script>
@endsection
