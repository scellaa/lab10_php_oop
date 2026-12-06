
<?php

// Mengambil data barang menggunakan class Database
$db = new Database();
$barang = $db->getAllBarang();

?>

<h2>Data Barang</h2>

<p>
    <a href="/lab10_php_oop/barang/tambah">Tambah Barang</a>
</p>

<table border="1" cellpadding="8" cellspacing="0">

    <thead>
        <tr>
            <th>Gambar</th>
            <th>Nama Barang</th>
            <th>Katagori</th>
            <th>Harga Jual</th>
            <th>Harga Beli</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

        <?php if (!empty($barang)): ?>

            <?php foreach ($barang as $row): ?>

                <tr>
                    <td>
                        <?php if (!empty($row['gambar'])): ?>
                            <img
                                src="/lab10_php_oop/<?= htmlspecialchars($row['gambar']) ?>"
                                width="100"
                                alt="<?= htmlspecialchars($row['nama']) ?>"
                            >
                        <?php endif; ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['nama']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['kategori']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['harga_jual']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['harga_beli']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['stok']) ?>
                    </td>

                    <td>
                        <a href="/lab10_php_oop/barang/ubah?id=<?= urlencode($row['id_barang']) ?>">Ubah</a>
                        |
                        <a href="/lab10_php_oop/barang/hapus?id=<?= urlencode($row['id_barang']) ?>"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">Belum ada data barang.</td>
            </tr>

        <?php endif; ?>

    </tbody>

</table>

<?php

$db->close();

?>
