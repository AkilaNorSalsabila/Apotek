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
        // Mengambil data penjualan dengan relasi pelanggan
        $data_penjualan = Penjualan::with('pelanggan')->orderBy('tgl_nota', 'desc')->get();
        return view('Penjualan.index', compact('data_penjualan'));
    }

    public function create()
    {
        $obat = Obat::where('stok', '>', 0)->get();
        $pelanggan = Pelanggan::all();
        
        // FORMAT NOTA BARU (LEBIH PENDEK): PJ26021301 (10 Karakter)
        // PJ + Tahun(2) + Bulan(2) + Tgl(2) + No Urut(2)
        $today = date('ymd'); 
        $count = Penjualan::whereDate('tgl_nota', date('Y-m-d'))->count() + 1;
        $nota_otomatis = 'PJ' . $today . str_pad($count, 2, '0', STR_PAD_LEFT);

        return view('Penjualan.form', compact('obat', 'pelanggan', 'nota_otomatis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nota' => 'required',
            'tgl_nota' => 'required|date',
            'kd_pelanggan' => 'required',
            'kd_obat' => 'required|array',
            'jumlah' => 'required|array',
        ]);

        // Gunakan DB Transaction agar jika stok kurang/eror, data nota tidak masuk (rollback)
        DB::transaction(function () use ($request) {
            // 1. Simpan ke Tabel Penjualan (Header)
            $penjualan = Penjualan::create([
                'nota' => $request->nota,
                'tgl_nota' => $request->tgl_nota,
                'kd_pelanggan' => $request->kd_pelanggan,
                'diskon' => $request->diskon ?? 0,
            ]);

            // 2. Simpan Detail & Update Stok
            foreach ($request->kd_obat as $key => $kd_obat) {
                $qty_beli = $request->jumlah[$key];

                // Simpan ke tabel detail
                PenjualanDetail::create([
                    'nota' => $request->nota,
                    'kd_obat' => $kd_obat,
                    'jumlah' => $qty_beli,
                ]);

                // 3. POTONG STOK OBAT
                $obat = Obat::where('kd_obat', $kd_obat)->first();
                if ($obat) {
                    $obat->decrement('stok', $qty_beli);
                }
            }
        });

        return redirect()->route('penjualan.index')->with('success', 'Transaksi Penjualan Berhasil Disimpan!');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $details = PenjualanDetail::where('nota', $id)->get();
            
            // KEMBALIKAN STOK OBAT sebelum data dihapus
            foreach ($details as $item) {
                Obat::where('kd_obat', $item->kd_obat)->increment('stok', $item->jumlah);
            }

            // Hapus detail lalu hapus header
            PenjualanDetail::where('nota', $id)->delete();
            Penjualan::where('nota', $id)->delete();
        });

        return redirect()->route('penjualan.index')->with('success', 'Transaksi dibatalkan dan stok telah dikembalikan.');
    }

    public function cetakNota($id)
    {
        // Load data lengkap dengan relasi untuk PDF
        $penjualan = Penjualan::with(['pelanggan', 'details.obat'])->where('nota', $id)->firstOrFail();
        $pdf = Pdf::loadView('Penjualan.nota_pdf', compact('penjualan'));
        return $pdf->stream('Nota-'.$id.'.pdf');
    }
}