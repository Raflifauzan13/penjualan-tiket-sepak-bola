@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">

  {{-- Statistik Ringkas --}}
  <div class="row">
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Users</p>
                <h5 class="font-weight-bolder">{{ number_format($usersCount ?? 0) }}</h5>
                <p class="mb-0 text-xs text-muted">Registered users in the system</p>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle">
                <i class="ni ni-single-02 text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Tickets</p>
                <h5 class="font-weight-bolder">{{ number_format($ticketsCount ?? 0) }}</h5>
                <p class="mb-0 text-xs text-muted">All tickets in database</p>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-danger shadow-danger text-center rounded-circle">
                <i class="ni ni-collection text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Revenue</p>
                <h5 class="font-weight-bolder">Rp {{ number_format($revenueTotal ?? 0,0,',','.') }}</h5>
                <p class="mb-0 text-xs text-muted">Today's: Rp {{ number_format($todayRevenue ?? 0,0,',','.') }}</p>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle">
                <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-uppercase font-weight-bold">Active Members</p>
                <h5 class="font-weight-bolder">{{ number_format($activeMembers ?? 0) }}</h5>
                <p class="mb-0 text-xs text-muted">Members with active membership</p>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
                <i class="ni ni-cart text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Carousel --}}
  <div class="row mt-4">
    <div class="col-lg-5">
      <div class="card card-carousel overflow-hidden h-100 p-0">
        <div id="carouselExampleCaptions" class="carousel slide h-100" data-bs-ride="carousel">
          <div class="carousel-inner border-radius-lg h-100">
            <div class="carousel-item h-100 active" style="background-image: url('{{ asset('assets/img/carousel-1.jpg') }}'); background-size: cover;">
              <div class="carousel-caption d-none d-md-block bottom-0 text-start start-0 ms-5">
                <div class="icon icon-shape icon-sm bg-white text-center border-radius-md mb-3">
                  <i class="ni ni-camera-compact text-dark opacity-10"></i>
                </div>
                <h5 class="text-white mb-1">Get started with Argon</h5>
                <p>There’s nothing I really wanted to do in life that I wasn’t able to get good at.</p>
              </div>
            </div>
            <div class="carousel-item h-100" style="background-image: url('{{ asset('assets/img/carousel-2.jpg') }}'); background-size: cover;">
              <div class="carousel-caption d-none d-md-block bottom-0 text-start start-0 ms-5">
                <div class="icon icon-shape icon-sm bg-white text-center border-radius-md mb-3">
                  <i class="ni ni-bulb-61 text-dark opacity-10"></i>
                </div>
                <h5 class="text-white mb-1">Faster way to create web pages</h5>
                <p>That’s my skill. I’m not really specifically talented at anything except for the ability to learn.</p>
              </div>
            </div>
            <div class="carousel-item h-100" style="background-image: url('{{ asset('assets/img/carousel-3.jpg') }}'); background-size: cover;">
              <div class="carousel-caption d-none d-md-block bottom-0 text-start start-0 ms-5">
                <div class="icon icon-shape icon-sm bg-white text-center border-radius-md mb-3">
                  <i class="ni ni-trophy text-dark opacity-10"></i>
                </div>
                <h5 class="text-white mb-1">Share with us your design tips!</h5>
                <p>Don’t be afraid to be wrong because you can’t learn anything from a compliment.</p>
              </div>
            </div>
          </div>

          {{-- Tombol Carousel --}}
          <button class="carousel-control-prev w-5 me-3" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next w-5 me-3" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  {{-- Charts: Sales per Match & Tickets by Status + Upcoming Matches list --}}
  <div class="row mt-4">
    <div class="col-lg-8 mb-4">
      <div class="card h-100">
        <div class="card-header p-3 d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Penjualan Tiket per Match</h6>
          <small class="text-muted">Jumlah tiket terjual per pertandingan</small>
        </div>
        <div class="card-body p-3">
          <canvas id="salesByMatchChart" height="140"></canvas>
        </div>
      </div>
    </div>

    <div class="col-lg-4 mb-4">
      <div class="card h-100">
        <div class="card-header p-3">
          <h6 class="mb-0">Upcoming Matches</h6>
        </div>
        <div class="card-body p-3">
          @if($upcomingMatches && $upcomingMatches->count())
            <ul class="list-unstyled mb-0">
              @foreach($upcomingMatches as $m)
                <li class="mb-3">
                  <div class="text-sm text-muted">{{ \Carbon\Carbon::parse($m->tanggal_dan_waktu)->format('d M Y, H:i') }} WIB</div>
                  <strong>{{ $m->tim_home }} vs {{ $m->tim_away }}</strong>
                  <div class="text-xs text-muted">{{ $m->nama_stadium }}</div>
                </li>
              @endforeach
            </ul>
          @else
            <div class="text-muted">No upcoming matches</div>
          @endif
        </div>
      </div>
    </div>
  </div>


</div>
  @section('scripts')
<script>
  console.log("Dashboard dimuat");
</script>

<!-- Chart.js (use CDN to ensure availability) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  (function () {
    // Sales by Match - Bar chart
    const salesLabels = {!! json_encode($salesLabels ?? []) !!};
    const salesData = {!! json_encode($salesData ?? []) !!};

    const ctx = document.getElementById('salesByMatchChart');
    if (ctx) {
      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: salesLabels,
          datasets: [{
            label: 'Tiket Terjual',
            data: salesData,
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            x: { ticks: { maxRotation: 45, minRotation: 0 } },
            y: { beginAtZero: true }
          },
          plugins: { legend: { display: false } }
        }
      });
    }
  })();
</script>
@endsection
@endsection


