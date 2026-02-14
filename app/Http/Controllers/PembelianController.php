<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\PembelianDetail;
use App\Models\Obat;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; // Penting: Tambahkan ini untuk cetak PDF

class PembelianController extends Controller
{
    public function index()
    {
        // Mengambil data pembelian beserta nama supplier dan detailnya
        $pembelian = Pembelian::with(['supplier', 'detail'])->orderBy('tgl_nota', 'desc')->get();
        return view('Pembelian.index', compact('pembelian'));
    }

    public function create()
    {
        // Generate nomor nota otomatis (NB-YYYYMMDDXXXX)
        $date = date('Ymd');
        $lastNota = Pembelian::where('nota', 'like', "NB-$date%")->orderBy('nota', 'desc')->first();
        $lastNumber = $lastNota ? substr($lastNota->nota, -4) : 0;
        $nota_otomatis = "NB-" . $date . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        $supplier = Supplier::all();
        $obat = Obat::where('stok', '>=', 0)->get(); // Ambil semua obat yang tersedia

        return view('Pembelian.form', compact('nota_otomatis', 'supplier', 'obat'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nota' => 'required|unique:pembelian,nota',
            'tgl_nota' => 'required|date',
            'kd_supplier' => 'required',
            'kd_obat' => 'required|array',
            'jumlah' => 'required|array',
        ]);

        DB::beginTransaction();

        try {
            // 1. Simpan ke Tabel Pembelian
            $pembelian = new Pembelian();
            $pembelian->nota = $request->nota;
            $pembelian->tgl_nota = $request->tgl_nota;
            $pembelian->kd_supplier = $request->kd_supplier;
            $pembelian->diskon = $request->diskon ?? 0;
            $pembelian->save();

            // 2. Loop Detail & Update Stok
            foreach ($request->kd_obat as $key => $kd_obat) {
                $qty = $request->jumlah[$key];

                // Simpan ke tabel pembelian_detail
                $detail = new PembelianDetail();
                $detail->nota = $request->nota;
                $detail->kd_obat = $kd_obat;
                $detail->jumlah = $qty;
                $detail->save();

                // UPDATE STOK OBAT (Ditambah)
                $obat = Obat::where('kd_obat', $kd_obat)->first();
                if ($obat) {
                    $obat->stok = $obat->stok + $qty;
                    $obat->save();
                }
            }

            DB::commit();
            return redirect()->route('pembelian.index')->with('success', 'Pembelian berhasil! Stok obat telah bertambah secara otomatis.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage());
        }
    }

    // METHOD 1: Cetak Nota Satuan (Untuk bukti satu transaksi)
    public function cetakPDF($nota)
    {
        $pembelian = Pembelian::with(['supplier', 'detail.obat'])
                    ->where('nota', $nota)
                    ->firstOrFail();

        $pdf = Pdf::loadView('Pembelian.pdf', compact('pembelian'));
        return $pdf->stream('Nota-Pembelian-'.$nota.'.pdf');
    }

    // METHOD 2: Cetak Laporan Pembukuan (Seluruh transaksi/Periode)
    public function cetakLaporan()
    {
        $data_pembelian = Pembelian::with(['supplier', 'detail.obat'])->get();
        
        $pdf = Pdf::loadView('Pembelian.laporan_pdf', compact('data_pembelian'));
        
        // Menggunakan landscape karena tabel laporan biasanya lebar
        return $pdf->setPaper('a4', 'landscape')->stream('laporan-pembukuan-pembelian.pdf');
    }

    public function destroy($nota)
    {
        DB::beginTransaction();
        try {
            $pembelian = Pembelian::where('nota', $nota)->firstOrFail();
            
            // Opsional: Hapus detail secara otomatis jika database tidak menggunakan ON DELETE CASCADE
            PembelianDetail::where('nota', $nota)->delete();
            
            $pembelian->delete();

            DB::commit();
            return redirect()->route('pembelian.index')->with('success', 'Data riwayat pembelian berhasil dihapus dari pembukuan.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}