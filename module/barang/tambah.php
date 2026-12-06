<?php
$db = new Database();

$pesan = "";
$berhasil = false;

if (isset($_POST['submit'])) {
    $nama       = $_POST['nama'];
    $kategori   = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok       = $_POST['stok'];

    // Menyiapkan gambar
    $gambar = null;

    if (isset($_FILES['file_gambar']) &&
        $_FILES['file_gambar']['error'] === 0) {

        $filename = str_replace(
            " ",
            "_",
            basename($_FILES['file_gambar']['name'])
        );

        $tujuan = __DIR__ . "/../../gambar/" . $filename;

        if (move_uploaded_file($_FILES['file_gambar']['tmp_name'], $tujuan)) {
            $gambar = "gambar/" . $filename;
        } else {
            $pesan = "Gagal mengunggah gambar.";
        }
    }

    // Menyimpan data barang
    if ($pesan === "") {
        $hasil = $db->insertBarang(
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok,
            $gambar
        );

        if ($hasil) {
            $berhasil = true;
            $pesan = "Data barang berhasil ditambahkan.";
        } else {
            $pesan = "Data barang gagal ditambahkan.";
        }
    }
}

if ($berhasil) {
    echo "<h2>" . htmlspecialchars($pesan) . "</h2>";
    echo '<p><a href="/lab10_php_oop/barang/index">Kembali ke Data Barang</a></p>';
} else {
    if ($pesan !== "") {
        echo "<p>" . htmlspecialchars($pesan) . "</p>";
    }

    // Membuat form tambah barang
    $form = new Form("", "Simpan Barang");

    $form->addField("nama", "Nama Barang", "text", [], true);
    $form->addField("kategori", "Kategori", "text", [], true);
    $form->addField("harga_jual", "Harga Jual", "text", [], true);
    $form->addField("harga_beli", "Harga Beli", "text", [], true);
    $form->addField("stok", "Stok", "text", [], true);
    $form->addField("file_gambar", "Gambar", "file", [], true);

    $form->displayForm();
}

$db->close();
?>