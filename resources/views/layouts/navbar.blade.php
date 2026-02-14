<nav class="nav navbar navbar-expand-lg navbar-light iq-navbar">
  <div class="container-fluid navbar-inner">
    <a href="{{ route('dashboard') }}" class="navbar-brand">
      <div class="logo-main">
        <div class="logo-normal">
          {{-- Icon Medis/Apotek Sederhana --}}
          <svg class="text-primary icon-30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="13" y="6" width="4" height="18" rx="2" fill="currentColor"/>
            <rect x="6" y="13" width="18" height="4" rx="2" fill="currentColor"/>
          </svg>
        </div>
      </div>
      <h4 class="logo-title">Apotek Arum</h4>
    </a>

    <div class="sidebar-toggle" data-toggle="sidebar" data-active="true">
      <i class="icon">
        <svg width="20px" class="icon-20" viewBox="0 0 24 24">
          <path fill="currentColor" d="M4,11V13H16L10.5,18.5L11.92,19.92L19.84,12L11.92,4.08L10.5,5.5L16,11H4Z" />
        </svg>
      </i>
    </div>

    <div class="input-group search-input">
      <span class="input-group-text" id="search-input">
        <svg class="icon-18" width="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="11.7669" cy="11.7666" r="8.98856" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></circle>
          <path d="M18.0186 18.4851L21.5426 22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </span>
      <input type="search" class="form-control" placeholder="Cari obat atau transaksi...">
    </div>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon">
        <span class="mt-2 navbar-toggler-bar bar1"></span>
        <span class="navbar-toggler-bar bar2"></span>
        <span class="navbar-toggler-bar bar3"></span>
      </span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="mb-2 navbar-nav ms-auto align-items-center navbar-list mb-lg-0">
        
        <li class="nav-item dropdown">
          <a class="py-0 nav-link d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{-- Foto Profil: Menggunakan pengecekan Auth agar tidak error --}}
            @php
              $userPhoto = (Auth::check() && Auth::user()->foto) 
                            ? asset('storage/profiles/'.Auth::user()->foto) 
                            : asset('assets/images/avatars/01.png');
            @endphp
            <img src="{{ $userPhoto }}" alt="User" class="theme-color-default-img img-fluid avatar avatar-50 avatar-rounded">
            
            <div class="caption ms-3 d-none d-md-block ">
              {{-- Nama & Role: Tampilkan Guest jika belum login --}}
              <h6 class="mb-0 caption-title">
                {{ Auth::check() ? Auth::user()->nama_lengkap : 'Admin Apotek' }}
              </h6>
              <p class="mb-0 caption-sub-title">
                {{ Auth::check() ? ucfirst(Auth::user()->role) : 'Petugas' }}
              </p>
            </div>
          </a>
          
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
            @if(Auth::check())
              <li><a class="dropdown-item" href="#">Profile</a></li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form action="{{ route('logout') }}" method="POST" id="logout-form">
                  @csrf
                  <button type="submit" class="dropdown-item">Logout</button>
                </form>
              </li>
            @else
              <li><a class="dropdown-item" href="#">Login</a></li>
            @endif
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>