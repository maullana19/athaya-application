<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 40px;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #444;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-left img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .header-left .school-info {
            font-size: 14px;
            font-weight: bold;
        }

        .header-right {
            text-align: right;
            font-size: 12px;
        }

        .info {
            margin-bottom: 20px;
        }

        .info p {
            margin: 4px 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table th,
        .table td {
            border: 1px solid #444;
            padding: 8px;
        }

        .table th {
            background: #f3f3f3;
        }

        .total {
            text-align: right;
            margin-top: 15px;
            font-size: 14px;
        }

        .footer {
            margin-top: 60px;
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="header-left">
            <img src="{{ public_path('/images/logos/athaya-icon.jpeg') }}" alt="Logo Paud Athaya">
            <div class="school-info">
                PAUD ATHAYA <br>
                <small>Jl. Bulak Teko, Kalideres, Cengkareng, Jakarta Barat. DKI Jakarta</small>
            </div>
        </div>
        <div class="header-right">
            <h2>INVOICE PEMBAYARAN</h2>
            <p>No. Transaksi: <strong>TRX-{{ strtoupper(substr($historyPayment->id, 0, 8)) }}</strong></p>
            <p><em>{{ \Carbon\Carbon::now()->format('d-m-Y') }}</em></p>
        </div>
    </div>

    <div class="info">
        <p><strong>Nama Siswa :</strong> {{ $historyPayment->bill->student->name_student }}</p>
        <p><strong>No.INDUK :</strong> {{ $historyPayment->bill->student->code_student }}</p>
        <p><strong>Orang tua/Wali :</strong> {{ Auth::user()->name }}</p>
        <p><strong>Layanan :</strong> {{ $historyPayment->bill->service->name_service }}</p>
        <p><strong>Tanggal Transfer :</strong>
            {{ \Carbon\Carbon::parse($historyPayment->transfer_date)->format('d-m-Y') }}</p>
        <p><strong>Status Pembayaran :</strong>
            {{ ucfirst($historyPayment->status) }}
        </p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Deskripsi</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Pembayaran {{ $historyPayment->bill->service->name_service }}</td>
                <td>Rp {{ number_format($historyPayment->amount, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total">
        <strong>Total: Rp {{ number_format($historyPayment->amount, 0, ',', '.') }}</strong>
    </div>

    <div class="footer">
        <p>Tertanda,</p>
        <br>
        <!-- Gambar tanda tangan -->
        <img src="{{ public_path('/images/signature-athaya.jpeg') }}" alt="Tanda Tangan Kepala Sekolah"
            style="width:150px; height:auto; margin-bottom:10px;">
        <br>
        <p><strong>Affrina Shiam Munandar, S.Pd</strong></p>
        <small>Kepala sekolah Paud Athaya</small>
    </div>

</body>

</html>
