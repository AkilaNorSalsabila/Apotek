<aside class="sidebar sidebar-default sidebar-white sidebar-base navs-rounded-all">
    <div class="sidebar-header d-flex align-items-center justify-content-start">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <div class="logo-main">
                <div class="logo-normal">
                    <svg class="icon-30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="13" y="6" width="4" height="18" rx="2" fill="currentColor"/>
                        <rect x="6" y="13" width="18" height="4" rx="2" fill="currentColor"/>
                    </svg>
                </div>
            </div>
            <h4 class="logo-title">APOTEK ARUM</h4>
        </a>
        <div class="sidebar-toggle" data-toggle="sidebar" data-active="true" style="cursor: pointer;">
            <i class="icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.25 12.2744L19.25 12.2744" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M10.2998 18.2988L4.2498 12.2748L10.2998 6.24976" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </i>
        </div>
    </div>

    <div class="sidebar-body pt-0 data-scrollbar">
        <div class="sidebar-list">
            <ul class="navbar-nav iq-main-menu" id="sidebar-menu">
                
                {{-- MENU DASHBOARD --}}
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="icon">
                            <i class="fas fa-home" style="font-size: 16px;"></i>
                        </i>
                        <span class="item-name">Dashboard</span>
                    </a>
                </li>

                <hr class="hr-horizontal mb-2">

                {{-- MENU DATA MASTER --}}
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#menu-data-master" role="button" aria-expanded="{{ Request::is('obat*', 'supplier*', 'pelanggan*') ? 'true' : 'false' }}" aria-controls="menu-data-master">
                        <i class="icon">
                            <i class="fas fa-database" style="font-size: 16px;"></i>
                        </i>
                        <span class="item-name">Data Master</span>
                        <i class="right-icon">
                            <svg class="icon-18" width="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.5 5L15.5 12L8.5 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ Request::is('obat*', 'supplier*', 'pelanggan*') ? 'show' : '' }}" id="menu-data-master" data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('obat*') ? 'active' : '' }}" href="{{ route('obat.index') }}">
                                <i class="icon">
                                     <i class="fas fa-pills" style="font-size: 14px;"></i>
                                </i>
                                <span class="item-name">Data Obat</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('supplier*') ? 'active' : '' }}" href="{{ route('supplier.index') }}">
                                <i class="icon">
                                     <i class="fas fa-truck" style="font-size: 14px;"></i>
                                </i>
                                <span class="item-name">Supplier</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('pelanggan*') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}">
                                <i class="icon">
                                     <i class="fas fa-users" style="font-size: 14px;"></i>
                                </i>
                                <span class="item-name">Pelanggan</span>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- MENU TRANSAKSI --}}
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#menu-transaksi" role="button" aria-expanded="{{ Request::is('penjualan*', 'pembelian*') ? 'true' : 'false' }}" aria-controls="menu-transaksi">
                        <i class="icon">
                            <i class="fas fa-exchange-alt" style="font-size: 16px;"></i>
                        </i>
                        <span class="item-name">Transaksi</span>
                        <i class="right-icon">
                            <svg class="icon-18" width="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.5 5L15.5 12L8.5 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ Request::is('penjualan*', 'pembelian*') ? 'show' : '' }}" id="menu-transaksi" data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('penjualan*') ? 'active' : '' }}" href="{{ route('penjualan.index') }}">
                                <i class="icon">
                                    <i class="fas fa-shopping-cart" style="font-size: 14px;"></i>
                                </i>
                                <span class="item-name">Penjualan Obat</span>
                            </a>
                        </li>
                        {{-- MENU PEMBELIAN BARU --}}
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('pembelian*') ? 'active' : '' }}" href="{{ route('pembelian.index') }}">
                                <i class="icon">
                                    <i class="fas fa-truck-loading" style="font-size: 14px;"></i>
                                </i>
                                <span class="item-name">Pembelian (Restock)</span>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- MENU LAPORAN --}}
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#menu-laporan" role="button" aria-expanded="{{ Request::is('*/cetak*', '*/laporan*') ? 'true' : 'false' }}" aria-controls="menu-laporan">
                        <i class="icon">
                            <i class="fas fa-file-pdf" style="font-size: 16px;"></i>
                        </i>
                        <span class="item-name">Laporan</span>
                        <i class="right-icon">
                            <svg class="icon-18" width="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.5 5L15.5 12L8.5 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ Request::is('*/cetak*', '*/laporan*') ? 'show' : '' }}" id="menu-laporan" data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('obat.cetak') }}" target="_blank">
                                <i class="icon">
                                    <i class="fas fa-print" style="font-size: 14px;"></i>
                                </i>
                                <span class="item-name">Stok Obat</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('supplier.cetak') }}" target="_blank">
                                <i class="icon">
                                    <i class="fas fa-print" style="font-size: 14px;"></i>
                                </i>
                                <span class="item-name">Data Supplier</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('pelanggan.cetak') }}" target="_blank">
                                <i class="icon">
                                    <i class="fas fa-print" style="font-size: 14px;"></i>
                                </i>
                                <span class="item-name">Data Pelanggan</span>
                            </a>
                        </li>
                        {{-- LAPORAN PEMBUKUAN PEMBELIAN --}}
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('*/laporan*') ? 'active' : '' }}" href="{{ route('pembelian.laporan') }}" target="_blank">
                                <i class="icon">
                                    <i class="fas fa-file-invoice" style="font-size: 14px;"></i>
                                </i>
                                <span class="item-name">Pembukuan Beli</span>
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
    <div class="sidebar-footer"></div>
</aside>