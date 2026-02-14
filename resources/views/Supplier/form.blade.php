@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center text-white">
                    <div>
                        <h1>{{ $supplier->exists ? 'Edit Data Supplier' : 'Tambah Data Supplier' }}</h1>
                        <p>Silakan lengkapi informasi detail supplier di bawah ini.</p>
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
                        <h4 class="card-title">{{ $supplier->exists ? 'Edit' : 'Tambah' }} Data Rekanan</h4>
                    </div>
                    <a href="{{ route('supplier.index') }}" class="btn btn-danger btn-sm">Kembali</a>
                </div>

                <div class="card-body">
                    {{-- Penyesuaian Route dan Parameter ke kd_supplier --}}
                    <form action="{{ $supplier->exists ? route('supplier.update', $supplier->kd_supplier) : route('supplier.store') }}" method="POST">
                        @csrf
                        @if($supplier->exists)
                            @method('PUT')
                        @endif

                        <div class="row">
                            {{-- Kode Supplier --}}
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="form-label">Kode Supplier</label>
                                    {{-- Mengubah name ke kd_supplier --}}
                                    <input type="text" name="kd_supplier" 
                                        class="form-control @error('kd_supplier') is-invalid @enderror" 
                                        value="{{ old('kd_supplier', $supplier->kd_supplier) }}" 
                                        {{ $supplier->exists ? 'readonly' : '' }} placeholder="Contoh: SUP001" required>
                                    @error('kd_supplier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Nama Supplier --}}
                            <div class="col-md-8">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nama Supplier / Perusahaan</label>
                                    {{-- Mengubah name ke nm_supplier --}}
                                    <input type="text" name="nm_supplier" class="form-control @error('nm_supplier') is-invalid @enderror" 
                                        value="{{ old('nm_supplier', $supplier->nm_supplier) }}" placeholder="Masukkan nama supplier" required>
                                    @error('nm_supplier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Alamat --}}
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="2" placeholder="Masukkan alamat kantor/gudang" required>{{ old('alamat', $supplier->alamat) }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Kota --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Kota</label>
                                    <input type="text" name="kota" class="form-control @error('kota') is-invalid @enderror" value="{{ old('kota', $supplier->kota) }}" placeholder="Contoh: Jakarta / Surabaya" required>
                                    @error('kota')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Telepon --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">No. Telepon / WhatsApp</label>
                                    <input type="text" name="telpon" class="form-control @error('telpon') is-invalid @enderror" value="{{ old('telpon', $supplier->telpon) }}" placeholder="Contoh: 081234567xxx" required>
                                    @error('telpon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 border-top pt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Data Supplier
                            </button>
                            <a href="{{ route('supplier.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection