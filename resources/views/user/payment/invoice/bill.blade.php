<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $bill->id }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #006A67;
            padding-bottom: 10px;
        }

        .logo {
            height: 50px;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            color: #006A67;
        }

        .section {
            margin-bottom: 20px;
        }

        .section h3 {
            font-size: 14px;
            margin-bottom: 6px;
            color: #006A67;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table th,
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        .table th {
            background-color: #f0f4ff;
        }

        .footer {
            font-size: 10px;
            text-align: center;
            margin-top: 40px;
            color: #777;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <img src="{{ public_path('images/logos/athaya-icon.jpeg') }}" alt="Logo" class="logo">
        <div class="title">INVOICE TAGIHAN PAUD ATHAYA</div>
    </div>

    @php
        $lastPart = substr(strrchr($bill->id, '-'), 1);
        $formattedId = strtoupper($lastPart);
    @endphp
    <div class="section">
        <h3>Informasi Tagihan</h3>
        <p>ID Tagihan: <strong>{{ $formattedId }}</strong></p>
        <p>Tanggal Verifikasi: <strong>{{ $bill->updated_at }}</strong></p>
        <p>Status: <strong>{{ ucfirst($bill->statusLabel) }}</strong></p>
    </div>

    <div class="section">
        <h3>Informasi Siswa</h3>
        <p>Nama: <strong>{{ $bill->student->name_student }}</strong> </p>
        <p>No.Induk: <strong>{{ $bill->student->code_student }}</strong> </p>
        <p>Nisn: <strong>{{ $bill->student->nisn }}</strong> </p>
        <p>Orang tua/wali: <strong>{{ $bill->student->user->name }}</strong></p>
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
                @foreach ($bill->services as $service)
                    <tr>
                        <td>{{ $service->name_service ?? 'No Data' }}</td>
                        <td>Rp {{ number_format($service->pivot->price, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th>Total</th>
                    <th>
                        Rp
                        {{ number_format($bill->services->sum(fn($s) => $s->pivot->price), 0, ',', '.') }}
                    </th>
                </tr>
            </tfoot>

        </table>
    </div>

    <div class="section">
        <h3>Mengetahui</h3>
        <img src="{{ public_path('images/signature-athaya.jpeg') }}" alt="signature-athaya" width="140"
            height="80">
        <p style="font-weight: bold">Affrina Shiam Munandar, S.Pd</p>
        <p>Kepala Sekolah Paud Athaya</p>
    </div>

    <div class="footer">
        Invoice ini dibuat otomatis oleh sistem pada {{ now()->format('d M Y') }}. silahkan disimpan sebagai bukti
        pelunasan.<br>
        Jika ada pertanyaan, silakan hubungi paud athaya terima kasih.
    </div>

</body>

</html>
