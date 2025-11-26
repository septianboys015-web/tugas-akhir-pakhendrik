<?php
// Mulai sesi untuk menyimpan status login pengguna
session_start();

// 1. KONEKSI KE DATABASE (Sesuaikan dengan kredensial database Anda)
$host = 'localhost';
$db   = 'nama_database_pos';
$user = 'username_db';
$pass = 'password_db';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}


// Cek apakah form sudah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data dari form dan bersihkan (sanitize)
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 2. AMBIL DATA PENGGUNA DARI DATABASE
    // Gunakan Prepared Statement untuk mencegah SQL Injection
    $stmt = $pdo->prepare("SELECT id, username, password_hash, role FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();

    // 3. VERIFIKASI
    if ($user) {
        // Verifikasi kata sandi yang dimasukkan dengan hash di database
        if (password_verify($password, $user['password_hash'])) {
            
            // Login Berhasil!
            
            // 4. BUAT SESI LOGIN
            $_SESSION['loggedin'] = TRUE;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; // Simpan peran (kasir/admin)
            
            // 5. ALIHKAN KE DASHBOARD/HALAMAN UTAMA
            header("location: index.php"); // Ganti dengan halaman dashboard Anda
            exit;
            
        } else {
            // Kata sandi salah
            $error_message = "Kombinasi pengguna dan kata sandi salah.";
        }
    } else {
        // Pengguna tidak ditemukan
        $error_message = "Kombinasi pengguna dan kata sandi salah.";
    }
}

// Jika ada error atau form belum disubmit, kembali ke halaman login (Anda bisa memasukkan logika error_message ke HTML di atas)
include('login.html'); // Tampilkan kembali halaman login dengan pesan error
?>