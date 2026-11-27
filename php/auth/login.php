
<?php
session_start();

// Jika sudah login, langsung ke dashboard
if (!empty($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: ../dashboard.php");
    exit;
}

// Koneksi database
require_once __DIR__ . '/../koneksi.php';

$error = "";

// Membuat token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Validasi CSRF
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $csrfToken)) {
        $error = "Permintaan tidak valid. Silakan coba kembali.";
    } else {

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === "" || $password === "") {
            $error = "Username dan password wajib diisi.";
        } else {

            // Menggunakan prepared statement
            $stmt = mysqli_prepare(
                $conn,
                "SELECT id, username, password FROM users WHERE username = ? LIMIT 1"
            );

            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($result);

            if ($user && password_verify($password, $user['password'])) {

                // Memperbarui session ID setelah login
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['logged_in'] = true;

                // Memperbarui token CSRF
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                mysqli_stmt_close($stmt);

                header("Location: ../dashboard.php");
                exit;

            } else {
                $error = "Username atau password yang Anda masukkan salah.";
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin | HKBP Tiberias</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: #f4f6f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: #1c2b40;
        }

        .login-wrapper {
            width: 100%;
            max-width: 950px;
            min-height: 570px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(18, 35, 59, 0.12);
        }

        /* Panel kiri */
        .welcome-panel {
            position: relative;
            background: linear-gradient(
                145deg,
                #102b4e,
                #173e67 65%,
                #0c2340
            );
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .welcome-panel::before {
            content: "";
            position: absolute;
            width: 330px;
            height: 330px;
            border: 1px solid rgba(214, 177, 94, 0.25);
            border-radius: 50%;
            right: -140px;
            top: -100px;
        }

        .welcome-panel::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border: 1px solid rgba(214, 177, 94, 0.18);
            border-radius: 50%;
            right: -90px;
            top: -55px;
        }

        .church-label {
            position: relative;
            z-index: 1;
            color: #e2c27e;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
        }

        .welcome-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 39px;
            line-height: 1.25;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .welcome-content h1 span {
            color: #e2c27e;
        }

        .welcome-content p {
            color: #d5deea;
            font-size: 14px;
            line-height: 1.9;
            max-width: 340px;
        }

        .welcome-footer {
            position: relative;
            z-index: 1;
            color: #aebed0;
            font-size: 12px;
        }

        /* Panel kanan */
        .form-panel {
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 34px;
        }

        .form-heading .subtitle {
            color: #b18a43;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .form-heading h2 {
            color: #152d4b;
            font-size: 29px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .form-heading p {
            color: #7d8998;
            font-size: 13px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #34445a;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            height: 49px;
            padding: 0 15px;
            border: 1px solid #dce2e9;
            border-radius: 8px;
            background: #fbfcfe;
            font-family: inherit;
            font-size: 13px;
            color: #26384e;
            outline: none;
            transition: 0.25s;
        }

        .input-wrapper input:focus {
            border-color: #b18a43;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(177, 138, 67, 0.10);
        }

        .password-input {
            padding-right: 65px !important;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #718096;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .error-message {
            background: #fff1f0;
            border: 1px solid #ffd5d2;
            color: #b42318;
            padding: 12px 14px;
            border-radius: 7px;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .login-button {
            width: 100%;
            height: 49px;
            border: none;
            border-radius: 8px;
            background: #173e67;
            color: #ffffff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.25s;
            margin-top: 5px;
        }

        .login-button:hover {
            background: #102b4e;
            transform: translateY(-1px);
            box-shadow: 0 7px 16px rgba(23, 62, 103, 0.18);
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            color: #7d8998;
            font-size: 12px;
        }

        .register-link a {
            color: #173e67;
            font-weight: 700;
            text-decoration: none;
        }

        .register-link a:hover {
            color: #b18a43;
        }

        .form-bottom {
            text-align: center;
            margin-top: 40px;
            padding-top: 18px;
            border-top: 1px solid #edf0f3;
            color: #a0a9b5;
            font-size: 11px;
        }

        /* Responsive */
        @media (max-width: 720px) {
            .login-wrapper {
                max-width: 440px;
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .welcome-panel {
                min-height: 210px;
                padding: 28px 30px;
            }

            .welcome-content {
                margin-top: 30px;
            }

            .welcome-content h1 {
                font-size: 28px;
                margin-bottom: 10px;
            }

            .welcome-content p {
                font-size: 12px;
            }

            .welcome-footer {
                display: none;
            }

            .form-panel {
                padding: 38px 30px;
            }

            .form-heading h2 {
                font-size: 25px;
            }
        }

        @media (max-width: 380px) {
            body {
                padding: 12px;
            }

            .form-panel {
                padding: 30px 22px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- Panel sambutan -->
    <section class="welcome-panel">

        <div class="church-label">
            HKBP Tiberias
        </div>

        <div class="welcome-content">
            <h1>
                Selamat Datang<br>
                di <span>Panel Admin</span>
            </h1>

            <p>
                Kelola informasi, kegiatan, dan pelayanan
                gereja melalui sistem administrasi
                HKBP Tiberias.
            </p>
        </div>

        <div class="welcome-footer">
            © <?php echo date("Y"); ?> HKBP Tiberias
        </div>

    </section>

    <!-- Form login -->
    <main class="form-panel">

        <div class="form-heading">
            <div class="subtitle">Administrator Access</div>

            <h2>Masuk Akun</h2>

            <p>
                Silakan masukkan username dan password
                untuk mengakses halaman administrasi.
            </p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error-message" role="alert">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" autocomplete="on">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
            >

            <div class="form-group">
                <label for="username">Username</label>

                <div class="input-wrapper">
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukkan username"
                        value="<?php echo htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="input-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="password-input"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                    >
                        Lihat
                    </button>
                </div>
            </div>

            <button type="submit" class="login-button">
                Masuk ke Dashboard
            </button>

        </form>

        <div class="register-link">
            Belum punya akun?
            <a href="register.php">Daftar di sini</a>
        </div>

        <div class="form-bottom">
            Sistem Administrasi HKBP Tiberias
        </div>

    </main>

</div>

<script>
    const togglePassword = document.getElementById("togglePassword");
    const passwordInput = document.getElementById("password");

    togglePassword.addEventListener("click", function () {
        const isPassword = passwordInput.type === "password";

        passwordInput.type = isPassword ? "text" : "password";
        togglePassword.textContent = isPassword ? "Sembunyikan" : "Lihat";
    });
</script>

</body>
</html>
