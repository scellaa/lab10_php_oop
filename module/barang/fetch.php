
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
    <div>
    <label for="search-barang">Cari Barang:</label>
    <input
        type="search"
        id="search-barang"
        placeholder="Cari nama atau kategori barang..."
        autocomplete="off"
    >
</div>

<p id="status-pencarian" aria-live="polite"></p>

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

<div id="pagination">
    <button type="button" id="btn-sebelumnya" disabled>
        Sebelumnya
    </button>

    <span id="info-halaman"></span>

    <button type="button" id="btn-berikutnya" disabled>
        Berikutnya
    </button>
</div>

<script>

// Mengambil elemen HTML
const loading = document.getElementById("loading");
const error = document.getElementById("error");
const empty = document.getElementById("empty");
const tabel = document.getElementById("tabel-barang");
const tbody = document.getElementById("data-barang");

const formBarang = document.getElementById("form-barang");
const pesanForm = document.getElementById("pesan-form");

const searchInput = document.getElementById("search-barang");
const statusPencarian = document.getElementById("status-pencarian");

const btnSebelumnya = document.getElementById("btn-sebelumnya");
const btnBerikutnya = document.getElementById("btn-berikutnya");
const infoHalaman = document.getElementById("info-halaman");

// Variabel pagination
let currentPage = 1;
let debounceTimer = null;

// =================================
// GET: Mengambil data barang
// =================================

async function tampilkanBarang(page = 1) {

    currentPage = page;

    tbody.replaceChildren();

    loading.hidden = false;
    error.hidden = true;
    empty.hidden = true;
    tabel.hidden = true;

    try {

        const params = new URLSearchParams({
            q: searchInput.value.trim(),
            page: String(currentPage)
        });

        const response = await fetch(
            `/lab10_php_oop/barang/api?${params}`
        );

        const hasil = await response.json();

        if (!response.ok || !hasil.status) {
            throw new Error(hasil.message || "Gagal mengambil data");
        }

        // Data dan informasi pagination
        const barangData = hasil.data.data;
        const pagination = hasil.data.pagination;

        currentPage = pagination.current_page;

        // Menampilkan jumlah data
        statusPencarian.textContent =
            `${pagination.total} data ditemukan.`;

        // Memeriksa data kosong
        if (barangData.length === 0) {
            empty.textContent = "Data barang tidak ditemukan.";
            empty.hidden = false;
            infoHalaman.textContent = "Tidak ada halaman";
            return;
        }

        // Menampilkan data barang
        barangData.forEach(barang => {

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

        // Mengatur tombol pagination
        btnSebelumnya.disabled = currentPage <= 1;

        btnBerikutnya.disabled =
            currentPage >= pagination.total_pages;

        infoHalaman.textContent =
            `Halaman ${currentPage} dari ${pagination.total_pages}`;

    } catch (err) {

        error.textContent = "Terjadi kesalahan: " + err.message;
        error.hidden = false;

        statusPencarian.textContent = "";
        infoHalaman.textContent = "";

        btnSebelumnya.disabled = true;
        btnBerikutnya.disabled = true;

    } finally {

        loading.hidden = true;

    }
}

// =================================
// SEARCH: Pencarian dengan Debounce
// =================================

searchInput.addEventListener("input", function() {

    clearTimeout(debounceTimer);

    debounceTimer = setTimeout(() => {
        tampilkanBarang(1);
    }, 350);

});

// =================================
// PAGINATION: Tombol halaman
// =================================

btnSebelumnya.addEventListener("click", function() {

    if (currentPage > 1) {
        tampilkanBarang(currentPage - 1);
    }

});

btnBerikutnya.addEventListener("click", function() {

    tampilkanBarang(currentPage + 1);

});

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

        formBarang.reset();

        // Kembali ke halaman pertama setelah menambah data
        await tampilkanBarang(1);

    
    } catch (err) {

        if (err.message === "Failed to fetch") {
            error.textContent = "Gagal memuat data. Periksa koneksi internet Anda, lalu coba kembali.";
        } else {
            error.textContent = "Terjadi kesalahan: " + err.message;
        }

        error.hidden = false;

    } finally {

        // Proses penyimpanan selesai

    }

});


// =================================
// Memuat data awal
// =================================

tampilkanBarang(1);

</script>
