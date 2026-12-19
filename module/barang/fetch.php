
<?php

// Membuat token CSRF jika belum tersedia
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

?>

<h2>Data Barang melalui Fetch API</h2>

<h3>Tambah Barang</h3>

<form id="form-barang">

    <!-- Token CSRF -->
    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
    >

    <p>
        <label>Nama Barang</label><br>
        <input type="text" name="nama" required>
    </p>

    <p>
        <label>Kategori</label><br>
        <input type="text" name="kategori" required>
    </p>

    <p>
        <label>Harga Jual</label><br>
        <input type="number" name="harga_jual" min="0" required>
    </p>

    <p>
        <label>Harga Beli</label><br>
        <input type="number" name="harga_beli" min="0" required>
    </p>

    <p>
        <label>Stok</label><br>
        <input type="number" name="stok" min="0" required>
    </p>

    <button type="submit">Simpan Barang</button>

</form>

<p id="pesan-form"></p>

<hr>

<h3>Daftar Barang</h3>

<p id="loading">Sedang memuat data barang...</p>

<p id="error" hidden></p>

<p id="empty" hidden>Belum ada data barang.</p>

<table border="1" cellpadding="8" cellspacing="0" id="tabel-barang" hidden>

    <thead>
        <tr>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Jual</th>
            <th>Harga Beli</th>
            <th>Stok</th>
        </tr>
    </thead>

    <tbody id="data-barang"></tbody>

</table>

<script>

// Mengambil elemen HTML
const loading = document.getElementById("loading");
const error = document.getElementById("error");
const empty = document.getElementById("empty");
const tabel = document.getElementById("tabel-barang");
const tbody = document.getElementById("data-barang");

const formBarang = document.getElementById("form-barang");
const pesanForm = document.getElementById("pesan-form");


// =================================
// GET: Mengambil data barang
// =================================

async function tampilkanBarang() {

    tbody.innerHTML = "";

    loading.hidden = false;
    error.hidden = true;
    empty.hidden = true;
    tabel.hidden = true;

    try {

        const response = await fetch("/lab10_php_oop/barang/api");

        const hasil = await response.json();

        if (!response.ok || !hasil.status) {
            throw new Error(hasil.message);
        }

        // Memeriksa data kosong
        if (hasil.data.length === 0) {
            empty.hidden = false;
            return;
        }

        // Menampilkan data barang
        hasil.data.forEach(barang => {

            const baris = document.createElement("tr");

            const kolom = [
                barang.nama,
                barang.kategori,
                barang.harga_jual,
                barang.harga_beli,
                barang.stok
            ];

            kolom.forEach(nilai => {

                const td = document.createElement("td");

                td.textContent = nilai ?? "";

                baris.appendChild(td);

            });

            tbody.appendChild(baris);

        });

        tabel.hidden = false;

    } catch (err) {

        error.textContent = err.message;
        error.hidden = false;

    } finally {

        loading.hidden = true;

    }
}


// =================================
// POST: Menambahkan barang
// =================================

formBarang.addEventListener("submit", async function(event) {

    event.preventDefault();

    const formData = new FormData(formBarang);

    pesanForm.textContent = "Sedang menyimpan data...";

    try {

        const response = await fetch("/lab10_php_oop/barang/api", {
            method: "POST",
            body: formData
        });

        const hasil = await response.json();

        if (!response.ok || !hasil.status) {
            throw new Error(hasil.message);
        }

        pesanForm.textContent = hasil.message;

        // Mengosongkan form
        formBarang.reset();

        // Memperbarui tabel
        await tampilkanBarang();

    } catch (err) {

        pesanForm.textContent = err.message;

    }

});


// Menjalankan GET ketika halaman dibuka
tampilkanBarang();

</script>
