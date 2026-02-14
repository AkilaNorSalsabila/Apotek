@extends('layouts.app')

@section('content')
{{-- Header Biru: Polos tanpa teks, tinggi 120px --}}
<div class="iq-navbar-header" style="height: 120px;">
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" alt="header" class="theme-color-default-img img-fluid w-100 h-100 animated-scaleX">
    </div>
</div>

{{-- Content: mt-n15 agar card naik menutupi header biru --}}
<div class="container-fluid content-inner mt-n15 py-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="header-title">
                        <h4 class="card-title">Riwayat Pembelian & Pembukuan Stok</h4>
                        <p class="mb-0 text-muted" style="font-size: 0.8rem;">Daftar seluruh barang masuk dari supplier untuk audit stok.</p>
                    </div>
                    <div class="d-flex gap-2">
                        {{-- Link ke fungsi cetak pembukuan yang kita buat tadi --}}
                        <a href="{{ route('pembelian.laporan') }}" class="btn btn-danger btn-sm" target="_blank">
                            <i class="fas fa-file-pdf"></i> Cetak Laporan Pembukuan
                        </a>
                        <a href="{{ route('pembelian.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Transaksi Restock Baru
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    {{-- Alert Messages --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table id="datatable-pembelian" class="table table-striped" data-toggle="data-table">
                            <thead>
                                <tr>
                                    <th width="150px">No. Nota</th>
                                    <th>Tanggal Masuk</th>
                                    <th>Supplier</th>
                                    <th>Detail Barang</th>
                                    <th>Diskon</th>
                                    <th class="text-center" style="min-width: 100px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pembelian as $item)
                                <tr>
                                    <td><span class="badge bg-dark">{{ $item->nota }}</span></td>
                                    <td>{{ \Carbon\Carbon::parse($item->tgl_nota)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="text-primary fw-bold">{{ $item->supplier->nm_suplier ?? $item->kd_supplier }}</span>
                                    </td>
                                    <td>
                                        <small>
                                            @foreach($item->detail as $d)
                                                • {{ $d->obat->nm_obat ?? 'N/A' }} ({{ $d->jumlah }})<br>
                                            @endforeach
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        @if($item->diskon > 0)
                                            <span class="badge rounded-pill bg-success-subtle text-success">{{ $item->diskon }}%</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            {{-- Tombol untuk melihat nota satuan (Opsional) --}}
                                            <a href="{{ route('pembelian.show', $item->nota) }}" class="btn btn-sm btn-icon btn-info" title="Detail Transaksi">
                                                <i class="fas fa-eye text-white"></i>
                                            </a>
                                            
                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('pembelian.destroy', $item->nota) }}" method="POST" onsubmit="return confirm('Peringatan: Menghapus record pembukuan ini tidak akan mengurangi stok yang sudah masuk. Tetap hapus?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-icon btn-danger" title="Hapus Record">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .mt-n15 {
        margin-top: -5rem !important;
    }
    .badge {
        font-weight: 500;
        letter-spacing: 0.5px;
    }
    .bg-success-subtle {
        background-color: rgba(25, 135, 84, 0.1);
    }
    #datatable-pembelian small {
        line-height: 1.2;
        display: block;
    }
</style>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#datatable-pembelian')) {
            $('#datatable-pembelian').DataTable({
                "language": {
                    "emptyTable": "Belum ada riwayat pembukuan pembelian",
                    "search": "Cari data:",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Data tidak ditemukan",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data tersedia",
                    "paginate": {
                        "next": "Berikutnya",
                        "previous": "Sebelumnya"
                    }
                },
                "order": [[ 1, "desc" ]] // Sortir tanggal terbaru di atas
            });
        }
    });
</script>
@endpush