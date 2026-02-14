<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Supplier - Apotek Arum</title>
    <style>
        body { 
            font-family: 'Helvetica', Arial, sans-serif; 
            line-height: 1.2; 
            margin: 20px;
        }
        /* Kop Surat Formal Apotek Arum */
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            border-bottom: 3px double #000; 
            padding-bottom: 10px; 
        }
        .header h2 { 
            margin: 0; 
            font-size: 20px; 
            text-transform: uppercase;
        }
        .header p { 
            margin: 5px 0 0; 
            font-size: 14px; 
            font-weight: bold;
        }
        .header span {
            font-size: 12px;
            font-weight: normal;
            display: block;
            margin-top: 5px;
            text-transform: uppercase;
            border: 1px solid #000;
            width: 250px;
            margin: 10px auto 0;
            padding: 5px;
        }
        
        /* Table Styling */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        table, th, td { 
            border: 1px solid black; 
            padding: 8px; 
        }
        th { 
            background-color: #f2f2f2; 
            text-align: center; 
            font-size: 12px;
            text-transform: uppercase;
        }
        td {
            font-size: 11px;
        }
        .text-center { 
            text-align: center; 
        }
        
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
        }
        .signature {
            margin-top: 20px;
            display: inline-block;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>APOTEK ARUM</h2>
        <p>Jl. Raya Utama No. 123, Kota Anda</p>
        <p>Telp: (021) 12345678 | Email: admin@apotekarum.com</p>
        <span>LAPORAN DATA MASTER SUPPLIER</span>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Kode Supplier</th>
                <th>Nama Supplier / Perusahaan</th>
                <th>Alamat</th>
                <th width="15%">Kota</th>
                <th width="15%">Telepon</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_supplier as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                {{-- PERBAIKAN: Menggunakan nama kolom snake_case sesuai database --}}
                <td class="text-center">{{ $item->kd_supplier }}</td>
                <td>{{ $item->nm_supplier }}</td>
                <td>{{ $item->alamat }}</td>
                <td class="text-center">{{ $item->kota }}</td>
                <td class="text-center">{{ $item->telpon }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d/m/Y H:i:s') }}
        <div class="signature">
            <p>Admin Gudang,</p>
            <br><br><br><br>
            <p><strong>( ____________________ )</strong></p>
        </div>
    </div>
</body>
</html>