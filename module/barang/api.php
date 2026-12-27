
<?php

header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/../../class/Auth.php";

// Fungsi respons JSON
function kirimJSON($status, $pesan, $data = null, $kode = 200)
{
    http_response_code($kode);

    echo json_encode([
        "status" => $status,
        "message" => $pesan,
        "data" => $data
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

try {

    $db = new Database();
    $method = $_SERVER["REQUEST_METHOD"];

    // =====================================
    // GET: Mengambil seluruh data barang
    // =====================================
   if ($method === "GET") {

    $keyword = $_GET["q"] ?? "";
    $page = $_GET["page"] ?? 1;

    if (!is_string($keyword) || !is_scalar($page)) {
        kirimJSON(false, "Parameter tidak valid", null, 400);
    }

    // Tetap mendukung halaman lama yang mengambil seluruh data
    if (!isset($_GET["page"]) && !isset($_GET["q"])) {
        $barang = $db->getAllBarang();

        kirimJSON(true, "Data barang berhasil diambil", $barang);
    }

    $hasil = $db->getBarangPaginated(
        trim($keyword),
        (int) $page
    );

    kirimJSON(
        true,
        "Data barang berhasil diambil",
        $hasil
    );
}

    // =====================================
    // POST: Menambahkan barang
    // =====================================
    elseif ($method === "POST") {

        if (!Auth::check()) {
            kirimJSON(false, "Silakan login terlebih dahulu", null, 401);
        }

        $token = $_POST["csrf_token"] ?? "";

        if (
            empty($_SESSION["csrf_token"]) ||
            !hash_equals($_SESSION["csrf_token"], $token)
        ) {
            kirimJSON(false, "Token CSRF tidak valid", null, 403);
        }

        $nama = trim($_POST["nama"] ?? "");
        $kategori = trim($_POST["kategori"] ?? "");
        $harga_jual = $_POST["harga_jual"] ?? "";
        $harga_beli = $_POST["harga_beli"] ?? "";
        $stok = $_POST["stok"] ?? "";

        if (
            $nama === "" ||
            $kategori === "" ||
            $harga_jual === "" ||
            $harga_beli === "" ||
            $stok === ""
        ) {
            kirimJSON(false, "Semua kolom wajib diisi", null, 400);
        }

        if (
            !is_numeric($harga_jual) ||
            !is_numeric($harga_beli) ||
            !ctype_digit((string) $stok) ||
            (float) $harga_jual < 0 ||
            (float) $harga_beli < 0
        ) {
            kirimJSON(false, "Input angka tidak valid", null, 400);
        }

        $hasil = $db->insertBarang(
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok,
            null
        );

        if ($hasil) {
            kirimJSON(true, "Data barang berhasil ditambahkan", null, 201);
        }

        kirimJSON(false, "Gagal menambahkan barang", null, 500);
    }

    // =====================================
    // PUT, PATCH, DELETE
    // =====================================
    elseif (in_array($method, ["PUT", "PATCH", "DELETE"], true)) {

        // Memeriksa login
        if (!Auth::check()) {
            kirimJSON(false, "Silakan login terlebih dahulu", null, 401);
        }

        // Memeriksa CSRF dari header
        $token = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "";

        if (
            empty($_SESSION["csrf_token"]) ||
            !hash_equals($_SESSION["csrf_token"], $token)
        ) {
            kirimJSON(false, "Token CSRF tidak valid", null, 403);
        }

        // Membaca JSON dari request
        $input = json_decode(file_get_contents("php://input"), true);

        if (!is_array($input)) {
            kirimJSON(false, "Format JSON tidak valid", null, 400);
        }

        // Memeriksa ID barang
        $id = $input["id"] ?? "";

        if (!ctype_digit((string) $id) || (int) $id < 1) {
            kirimJSON(false, "ID barang tidak valid", null, 400);
        }

        $id = (int) $id;

        // Mencari barang berdasarkan ID
        $barang = $db->getBarangById($id);

        if (!$barang) {
            kirimJSON(false, "Data barang tidak ditemukan", null, 404);
        }

        // =================================
        // DELETE: Menghapus barang
        // =================================
        if ($method === "DELETE") {

            $hasil = $db->deleteBarang($id);

            if ($hasil) {
                kirimJSON(true, "Data barang berhasil dihapus");
            }

            kirimJSON(false, "Gagal menghapus barang", null, 500);
        }

        // =================================
        // PUT: Mengubah seluruh data
        // PATCH: Mengubah sebagian data
        // =================================

        $fields = [
            "nama",
            "kategori",
            "harga_jual",
            "harga_beli",
            "stok"
        ];

        if ($method === "PUT") {

            // PUT wajib mengirim semua kolom
            foreach ($fields as $field) {
                if (!isset($input[$field]) || $input[$field] === "") {
                    kirimJSON(false, "Kolom $field wajib diisi", null, 400);
                }
            }

        } else {

            // PATCH hanya mengubah kolom yang dikirim
            $adaField = false;

            foreach ($fields as $field) {
                if (array_key_exists($field, $input)) {
                    $adaField = true;
                    break;
                }
            }

            if (!$adaField) {
                kirimJSON(false, "Tidak ada data yang diubah", null, 400);
            }
        }

        // Menggabungkan data lama dan data baru
        $nama = array_key_exists("nama", $input)
            ? trim($input["nama"])
            : $barang["nama"];

        $kategori = array_key_exists("kategori", $input)
            ? trim($input["kategori"])
            : $barang["kategori"];

        $harga_jual = $input["harga_jual"] ?? $barang["harga_jual"];
        $harga_beli = $input["harga_beli"] ?? $barang["harga_beli"];
        $stok = $input["stok"] ?? $barang["stok"];

        // Validasi data
        if ($nama === "" || $kategori === "") {
            kirimJSON(false, "Nama dan kategori tidak boleh kosong", null, 400);
        }

        if (
            !is_numeric($harga_jual) ||
            !is_numeric($harga_beli) ||
            !ctype_digit((string) $stok) ||
            (float) $harga_jual < 0 ||
            (float) $harga_beli < 0
        ) {
            kirimJSON(false, "Input angka tidak valid", null, 400);
        }

        // Menjalankan update menggunakan prepared statement
        // Gambar lama tetap dipertahankan
        $hasil = $db->updateBarang(
            $id,
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok
        );

        if ($hasil) {
            kirimJSON(true, "Data barang berhasil diperbarui");
        }

        kirimJSON(false, "Gagal memperbarui barang", null, 500);
    }

    // =====================================
    // Metode tidak diizinkan
    // =====================================
    else {

        header("Allow: GET, POST, PUT, PATCH, DELETE");

        kirimJSON(
            false,
            "Metode request tidak diizinkan",
            null,
            405
        );
    }

} catch (Throwable $e) {

    error_log($e->getMessage());

    kirimJSON(
        false,
        "Terjadi kesalahan pada server",
        null,
        500
    );
}
