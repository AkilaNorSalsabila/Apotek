<!DOCTYPE html>
<html>
<head>
    <title>Nota Penjualan - {{ $penjualan->nota }}</title>
    <style>
        body { 
            font-family: 'Courier', monospace; /* Gaya struk kasir */
            font-size: 12px;
            margin: 10px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-bottom: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        th { border-bottom: 1px solid #000; text-align: left; }
        td { padding: 5px 0; }
        .total-section { margin-top: 10px; }
    </style>
</head>
<body>
    <div class="text-center">
        <h2 style="margin:0;">APOTEK ARUM</h2>
        <p style="margin:0;">Jl. Raya Utama No. 123, Kota Anda</p>
        <p style="margin:0;">Telp: (021) 12345678</p>
    </div>

    <div class="line"></div>

    <table>
        <tr>
            <td>Nota: {{ $penjualan->nota }}</td>
            <td class="text-right">{{ date('d/m/Y H:i', strtotime($penjualan->tgl_nota)) }}</td>
        </tr>
        <tr>
            <td>Pelanggan: {{ $penjualan->pelanggan->nm_pelanggan ?? 'Umum' }}</td>
            <td class="text-right">Kasir: Admin</td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @php $subtotal = 0; @endphp
            @foreach($penjualan->details as $detail)
            @php 
                $line_total = $detail->obat->harga_jual * $detail->jumlah;
                $subtotal += $line_total;
            @endphp
            <tr>
                <td>{{ $detail->obat->nm_obat }}</td>
                <td class="text-center">{{ $detail->jumlah }}</td>
                <td class="text-right">{{ number_format($detail->obat->harga_jual, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($line_total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="line"></div>

    <div class="total-section">
        <table>
            <tr>
                <td class="text-right">Subtotal:</td>
                <td class="text-right" width="30%">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="text-right">Diskon ({{ $penjualan->diskon }}%):</td>
                <td class="text-right">Rp {{ number_format($subtotal * ($penjualan->diskon/100), 0, ',', '.') }}</td>
            </tr>
            <tr style="font-weight: bold; font-size: 14px;">
                <td class="text-right">TOTAL AKHIR:</td>
                <td class="text-right">Rp {{ number_format($subtotal - ($subtotal * ($penjualan->diskon/100)), 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="line"></div>
    <div class="text-center">
        <p>-- Terima Kasih --<br>Semoga Lekas Sembuh</p>
    </div>
</body>
</html>