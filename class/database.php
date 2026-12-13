<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    // Menampilkan seluruh data barang
    public function getAllBarang()
    {
        $sql = "SELECT * FROM data_barang ORDER BY id_barang DESC";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil satu barang berdasarkan ID
    public function getBarangById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    // Menambahkan barang
    public function insertBarang(
        $nama,
        $kategori,
        $harga_jual,
        $harga_beli,
        $stok,
        $gambar
    ) {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang
            (nama, kategori, harga_jual, harga_beli, stok, gambar)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssddis",
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok,
            $gambar
        );

        return $stmt->execute();
    }

    // Mengubah barang
    public function updateBarang(
        $id,
        $nama,
        $kategori,
        $harga_jual,
        $harga_beli,
        $stok,
        $gambar = null
    ) {
        if ($gambar !== null) {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang SET
                nama = ?,
                kategori = ?,
                harga_jual = ?,
                harga_beli = ?,
                stok = ?,
                gambar = ?
                WHERE id_barang = ?"
            );

            $stmt->bind_param(
                "ssddisi",
                $nama,
                $kategori,
                $harga_jual,
                $harga_beli,
                $stok,
                $gambar,
                $id
            );
        } else {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang SET
                nama = ?,
                kategori = ?,
                harga_jual = ?,
                harga_beli = ?,
                stok = ?
                WHERE id_barang = ?"
            );

            $stmt->bind_param(
                "ssddii",
                $nama,
                $kategori,
                $harga_jual,
                $harga_beli,
                $stok,
                $id
            );
        }

        return $stmt->execute();
    }

    // Menghapus barang
    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // ===== PRAKTIKUM 11: AUTENTIKASI =====

    // Mencari user berdasarkan email (dipakai registrasi dan login)
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );

        if (!$stmt) {
            throw new RuntimeException("SQL error: " . $this->conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    // Menyimpan user baru. Role dikunci "user" di sini
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );

        if (!$stmt) {
            throw new RuntimeException("SQL error: " . $this->conn->error);
        }

        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);

        return $stmt->execute();
    }

    // Menutup koneksi database
    public function close()
    {
        $this->conn->close();
    }
}