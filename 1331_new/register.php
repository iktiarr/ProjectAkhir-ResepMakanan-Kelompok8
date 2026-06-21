<?php
session_start();
include 'koneksi.php';

// Jika user sudah login, langsung alihkan ke index.php atau admin.php sesuai role
if (isset($_SESSION['login'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

// Cek variabel koneksi database otomatis
$db = isset($koneksi) ? $koneksi : (isset($conn) ? $conn : null);

$error = '';
$success = '';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($db, trim($_POST['username']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi input kosong
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error = "Semua bidang data wajib diisi!";
    } elseif ($password !== $confirm_password) {
        // Validasi password tidak cocok
        $error = "Konfirmasi password tidak sesuai!";
    } else {
        // Menggunakan Prepared Statement untuk mengecek apakah username sudah terdaftar
        $stmt_cek = mysqli_prepare($db, "SELECT username FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt_cek, "s", $username);
        mysqli_stmt_execute($stmt_cek);
        $result_cek = mysqli_stmt_get_result($stmt_cek);
        
        if (mysqli_num_rows($result_cek) > 0) {
            $error = "Username sudah digunakan, cari nama lain!";
        } else {
            // Enkripsi password menggunakan bcrypt agar aman dan cocok dengan password_verify() di login.php
            $password_hash = password_hash($password, PASSWORD_BCRYPT);

            // Masukkan data user baru ke database dengan default role = 'user'
            $query = "INSERT INTO users (username, password, role) VALUES (?, ?, 'user')";
            $stmt_insert = mysqli_prepare($db, $query);
            mysqli_stmt_bind_param($stmt_insert, "ss", $username, $password_hash);
            
            if (mysqli_stmt_execute($stmt_insert)) {
                $success = "Akun berhasil dibuat sebagai User! Silakan login.";
                // Otomatis redirect ke login setelah 2 detik
                header("Refresh: 2; url=login.php");
            } else {
                $error = "Gagal mendaftarkan akun, coba lagi nanti.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Akun - CookBook 🍳</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-[#FDFBF7] min-h-screen flex items-center justify-center p-6 antialiased">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl shadow-orange-900/5 border border-orange-100 p-8 relative overflow-hidden">
        <!-- Dekorasi Background Mini -->
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-orange-500/10 rounded-full blur-2xl"></div>
        <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-red-500/10 rounded-full blur-2xl"></div>

        <!-- Header Form -->
        <div class="text-center mb-8 relative z-10">
            <div class="inline-flex bg-gradient-to-tr from-red-500 to-orange-500 p-3 rounded-2xl text-white shadow-md shadow-orange-500/20 mb-3">
                <i class="fas fa-user-plus text-xl"></i>
            </div>
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">Daftar Akun Baru</h2>
            <p class="text-xs text-gray-400 font-medium mt-1">Bergabunglah dan racik resep terbaikmu di CookBook</p>
        </div>

        <!-- Notifikasi Pesan Error / Sukses -->
        <?php if (!empty($error)): ?>
            <div class="mb-5 p-4 bg-red-50 border border-red-200 text-red-600 rounded-2xl text-xs font-semibold flex items-center gap-2">
                <i class="fas fa-exclamation-circle text-sm"></i> <?= $error; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="mb-5 p-4 bg-emerald-50 border border-emerald-200 text-emerald-600 rounded-2xl text-xs font-semibold flex items-center gap-2">
                <i class="fas fa-check-circle text-sm"></i> <?= $success; ?>
            </div>
        <?php endif; ?>

        <!-- Form Registrasi -->
        <form action="" method="POST" class="space-y-5 relative z-10">
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400"><i class="far fa-user text-xs"></i></span>
                    <input type="text" name="username" placeholder="Masukkan nama pengguna"尊 required
                           class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-100 focus:border-orange-500 focus:bg-white rounded-2xl text-sm font-medium outline-none transition duration-200">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400"><i class="fas fa-lock text-xs"></i></span>
                    <input type="password" name="password" placeholder="Buat kata sandi baru" required
                           class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-100 focus:border-orange-500 focus:bg-white rounded-2xl text-sm font-medium outline-none transition duration-200">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Konfirmasi Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400"><i class="fas fa-shield-alt text-xs"></i></span>
                    <input type="password" name="confirm_password" placeholder="Ulangi kata sandi baru" required
                           class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-100 focus:border-orange-500 focus:bg-white rounded-2xl text-sm font-medium outline-none transition duration-200">
                </div>
            </div>

            <button type="submit" name="register"
                    class="w-full bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white font-black text-sm py-3.5 rounded-2xl shadow-lg shadow-orange-500/10 hover:shadow-orange-500/20 transform hover:-translate-y-0.5 duration-200 uppercase tracking-wider mt-2">
                Daftar Sekarang
            </button>
        </form>

        <!-- Navigasi balik ke Halaman Login -->
        <p class="text-center text-xs text-gray-400 font-medium mt-8 relative z-10">
            Sudah punya akun resmi? 
            <a href="login.php" class="text-orange-500 font-bold hover:underline ml-1">Masuk di sini</a>
        </p>
    </div>

</body>
</html>