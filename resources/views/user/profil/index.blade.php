@extends('layouts.main')

@section('content')
<div class="container mx-auto px-4 py-8">
  <div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold text-white mb-8">Profil Pengguna</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      {{-- Profile Information --}}
      <div class="bg-white rounded-2xl shadow-lg p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-6">Informasi Profil</h2>

        <form action="{{ route('user.updateprofil') }}" method="POST" class="space-y-4">
          @csrf
          @method('PUT')

          {{-- Success Message --}}
          @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
              {{ session('success') }}
            </div>
          @endif

          {{-- Name --}}
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror text-gray-700"
                   required>
            @error('name')
              <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
          </div>

          {{-- Email --}}
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed text-gray-600"
                   readonly>
          </div>

          {{-- Submit Button --}}
          <div class="mt-6">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200">
              Simpan Perubahan
            </button>
          </div>

        <div class="mt-4 text-center">
          <a href="{{ route('user.changepassword') }}" class="inline-block bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
            Ubah Kata Sandi
          </a>
        </div>
      </div>

  
          

    {{-- Membership Status --}}
    <div class="mt-8 bg-white rounded-2xl shadow-lg p-6">
      <h2 class="text-xl font-semibold text-gray-800 mb-6">Status Keanggotaan</h2>

      @if($user->hasActiveMembership())
        <div class="flex items-center space-x-4">
          <div class="w-4 h-4 bg-green-500 rounded-full"></div>
          <div>
            <p class="text-lg font-semibold text-green-600">Keanggotaan Aktif</p>
            <p class="text-gray-600">Anda memiliki keanggotaan aktif. Nikmati manfaatnya!</p>
          </div>
        </div>
      @else
        <div class="flex items-center space-x-4">
          <div class="w-4 h-4 bg-red-500 rounded-full"></div>
          <div>
            <p class="text-lg font-semibold text-red-600">Tidak Ada Keanggotaan Aktif</p>
            <p class="text-gray-600">Upgrade keanggotaan Anda untuk mendapatkan akses premium.</p>
            <a href="/membershipupgrade" class="inline-block mt-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
              Upgrade Sekarang
            </a>
          </div>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
