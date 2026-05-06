<?php
//Feb198405
class Database
{
    private static $host = "localhost";
    private static $db_name = "u778324865_koperasi";
    private static $username = "u778324865_koperasi";
    private static $password = "Feb198405";
    private static $conn;

    public static function getConnection()
    {
        self::$conn = null;

        try {
            // Set timezone agar perhitungan NOW() di MySQL sinkron dengan waktu lokal
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci, time_zone = '+07:00'"
            ];

            self::$conn = new PDO(
                "mysql:host=" . self::$host . ";dbname=" . self::$db_name,
                self::$username,
                self::$password,
                $options
            );
        } catch (PDOException $exception) {
            // Jika gagal konek, tampilkan pesan yang rapi
            die("<div style='padding:20px; border:2px solid red; font-family:sans-serif;'>
                    <h3 style='color:red;'>Koneksi Database Gagal</h3>
                    <p>Pesan Error: " . $exception->getMessage() . "</p>
                    <p>Pastikan MySQL Anda sudah menyala dan nama database <b>" . self::$db_name . "</b> sudah dibuat.</p>
                 </div>");
        }

        return self::$conn;
    }
}

// Inisialisasi variabel koneksi global
$db = Database::getConnection();