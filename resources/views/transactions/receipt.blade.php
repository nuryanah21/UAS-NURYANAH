
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Transaksi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }

        .receipt {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            padding: 35px;
            border-radius: 10px;
        }

        @media print {
            body {
                background: white;
            }

            .receipt {
                margin: 0;
                max-width: 100%;
                box-shadow: none !important;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="receipt shadow">

        <div class="text-center mb-4">
            <h2 class="fw-bold">UAS_NURYANAH</h2>
            <p>Sistem Informasi Penjualan Produk</p>
            <h4 class="text-primary">BUKTI TRANSAKSI</h4>
        </div>

        <hr>

        <table class="table table-borderless">
            <tr>
                <td width="35%">Nomor Transaksi</td>
                <td>: {{ $transaction->transaction_code }}</td>
            </tr>

            <tr>
                <td>Nama Pembeli</td>
                <td>: {{ $transaction->customer_name }}</td>
            </tr>

            <tr>
                <td>Tanggal Transaksi</td>
                <td>: {{ $transaction->created_at->format('d-m-Y H:i') }}</td>
            </tr>
        </table>

        <hr>

        <h5 class="fw-bold mb-3">Detail Pembelian</h5>

        <div class="table-responsive">
            <table class="table table-bordered">

                <thead class="table-primary">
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

                        <td>
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </td>

                        <td>{{ $item->quantity }}</td>

                        <td>
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

        <div class="text-end mt-4">
            <h4 class="fw-bold">
                Total Pembayaran:
                <span class="text-primary">
                    Rp {{ number_format($transaction->total, 0, ',', '.') }}
                </span>
            </h4>
        </div>

        <hr>

        <div class="text-center mt-4">
            <p>Terima kasih telah melakukan pembelian.</p>
            <p class="fw-bold">Simpan bukti transaksi ini sebagai tanda pembayaran.</p>
        </div>

        <div class="d-flex justify-content-center gap-2 no-print mt-4">

            @if (request()->is('admin/transactions/*'))
    <a href="{{ route('admin.transactions.index') }}"
       class="btn btn-secondary">
        Kembali ke Riwayat Transaksi
    </a>
@else
    <a href="{{ route('home') }}"
       class="btn btn-secondary">
        Kembali ke Home
    </a>
@endif

            <button onclick="window.print()"
                    class="btn btn-primary">
                Cetak Bukti
            </button>

            <a href="/transactions/{{ $transaction->id }}/pdf"
               class="btn btn-success">
                Download PDF
            </a>

        </div>

    </div>

</div>

</body>
</html>
