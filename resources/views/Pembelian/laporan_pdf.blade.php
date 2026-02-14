<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pembukuan Pembelian</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PEMBUKUAN PEMBELIAN OBAT</h2>
        <p>Periode: Sampai Dengan {{ date('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30px">No</th>
                <th width="100px">Tgl Nota</th>
                <th width="100px">No. Nota</th>
                <th>Supplier</th>
                <th>Daftar Obat (Jumlah)</th>
                <th width="50px">Diskon</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_pembelian as $key => $beli)
            <tr>
                <td class="text-center">{{ $key + 1 }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($beli->tgl_nota)->format('d/m/Y') }}</td>
                <td class="text-center"><strong>{{ $beli->nota }}</strong></td>
                <td>{{ $beli->supplier->nm_suplier ?? $beli->kd_supplier }}</td>
                <td>
                    @foreach($beli->detail as $d)
                        - {{ $d->obat->nm_obat ?? 'N/A' }} ({{ $d->jumlah }})<br>
                    @endforeach
                </td>
                <td class="text-center">{{ $beli->diskon }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px; float: right; width: 200px; text-align: center;">
        <p>Dicetak pada: {{ date('d/m/Y H:i') }}</p>
        <br><br><br>
        <p>(_______________________)<br>Bagian Administrasi</p>
    </div>
</body>
</html>