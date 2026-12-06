
<?php

require_once __DIR__ . '/class/Database.php';

try {

    $db = new Database();

    // Mengambil seluruh data barang
    $barang = $db->getAllBarang();

    // Mencari data khusus pengujian
    $id = null;

    foreach ($barang as $row) {

        if ($row['nama'] === "Barang Uji Database - Updated") {
            $id = $row['id_barang'];
            break;
        }

    }

    if ($id === null) {

        echo "<h3>Data pengujian tidak ditemukan.</h3>";
        echo "Pastikan pengujian insert dan update sudah berhasil.";

    } else {

        // Mengambil data sebelum dihapus
        $data = $db->getBarangById($id);

        echo "<h3>Data Sebelum Dihapus</h3>";

        echo "ID: " . htmlspecialchars($data['id_barang']);
        echo "<br>Nama: " . htmlspecialchars($data['nama']);

        // Menghapus data barang pengujian
        $hasil = $db->deleteBarang($id);

        if ($hasil) {

            echo "<h3>Pengujian deleteBarang() berhasil!</h3>";
            echo "Data barang berhasil dihapus.";

        } else {

            echo "<h3>Gagal menghapus data barang.</h3>";

        }

        // Memeriksa apakah data benar-benar sudah terhapus
        $cek = $db->getBarangById($id);

        if ($cek === null) {

            echo "<p>Verifikasi: Data sudah tidak ditemukan.</p>";

        } else {

            echo "<p>Verifikasi: Data masih tersedia.</p>";

        }

    }

    // Menampilkan jumlah data setelah penghapusan
    $barang = $db->getAllBarang();

    echo "<h3>Jumlah Data Setelah Penghapusan</h3>";

    echo count($barang);

    $db->close();

} catch (Throwable $e) {

    echo "Terjadi kesalahan: "
        . htmlspecialchars($e->getMessage());

}

?>
