<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kwitansi Pembayaran #{{ $payment->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #4f46e5;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 11px;
            color: #666;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 5px 0;
            vertical-align: top;
        }
        .label {
            width: 30%;
            font-weight: bold;
            color: #555;
        }
        .value {
            width: 70%;
        }
        .amount-box {
            background-color: #f3f4f6;
            border: 1px dashed #4f46e5;
            padding: 12px;
            text-align: center;
            margin-bottom: 25px;
        }
        .amount {
            font-size: 20px;
            font-weight: bold;
            color: #1f2937;
        }
        .footer {
            margin-top: 30px;
            width: 100%;
        }
        .signature {
            float: right;
            text-align: center;
            width: 200px;
        }
        .status-badge {
            background-color: #10b981;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="header">
        <table style="width: 100%;">
            <tr>
                <td>
                    <div class="title">Kwitansi Pembayaran Kos</div>
                    <div class="subtitle">Sistem Manajemen Kos Terpadu</div>
                </td>
                <td style="text-align: right;">
                    <span class="status-badge">LUNAS</span>
                    <div style="font-size: 10px; color: #888; margin-top: 5px;">No. KWT-{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}</div>
                </td>
            </tr>
        </table>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">Telah Diterima Dari</td>
            <td class="value">: <strong>{{ $payment->invoice->rental->tenant->user->name }}</strong></td>
        </tr>
        <tr>
            <td class="label">Kamar / Tipe</td>
            <td class="value">: {{ $payment->invoice->rental->room->kode_kamar }} ({{ $payment->invoice->rental->room->tipe }})</td>
        </tr>
        <tr>
            <td class="label">Untuk Pembayaran</td>
            <td class="value">: Sewa Kos Periode <strong>{{ $payment->invoice->periode_label }}</strong></td>
        </tr>
        <tr>
            <td class="label">Tanggal Bayar</td>
            <td class="value">: {{ \Carbon\Carbon::parse($payment->tanggal_bayar)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Metode Pembayaran</td>
            <td class="value">: {{ ucfirst($payment->metode) }}</td>
        </tr>
    </table>

    <div class="amount-box">
        <div style="font-size: 11px; color: #666; margin-bottom: 4px;">Jumlah Nominal:</div>
        <div class="amount">Rp {{ number_format($payment->invoice->jumlah, 0, ',', '.') }}</div>
    </div>

    <table class="footer">
        <tr>
            <td style="vertical-align: bottom;">
                <small style="color: #888;">Dokumen ini merupakan bukti pembayaran yang sah dan diterbitkan secara digital.</small>
            </td>
            <td>
                <div class="signature">
                    <div>Pengelola Kos,</div>
                    <br><br><br>
                    <div style="font-weight: bold; text-decoration: underline;">Admin Kos</div>
                    <small style="color: #666;">Tanda tangan & stempel</small>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>

