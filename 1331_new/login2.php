<?php
session_start();
include 'koneksi.php';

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

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password, $row['password'])){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = isset($row['role']) ? $row['role'] : 'user';

            if($_SESSION['role'] === 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: index.php");
            }
            exit;
        }
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CookBook 🍳</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background-color: #0f0500;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        /* ── Wrapper ── */
        .login-wrap {
            display: flex;
            width: 100%;
            max-width: 860px;
            min-height: 540px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 32px 80px rgba(0,0,0,0.55);
        }

        /* ══════════════════════════════
           LEFT PANEL
        ══════════════════════════════ */
        .login-left {
            flex: 1;
            background: #1a0800;
            padding: 2.5rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        /* Emoji wallpaper */
        .food-bg {
            position: absolute;
            inset: 0;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: repeat(5, 1fr);
            opacity: 0.10;
            font-size: 30px;
            pointer-events: none;
        }
        .food-bg span {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Gradient overlay */
        .left-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(220,70,0,0.55) 0%, rgba(15,3,0,0.88) 65%);
            pointer-events: none;
        }

        .left-content { position: relative; z-index: 2; }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.10);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 50px;
            padding: 6px 16px;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            width: fit-content;
        }
        .brand-badge i { color: #fb923c; font-size: 14px; }

        .left-headline {
            margin-top: 1.75rem;
            color: #fff;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.35;
        }
        .left-headline span { color: #fb923c; }

        .left-sub {
            margin-top: 0.5rem;
            color: rgba(255,255,255,0.50);
            font-size: 13px;
            line-height: 1.65;
        }

        /* Preview recipe cards */
        .recipe-cards { display: flex; flex-direction: column; gap: 10px; margin-top: 1.5rem; }

        .recipe-card {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 14px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .recipe-icon {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: rgba(251,146,60,0.18);
            display: flex; align-items: center; justify-content: center;
            color: #fb923c;
            font-size: 16px;
            flex-shrink: 0;
        }

        .recipe-title { color: #fff; font-size: 13px; font-weight: 600; }
        .recipe-meta  { color: rgba(255,255,255,0.40); font-size: 11px; margin-top: 2px; }

        /* Dot indicators */
        .step-dots { display: flex; gap: 5px; margin-top: 1.25rem; }
        .step-dots span {
            height: 3px; border-radius: 99px;
            background: rgba(255,255,255,0.25);
            transition: width 0.3s;
        }
        .step-dots span.active { background: #fb923c; width: 22px; }
        .step-dots span:not(.active) { width: 8px; }

        .left-footer {
            position: relative; z-index: 2;
            color: rgba(255,255,255,0.25);
            font-size: 11px;
        }

        /* ══════════════════════════════
           RIGHT PANEL
        ══════════════════════════════ */
        .login-right {
            width: 340px;
            flex-shrink: 0;
            background: #fff;
            padding: 2.75rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right-logo {
            width: 46px; height: 46px;
            background: #ea580c;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: 20px;
            margin-bottom: 1.25rem;
        }

        .right-title {
            font-size: 20px;
            font-weight: 700;
            color: #111;
        }
        .right-sub {
            font-size: 13px;
            color: #888;
            margin: 4px 0 1.75rem;
        }

        /* Error box */
        .error-box {
            background: #fff1f0;
            border: 1px solid #ffc9c9;
            color: #c0392b;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 1.1rem;
        }

        /* Form fields */
        .field-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            margin-bottom: 6px;
        }

        .field-wrap {
            position: relative;
            margin-bottom: 1.1rem;
        }

        .field-wrap .field-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #bbb;
            font-size: 14px;
            pointer-events: none;
        }

        .field-wrap input {
            width: 100%;
            padding: 10px 12px 10px 36px;
            border: 1.5px solid #eee;
            border-radius: 10px;
            font-size: 14px;
            background: #fafafa;
            color: #111;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }
        .field-wrap input:focus {
            border-color: #ea580c;
            background: #fff;
        }

        .btn-eye {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #bbb;
            font-size: 14px;
            padding: 4px;
            display: flex;
            align-items: center;
            transition: color 0.2s;
        }
        .btn-eye:hover { color: #555; }

        /* Submit button */
        .btn-login {
            width: 100%;
            background: #ea580c;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 11px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 0.4rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            letter-spacing: 0.03em;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-login:hover  { background: #c2410c; }
        .btn-login:active { transform: scale(0.98); }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 1.25rem 0;
            color: #ccc;
            font-size: 12px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #eee;
        }

        .register-link {
            text-align: center;
            font-size: 13px;
            color: #999;
        }
        .register-link a {
            color: #ea580c;
            font-weight: 700;
            text-decoration: none;
        }
        .register-link a:hover { text-decoration: underline; }

        /* ── Responsive ── */
        @media (max-width: 640px) {
            .login-left  { display: none; }
            .login-right { width: 100%; border-radius: 24px; }
        }
    </style>
</head>
<body>

<div class="login-wrap">

    <!-- ════════ LEFT PANEL ════════ -->
    <div class="login-left">
        <div class="food-bg" aria-hidden="true">
            <span>🍜</span><span>🥗</span><span>🍕</span><span>🥘</span>
            <span>🍣</span><span>🥩</span><span>🍲</span><span>🧁</span>
            <span>🥞</span><span>🍱</span><span>🌮</span><span>🍝</span>
            <span>🥐</span><span>🍛</span><span>🥧</span><span>🍜</span>
            <span>🫕</span><span>🥗</span><span>🍕</span><span>🧆</span>
        </div>
        <div class="left-overlay"></div>

        <div class="left-content">
            <div class="brand-badge">
                <i class="fas fa-utensils"></i>
                CookBook
            </div>
            <p class="left-headline">
                Temukan <span>resep terbaik</span><br>
                di setiap kesempatan
            </p>
            <p class="left-sub">
                Ribuan inspirasi masakan dari berbagai penjuru dunia,<br>
                siap hadir di meja makanmu.
            </p>

            <div class="recipe-cards">
                <div class="recipe-card">
                    <div class="recipe-icon"><i class="fas fa-fire-flame-curved"></i></div>
                    <div>
                        <div class="recipe-title">Rendang Daging Sapi</div>
                        <div class="recipe-meta">⏱ 3 jam &nbsp;·&nbsp; ⭐ 4.9 &nbsp;·&nbsp; Masakan Padang</div>
                    </div>
                </div>
                <div class="recipe-card">
                    <div class="recipe-icon"><i class="fas fa-leaf"></i></div>
                    <div>
                        <div class="recipe-title">Gado-Gado Spesial</div>
                        <div class="recipe-meta">⏱ 30 mnt &nbsp;·&nbsp; ⭐ 4.7 &nbsp;·&nbsp; Masakan Betawi</div>
                    </div>
                </div>
            </div>

            <div class="step-dots">
                <span class="active"></span>
                <span></span>
                <span></span>
            </div>
        </div>

        <div class="left-footer">© <?= date('Y') ?> Cari Resep Makananmu disini</div>
    </div>

    <!-- ════════ RIGHT PANEL ════════ -->
    <div class="login-right">
        <div class="right-logo">
            <i class="fas fa-utensils"></i>
        </div>
        <h1 class="right-title">Selamat datang!</h1>
        <p class="right-sub">Masuk untuk akses penuh ke semua resep</p>

        <?php if($error): ?>
        <div class="error-box">
            <i class="fas fa-circle-exclamation"></i>
            <span>Username atau password salah. Coba lagi!</span>
        </div>
        <?php endif; ?>

        <form action="" method="POST">
            <label class="field-label" for="username">Username</label>
            <div class="field-wrap">
                <i class="fas fa-user field-icon"></i>
                <input type="text" id="username" name="username"
                       placeholder="Masukkan username Anda"
                       value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                       required autocomplete="username">
            </div>

            <label class="field-label" for="password">Password</label>
            <div class="field-wrap">
                <i class="fas fa-lock field-icon"></i>
                <input type="password" id="password" name="password"
                       placeholder="Kata sandi Anda"
                       required autocomplete="current-password">
                <button type="button" class="btn-eye" id="togglePassword" aria-label="Tampilkan password">
                    <i class="fas fa-eye" id="eyeIcon"></i>
                </button>
            </div>

            <button type="submit" name="login" class="btn-login">
                <i class="fas fa-right-to-bracket"></i>
                Masuk Sekarang
            </button>
        </form>

        <div class="divider">atau</div>
        <p class="register-link">
            Belum punya akun? <a href="register.php">Daftar sekarang</a>
        </p>
    </div>

</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const pw   = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
        const show = pw.type === 'password';
        pw.type     = show ? 'text' : 'password';
        icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
        this.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    });
</script>

</body>
</html>