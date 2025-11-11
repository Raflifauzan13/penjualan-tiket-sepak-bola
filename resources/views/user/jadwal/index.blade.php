@extends('layouts.main')

@section('content')
<section class="bg-[#0B0D17] text-white min-h-screen py-10 rounded-2xl">

    {{-- HEADER BULAN --}}
    <div class="max-w-5xl mx-auto px-6 mb-8">
        <h2 class="text-2xl font-bold bg-[#161A2D] px-6 py-3 inline-block rounded-md tracking-wider">
            {{ strtoupper(now()->translatedFormat('F Y')) }}
        </h2>
    </div>

    {{-- LOOPING DATA PERTANDINGAN --}}
    @forelse ($pertandingans as $match)
    <div class="max-w-5xl mx-auto bg-[#161A2D] rounded-xl border border-gray-700 p-8 shadow-lg mb-8">

        {{-- LOGO LIGA --}}
        

        {{-- DETAIL STADION & TANGGAL --}}
        <div class="flex justify-center gap-4 text-gray-300 text-sm mb-6">
            <span>{{ strtoupper($match->nama_stadium) }}</span>
            <span>•</span>
            <span>{{ \Carbon\Carbon::parse($match->tanggal_dan_waktu)->translatedFormat('l, d F Y') }}</span>
        </div>

        {{-- TIM VS TIM --}}
        <div class="flex flex-col sm:flex-row justify-between items-center text-center">
            {{-- TIM HOME --}}
            <div class="flex flex-col items-center gap-2 w-full sm:w-1/3">
                <h3 class="text-lg font-bold">{{ strtoupper($match->tim_home) }}</h3>
            </div>

            {{-- WAKTU & LIGA --}}
            <div class="flex flex-col items-center justify-center w-full sm:w-1/3 my-6 sm:my-0">
                <div class="bg-blue-700 text-white text-lg font-bold px-6 py-2 rounded-md shadow-md">
                    {{ \Carbon\Carbon::parse($match->tanggal_dan_waktu)->format('H:i') }}
                </div>
                <p class="mt-2 text-sm text-gray-400 font-medium">BRI SUPER LEAGUE</p>
            </div>

            {{-- TIM AWAY --}}
            <div class="flex flex-col items-center gap-2 w-full sm:w-1/3">
                <h3 class="text-lg font-bold">{{ strtoupper($match->tim_away) }}</h3>
            </div>
        </div>

        {{-- BELI TIKET BUTTON --}}
        <div class="flex justify-center mt-6">
            @php
                $now = now();
                $matchDateTime = \Carbon\Carbon::parse($match->tanggal_dan_waktu);
                $isMember = auth()->check() && auth()->user()->hasActiveMembership();
                $canBuyEarlyBird = $isMember && $now->between($match->early_bird_start, $match->early_bird_end);
                $canBuyNormal = $now->between($match->normal_sale_start, $match->normal_sale_end);
                $canBuy = $canBuyEarlyBird || $canBuyNormal;
                $isMatchPassed = $now->gt($matchDateTime);

                // Check if user already has a ticket for this match
                $userHasTicket = false;
                if (auth()->check()) {
                    $userHasTicket = \App\Models\tiket::whereHas('tiket_order', function($q) {
                        $q->where('id_user', auth()->id());
                    })->whereHas('tiket_tersedia', function($q) use ($match) {
                        $q->where('id_pertandingan', $match->id);
                    })->exists();
                }
            @endphp

            @if($isMatchPassed)
                <button disabled
                        class="bg-gray-600 text-gray-400 font-bold py-2 px-6 rounded-lg cursor-not-allowed">
                    BELI TIKET
                    <span class="block text-xs">(Pertandingan Sudah Berakhir)</span>
                </button>
            @elseif($userHasTicket)
                <button disabled
                        class="bg-gray-600 text-gray-400 font-bold py-2 px-6 rounded-lg cursor-not-allowed">
                    BELI TIKET
                    <span class="block text-xs">(Sudah Memiliki Tiket)</span>
                </button>
            @elseif($canBuy)
                <a href="{{ route('belitiket.create', $match->id) }}"
                   class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                    BELI TIKET
                </a>
            @else
                <button disabled
                        class="bg-gray-600 text-gray-400 font-bold py-2 px-6 rounded-lg cursor-not-allowed">
                    BELI TIKET
                    @if(!$isMember && $now->lt($match->normal_sale_start))
                        <span class="block text-xs">(Member Only)</span>
                    @elseif($now->lt($match->normal_sale_start))
                        <span class="block text-xs">(Belum Dibuka)</span>
                    @else
                        <span class="block text-xs">(Sudah Ditutup)</span>
                    @endif
                </button>
            @endif
        </div>
    </div>
    @empty
    <p class="text-gray-400 text-center mt-20">Belum ada jadwal pertandingan saat ini.</p>
    @endforelse

</section>
@endsection
