@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center text-white">
                    <div>
                        <h1>Transaksi Pembelian Baru (Restock)</h1>
                        <p>Gunakan form ini untuk mencatat barang masuk dari Supplier.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" alt="header" class="theme-color-default-img img-fluid w-100 h-100 animated-none">
    </div>
</div>

<div class="container-fluid content-inner mt-n5 py-0">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('pembelian.store') }}" method="POST">
        @csrf
        <div class="row">
            {{-- Bagian Atas: Info Nota & Supplier --}}
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">Informasi Nota Pembelian</h4>
                        <a href="{{ route('pembelian.index') }}" class="btn btn-danger btn-sm">Batal</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">No. Nota Beli</label>
                                    <input type="text" name="nota" class="form-control bg-light fw-bold" value="{{ $nota_otomatis }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Tanggal Masuk</label>
                                    <input type="date" name="tgl_nota" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Supplier</label>
                                    <select name="kd_supplier" class="form-control" required>
                                        <option value="">-- Pilih Supplier --</option>
                                        @foreach($supplier as $s)
                                            <option value="{{ $s->kd_supplier }}">{{ $s->nm_supplier }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="form-label">Diskon Nota (%)</label>
                                    <input type="number" name="diskon" class="form-control fw-bold text-danger" value="0" min="0" max="100">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bagian Bawah: Daftar Item Obat --}}
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Daftar Obat Masuk</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="table-pembelian">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Nama Obat</th>
                                        <th width="150px">Jumlah Masuk</th>
                                        <th width="50px" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select name="kd_obat[]" class="form-control select-obat" required>
                                                <option value="">-- Pilih Obat --</option>
                                                @foreach($obat as $o)
                                                    <option value="{{ $o->kd_obat }}">
                                                        {{ $o->nm_obat }} (Sisa Stok: {{ $o->stok }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="jumlah[]" class="form-control input-jumlah" min="1" value="1" required>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-primary add-row-beli"><i class="fas fa-plus"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary w-100 btn-lg shadow">
                                <i class="fas fa-truck-loading"></i> SIMPAN & TAMBAH STOK
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // 1. Tambah Baris Baru
        $('.add-row-beli').click(function() {
            var row = `<tr>
                <td>
                    <select name="kd_obat[]" class="form-control select-obat" required>
                        <option value="">-- Pilih Obat --</option>
                        @foreach($obat as $o)
                            <option value="{{ $o->kd_obat }}">
                                {{ $o->nm_obat }} (Sisa Stok: {{ $o->stok }})
                            </option>
                        @endforeach
                    </select>
                </td>
                <td><input type="number" name="jumlah[]" class="form-control input-jumlah" min="1" value="1" required></td>
                <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row"><i class="fas fa-trash"></i></button></td>
            </tr>`;
            $('#table-pembelian tbody').append(row);
        });

        // 2. Hapus Baris
        $(document).on('click', '.remove-row', function() {
            $(this).closest('tr').remove();
        });
    });
</script>
@endpush