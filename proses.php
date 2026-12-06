
<?php

// Memastikan data dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Akses tidak diizinkan. Silakan isi formulir terlebih dahulu.");
}

// Fungsi untuk mengamankan output HTML
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// Mengambil data dari form
$nama = $_POST["nama"] ?? "";
$email = $_POST["email"] ?? "";
$pass = $_POST["pass"] ?? "";
$tanggalLahir = $_POST["tanggal_lahir"] ?? "";
$jenisKelamin = $_POST["jenis_kelamin"] ?? "";
$agama = $_POST["agama"] ?? "";
$hobi = $_POST["hobi"] ?? [];
$alamat = $_POST["alamat"] ?? "";

// Memastikan hobi berbentuk array
if (!is_array($hobi)) {
    $hobi = [];
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Form Mahasiswa</title>
</head>
<body>

<h2>Data Mahasiswa Berhasil Diterima</h2>

<p><strong>Nama Lengkap:</strong> <?= e($nama); ?></p>

<p><strong>Email:</strong> <?= e($email); ?></p>

<p><strong>Password:</strong>
    <?= $pass !== "" ? "Password berhasil diterima (tidak ditampilkan)." : "Tidak diisi"; ?>
</p>

<p><strong>Tanggal Lahir:</strong> <?= e($tanggalLahir); ?></p>

<p><strong>Jenis Kelamin:</strong> <?= e($jenisKelamin); ?></p>

<p><strong>Agama:</strong> <?= e($agama); ?></p>

<p><strong>Hobi:</strong></p>

<ul>
    <?php foreach ($hobi as $item): ?>
        <li><?= e($item); ?></li>
    <?php endforeach; ?>
</ul>

<p><strong>Alamat Lengkap:</strong></p>

<p><?= nl2br(e($alamat)); ?></p>

<hr>

<a href="form_input.php">Kembali ke Form</a>

</body>
</html>
