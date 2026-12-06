<?php
$db = new Database();

$id = $_GET['id'] ?? '';
$barang = $db->getBarangById($id);

if (!$barang) {
    echo "<h2>Data barang tidak ditemukan.</h2>";
    echo '<p><a href="/lab10_php_oop/barang/index">Kembali</a></p>';
} else {

    $pesan = "";
    $berhasil = false;

    // Memproses perubahan data
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama       = $_POST['nama'];
        $kategori   = $_POST['kategori'];
        $harga_jual = $_POST['harga_jual'];
        $harga_beli = $_POST['harga_beli'];
        $stok       = $_POST['stok'];

        // Gambar tidak diubah jika tidak memilih file baru
        $gambar = null;

        if (isset($_FILES['file_gambar']) &&
            $_FILES['file_gambar']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['file_gambar']['error'] === UPLOAD_ERR_OK) {
                $filename = str_replace(
                    " ",
                    "_",
                    basename($_FILES['file_gambar']['name'])
                );

                $tujuan = __DIR__ . "/../../gambar/" . $filename;

                if (move_uploaded_file(
                    $_FILES['file_gambar']['tmp_name'],
                    $tujuan
                )) {
                    $gambar = "gambar/" . $filename;
                } else {
                    $pesan = "Gagal mengunggah gambar.";
                }
            } else {
                $pesan = "Terjadi kesalahan saat mengunggah gambar.";
            }
        }

        if ($pesan === "") {
            $hasil = $db->updateBarang(
                $id,
                $nama,
                $kategori,
                $harga_jual,
                $harga_beli,
                $stok,
                $gambar
            );

            if ($hasil) {
                $berhasil = true;
                $pesan = "Data barang berhasil diubah.";
            } else {
                $pesan = "Data barang gagal diubah.";
            }
        }

        // Mengambil kembali data terbaru
        $barang = $db->getBarangById($id);
    }

    if ($berhasil) {
        echo "<h2>" . htmlspecialchars($pesan) . "</h2>";
        echo '<p><a href="/lab10_php_oop/barang/index">Kembali ke Data Barang</a></p>';
    } else {
        if ($pesan !== "") {
            echo "<p>" . htmlspecialchars($pesan) . "</p>";
        }

        echo "<h2>Ubah Data Barang</h2>";

        // Menampilkan gambar saat ini
        if (!empty($barang['gambar'])) {
            echo '<p>Gambar saat ini:</p>';
            echo '<img src="/lab10_php_oop/'
                . htmlspecialchars($barang['gambar'])
                . '" width="100" alt="Gambar barang">';
        }

        // Membuat form ubah barang
        $form = new Form("?id=" . urlencode($id), "Simpan Perubahan");

        $form->addField(
            "nama",
            "Nama Barang",
            "text",
            [],
            true,
            $barang['nama']
        );

        $form->addField(
            "kategori",
            "Kategori",
            "text",
            [],
            true,
            $barang['kategori']
        );

        $form->addField(
            "harga_jual",
            "Harga Jual",
            "text",
            [],
            true,
            $barang['harga_jual']
        );

        $form->addField(
            "harga_beli",
            "Harga Beli",
            "text",
            [],
            true,
            $barang['harga_beli']
        );

        $form->addField(
            "stok",
            "Stok",
            "text",
            [],
            true,
            $barang['stok']
        );

        $form->addField(
            "file_gambar",
            "Ganti Gambar",
            "file"
        );

        $form->displayForm();
    }
}

$db->close();
?>