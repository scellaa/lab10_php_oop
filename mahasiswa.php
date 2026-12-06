
<?php

class Mahasiswa
{
    // 1. Property
    private $nim;
    private $nama;
    private $programStudi;

    // 2. Constructor
    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    // 3. Method untuk menampilkan data mahasiswa
    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    // 4. Method untuk mengubah program studi
    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

// 5. Membuat tiga object mahasiswa
$mahasiswa1 = new Mahasiswa("2024001", "Andi", "Informatika");
$mahasiswa2 = new Mahasiswa("2024002", "Budi", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("2024003", "Citra", "Manajemen Informatika");

// 6. Menampilkan data ketiga mahasiswa
echo "<h3>Mahasiswa 1</h3>";
$mahasiswa1->tampilkanData();

echo "<h3>Mahasiswa 2</h3>";
$mahasiswa2->tampilkanData();

echo "<h3>Mahasiswa 3</h3>";
$mahasiswa3->tampilkanData();

// 7. Mengubah program studi mahasiswa pertama
$mahasiswa1->ubahProgramStudi("Teknik Komputer");

// 8. Membuktikan object bersifat independen
echo "<hr>";
echo "<h3>Setelah Program Studi Mahasiswa 1 Diubah</h3>";

echo "<h3>Mahasiswa 1</h3>";
$mahasiswa1->tampilkanData();

echo "<h3>Mahasiswa 2</h3>";
$mahasiswa2->tampilkanData();

echo "<h3>Mahasiswa 3</h3>";
$mahasiswa3->tampilkanData();

?>
