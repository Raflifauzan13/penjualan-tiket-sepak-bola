@extends('layouts.main')

@section('content')
<div class="container mx-auto px-4 py-8">
  <div class="max-w-md mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Ubah Kata Sandi</h1>

    <div class="bg-white rounded-2xl shadow-lg p-6">
      <form action="{{ route('user.passwordupdate') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        {{-- Password Lama --}}
        <div>
          <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Kata Sandi Lama</label>
          <input type="password" id="current_password" name="current_password"
                 class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('current_password') border-red-500 @enderror text-gray-700"
                 required>
          @error('current_password')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        {{-- Password Baru --}}
        <div>
          <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Kata Sandi Baru</label>
          <input type="password" id="password" name="password"
                 class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('password') border-red-500 @enderror text-gray-700"
                 required>
          @error('password')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        {{-- Konfirmasi Password Baru --}}
        <div>
          <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Kata Sandi Baru</label>
          <input type="password" id="password_confirmation" name="password_confirmation"
                 class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('password_confirmation') border-red-500 @enderror text-gray-700"
                 required>
          @error('password_confirmation')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        {{-- Tombol Ubah --}}
        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200">
          Ubah Kata Sandi
        </button>
      </form>

      <div class="mt-4 text-center">
        <a href="{{ route('user.profil') }}" class="text-blue-600 hover:underline text-sm">Kembali ke Profil</a>
      </div>
    </div>
  </div>
</div>
@endsection
