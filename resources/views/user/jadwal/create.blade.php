@extends('layouts.main')

@section('content')
<section class="bg-[#0B0D17] text-white min-h-screen py-6 md:py-10 px-4 md:px-6">

    {{-- HEADER MATCH --}}
    <div class="max-w-5xl mx-auto mb-6 md:mb-8">
        <h2 class="text-xl md:text-2xl font-bold bg-[#161A2D] px-4 md:px-6 py-3 rounded-md tracking-wider text-center md:text-left">
            PEMBELIAN TIKET PERTANDINGAN
        </h2>
    </div>

    {{-- MATCH DETAILS --}}
    <div class="max-w-5xl mx-auto bg-[#161A2D] rounded-xl border border-gray-700 p-4 md:p-8 shadow-lg mb-6 md:mb-8">
        <div class="flex flex-col md:flex-row justify-center gap-2 md:gap-4 text-gray-300 text-sm mb-4 md:mb-6 text-center">
            <span>{{ strtoupper($pertandingan->nama_stadium) }}</span>
            <span class="hidden md:inline">•</span>
            <span>{{ \Carbon\Carbon::parse($pertandingan->tanggal_dan_waktu)->translatedFormat('l, d F Y') }}</span>
        </div>

        <div class="flex flex-col md:flex-row justify-between items-center text-center mb-6 md:mb-8">
            <div class="flex flex-col items-center gap-2 w-full md:w-1/3 mb-4 md:mb-0">
                <h3 class="text-base md:text-lg font-bold">{{ strtoupper($pertandingan->tim_home) }}</h3>
            </div>

            <div class="flex flex-col items-center justify-center w-full md:w-1/3 my-4 md:my-0">
                <div class="bg-blue-700 text-white text-base md:text-lg font-bold px-4 md:px-6 py-2 rounded-md shadow-md">
                    {{ \Carbon\Carbon::parse($pertandingan->tanggal_dan_waktu)->format('H:i') }}
                </div>
                <p class="mt-2 text-xs md:text-sm text-gray-400 font-medium">BRI SUPER LEAGUE</p>
            </div>

            <div class="flex flex-col items-center gap-2 w-full md:w-1/3">
                <h3 class="text-base md:text-lg font-bold">{{ strtoupper($pertandingan->tim_away) }}</h3>
            </div>
        </div>
    </div>

    {{-- TIKET TERSEDIA --}}
    <div class="max-w-5xl mx-auto bg-[#161A2D] rounded-xl border border-gray-700 p-4 md:p-8 shadow-lg">
        <h3 class="text-lg md:text-xl font-bold mb-4 md:mb-6 text-center">PILIH TRIBUN</h3>

        @if($pertandingan->tiket_tersedia->count() > 0)
            <form action="{{ route('customer.tiket.store') }}" method="POST" class="space-y-3 md:space-y-4">
                @csrf
                <input type="hidden" name="pertandingan_id" value="{{ $pertandingan->id }}">

                @php
                    $user = Auth::user();
                    $now = \Carbon\Carbon::now();
                    $isEarlyBird = $now->between($pertandingan->early_bird_start, $pertandingan->early_bird_end);
                    $hasMembership = false;
                    $discountPercent = 0;
                    $membershipName = '';

                    if ($user && method_exists($user, 'hasActiveMembership') && $user->hasActiveMembership()) {
                        $activeMembership = $user->memberships()
                            ->where('start_date', '<=', $now)
                            ->where('end_date', '>=', $now)
                            ->first();
                        if ($activeMembership && $activeMembership->membership_plan) {
                            $hasMembership = true;
                            $discountPercent = $activeMembership->membership_plan->discount_percent ?? 0;
                            $membershipName = $activeMembership->membership_plan->nama ?? '';
                        }
                    }
                @endphp

                @foreach($pertandingan->tiket_tersedia as $tiket)
                    @php
                        $originalPrice = $tiket->harga;
                        $discountedPrice = $originalPrice;
                        $showDiscount = false;

                        if ($hasMembership && $discountPercent > 0 && $isEarlyBird) {
                            $discountedPrice = $originalPrice - ($originalPrice * ($discountPercent / 100));
                            $showDiscount = true;
                        }
                    @endphp

                    <div class="bg-gray-800 p-3 md:p-4 rounded-lg border border-gray-600">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3 md:gap-4">
                            <div class="flex-1">
                                <h4 class="font-bold text-base md:text-lg">{{ $tiket->kategori->nama ?? 'Kategori' }}</h4>
                                @if($showDiscount)
                                    <p class="text-gray-400 text-sm md:text-base line-through">Harga: Rp {{ number_format($originalPrice, 0, ',', '.') }}</p>
                                    <p class="text-green-400 text-sm md:text-base font-semibold">
                                        Harga Member ({{ $membershipName }}): Rp {{ number_format($discountedPrice, 0, ',', '.') }}
                                        <span class="text-xs bg-green-600 px-2 py-1 rounded ml-2">Diskon {{ $discountPercent }}%</span>
                                    </p>
                                @else
                                    <p class="text-gray-400 text-sm md:text-base">Harga: Rp {{ number_format($originalPrice, 0, ',', '.') }}</p>
                                @endif
                                <p class="text-gray-400 text-sm md:text-base">Tersedia: {{ $tiket->stok }} tiket</p>
                                @if($hasMembership && !$isEarlyBird)
                                    <p class="text-yellow-400 text-xs">Diskon member hanya berlaku untuk Early Bird</p>
                                @endif
                            </div>
                            <div class="flex items-center gap-2 md:gap-4 justify-end md:justify-start">
                                <input type="radio" name="selected_tiket" value="{{ $tiket->id }}" class="bg-gray-700 text-white px-2 md:px-3 py-2 rounded-md text-sm md:text-base">
                                <span class="text-xs md:text-sm text-gray-400 whitespace-nowrap">Pilih</span>
                            </div>
                        </div>
                    </div>
                @endforeach



                <div class="flex justify-center mt-6 md:mt-8">
                    <button type="submit" id="pay-button"
                        class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 md:py-3 px-6 md:px-8 rounded-lg transition duration-300 text-sm md:text-base w-full md:w-auto"
                        onclick="return validateForm()">
                        BELI TIKET
                    </button>
                </div>

                <script>
                    function validateForm() {
                        const selectedTiket = document.querySelector('input[name="selected_tiket"]:checked');
                        if (!selectedTiket) {
                            alert('Silakan pilih tribun tiket terlebih dahulu.');
                            return false;
                        }
                        return true;
                    }
                </script>
            </form>
        @else
            <p class="text-gray-400 text-center text-sm md:text-base">Tidak ada tiket tersedia untuk pertandingan ini.</p>
        @endif
    </div>

    {{-- BACK BUTTON --}}
    <div class="max-w-5xl mx-auto mt-6 md:mt-8 text-center">
        <a href="/belitiket" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 md:px-6 rounded-lg transition duration-300 text-sm md:text-base inline-block">
            KEMBALI KE JADWAL
        </a>
    </div>


</section>
@endsection
