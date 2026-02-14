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
                        <h4 class="card-title">Manajemen Stok Obat</h4>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('obat.cetak') }}" class="btn btn-danger btn-sm" target="_blank">
                            <i class="fas fa-file-pdf"></i> Cetak PDF
                        </a>
                        <a href="{{ route('obat.create') }}" class="btn btn-primary btn-sm">Tambah Obat</a>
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
                                    <th>Kode</th>
                                    <th>Nama Obat</th>
                                    <th>Jenis</th>
                                    <th>Satuan</th>
                                    <th>Stok</th>
                                    <th>Harga Jual</th>
                                    <th style="min-width: 100px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data_obat as $item)
                                <tr>
                                    <td><span class="badge bg-primary">{{ $item->kd_obat }}</span></td>
                                    <td><strong>{{ $item->nm_obat }}</strong></td>
                                    <td>{{ $item->jenis }}</td>
                                    <td>{{ $item->satuan }}</td>
                                    <td>
                                        @if($item->stok <= 10)
                                            <span class="text-danger fw-bold">{{ $item->stok }} (Limit)</span>
                                        @else
                                            {{ $item->stok }}
                                        @endif
                                    </td>
                                    <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <a class="btn btn-sm btn-warning" href="{{ route('obat.edit', $item->kd_obat) }}">
                                                Edit
                                            </a>
                                            <form action="{{ route('obat.destroy', $item->kd_obat) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data obat ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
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
    /* Tambahan agar badge terlihat rapi */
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
                    "emptyTable": "Belum ada data obat di database"
                }
            });
        }
    });
</script>
@endpush