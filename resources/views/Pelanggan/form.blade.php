@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center text-white">
                    <div>
                        <h1>{{ $pelanggan->exists ? 'Edit Data Pelanggan' : 'Tambah Data Pelanggan' }}</h1>
                        <p>Silakan lengkapi informasi detail pelanggan di bawah ini.</p>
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
                        <h4 class="card-title">{{ $pelanggan->exists ? 'Edit' : 'Tambah' }} Data Pelanggan</h4>
                    </div>
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-danger btn-sm">Kembali</a>
                </div>

                <div class="card-body">
                    <form action="{{ $pelanggan->exists ? route('pelanggan.update', $pelanggan->kd_pelanggan) : route('pelanggan.store') }}" method="POST">
                        @csrf
                        @if($pelanggan->exists)
                            @method('PUT')
                        @endif

                        <div class="row">
                            {{-- Kode Pelanggan --}}
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="form-label">Kode Pelanggan</label>
                                    <input type="text" name="kd_pelanggan" 
                                        class="form-control @error('kd_pelanggan') is-invalid @enderror" 
                                        value="{{ old('kd_pelanggan', $pelanggan->kd_pelanggan) }}" 
                                        {{ $pelanggan->exists ? 'readonly' : '' }} placeholder="Contoh: PLG001" required>
                                    @error('kd_pelanggan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Nama Pelanggan --}}
                            <div class="col-md-8">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nama Lengkap Pelanggan</label>
                                    <input type="text" name="nm_pelanggan" 
                                        class="form-control @error('nm_pelanggan') is-invalid @enderror" 
                                        value="{{ old('nm_pelanggan', $pelanggan->nm_pelanggan) }}" 
                                        placeholder="Masukkan nama lengkap" required>
                                    @error('nm_pelanggan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Alamat --}}
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Alamat</label>
                                    <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" 
                                        rows="2" placeholder="Alamat lengkap pelanggan" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Kota --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Kota</label>
                                    <input type="text" name="kota" 
                                        class="form-control @error('kota') is-invalid @enderror" 
                                        value="{{ old('kota', $pelanggan->kota) }}" 
                                        placeholder="Contoh: Jakarta" required>
                                    @error('kota')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Telepon --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">No. Telepon / WhatsApp</label>
                                    <input type="text" name="telpon" 
                                        class="form-control @error('telpon') is-invalid @enderror" 
                                        value="{{ old('telpon', $pelanggan->telpon) }}" 
                                        placeholder="Contoh: 08123456789" required>
                                    @error('telpon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 border-top pt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Data Pelanggan
                            </button>
                            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection