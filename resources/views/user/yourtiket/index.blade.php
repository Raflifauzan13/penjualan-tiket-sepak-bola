@extends('layouts.main')

@section('content')
<div class="min-h-screen bg-[#0B0D39] py-8 px-4 rounded-2xl">
    <div class="max-w-5xl mx-auto text-white">
        <h1 class="text-3xl font-extrabold mb-6">Tiket Pertandingan</h1>

        @if(session('success'))
            <div class="bg-green-600 text-white px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if($tiketOrders->count() > 0)
            <div class="space-y-6">
                @foreach($tiketOrders as $tiketOrder)
                    @if($tiketOrder->tiket->count() > 0)
                        @foreach($tiketOrder->tiket as $tiket)
                            @php
                                $pertandingan = $tiket->tiket_tersedia->pertandingan;
                                $status = $tiket->status ?? 'belum terpakai';
                                $matchTime = \Carbon\Carbon::parse($pertandingan->tanggal_dan_waktu);
                                $isExpired = $matchTime->isPast() && $status == 'belum terpakai';
                                if ($isExpired) {
                                    $status = 'expired';
                                }
                            @endphp

                            <div class="bg-[#10124A] rounded-2xl shadow-lg overflow-hidden border border-[#1E2170] hover:shadow-xl transition">
                                <div class="p-5 flex flex-col gap-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <span class="font-semibold text-lg">{{ $pertandingan->tim_home }}</span>
                                        </div>

                                        <div class="text-sm text-gray-300 font-medium bg-[#161864] px-3 py-1 rounded-md">VS</div>

                                        <div class="flex items-center gap-3">
                                            <span class="font-semibold text-lg">{{ $pertandingan->tim_away }}</span>
                                        </div>
                                    </div>

                                    <div class="mt-3 text-sm text-gray-300 leading-relaxed">
                                        <p class="font-medium">{{ strtoupper($pertandingan->tim_home) }} VS {{ strtoupper($pertandingan->tim_away) }}</p>
                                        <p>{{ $pertandingan->nama_stadium }}</p>
                                        <p>{{ \Carbon\Carbon::parse($pertandingan->tanggal_dan_waktu)->translatedFormat('D, d M Y - H:i') }} WIB</p>
                                    </div>

                                    <div class="mt-4 flex justify-between items-center">
                                        <div class="flex flex-col gap-1">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                                {{ $status=='belum terpakai' ? 'bg-green-100 text-green-800' : ($status=='terpakai' ? 'bg-gray-200 text-gray-800' : 'bg-red-200 text-red-800') }}">
                                                {{ $status=='belum terpakai' ? 'Belum Terpakai' : ($status=='terpakai' ? 'Terpakai' : 'Expired') }}
                                            </span>
                                            @if($tiketOrder->payment_status == 'pending')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    Menunggu Konfirmasi Pembayaran
                                                </span>
                                            @endif
                                        </div>

                                        <a href="{{ route('customer.yourtiket.show', $tiketOrder->id) }}"
                                           class="bg-white text-[#0B0D39] font-semibold px-4 py-2 rounded-lg text-sm hover:bg-gray-200 transition">
                                           Lihat Tiket
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Show pending orders that don't have tickets yet -->
                        @php
                            $pertandingan = $tiketOrder->selected_tiket_tersedia ? $tiketOrder->selected_tiket_tersedia->pertandingan : null;
                        @endphp
                        @if($pertandingan)
                            <div class="bg-[#10124A] rounded-2xl shadow-lg overflow-hidden border border-[#1E2170] hover:shadow-xl transition">
                                <div class="p-5 flex flex-col gap-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <span class="font-semibold text-lg">{{ $pertandingan->tim_home }}</span>
                                        </div>

                                        <div class="text-sm text-gray-300 font-medium bg-[#161864] px-3 py-1 rounded-md">VS</div>

                                        <div class="flex items-center gap-3">
                                            <span class="font-semibold text-lg">{{ $pertandingan->tim_away }}</span>
                                        </div>
                                    </div>

                                    <div class="mt-3 text-sm text-gray-300 leading-relaxed">
                                        <p class="font-medium">{{ strtoupper($pertandingan->tim_home) }} VS {{ strtoupper($pertandingan->tim_away) }}</p>
                                        <p>{{ $pertandingan->nama_stadium }}</p>
                                        <p>{{ \Carbon\Carbon::parse($pertandingan->tanggal_dan_waktu)->translatedFormat('D, d M Y - H:i') }} WIB</p>
                                    </div>

                                    <div class="mt-4 flex justify-between items-center">
                                        <div class="flex flex-col gap-1">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                Menunggu Konfirmasi Pembayaran
                                            </span>
                                            <span class="text-xs text-gray-400">
                                                Pesanan dibuat: {{ \Carbon\Carbon::parse($tiketOrder->order_date)->translatedFormat('d M Y H:i') }}
                                            </span>
                                        </div>

                                        <span class="text-gray-400 text-sm">Menunggu approval admin</span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                @endforeach
            </div>
        @else
            <div class="text-center text-gray-400 py-20">
                <h3 class="text-xl font-semibold mb-2">Belum ada tiket</h3>
                <p class="text-sm mb-6">Anda belum memiliki tiket pertandingan.</p>
                <a href="{{ route('customer.belitiket.index') }}" 
                   class="px-5 py-3 bg-white text-[#0B0D39] rounded-lg font-semibold">Beli Tiket Sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
