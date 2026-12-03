<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 14mm 14mm; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            line-height: 1.45;
            color: #111;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0d2a1c;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header h1 {
            margin: 0 0 4px;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 0.4px;
            color: #0d2a1c;
        }
        .kop-nota {
            margin: 0;
            font-size: 10px;
            color: #555;
        }
        table.meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        table.meta-table td {
            border: none;
            padding: 0;
            vertical-align: top;
            font-size: 10.5px;
        }
        table.meta-table td.meta-right {
            text-align: right;
        }
        .petani-box {
            background: #f5f7f6;
            border: 1px solid #e2e8e4;
            padding: 8px 12px;
            border-radius: 4px;
            margin-bottom: 14px;
            font-size: 10.5px;
        }
        table.items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        table.items-table th,
        table.items-table td {
            border: 1px solid #d5ddd8;
            padding: 7px 9px;
            text-align: left;
            font-size: 10px;
        }
        table.items-table th {
            background: #e8f5e9;
            font-weight: bold;
            color: #0d2a1c;
        }
        .text-right { text-align: right !important; }
        .total-row { font-weight: bold; background: #f3f4f6; }
        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: bold;
        }
        .lunas { background: #d4edda; color: #155724; }
        .belum_lunas { background: #fff3cd; color: #856404; }
        .catatan {
            font-size: 10px;
            color: #555;
            margin: 0 0 12px;
        }
        .footer {
            text-align: right;
            margin-top: 24px;
            font-size: 10px;
        }
        .footer .ttd { margin-top: 48px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>NOTA BARANG MASUK</h1>
        <p class="kop-nota">{{ $pengaturan->nama_bumdes }} — {{ $pengaturan->alamat_bumdes }}</p>
    </div>

    <table class="meta-table">
        <tr>
            <td>
                <strong>No. Nota:</strong> {{ $barangMasuk->no_nota }}<br>
                <strong>Tanggal:</strong> {{ $barangMasuk->tanggal->format('d F Y') }}<br>
                <strong>Sumber:</strong> {{ $barangMasuk->label_sumber }}
            </td>
            <td class="meta-right">
                <span class="status-badge {{ $barangMasuk->status_bayar }}">{{ $barangMasuk->label_status }}</span>
            </td>
        </tr>
    </table>

    @if($barangMasuk->petani)
    <div class="petani-box">
        <strong>Petani:</strong> {{ $barangMasuk->petani->nama }}<br>
        <strong>No. HP:</strong> {{ $barangMasuk->petani->no_hp }}<br>
        <strong>Dusun:</strong> {{ $barangMasuk->petani->alamat_dusun }}
    </div>
    @endif

    <table class="items-table">
        <thead>
            <tr>
                <th>Komoditas</th>
                <th class="text-right">Berat (Kg)</th>
                <th class="text-right">Harga/Kg (Rp)</th>
                <th class="text-right">Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $barangMasuk->komoditas->nama_komoditas }}</td>
                <td class="text-right">{{ number_format($barangMasuk->berat_kg, 2, ',', '.') }}</td>
                <td class="text-right">{{ number_format($barangMasuk->harga_satuan, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($barangMasuk->total_nominal, 0, ',', '.') }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3" class="text-right"><strong>TOTAL</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($barangMasuk->total_nominal, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>

    @if($barangMasuk->catatan)
        <p class="catatan"><em>Catatan: {{ $barangMasuk->catatan }}</em></p>
    @endif

    <div class="footer">
        <div>Payungsari, {{ $barangMasuk->tanggal->format('d F Y') }}</div>
        <div class="ttd">
            <strong>{{ $pengaturan->nama_ketua }}</strong><br>
            <small>Ketua {{ $pengaturan->nama_bumdes }}</small>
        </div>
    </div>
</body>
</html>
