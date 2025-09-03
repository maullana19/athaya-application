@extends('layouts.user')

@section('content-user')
    <h2>Pembayaran Tagihan: {{ $bill->title }}</h2>
    <p>Total Bayar: Rp {{ number_format($bill->total_amount, 0, ',', '.') }}</p>
    <p>Nominal Transaksi: Rp {{ number_format(request('amount'), 0, ',', '.') }}</p>

    <button id="pay-button">Bayar Sekarang</button>

    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script type="text/javascript">
        document.getElementById('pay-button').onclick = function() {
            snap.pay('{{ $snapToken }}', {
                onSuccess: function(result) {
                    console.log(result);
                    alert("Pembayaran berhasil!");
                },
                onPending: function(result) {
                    console.log(result);
                    alert("Menunggu pembayaran!");
                },
                onError: function(result) {
                    console.log(result);
                    alert("Pembayaran gagal!");
                }
            });
        };
    </script>
@endsection
