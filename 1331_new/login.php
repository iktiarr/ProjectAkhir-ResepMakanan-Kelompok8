<?php
session_start();
include 'koneksi.php';

// Jika user sudah login, langsung alihkan ke index.php atau admin.php sesuai role
if(isset($_SESSION['login'])){
    if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$error = false;

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Menggunakan Prepared Statement agar jauh lebih aman dari SQL Injection
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        // Memverifikasi password input dengan hash bcrypt di database
        if(password_verify($password, $row['password'])){

            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            
            // Menyimpan data role dari database ke dalam Session secara akurat
            $_SESSION['role'] = isset($row['role']) ? $row['role'] : 'user';

            // Alur Pengalihan Halaman Pintar berdasarkan Role Akun
            if($_SESSION['role'] === 'admin') {
                header("Location: admin.php"); // Jika admin, masuk ke Dashboard Panel
            } else {
                header("Location: index.php"); // Jika user biasa, masuk ke Katalog Utama
            }
            exit;
        }
    }

    // Jika username tidak ada atau password salah, aktifkan status error
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CookBook 🍳</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #FDFBF7;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-orange-100/70 p-8 md:p-10 transition duration-300">
        
        <div class="text-center mb-8">
            <div class="inline-flex bg-gradient-to-tr from-red-500 to-orange-500 p-3 rounded-2xl text-white shadow-md shadow-orange-500/20 mb-3">
                <i class="fas fa-utensils text-xl"></i>
            </div>
            <h1 class="text-2xl font-black text-gray-900 tracking-tight">Selamat Datang Kembali</h1>
            <p class="text-xs text-gray-400 font-medium mt-1">Silakan masuk untuk mengakses resep rahasia dapur terbaik</p>
        </div>

        <?php if($error): ?>
        <div class="mb-5 bg-red-50 border border-red-100 text-red-600 text-xs font-bold px-4 py-3 rounded-xl flex items-center gap-2 animate-pulse">
            <i class="fas fa-exclamation-circle text-sm"></i>
            <span>Username atau password Anda salah. Silakan coba kembali!</span>
        </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-5">
            
            <div>
                <label for="username" class="block text-[11px] font-black text-gray-400 uppercase tracking-wider mb-2">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                        <i class="fas fa-user text-xs"></i>
                    </span>
                    <!-- PERBAIKAN: Menghapus backslash pada id -->
                    <input type="text" id="username" name="username" 
                           placeholder="Masukkan username akun Anda" 
                           value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                           required autocomplete="username"
                           class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-100 focus:border-orange-500 focus:bg-white rounded-2xl text-sm font-medium outline-none transition duration-200">
                </div>
            </div>

            <div>
                <label for="password" class="block text-[11px] font-black text-gray-400 uppercase tracking-wider mb-2">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                        <i class="fas fa-lock text-xs"></i>
                    </span>
                    <!-- PERBAIKAN: Menghapus backslash pada id -->
                    <input type="password" id="password" name="password" 
                           placeholder="Masukkan kata sandi Anda" 
                           required autocomplete="current-password"
                           class="w-full pl-11 pr-12 py-3 bg-gray-50 border border-gray-100 focus:border-orange-500 focus:bg-white rounded-2xl text-sm font-medium outline-none transition duration-200">
                    
                    <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-gray-600 outline-none">
                        <i class="fas fa-eye text-xs" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" name="login" 
                    class="w-full bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white font-black text-sm py-3.5 rounded-2xl shadow-lg shadow-orange-500/10 hover:shadow-orange-500/20 transform hover:-translate-y-0.5 duration-200 uppercase tracking-wider mt-2">
                Masuk Sekarang <i class="fas fa-sign-in-alt ml-1"></i>
            </button>
        </form>

        <p class="text-center text-xs text-gray-400 font-medium mt-8">
            Belum bergabung? <a href="register.php" class="text-orange-500 hover:text-orange-600 font-bold underline decoration-orange-200 decoration-2 underline-offset-4 transition">Daftar Akun Baru</a>
        </p>

    </div>

    <script>
        const togglePasswordButton = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePasswordButton.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Menggunakan toggle agar penulisan class icon jauh lebih rapi dan aman
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });
    </script>

</body>
</html>