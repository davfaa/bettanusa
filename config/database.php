<?php
// Mendefinisikan host database (biasanya 'localhost' untuk server lokal)
$host = 'localhost';

// Nama database yang akan digunakan
$dbname = 'maroon_company';

// Username untuk mengakses database
$username = 'root';

// Password untuk mengakses database (kosong untuk server lokal default XAMPP)
$password = '';

try {
    // Membuat koneksi ke database menggunakan PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    // Mengatur mode error PDO agar menampilkan exception jika terjadi kesalahan
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Menangkap error jika koneksi ke database gagal dan menampilkan pesan error
    die("Database connection failed: " . $e->getMessage());
}
?>