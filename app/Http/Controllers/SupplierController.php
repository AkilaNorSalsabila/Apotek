<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SupplierController extends Controller
{
    // 1. Menampilkan Daftar Supplier
    public function index()
    {
        $data_supplier = Supplier::all();
        // Mengarah ke folder: resources/views/Supplier/index.blade.php
        return view('Supplier.index', compact('data_supplier'));
    }

    // 2. Menampilkan Form Tambah Supplier
    public function create()
    {
        $supplier = new Supplier();
        return view('Supplier.form', compact('supplier'));
    }

    // 3. Menyimpan Data Supplier Baru
   public function store(Request $request)
{
    // 1. Perbaiki aturan validasi agar menunjuk ke tabel 'supplier'
    $request->validate([
        'kd_supplier' => 'required|unique:supplier,kd_supplier', // Pastikan nama tabel 'supplier'
        'nm_supplier' => 'required',
        'alamat'      => 'required',
        'kota'        => 'required',
        'telpon'      => 'required',
    ]);

    // 2. Proses Simpan
    \App\Models\Supplier::create([
        'kd_supplier' => $request->kd_supplier,
        'nm_supplier' => $request->nm_supplier,
        'alamat'      => $request->alamat,
        'kota'        => $request->kota,
        'telpon'      => $request->telpon,
    ]);

    return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil ditambahkan!');
}

    // 4. Menampilkan Form Edit Supplier
    public function edit($id)
    {
        // Cari berdasarkan kd_supplier (sesuai primary key)
        $supplier = Supplier::where('kd_supplier', $id)->firstOrFail();
        return view('Supplier.form', compact('supplier'));
    }

    // 5. Memperbarui Data Supplier
    // 5. Memperbarui Data Supplier
    public function update(Request $request, $id)
    {
        // Perbaikan: Nama tabel jadi 'supplier' dan kolom disesuaikan (telpon, bukan telepon)
        $request->validate([
            'kd_supplier'   => 'required|unique:supplier,kd_supplier,' . $id . ',kd_supplier',
            'nm_supplier'   => 'required',
            'alamat'        => 'required',
            'kota'          => 'required',
            'telpon'        => 'required',
        ]);

        // Cari data berdasarkan primary key asli
        $supplier = Supplier::where('kd_supplier', $id)->firstOrFail();
        
        // Update data menggunakan input yang sudah tervalidasi
        $supplier->update([
            'nm_supplier' => $request->nm_supplier,
            'alamat'      => $request->alamat,
            'kota'        => $request->kota,
            'telpon'      => $request->telpon,
        ]);

        return redirect()->route('supplier.index')->with('success', 'Data Supplier berhasil diperbarui!');
    }

    // 6. Menghapus Data Supplier
    public function destroy($id)
    {
        // Pastikan mencari berdasarkan kd_supplier
        $supplier = Supplier::where('kd_supplier', $id)->firstOrFail();
        $supplier->delete();
        
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil dihapus!');
    }
    // 7. Cetak PDF Laporan Supplier
    public function cetakPDF()
    {
        $data_supplier = Supplier::all();
        // Mengarah ke file: resources/views/Supplier/pdf.blade.php
        $pdf = Pdf::loadView('Supplier.pdf', compact('data_supplier'));
        return $pdf->stream('laporan-supplier.pdf');
    }
}