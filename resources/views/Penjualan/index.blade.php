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
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Riwayat Transaksi Penjualan</h4>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Transaksi Baru
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    {{-- Alert Success --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table id="datatable" class="table table-striped" data-toggle="data-table">
                            <thead>
                                <tr>
                                    <th>No. Nota</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Diskon (%)</th>
                                    <th style="min-width: 150px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data_penjualan as $item)
                                <tr>
                                    <td><span class="badge bg-primary">{{ $item->nota }}</span></td>
                                    <td>{{ \Carbon\Carbon::parse($item->tgl_nota)->format('d/m/Y') }}</td>
                                    <td><strong>{{ $item->pelanggan->nm_pelanggan ?? 'Umum' }}</strong></td>
                                    <td>{{ $item->diskon }}%</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            {{-- Tombol Cetak Nota --}}
                                            <a class="btn btn-sm btn-info text-white" href="{{ route('penjualan.cetak', $item->nota) }}" target="_blank">
                                                <i class="fas fa-print"></i> Cetak
                                            </a>
                                            
                                            {{-- Form Hapus (Otomatis mengembalikan stok karena logic di Controller) --}}
                                            <form action="{{ route('penjualan.destroy', $item->nota) }}" method="POST" onsubmit="return confirm('Membatalkan transaksi ini akan mengembalikan stok obat. Lanjutkan?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Batal</button>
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
    /* CSS untuk menaikkan card ke area biru polos */
    .mt-n15 {
        margin-top: -5rem !important;
    }
    .badge {
        font-weight: 500;
    }
</style>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#datatable')) {
            $('#datatable').DataTable({
                "language": {
                    "emptyTable": "Belum ada riwayat transaksi penjualan"
                },
                "order": [[ 0, "desc" ]] {{-- Menampilkan transaksi terbaru di atas --}}
            });
        }
    });
</script>
@endpush