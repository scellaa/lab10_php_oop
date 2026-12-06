<?php
$db = new Database();

// Mengambil ID barang dari URL
$id = $_GET['id'] ?? '';

if ($id === '') {
    echo "<h2>ID barang tidak ditemukan.</h2>";
    echo '<p><a href="/lab10_php_oop/barang/index">Kembali</a></p>';
} else {
    // Menghapus data barang
    $hasil = $db->deleteBarang($id);

    if ($hasil) {
        echo "<h2>Data barang berhasil dihapus.</h2>";
    } else {
        echo "<h2>Data barang gagal dihapus.</h2>";
    }

    echo '<p><a href="/lab10_php_oop/barang/index">Kembali ke Data Barang</a></p>';
}

$db->close();
?>