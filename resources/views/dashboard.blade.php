
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/dashboard">
            UAS_NURYANAH
        </a>

        <form action="/logout" method="POST">
            @csrf

            <button class="btn btn-light" type="submit">
                Logout
            </button>
        </form>

    </div>
</nav>

<div class="container py-5">

    <div class="bg-white p-4 rounded shadow-sm">

        <h2 class="fw-bold">
            Dashboard Admin
        </h2>

        <p class="text-secondary">
            Selamat datang, {{ Auth::user()->name }}!
        </p>

        <hr>

        <h5>Menu Administrator</h5>

        <div class="row mt-4">

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Data Produk</h5>
                        <p>Kelola data produk.</p>
                        <a href="{{ route('admin.products.index') }}"
                            class="btn btn-primary">
                            Kelola Produk
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Transaksi</h5>
                        <p>Kelola data transaksi.</p>
                        <a href="{{ route('admin.transactions.index') }}"
                            class="btn btn-primary">
                            Lihat Transaksi
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Laporan</h5>
                        <p>Informasi penjualan produk.</p>
                        <a href="{{ route('admin.reports.index') }}"
                            class="btn btn-primary mt-2">
                            Lihat Laporan
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

</body>
</html>
