@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center text-white">
                    <div>
                        <h1>{{ $obat->exists ? 'Edit Data Obat' : 'Tambah Data Obat' }}</h1>
                        <p>Silakan lengkapi informasi detail obat di bawah ini.</p>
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
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">{{ $obat->exists ? 'Edit' : 'Tambah' }} Data Inventaris</h4>
                    </div>
                    <a href="{{ route('obat.index') }}" class="btn btn-danger btn-sm">Kembali</a>
                </div>

                <div class="card-body">
                    <form action="{{ $obat->exists ? route('obat.update', $obat->kd_obat) : route('obat.store') }}" method="POST">
                        @csrf
                        @if($obat->exists)
                            @method('PUT')
                        @endif

                        <div class="row">
                            {{-- Kode Obat --}}
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="form-label">Kode Obat (Primary Key)</label>
                                    <input type="text" name="kd_obat" 
                                        class="form-control @error('kd_obat') is-invalid @enderror" 
                                        value="{{ old('kd_obat', $obat->kd_obat) }}" 
                                        {{ $obat->exists ? 'readonly' : '' }} placeholder="Contoh: OBT001" required>
                                    @error('kd_obat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Nama Obat --}}
                            <div class="col-md-8">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nama Obat</label>
                                    <input type="text" name="nm_obat" class="form-control" value="{{ old('nm_obat', $obat->nm_obat) }}" placeholder="Masukkan nama obat lengkap" required>
                                </div>
                            </div>

                            {{-- Jenis Obat --}}
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="form-label">Jenis Obat</label>
                                    <select name="jenis" class="form-control" required>
                                        <option value="">-- Pilih Jenis --</option>
                                        <option value="Tablet" {{ old('jenis', $obat->jenis) == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                                        <option value="Sirup" {{ old('jenis', $obat->jenis) == 'Sirup' ? 'selected' : '' }}>Sirup</option>
                                        <option value="Kapsul" {{ old('jenis', $obat->jenis) == 'Kapsul' ? 'selected' : '' }}>Kapsul</option>
                                        <option value="Salep" {{ old('jenis', $obat->jenis) == 'Salep' ? 'selected' : '' }}>Salep</option>
                                        <option value="Injeksi" {{ old('jenis', $obat->jenis) == 'Injeksi' ? 'selected' : '' }}>Injeksi</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Satuan --}}
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="form-label">Satuan</label>
                                    <input type="text" name="satuan" class="form-control" value="{{ old('satuan', $obat->satuan) }}" placeholder="Botol / Strip / Pcs" required>
                                </div>
                            </div>

                            {{-- Stok --}}
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="form-label">Stok Awal</label>
                                    <input type="number" name="stok" class="form-control" value="{{ old('stok', $obat->stok) }}" required>
                                </div>
                            </div>

                            {{-- Harga Beli --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Harga Beli (Rp)</label>
                                    <input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli', $obat->harga_beli) }}" required>
                                </div>
                            </div>

                            {{-- Harga Jual --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Harga Jual (Rp)</label>
                                    <input type="number" name="harga_jual" class="form-control" value="{{ old('harga_jual', $obat->harga_jual) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 border-top pt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Data
                            </button>
                            <a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection