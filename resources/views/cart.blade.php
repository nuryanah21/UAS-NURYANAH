
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a href="/" class="navbar-brand fw-bold">
            UAS_NURYANAH
        </a>

        <a href="/" class="btn btn-light">Kembali Belanja</a>
    </div>
</nav>

<div class="container py-5">

    <h2 class="fw-bold mb-4">Keranjang Belanja</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered align-middle">

                    <thead class="table-primary">
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="isi-keranjang">
                        <tr>
                            <td colspan="5" class="text-center">
                                Memuat keranjang...
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

            <div class="text-end mt-4">
                <h4>
                    Total:
                    <span class="text-primary" id="total">
                        Rp 0
                    </span>
                </h4>

                <button class="btn btn-success mt-2"
                        onclick="checkout()">
                    Checkout
                </button>
            </div>

        </div>
    </div>

</div>

<script>

function getCartKey() {
    return localStorage.getItem('cart_key');
}

function formatRupiah(angka) {
    return 'Rp ' + Number(angka).toLocaleString('id-ID');
}

// Menampilkan keranjang
function tampilKeranjang() {

    fetch('/api/cart?cart_key=' + encodeURIComponent(getCartKey() || ''), {
        headers: {
            'Accept': 'application/json'
        }
    })

    .then(response => response.json())

    .then(result => {

        let html = '';
        let total = 0;

        if (result.data.length === 0) {

            html = `
                <tr>
                    <td colspan="5" class="text-center">
                        Keranjang masih kosong.
                    </td>
                </tr>
            `;

        } else {

            result.data.forEach(item => {

                let harga = Number(item.product.harga);
                let subtotal = harga * item.quantity;

                total += subtotal;

                html += `
                    <tr>
                        <td>${item.product.nama_produk}</td>

                        <td>${formatRupiah(harga)}</td>

                        <td>
                            <input type="number"
                                class="form-control"
                                style="width:90px"
                                min="1"
                                max="${item.product.stok}"
                                value="${item.quantity}"
                                onchange="ubahJumlah(${item.id}, this.value)">
                        </td>

                        <td>${formatRupiah(subtotal)}</td>

                        <td>
                            <button class="btn btn-danger btn-sm"
                                onclick="hapusProduk(${item.id})">
                                Hapus
                            </button>
                        </td>
                    </tr>
                `;
            });

        }

        document.getElementById('isi-keranjang').innerHTML = html;

        document.getElementById('total').innerText =
            formatRupiah(total);

    })

    .catch(error => {
        console.error(error);
        document.getElementById('isi-keranjang').innerHTML =
            '<tr><td colspan="5">Gagal memuat keranjang.</td></tr>';
    });

}

// Mengubah jumlah produk
function ubahJumlah(id, jumlah) {

    fetch('/api/cart/' + id, {

        method: 'PUT',

        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },

        body: JSON.stringify({
            cart_key: getCartKey(),
            quantity: Number(jumlah)
        })

    })

    .then(response => response.json())

    .then(result => {

        if (!result.success) {
            alert(result.message || 'Gagal mengubah jumlah.');
        }

        tampilKeranjang();

    });

}

// Menghapus produk
function hapusProduk(id) {

    if (!confirm('Yakin ingin menghapus produk ini?')) {
        return;
    }

    fetch('/api/cart/' + id + '?cart_key=' +
        encodeURIComponent(getCartKey()), {

        method: 'DELETE',

        headers: {
            'Accept': 'application/json'
        }

    })

    .then(response => response.json())

    .then(result => {

        alert(result.message);

        tampilKeranjang();

    });

}


function checkout() {

    let nama = prompt('Masukkan nama pembeli:');

    if (!nama || !nama.trim()) {
        alert('Nama pembeli harus diisi.');
        return;
    }

    fetch('/api/checkout', {
        method: 'POST',

        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },

        body: JSON.stringify({
            cart_key: getCartKey(),
            customer_name: nama.trim()
        })
    })

    .then(response => response.json())

    .then(result => {

        if (result.success) {

            alert(
                'Transaksi berhasil!\nNomor: ' +
                result.data.transaction_code
            );

            window.location.href =
                '/transactions/' + result.data.id;

        } else {

            alert(result.message);

            tampilKeranjang();
        }

    })

    .catch(error => {
        console.error(error);
        alert('Terjadi kesalahan saat checkout.');
    });

}


document.addEventListener('DOMContentLoaded', tampilKeranjang);

</script>

</body>
</html>
