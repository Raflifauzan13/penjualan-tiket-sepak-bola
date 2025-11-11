@extends('layouts.main')

@section('content')
<div class="min-h-screen bg-gray-50 py-6 px-4 rounded-2xl">
    <div class="max-w-5xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <a href="{{ route('customer.yourtiket.index') }}"
               class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-3 text-sm sm:text-base">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Tiket Saya
            </a>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">Detail Tiket</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Informasi Tiket -->
            <div class="space-y-5">
                <!-- Match Info -->
                <div class="bg-white rounded-2xl shadow-md p-5">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3">Informasi Pertandingan</h2>

                    <div class="text-center mb-4">
                        <div class="flex flex-col sm:flex-row justify-center items-center gap-3">
                            <h3 class="text-base sm:text-xl font-semibold text-blue-600">
                                {{ $tiketOrder->tiket->first()->tiket_tersedia->pertandingan->tim_home }}
                            </h3>
                            <span class="text-gray-500 font-bold text-lg sm:text-2xl">VS</span>
                            <h3 class="text-base sm:text-xl font-semibold text-blue-600">
                                {{ $tiketOrder->tiket->first()->tiket_tersedia->pertandingan->tim_away }}
                            </h3>
                        </div>
                    </div>

                    <div class="space-y-2 text-sm sm:text-base">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal & Waktu</span>
                            <span class="font-medium text-blue-600 text-right">
                                {{ \Carbon\Carbon::parse($tiketOrder->tiket->first()->tiket_tersedia->pertandingan->tanggal_dan_waktu)->format('d M Y, H:i') }} WIB
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Stadium</span>
                            <span class="font-medium text-blue-600 text-right">
                                {{ $tiketOrder->tiket->first()->tiket_tersedia->pertandingan->nama_stadium }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Kategori Tiket</span>
                            <span class="font-medium text-blue-600 text-right">
                                {{ $tiketOrder->tiket->first()->tiket_tersedia->kategori->nama }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Order Info -->
                <div class="bg-white rounded-2xl shadow-md p-5">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3">Informasi Pemesanan</h2>

                    <div class="space-y-2 text-sm sm:text-base">
                        <div class="flex justify-between">
                            <span class="text-gray-600">ID Pemesanan</span>
                            <span class="font-mono text-gray-800">#{{ $tiketOrder->id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal Pemesanan</span>
                            <span class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($tiketOrder->order_date)->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Metode Pembayaran</span>
                            <span class="font-medium text-gray-800">{{ ucfirst(str_replace('_', ' ', $tiketOrder->payment_method)) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Status Pembayaran</span>
                            @php $pay = $tiketOrder->payment_status; @endphp
                            <span class="px-3 py-1 rounded-full text-xs sm:text-sm font-medium 
                                {{ $pay=='paid' ? 'bg-green-100 text-green-700' : ($pay=='pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                {{ $pay=='paid' ? 'Lunas' : ucfirst($pay) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Status Tiket</span>
                            @php
                                $status = $tiketOrder->tiket->first()->status ?? 'belum terpakai';
                                $matchTime = \Carbon\Carbon::parse($tiketOrder->tiket->first()->tiket_tersedia->pertandingan->tanggal_dan_waktu);
                                $isExpired = $matchTime->isPast() && $status == 'belum terpakai';
                                if ($isExpired) {
                                    $status = 'expired';
                                }
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs sm:text-sm font-medium
                                {{ $status=='belum terpakai' ? 'bg-green-100 text-green-700' : ($status=='terpakai' ? 'bg-gray-200 text-gray-800' : 'bg-red-100 text-red-700') }}">
                                {{ $status=='belum terpakai' ? 'Belum Terpakai' : ($status=='terpakai' ? 'Terpakai' : 'Expired') }}
                            </span>
                        </div>
                        <div class="flex justify-between border-t pt-3 mt-2">
                            <span class="text-gray-700 font-semibold">Total Pembayaran</span>
                            <span class="font-bold text-green-600 text-base sm:text-lg">Rp {{ number_format($tiketOrder->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="bg-white rounded-2xl shadow-md p-5">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3">Informasi Pembeli</h2>
                    <div class="space-y-2 text-sm sm:text-base">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nama</span>
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-gray-800">{{ $tiketOrder->user->name }}</span>
                                @php
                                    $activeMembership = $tiketOrder->user->memberships()
                                        ->where('start_date', '<=', now())
                                        ->where('end_date', '>=', now())
                                        ->with('membership_plan')
                                        ->first();
                                @endphp
                                @if($activeMembership)
                                    @php
                                        $planName = $activeMembership->membership_plan->nama;
                                        $iconColor = match($planName) {
                                            'Silver Membership' => 'text-gray-500',
                                            'Gold Membership' => 'text-yellow-500',
                                            'Platinum Membership' => 'text-purple-500',
                                            default => 'text-gray-400'
                                        };
                                        $bgColor = match($planName) {
                                            'Silver Membership' => 'bg-gray-100',
                                            'Gold Membership' => 'bg-yellow-100',
                                            'Platinum Membership' => 'bg-purple-100',
                                            default => 'bg-gray-100'
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $bgColor }} {{ $iconColor }}">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                        {{ str_replace(' Membership', '', $planName) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Email</span>
                            <span class="font-medium text-gray-800">{{ $tiketOrder->user->email }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- QR / Barcode -->
            <div class="space-y-5">
                <div class="bg-white rounded-2xl shadow-md p-5 text-center">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-2">Kode Tiket (Barcode)</h2>
                    <p class="text-gray-600 text-xs sm:text-sm mb-4">Tunjukkan barcode ini saat masuk ke stadion</p>

                    <div class="flex justify-center">
                        <div class="bg-gray-50 p-4 sm:p-6 rounded-lg inline-block w-full max-w-xs sm:max-w-sm">
                            <svg id="barcode" class="mx-auto"></svg>
                            <p class="font-mono text-xs sm:text-sm mt-2">{{ $tiketOrder->tiket->first()->kode_tiket }}</p>
                        </div>
                    </div>
                </div>

                <!-- Petunjuk -->
                <div class="bg-blue-50 rounded-2xl p-5 border border-blue-200">
                    <h3 class="text-base sm:text-lg font-semibold text-blue-800 mb-2">Petunjuk Penggunaan</h3>
                    <ul class="text-blue-700 space-y-1 text-xs sm:text-sm">
                        <li>• Pastikan kode terlihat jelas di layar ponsel Anda</li>
                        <li>• Tunjukkan barcode kepada petugas di pintu masuk</li>
                        <li>• Satu kode hanya berlaku untuk satu orang</li>
                        <li>• Simpan barcode hingga pertandingan selesai</li>
                        <li>• Jika ada masalah, hubungi customer service</li>
                    </ul>
                </div>

                <!-- Print Button -->
                <div class="bg-white rounded-2xl shadow-md p-5">
                    <button onclick="window.print()"
                            class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-3 rounded-lg text-sm sm:text-base transition">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Cetak Tiket
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- print --}}
<style>
@media print {
    body * { visibility: hidden !important; }
    .min-h-screen, .min-h-screen * { visibility: visible !important; }
    .min-h-screen { position: absolute; left: 0; top: 0; width: 100%; }
    /* Hide navbar on print */
    nav, .navbar, #navbar { visibility: hidden !important; display: none !important; }
}
</style>

{{-- Barcode --}}
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const kode = "{{ $tiketOrder->tiket->first()->kode_tiket }}";
    if (kode) {
        JsBarcode('#barcode', kode, {
            format: 'CODE128',
            displayValue: true,
            height: window.innerWidth < 640 ? 40 : 60,
        });
    }
});
</script>
@endsection
