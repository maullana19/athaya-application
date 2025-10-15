<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Invoice Pembayaran - PAUD Athaya</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 20px;
            background-color: #fff;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #00897b;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .logo {
            height: 60px;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            color: #00897b;
            text-transform: uppercase;
        }

        .section {
            margin-bottom: 25px;
        }

        .section h3 {
            font-size: 14px;
            margin-bottom: 6px;
            color: #00897b;
            text-transform: uppercase;
            border-left: 4px solid #00897b;
            padding-left: 8px;
        }

        .info p {
            margin: 3px 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table th,
        .table td {
            border: 1px solid #e0e0e0;
            padding: 8px;
            text-align: left;
        }

        .table th {
            background-color: #f5f5f5;
            color: #333;
            font-weight: bold;
        }

        .table tfoot th {
            text-align: left;
            background-color: #e0f2f1;
            font-weight: bold;
        }

        .signature {
            text-align: center;
            margin-top: 40px;
        }

        .signature img {
            margin-bottom: 5px;
        }

        .footer {
            font-size: 10px;
            text-align: center;
            margin-top: 50px;
            color: #777;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 11px;
            color: #fff;
            text-transform: capitalize;
        }

        .badge.verified {
            background-color: green;
        }

        .badge.pending {
            background-color: blue;
        }

        .badge.rejected {
            background-color: red;
        }
    </style>
</head>

<body>

    <div class="header">
        @php
            $logoPath = public_path('images/logos/athaya-icon.jpeg');
            $logoBase64 = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : null;
        @endphp

        @if ($logoBase64)
            <img src="data:image/jpeg;base64,{{ $logoBase64 }}" alt="Logo" class="logo">
        @else
            <div style="color:#999;">Logo tidak tersedia</div>
        @endif

        <div class="title">Invoice Pembayaran</div>
    </div>

    <div class="section info">
        <h3>Informasi Pembayaran Tagihan</h3>
        <p><strong>ID Pembayaran:</strong> {{ $formattedId }}</p>
        <p><strong>Tanggal Verifikasi:</strong>
            {{ \Carbon\Carbon::parse($payment->transfer_date)->translatedFormat('d F Y') }}</p>
        <p><strong>Status:</strong>
            <span>
                {{ ucfirst($payment->statusLabel) }}
            </span>
        </p>
    </div>

    <div class="section info">
        <h3>Informasi Siswa</h3>
        <p><strong>Nama:</strong> {{ $payment->bill->student->name_student }}</p>
        <p><strong>No. Induk:</strong> {{ $payment->bill->student->code_student }}</p>
        <p><strong>NISN:</strong> {{ $payment->bill->student->nisn ?? '-' }}</p>
        <p><strong>Orang Tua/Wali:</strong> {{ $payment->bill->student->user->name ?? '-' }}</p>
    </div>

    <div class="section">
        <h3>Detail Pembayaran</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($payment->bill->services as $service)
                    <tr>
                        <td>{{ $service->name_service }}</td>
                        <td>Rp {{ number_format($service->pivot->price, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th>Total Tagihan</th>
                    <th>Rp {{ number_format($payment->bill->services->sum(fn($s) => $s->pivot->price), 0, ',', '.') }}
                    </th>
                </tr>
                <tr>
                    <th>Nominal Bayar</th>
                    <th>Rp {{ number_format($payment->amount, 0, ',', '.') }}
                    </th>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="signature">
        @php
            $signaturePath = public_path('images/signature-athaya.jpeg');
            $signatureBase64 = file_exists($signaturePath) ? base64_encode(file_get_contents($signaturePath)) : null;
        @endphp

        @if ($signatureBase64)
            <img src="data:image/jpeg;base64,{{ $signatureBase64 }}" alt="Tanda Tangan" width="140" height="80">
        @endif
        <p><strong>Affrina Shiam Munandar, S.Pd</strong></p>
        <p>Kepala Sekolah PAUD Athaya</p>
    </div>

    <div class="footer">
        Invoice ini dibuat otomatis oleh sistem pada {{ now()->translatedFormat('d F Y') }}.<br>
        Silakan simpan sebagai bukti pembayaran resmi.<br>
        Jika ada pertanyaan, hubungi admin PAUD Athaya.
    </div>

</body>

</html>
