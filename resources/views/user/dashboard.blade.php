@extends('layouts.main')

@section('content')

{{-- BERITA UTAMA --}}
<section class="mb-10 border-2 border-blue-50 rounded-2xl">
  <div class="relative rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition duration-300">
    <img src="https://images.unsplash.com/photo-1517927033932-b3d18e61fb3a?auto=format&fit=crop&w=1600&q=60"
         alt="Berita Utama"
         class="w-full h-[450px] object-cover">

    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/40 to-transparent"></div>

    <div class="absolute inset-0 flex flex-col justify-end p-6 sm:p-10 text-white">
      <h2 class="text-3xl sm:text-5xl font-bold mb-4 leading-tight">
        Persija Raih Kemenangan Dramatis di Menit Akhir
      </h2>
      <p class="text-base sm:text-lg mb-5 max-w-2xl">
        Dalam laga sengit melawan Arema FC, Persija Jakarta berhasil mencetak gol penentu kemenangan di menit ke-90+3 lewat tendangan bebas spektakuler Marko Simic.
      </p>
      <a href="#"
         class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-3 rounded-lg w-fit transition">
        Baca Selengkapnya →
      </a>
    </div>
  </div>
</section>


{{-- NEXT MATCH (Horizontal Scroll) --}}
<section class="bg-white text-gray-800 rounded-2xl shadow-lg p-6 sm:p-8 mt-10">
  <div class="flex items-center justify-between mb-6 border-b pb-2">
    <h2 class="text-2xl font-bold">Next Match</h2>
    <a href="#" class="text-blue-600 hover:underline text-sm font-semibold">Lihat Semua +</a>
  </div>

  <div class="flex gap-6 overflow-x-auto pb-4 no-scrollbar">
    @forelse ($pertandingans as $match)
      <div class="flex-none w-[320px] bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-2xl shadow p-5 hover:shadow-md transition">
        {{-- Tim --}}
        <div class="flex justify-between items-center mb-3">
          <div class="text-left">
            <h3 class="text-lg font-bold text-blue-800 uppercase">{{ $match->tim_home }}</h3>
            <p class="text-gray-600 text-xs">Tuan Rumah</p>
          </div>
          <span class="bg-blue-600 text-white px-3 py-1 rounded-full font-bold text-xs">VS</span>
          <div class="text-right">
            <h3 class="text-lg font-bold text-blue-800 uppercase">{{ $match->tim_away }}</h3>
            <p class="text-gray-600 text-xs">Tandang</p>
          </div>
        </div>

        {{-- Detail --}}
        <div class="text-center">
          <p class="text-blue-900 font-semibold text-sm">BRI Liga 1</p>
          <p class="text-gray-700 text-xs">
            {{ \Carbon\Carbon::parse($match->date_time)->format('d F Y') }} • 
            {{ \Carbon\Carbon::parse($match->date_time)->format('H:i') }} WIB
          </p>
          <p class="text-gray-600 text-xs mt-1">{{ $match->nama_stadium }}</p>
        </div>
      </div>
    @empty
      <p class="text-gray-500 text-center w-full">Belum ada jadwal pertandingan.</p>
    @endforelse
  </div>
</section>


{{-- BERITA KLUB POPULER --}}
<section class="mt-12">
  <h2 class="text-2xl font-bold mb-6">Berita Klub Populer</h2>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach ([ 
      ['img' => 'https://images.unsplash.com/photo-1517927033932-b3d18e61fb3a?auto=format&fit=crop&w=800&q=60', 'judul' => 'Arema FC Siap Tampil dengan Formasi Baru', 'isi' => 'Pelatih Arema FC mengonfirmasi perubahan strategi untuk laga berikutnya.'],
      ['img' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=60', 'judul' => 'Persib Bandung Rekrut Pemain Asing Baru', 'isi' => 'Manajemen Persib resmi memperkenalkan pemain asing anyar asal Brasil.'],
      ['img' => 'https://images.unsplash.com/photo-1521412644187-c49fa049e84d?auto=format&fit=crop&w=800&q=60', 'judul' => 'Persebaya Targetkan Juara Musim Ini', 'isi' => 'Kapten Persebaya optimis timnya bisa menjadi juara Liga 1 musim ini.'],
    ] as $berita)
      <div class="bg-white rounded-2xl shadow hover:shadow-lg transition duration-300 overflow-hidden">
        <img src="{{ $berita['img'] }}" alt="Berita" class="w-full h-48 object-cover">
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800 mb-2 hover:text-blue-600 cursor-pointer">{{ $berita['judul'] }}</h3>
          <p class="text-gray-600 text-sm mb-3">{{ $berita['isi'] }}</p>
          <a href="#" class="text-blue-600 text-sm font-medium hover:underline">Selengkapnya →</a>
        </div>
      </div>
    @endforeach
  </div>
</section>

@endsection
