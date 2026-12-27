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

    // Mengambil data barang dengan pagination dan pencarian
public function getBarangPaginated($keyword = "", $page = 1)
{
    $perPage = 3;
    $page = max(1, (int) $page);
    $like = "%" . $keyword . "%";

    // Hitung jumlah data yang sesuai dengan pencarian
    $stmt = $this->conn->prepare(
        "SELECT COUNT(*) AS total
         FROM data_barang
         WHERE nama LIKE ? OR kategori LIKE ?"
    );
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_assoc()["total"];
    $stmt->close();

    $totalPages = (int) ceil($total / $perPage);
    $page = min($page, max(1, $totalPages));
    $offset = ($page - 1) * $perPage;

    // Ambil maksimal 10 barang per halaman
    $stmt = $this->conn->prepare(
        "SELECT * FROM data_barang
         WHERE nama LIKE ? OR kategori LIKE ?
         ORDER BY id_barang DESC
         LIMIT ? OFFSET ?"
    );
    $stmt->bind_param("ssii", $like, $like, $perPage, $offset);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return [
        "data" => $data,
        "pagination" => [
            "current_page" => $page,
            "per_page" => $perPage,
            "total" => $total,
            "total_pages" => $totalPages
        ]
    ];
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