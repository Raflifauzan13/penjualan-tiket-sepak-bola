@extends('layouts.master')

@section('content')
<section class="content">
    <div class="container-fluid py-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <h4 class="fw-bold text-white mb-3 mb-md-0">
                <i class="fas fa-futbol me-2"></i> Daftar Pertandingan
            </h4>
            <a href="{{ route('pertandingan.create') }}" class="btn btn-warning shadow-sm fw-semibold">
                <i class="fas fa-plus me-1"></i> Tambah Pertandingan
            </a>
        </div>

        <!-- 🔍 Search Form -->
        <form action="{{ route('pertandingan.index') }}" method="GET" class="mb-4">
  <div class="d-flex align-items-stretch" style="gap: 8px;">
    <input 
      type="text" 
      name="search" 
      value="{{ request('search') }}" 
      class="form-control form-control-lg rounded-3 shadow-sm border-0 flex-grow-1"
      placeholder="Cari pertandingan (tim/stadion)...">
    
    <button 
      type="submit" 
      class="btn btn-primary btn-lg rounded-3 fw-semibold shadow-sm px-4 d-flex align-items-center justify-content-center"
      style="min-width: 100px;">
      <i class="fas fa-search me-1"></i> Cari
    </button>
  </div>
</form>


        <!-- Card List -->
        <div class="row g-4">
            @forelse($pertandingans as $p)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 match-card">
                        <div class="card-body p-4">

                            <!-- Stadium -->
                            <div class="text-center mb-2">
                                <span class="badge bg-primary px-3 py-2 rounded-pill small fw-semibold">
                                    {{ $p->nama_stadium }}
                                </span>
                            </div>

                            <!-- Date & Time -->
                            <div class="text-center text-muted mb-3">
                                <small>
                                    {{ \Carbon\Carbon::parse($p->tanggal_dan_waktu)->format('d M Y, H:i') }}
                                </small>
                            </div>

                            <!-- Teams -->
                            <h5 class="fw-bold text-center text-dark mb-3">
                                {{ ucfirst($p->tim_home) }}
                                <span class="text-danger mx-2">vs</span>
                                {{ ucfirst($p->tim_away) }}
                            </h5>

                            <!-- Sale Dates -->
                            <div class="bg-light rounded-3 py-3 px-2 text-center small">
                                <div class="mb-1">
                                    🎟️ <strong>Early Bird:</strong> 
                                    {{ \Carbon\Carbon::parse($p->early_bird_start)->format('d M') }} -
                                    {{ \Carbon\Carbon::parse($p->early_bird_end)->format('d M Y') }}
                                </div>
                                <div>
                                    💰 <strong>Normal Sale:</strong> 
                                    {{ \Carbon\Carbon::parse($p->normal_sale_start)->format('d M') }} -
                                    {{ \Carbon\Carbon::parse($p->normal_sale_end)->format('d M Y') }}
                                </div>
                            </div>
                        </div>

                        <!-- Footer Buttons -->
                        <div class="card-footer bg-white border-0 d-flex justify-content-between px-4 pb-4">
                            <a href="{{ route('pertandingan.edit', $p->id) }}" class="btn btn-outline-warning btn-sm fw-semibold">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="/pertandingan/{{ $p->id }}/delete" method="POST" class="d-inline form-delete">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-outline-danger btn-sm fw-semibold btn-delete" 
                                    data-name="{{ $p->tim_home }} vs {{ $p->tim_away }}">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <i class="fas fa-info-circle me-2"></i> Tidak ada pertandingan ditemukan.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
