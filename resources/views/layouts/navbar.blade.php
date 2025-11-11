<!-- resources/views/layouts/navbar.blade.php -->
<nav class="bg-blue-600 shadow-md fixed w-full z-20 top-0 left-0 border-b border-blue-700">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-2">
    <div class="flex justify-between items-center h-20">
      
      <!-- Logo -->
      <a href="#" class="flex items-center space-x-2 ml-4">
        <span class="text-xl font-bold text-white">Tiket liga</span>
      </a>

      <!-- Menu (desktop) -->
      <div class="hidden md:flex items-center space-x-8">
        <a href="/userdashboard" class="text-white hover:text-yellow-300 font-medium">Beranda</a>
        <a href="/belitiket" class="text-white hover:text-yellow-300 font-medium">Jadwal</a>
        <a href="/yourtiket" class="text-white hover:text-yellow-300 font-medium">Tiket</a>
        <a href="/membershipupgrade" class="text-white hover:text-yellow-300 font-medium">Member</a>
        <a href="/profil" class="text-white hover:text-yellow-300 font-medium">profil</a>
      </div>

      <!-- Area Login / Profil -->
      <div class="hidden md:flex items-center space-x-4">
        @auth
        <div class="flex items-center space-x-3">
          <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="profil"
               class="h-8 w-8 rounded-full border border-gray-300">
          <div class="flex items-center gap-2">
            <span class="text-white font-medium">Halo, {{ Auth::user()->name }}</span>
            @php
                $activeMembership = Auth::user()->memberships()
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now())
                    ->with('membership_plan')
                    ->first();
            @endphp
            @if($activeMembership)
                @php
                    $planName = $activeMembership->membership_plan->nama;
                    $iconColor = match($planName) {
                        'Silver Membership' => 'text-gray-300',
                        'Gold Membership' => 'text-yellow-300',
                        'Platinum Membership' => 'text-purple-300',
                        default => 'text-gray-300'
                    };
                @endphp
                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20 {{ $iconColor }}">
                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    {{ str_replace(' Membership', '', $planName) }}
                </span>
            @endif
          </div>
          
          <!-- Logout Form -->
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
              @csrf
          </form>
          <button onclick="confirmLogout()" 
                  class="bg-red-600 text-white px-3 py-1.5 rounded-lg hover:bg-red-700">
              Logout
          </button>
        </div>
        @else
        <a href="{{ route('login') }}" class="bg-white text-blue-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-100">Login</a>
        @endauth
      </div>

      <!-- Tombol Menu Mobile -->
      <div class="md:hidden flex items-center">
        <button id="menu-btn" class="text-white focus:outline-none">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
               viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- Menu Mobile -->
  <div id="mobile-menu" class="hidden md:hidden bg-blue-700 border-t border-blue-500">
    <a href="/userdashboard" class="block px-4 py-2 text-white hover:bg-blue-800">Beranda</a>
    <a href="/belitiket" class="block px-4 py-2 text-white hover:bg-blue-800">Jadwal</a>
    <a href="/yourtiket" class="block px-4 py-2 text-white hover:bg-blue-800">Tiket</a>
    <a href="/membershipupgrade" class="block px-4 py-2 text-white hover:bg-blue-800">Member</a>
    <a href="/profil" class="block px-4 py-2 text-white hover:bg-blue-800">profil</a>

    @auth
    <div class="border-t border-blue-500 mt-2 px-4 py-3">
      <div class="flex items-center space-x-3">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="profil"
             class="h-8 w-8 rounded-full border border-gray-300">
        <div class="flex items-center gap-2">
          <span class="text-white font-medium">Halo, {{ Auth::user()->name }}</span>
          @php
              $activeMembership = Auth::user()->memberships()
                  ->where('start_date', '<=', now())
                  ->where('end_date', '>=', now())
                  ->with('membership_plan')
                  ->first();
          @endphp
          @if($activeMembership)
              @php
                  $planName = $activeMembership->membership_plan->nama;
                  $iconColor = match($planName) {
                      'Silver Membership' => 'text-gray-300',
                      'Gold Membership' => 'text-yellow-300',
                      'Platinum Membership' => 'text-purple-300',
                      default => 'text-gray-300'
                  };
              @endphp
              <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20 {{ $iconColor }}">
                  <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                  </svg>
                  {{ str_replace(' Membership', '', $planName) }}
              </span>
          @endif
        </div>
      </div>

      <!-- Logout Mobile -->
      <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
      </form>
      <button onclick="confirmLogout('mobile')" 
              class="block mt-2 px-4 py-2 w-full bg-red-600 hover:bg-red-700 rounded-lg text-white text-center">
        Logout
      </button>
    </div>
    @else
    <a href="{{ route('login') }}" class="block mt-2 px-4 py-2 text-center text-white bg-white bg-opacity-20 rounded-lg hover:bg-opacity-30">Login</a>
    @endauth
  </div>

  <!-- Script -->
  <script>
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');
    btn.addEventListener('click', () => menu.classList.toggle('hidden'));
  </script>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    // 🔔 SweetAlert untuk konfirmasi logout
    function confirmLogout(type = 'desktop') {
        Swal.fire({
            title: "Yakin mau logout?",
            text: "Anda akan keluar dari akun ini.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: "Ya, Logout",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                if (type === 'mobile') {
                    document.getElementById('logout-form-mobile').submit();
                } else {
                    document.getElementById('logout-form').submit();
                }
            }
        });
    }

    // 🔔 Flash message SweetAlert
    @if(session('success'))
      Swal.fire({
          icon: 'success',
          title: 'Berhasil',
          text: @json(session('success')),
          showConfirmButton: true
      });
    @elseif(session('error'))
      Swal.fire({
          icon: 'error',
          title: 'Gagal',
          text: @json(session('error')),
          showConfirmButton: true
      });
    @elseif(session('delete'))
      Swal.fire({
          icon: 'success',
          title: 'Terhapus',
          text: @json(session('delete')),
          showConfirmButton: true
      });
    @endif
  </script>
</nav>
