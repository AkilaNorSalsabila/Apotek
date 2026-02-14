<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ObatController extends Controller
{
    public function index()
    {
        $data_obat = Obat::all();
        // Pastikan folder 'Obat' (huruf besar/kecil) sesuai dengan nama folder di resources/views
        return view('Obat.index', compact('data_obat'));
    }

    public function create()
    {
        $obat = new Obat();
        return view('Obat.form', compact('obat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kd_obat'    => 'required|unique:tabel_obat,kd_obat',
            'nm_obat'    => 'required',
            'jenis'      => 'required',
            'satuan'     => 'required',
            'stok'       => 'required|numeric',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
        ]);

        Obat::create($request->all());
        return redirect()->route('obat.index')->with('success', 'Data Obat berhasil ditambah!');
    }

    public function edit($id)
    {
        $obat = Obat::where('kd_obat', $id)->firstOrFail();
        return view('Obat.form', compact('obat'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kd_obat'    => 'required|unique:tabel_obat,kd_obat,' . $id . ',kd_obat',
            'nm_obat'    => 'required',
            'jenis'      => 'required',
            'satuan'     => 'required',
            'stok'       => 'required|numeric',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
        ]);

        $obat = Obat::where('kd_obat', $id)->firstOrFail();
        $obat->update($request->all());

        return redirect()->route('obat.index')->with('success', 'Data Obat berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $obat = Obat::where('kd_obat', $id)->firstOrFail();
        $obat->delete();
        return redirect()->route('obat.index')->with('success', 'Data Obat berhasil dihapus!');
    }

    // METHOD CETAK PDF
    public function cetakPDF()
    {
        $data_obat = Obat::all();
        // Mengarah ke file: resources/views/Obat/pdf.blade.php
        $pdf = Pdf::loadView('Obat.pdf', compact('data_obat'));
        return $pdf->stream('laporan-stok-obat.pdf');
    }
}