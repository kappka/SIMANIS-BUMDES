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
        .header p {
            margin: 0;
            font-size: 10px;
            color: #555;
        }
        table.meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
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
        <h1>NOTA PENJUALAN</h1>
        <p>{{ $pengaturan->nama_bumdes }} — {{ $pengaturan->alamat_bumdes }}</p>
    </div>

    <table class="meta-table">
        <tr>
            <td>
                <strong>No. Nota:</strong> {{ $penjualan->no_nota }}<br>
                <strong>Tanggal:</strong> {{ $penjualan->tanggal->format('d F Y') }}<br>
                <strong>Pembeli:</strong> {{ $penjualan->nama_pembeli }}<br>
                @if($penjualan->no_hp_pembeli)
                    <strong>No. HP:</strong> {{ $penjualan->no_hp_pembeli }}
                @endif
            </td>
            <td class="meta-right">
                <span class="status-badge {{ $penjualan->status_bayar }}">{{ $penjualan->label_status }}</span>
            </td>
        </tr>
    </table>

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
                <td>{{ $penjualan->komoditas->nama_komoditas }}</td>
                <td class="text-right">{{ number_format($penjualan->berat_kg, 2, ',', '.') }}</td>
                <td class="text-right">{{ number_format($penjualan->harga_jual_satuan, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($penjualan->total_nominal, 0, ',', '.') }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3" class="text-right"><strong>TOTAL</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($penjualan->total_nominal, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>

    @if($penjualan->catatan)
        <p class="catatan"><em>Catatan: {{ $penjualan->catatan }}</em></p>
    @endif

    <div class="footer">
        <div>Payungsari, {{ $penjualan->tanggal->format('d F Y') }}</div>
        <div class="ttd">
            <strong>{{ $pengaturan->nama_ketua }}</strong><br>
            <small>Ketua {{ $pengaturan->nama_bumdes }}</small>
        </div>
    </div>
</body>
</html>
