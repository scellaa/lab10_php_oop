<?php

class Auth
{
    // Apakah ada user yang sedang login?
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    // Mengambil data user dari session (atau null)
    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    // Wajib login, kalau belum diarahkan ke halaman login
    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: /lab10_php_oop/auth/login");
            exit;
        }
    }

    // Wajib punya role tertentu, kalau tidak ditolak dengan 403
    public static function requireRole($role)
    {
        self::requireLogin();

        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}