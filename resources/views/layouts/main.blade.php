<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'LigaTiket' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#001B3F] text-white min-h-screen">

  {{-- Navbar --}}
  @include('layouts.navbar')

  {{-- Konten Halaman --}}
  <main class="pt-24 px-6 sm:px-10 lg:px-20">
    @yield('content')
  </main>

  @yield('scripts')
</body>
</html>
