
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UAS Rekayasa Web</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            UAS_NURYANAH
        </a>

        <div class="ms-auto">
            <a href="/" class="btn btn-outline-light me-2">Home</a>

            <a href="/cart" class="btn btn-outline-light me-2">
                Keranjang
            </a>

            <a href="/login" class="btn btn-light">Login</a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="p-5 bg-white rounded shadow-sm mb-4">
        <h1 class="fw-bold">Selamat Datang!</h1>

        <p class="text-secondary">
            Sistem Informasi Penjualan Produk
        </p>

        <p>
            Silakan pilih produk yang ingin Anda beli.
        </p>
    </div>

    <h3 class="fw-bold mb-4">Daftar Produk</h3>

    <!-- Tempat menampilkan produk dari API -->
    <div class="row" id="daftar-produk">

        <div class="col-12 text-center">
            <p>Memuat produk...</p>
        </div>

    </div>

</div>

<script>

// Mengambil data produk dari API Laravel
document.addEventListener('DOMContentLoaded', function () {

    fetch('/api/products')
        .then(response => response.json())
        .then(result => {

            let produk = result.data;
            let html = '';

            produk.forEach(item => {

                html += `
                    <div class="col-md-4 mb-4">

                        <div class="card shadow-sm h-100">

                            <div class="card-body">

                                <h5 class="fw-bold">
                                    ${item.nama_produk}
                                </h5>

                                <p>${item.deskripsi ?? ''}</p>

                                <h6 class="text-primary fw-bold">
                                    Rp ${Number(item.harga).toLocaleString('id-ID')}
                                </h6>

                                <p>Stok: ${item.stok}</p>

                                <button
                                    class="btn btn-primary"
                                    onclick="tambahKeranjang(${item.id})">
                                    Tambah Keranjang
                                </button>

                            </div>

                        </div>

                    </div>
                `;
            });

            document.getElementById('daftar-produk')
                .innerHTML = html;

        })

        .catch(error => {

            document.getElementById('daftar-produk')
                .innerHTML = 'Gagal mengambil data produk.';

            console.error(error);

        });

});

// Tombol tambah keranjang sementara

function getCartKey() {
    let key = localStorage.getItem('cart_key');

    if (!key) {
        key = 'cart_' + crypto.randomUUID();
        localStorage.setItem('cart_key', key);
    }

    return key;
}

function tambahKeranjang(id) {

    fetch('/api/cart', {
        method: 'POST',

        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },

        body: JSON.stringify({
            cart_key: getCartKey(),
            product_id: id,
            quantity: 1
        })
    })

    .then(response => response.json())

    .then(result => {

        if (result.success) {
            alert('Produk berhasil ditambahkan ke keranjang!');
        } else {
            alert(result.message || 'Gagal menambahkan produk.');
        }

    })

    .catch(error => {
        console.error(error);
        alert('Terjadi kesalahan saat menambahkan produk.');
    });

}


</script>

</body>
</html>
