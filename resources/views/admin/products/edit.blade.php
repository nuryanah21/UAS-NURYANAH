
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a href="/dashboard" class="navbar-brand fw-bold">
            UAS_NURYANAH
        </a>

        <a href="{{ route('admin.products.index') }}"
           class="btn btn-light">
            Kembali
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-body p-4">

            <h2 class="fw-bold mb-4">Edit Produk</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <p class="mb-1">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.products.update', $product->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text"
                           name="nama_produk"
                           class="form-control"
                           value="{{ old('nama_produk', $product->nama_produk) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi"
                              class="form-control"
                              rows="4"
                              required>{{ old('deskripsi', $product->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number"
                           name="harga"
                           class="form-control"
                           min="0"
                           value="{{ old('harga', $product->harga) }}"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Stok</label>
                    <input type="number"
                           name="stok"
                           class="form-control"
                           min="0"
                           value="{{ old('stok', $product->stok) }}"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Produk
                </button>

                <a href="{{ route('admin.products.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
