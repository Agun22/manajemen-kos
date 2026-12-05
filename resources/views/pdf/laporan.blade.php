<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Tagihan Periode {{ $bulanTerpilih }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
            margin: 0;
            padding: 15px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .title {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 12px;
            color: #555;
            margin-top: 4px;
        }
        .summary-box {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }
        .summary-box td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            background-color: #f9fafb;
        }
        .summary-title {
            font-size: 10px;
            color: #666;
            text-transform: uppercase;
        }
        .summary-value {
            font-size: 14px;
            font-weight: bold;
            color: #111;
            margin-top: 3px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: left;
        }
        table.data-table th {
            background-color: #f3f4f6;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            display: inline-block;
        }
        .badge-lunas { background-color: #d1fae5; color: #065f46; }
        .badge-menunggu { background-color: #fef3c7; color: #92400e; }
        .badge-belum { background-color: #e5e7eb; color: #374151; }
        .badge-terlambat { background-color: #fee2e2; color: #991b1b; }
        .footer {
            margin-top: 30px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Laporan Rekapitulasi Tagihan Kos</div>
        <div class="subtitle">Periode: {{ \Carbon\Carbon::parse($bulanTerpilih . '-01')->translatedFormat('F Y') }}</div>
    </div>

    <table class="summary-box">
        <tr>
            <td>
                <div class="summary-title">Total Tagihan</div>
                <div class="summary-value">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-title" style="color: #065f46;">Total Lunas</div>
                <div class="summary-value" style="color: #065f46;">Rp {{ number_format($totalLunas, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-title" style="color: #991b1b;">Sisa Tunggakan</div>
                <div class="summary-value" style="color: #991b1b;">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Kamar</th>
                <th>Nama Penghuni</th>
                <th>Jatuh Tempo</th>
                <th class="text-right">Nominal</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoices as $index => $inv)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $inv->rental->room->kode_kamar }}</strong> ({{ $inv->rental->room->tipe }})</td>
                    <td>{{ $inv->rental->tenant->user->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($inv->jatuh_tempo)->translatedFormat('d M Y') }}</td>
                    <td class="text-right">Rp {{ number_format($inv->jumlah, 0, ',', '.') }}</td>
                    <td class="text-center">
                        @if($inv->status === 'lunas')
                            <span class="badge badge-lunas">Lunas</span>
                        @elseif($inv->status === 'menunggu_verifikasi')
                            <span class="badge badge-menunggu">Menunggu Verifikasi</span>
                        @elseif($inv->status === 'terlambat')
                            <span class="badge badge-terlambat">Terlambat</span>
                        @else
                            <span class="badge badge-belum">Belum Bayar</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 15px; color: #777;">Tidak ada data tagihan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="footer">
        <tr>
            <td style="vertical-align: bottom;">
                <small style="color: #888;">Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</small>
            </td>
            <td style="text-align: right; width: 200px;">
                <div>Pengelola Kos,</div>
                <br><br><br>
                <div style="font-weight: bold; text-decoration: underline;">Admin Kos</div>
            </td>
        </tr>
    </table>
</body>
</html>

