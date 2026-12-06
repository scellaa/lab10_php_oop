
<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("proses.php", "Simpan Data");

// Input text
$form->addField(
    "nama",
    "Nama Lengkap",
    "text",
    [],
    true
);

$form->addField(
    "email",
    "Email",
    "text",
    [],
    true
);

// Input password
$form->addField(
    "pass",
    "Password",
    "password",
    [],
    true
);

// Input tanggal lahir
$form->addField(
    "tanggal_lahir",
    "Tanggal Lahir",
    "date",
    [],
    true
);

// Input radio
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], true);

// Input select dengan nilai default
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
], true, "Islam");

// Input checkbox
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Traveling" => "Traveling"
]);

// Input textarea dengan nilai default
$form->addField(
    "alamat",
    "Alamat Lengkap",
    "textarea",
    [],
    true,
    "Masukkan alamat lengkap Anda"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Mahasiswa</title>
</head>
<body>

<h2>Form Input Mahasiswa</h2>

<?php $form->displayForm(); ?>

</body>
</html>
