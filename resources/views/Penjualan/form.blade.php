@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center text-white">
                    <div>
                        <h1>Transaksi Penjualan Baru</h1>
                        <p>Masukkan data pelanggan dan daftar obat yang dibeli.</p>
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

    <form action="{{ route('penjualan.store') }}" method="POST">
        @csrf
        <div class="row">
            {{-- Bagian Atas: Info Nota & Pelanggan --}}
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">Informasi Nota</h4>
                        <a href="{{ route('penjualan.index') }}" class="btn btn-danger btn-sm">Batal</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">No. Nota</label>
                                    <input type="text" name="nota" class="form-control bg-light" value="{{ $nota_otomatis }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" name="tgl_nota" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Pelanggan</label>
                                    <select name="kd_pelanggan" id="select-pelanggan" class="form-control" required>
                                        <option value="UMUM">-- Pelanggan Umum --</option>
                                        @foreach($pelanggan as $p)
                                            <option value="{{ $p->kd_pelanggan }}">{{ $p->nm_pelanggan }} (Member)</option>
                                        @endforeach
                                    </select>
                                    <small class="text-primary">* Member diskon 5% jika belanja > Rp 100.000</small>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="form-label">Diskon (%)</label>
                                    <input type="number" name="diskon" id="diskon-input" class="form-control fw-bold text-danger" value="0" readonly>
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
                        <h4 class="card-title">Daftar Belanja Obat</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="table-obat">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Pilih Obat</th>
                                        <th width="180px">Harga Satuan</th>
                                        <th width="120px">Jumlah</th>
                                        <th width="180px">Subtotal</th>
                                        <th width="50px" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select name="kd_obat[]" class="form-control select-obat" required>
                                                <option value="">-- Pilih Obat --</option>
                                                @foreach($obat as $o)
                                                    <option value="{{ $o->kd_obat }}" data-stok="{{ $o->stok }}" data-harga="{{ $o->harga_jual }}">
                                                        {{ $o->nm_obat }} (Stok: {{ $o->stok }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control harga-satuan bg-light" readonly value="0">
                                        </td>
                                        <td>
                                            <input type="number" name="jumlah[]" class="form-control input-jumlah" min="1" value="1" required>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control subtotal-item bg-light fw-bold" readonly value="0">
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-primary add-row"><i class="fas fa-plus"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr class="bg-dark text-white fw-bold">
                                        <td colspan="3" class="text-end">TOTAL BELANJA :</td>
                                        <td colspan="2" id="total-view" class="fs-5">Rp 0</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-success w-100 btn-lg shadow">
                                <i class="fas fa-save"></i> SIMPAN TRANSAKSI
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
        // Fungsi memformat Rupiah
        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
        }

        // Fungsi Hitung Total & Diskon
        function hitungSemua() {
            let totalGross = 0;

            $('#table-obat tbody tr').each(function() {
                let selected = $(this).find('.select-obat option:selected');
                let harga = parseFloat(selected.data('harga')) || 0;
                let jumlah = parseInt($(this).find('.input-jumlah').val()) || 0;
                let subtotal = harga * jumlah;

                $(this).find('.harga-satuan').val(formatRupiah(harga));
                $(this).find('.subtotal-item').val(formatRupiah(subtotal));

                totalGross += subtotal;
            });

            $('#total-view').text(formatRupiah(totalGross));

            // LOGIC DISKON: Jika Member (Bukan UMUM) DAN Total > 100.000
            let kdPelanggan = $('#select-pelanggan').val();
            if (kdPelanggan !== 'UMUM' && kdPelanggan !== '' && totalGross > 100000) {
                $('#diskon-input').val(5);
            } else {
                $('#diskon-input').val(0);
            }
        }

        // 1. Tambah Baris
        $('.add-row').click(function() {
            var row = `<tr>
                <td>
                    <select name="kd_obat[]" class="form-control select-obat" required>
                        <option value="">-- Pilih Obat --</option>
                        @foreach($obat as $o)
                            <option value="{{ $o->kd_obat }}" data-stok="{{ $o->stok }}" data-harga="{{ $o->harga_jual }}">
                                {{ $o->nm_obat }} (Stok: {{ $o->stok }})
                            </option>
                        @endforeach
                    </select>
                </td>
                <td><input type="text" class="form-control harga-satuan bg-light" readonly value="0"></td>
                <td><input type="number" name="jumlah[]" class="form-control input-jumlah" min="1" value="1" required></td>
                <td><input type="text" class="form-control subtotal-item bg-light fw-bold" readonly value="0"></td>
                <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row"><i class="fas fa-trash"></i></button></td>
            </tr>`;
            $('#table-obat tbody').append(row);
        });

        // 2. Hapus Baris
        $(document).on('click', '.remove-row', function() {
            $(this).closest('tr').remove();
            hitungSemua();
        });

        // 3. Event Handling (Change & Input)
        $(document).on('change', '.select-obat, #select-pelanggan', function() {
            // Set Max Stok
            let stok = $(this).find(':selected').data('stok');
            if(stok !== undefined) {
                $(this).closest('tr').find('.input-jumlah').attr('max', stok);
            }
            hitungSemua();
        });

        $(document).on('input', '.input-jumlah', function() {
            let input = $(this);
            let max = parseInt(input.attr('max'));
            let val = parseInt(input.val());

            if (val > max) {
                alert('Stok tidak mencukupi! Sisa stok: ' + max);
                input.val(max);
            }
            hitungSemua();
        });
    });
</script>
@endpush