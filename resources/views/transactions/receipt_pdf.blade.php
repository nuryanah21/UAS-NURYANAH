
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bukti Transaksi</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .center {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 9px;
            text-align: left;
        }

        th {
            background: #e8eef8;
        }

        .total {
            text-align: right;
            margin-top: 25px;
            font-size: 16px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="center">
    <h2>UAS_NURYANAH</h2>
    <p>Sistem Informasi Penjualan Produk</p>
    <h3>BUKTI TRANSAKSI</h3>
</div>

<hr>

<p>
    Nomor Transaksi: {{ $transaction->transaction_code }}<br>
    Nama Pembeli: {{ $transaction->customer_name }}<br>
    Tanggal: {{ $transaction->created_at->format('d-m-Y H:i') }}
</p>

<table>
    <thead>
        <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>
    </thead>

    <tbody>
        @foreach($transaction->details as $item)
        <tr>
            <td>{{ $item->product_name }}</td>
            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
            <td>{{ $item->quantity }}</td>
            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="total">
    Total Pembayaran:
    Rp {{ number_format($transaction->total, 0, ',', '.') }}
</div>

<br><br>

<div class="center">
    <p>Terima kasih telah melakukan pembelian.</p>
    <b>UAS_NURYANAH</b>
</div>

</body>
</html>
