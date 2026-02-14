<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Obat;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PenjualanController extends Controller
{
    public function index()
    {
        // Mengambil semua data penjualan beserta relasi pelanggannya
        $data_penjualan = Penjualan::with('pelanggan')->get();
        return view('Penjualan.index', compact('data_penjualan'));
    }

    public function create()
    {
        $obat = Obat::where('stok', '>', 0)->get();
        $pelanggan = Pelanggan::all();
        
        // Generate Nomor Nota Otomatis: PJN-YYYYMMDD-0001
        $today = date('Ymd');
        $count = Penjualan::whereDate('tgl_nota', date('Y-m-d'))->count() + 1;
        $nota_otomatis = 'PJN-' . $today . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        return view('Penjualan.form', compact('obat', 'pelanggan', 'nota_otomatis'));
    }

    public function store(Request $request)
{
    $request->validate([
        'nota' => 'required',
        'kd_obat' => 'required|array',
        'jumlah' => 'required|array',
    ]);

    try {
        DB::beginTransaction();

        $penjualan = Penjualan::create([
            'nota' => $request->nota,
            'tgl_nota' => $request->tgl_nota,
            'kd_pelanggan' => $request->kd_pelanggan,
            'diskon' => $request->diskon ?? 0,
        ]);

        foreach ($request->kd_obat as $key => $kd_obat) {
            $qty_beli = $request->jumlah[$key];
            $obat = Obat::where('kd_obat', $kd_obat)->first();

            // CEK STOK DISINI
            if ($obat->stok < $qty_beli) {
                throw new \Exception("Stok obat '{$obat->nm_obat}' tidak mencukupi! (Sisa: {$obat->stok})");
            }

            PenjualanDetail::create([
                'nota' => $request->nota,
                'kd_obat' => $kd_obat,
                'jumlah' => $qty_beli,
            ]);

            $obat->decrement('stok', $qty_beli);
        }

        DB::commit();
        return redirect()->route('penjualan.index')->with('success', 'Transaksi Berhasil!');

    } catch (\Exception $e) {
        DB::rollBack(); // Batalkan semua jika ada stok yang kurang
        return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
}

    public function show($id)
    {
        $penjualan = Penjualan::with(['pelanggan', 'details.obat'])->where('nota', $id)->firstOrFail();
        return view('Penjualan.show', compact('penjualan'));
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $details = PenjualanDetail::where('nota', $id)->get();
            
            // Kembalikan stok obat sebelum data dihapus
            foreach ($details as $item) {
                Obat::where('kd_obat', $item->kd_obat)->increment('stok', $item->jumlah);
            }

            PenjualanDetail::where('nota', $id)->delete();
            Penjualan::where('nota', $id)->delete();
        });

        return redirect()->route('penjualan.index')->with('success', 'Data Transaksi berhasil dihapus dan stok dikembalikan!');
    }

    public function cetakNota($id)
    {
        $penjualan = Penjualan::with(['pelanggan', 'details.obat'])->where('nota', $id)->firstOrFail();
        $pdf = Pdf::loadView('Penjualan.nota_pdf', compact('penjualan'));
        return $pdf->stream('Nota-'.$id.'.pdf');
    }
}