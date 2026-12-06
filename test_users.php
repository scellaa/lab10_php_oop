
<?php
require_once __DIR__ . '/class/Database.php';

$pesan = "";

try {
    $db = new Database();

    // Proses tambah pengguna
    if ($_SERVER["REQUEST_METHOD"] === "POST"
        && isset($_POST["tambah"])) {

        $nama = trim($_POST["nama"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = "Nama wajib diisi dan email harus valid.";
        } else {
            $hasil = $db->insertUser($nama, $email);

            $pesan = $hasil
                ? "Data pengguna berhasil ditambahkan."
                : "Data pengguna gagal ditambahkan.";
        }
    }

    // Proses hapus pengguna
    if ($_SERVER["REQUEST_METHOD"] === "POST"
        && isset($_POST["hapus"])) {

        $id = (int)($_POST["id"] ?? 0);

        if ($id > 0) {
            $hasil = $db->deleteUser($id);

            $pesan = $hasil
                ? "Data pengguna berhasil dihapus."
                : "Data pengguna gagal dihapus.";
        } else {
            $pesan = "ID pengguna tidak valid.";
        }
    }

    // Membaca seluruh data pengguna
    $users = $db->getAllUsers();

} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Terjadi kesalahan saat memproses database.";
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengujian Class Database</title>
</head>
<body>

<h2>Pengujian Class Database</h2>

<p><?= e($pesan); ?></p>

<h3>Tambah Pengguna</h3>

<form method="POST">
    <label>Nama:</label><br>
    <input type="text" name="nama" required>
    <br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required>
    <br><br>

    <button type="submit" name="tambah">
        Simpan Pengguna
    </button>
</form>

<hr>

<h3>Daftar Pengguna</h3>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>

    <?php if (!empty($users)): ?>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= e($user["id"]); ?></td>
                <td><?= e($user["nama"]); ?></td>
                <td><?= e($user["email"]); ?></td>
                <td>
                    <form method="POST">
                        <input
                            type="hidden"
                            name="id"
                            value="<?= e($user["id"]); ?>"
                        >

                        <button type="submit" name="hapus">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">Belum ada data pengguna.</td>
        </tr>
    <?php endif; ?>

</table>

</body>
</html>
