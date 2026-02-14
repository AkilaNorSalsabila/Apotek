<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Apotek Arum | Manajemen Inventaris</title>
    
    <link rel="stylesheet" href="{{ asset('assets/css/core/libs.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/hope-ui.min.css?v=2.0.0') }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .rounded-4 { border-radius: 1.25rem !important; }
        
        /* Style agar konten tidak mepet ke atas */
        .content-inner {
            position: relative;
            z-index: 10;
            padding-top: 30px;
        }

        /* Hover effect pada menu sidebar */
        .nav-item .nav-link:hover {
            background: rgba(58, 87, 232, 0.1);
            border-radius: 8px;
        }

        /* Branding warna apotek (Opsional: Hijau Medis) */
        .text-primary { color: #3a57e8 !important; }
    </style>
</head>
<body class="">
    @include('layouts.sidebar')

    <main class="main-content">
        <div class="position-relative">
            @include('layouts.navbar')

            {{-- Slot untuk Header Biru (Dashboard/Form) --}}
            @yield('header_custom')
        </div>

        <div class="content-inner container-fluid pb-0">
            {{-- Slot untuk Konten Utama --}}
            @yield('content')
        </div>

        <footer class="footer">
            <div class="footer-body text-center py-4 mt-5 border-top">
                <span class="text-muted">
                    © {{ date('Y') }} <strong>Apotek Arum</strong>. <br>
                    <small>Sistem Informasi Manajemen Obat - Versi Ujikom</small>
                </span>
            </div>
        </footer>
    </main>

    <script src="{{ asset('assets/js/core/libs.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/external.min.js') }}"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="{{ asset('assets/js/hope-ui.js') }}"></script>
    
    {{-- Slot untuk script tambahan dari masing-masing halaman --}}
    @stack('scripts')
</body>
</html>