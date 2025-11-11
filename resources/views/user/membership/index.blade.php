@extends('layouts.main')

@section('content')
<div class="bg-gray-100 min-h-screen py-10 px-5 rounded-lg ">
  <div class="max-w-6xl mx-auto ">
    <h1 class="text-3xl font-bold text-blue-800 mb-8 text-center">Upgrade Akun ke Membership</h1>

    {{-- Jika user sudah aktif member --}}
    @if($isMemberActive)
      <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-lg mb-8">
        <p class="font-semibold">🎉 Kamu sudah menjadi member aktif!</p>
        <p>Berlaku sampai: <strong>{{ \Carbon\Carbon::parse($membership->end_date)->format('d F Y') }}</strong></p>
      </div>
    @else
      {{-- Jika ada order pending (menunggu verifikasi admin) --}}
      @if(isset($pendingOrder) && $pendingOrder)
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 p-4 rounded-lg mb-8">
          <p class="font-semibold">⏳ Menunggu konfirmasi admin</p>
          <p>Kami sudah menerima bukti pembayaranmu. Silakan tunggu hingga admin memverifikasi.</p>
          <div class="mt-3">
            <p class="text-sm"><strong>Paket:</strong> {{ optional($pendingOrder->membership_plan)->nama ?? '-' }}</p>
            <p class="text-sm"><strong>Metode pembayaran:</strong> {{ $pendingOrder->payment_method ?? '-' }}</p>
            @if($pendingOrder->payment_proof)
              <div class="mt-2">
                <p class="text-sm font-semibold">Bukti Pembayaran:</p>
                <img src="{{ asset('image/' . $pendingOrder->payment_proof) }}" alt="Bukti Pembayaran" class="max-w-xs mt-2 rounded">
              </div>
            @endif
          </div>
        </div>
      @else
      <p class="text-gray-700 mb-8 text-center">
        Dapatkan keuntungan eksklusif seperti diskon tiket, akses early bird, dan promo khusus member!  
        Pilih paket membership yang sesuai dengan kebutuhanmu:
      </p>

      {{-- Daftar Paket Membership --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 border-t pt-6">
        @foreach($plans as $plan)
          <div class="bg-white shadow-md hover:shadow-xl rounded-2xl p-6 transition">
            <h3 class="text-xl font-semibold text-yellow-500 mb-2 text-center">{{ $plan->nama }}</h3>
            <p class="text-gray-600 text-center mb-4">{{ $plan->durasi_perbulan }} bulan</p>

            <div class="text-center mb-4">
              <p class="text-3xl font-bold text-blue-800 mb-1">Rp {{ number_format($plan->harga, 0, ',', '.') }}</p>
            </div>

            <ul class="text-sm text-gray-600 mb-6 space-y-1">
              <li>✅ Akses Early Bird Ticket</li>
              <li>✅ Diskon {{ $plan->discount_percent }}% setiap pembelian merchandise</li>
              <li>jadi lebih dari sekedar fans dengan menjadi member</li>
              <li>✅ Info pertandingan eksklusif</li>
            </ul>

            <div class="text-center">
              <a href="/membershipcheckout/{{ $plan->id }}/checkout"
                 class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-lg transition">
                Beli Sekarang
              </a>
            </div>
          </div>
        @endforeach
      @endif
      </div>
    @endif
  </div>
</div>
@endsection
