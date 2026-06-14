<?php


include "../config/koneksi.php";// Menginclude file koneksi database
@session_start();

// Check database connection
if (!$koneksi) {
     // Jika koneksi database gagal, hentikan eksekusi dan tampilkan error
    die("Database connection failed: " . mysqli_connect_error());
}

// Siapkan variabel untuk pesan
$error = '';// Variabel untuk menyimpan pesan error
$success = '';// Variabel untuk menyimpan pesan sukses

// PROSES LOGIN (sebelum output HTML)
if (isset($_POST['submit'])) {
      // Ambil dan bersihkan input dari form
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));// Username yang dibersihkan
    $password = mysqli_real_escape_string($koneksi, trim($_POST['password'])); // Password yang dibersihkan
    
    // Validate input
    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Username dan password tidak boleh kosong!";
    } else {
         // Cek di database
        $query = "SELECT * FROM user WHERE username = '$username' AND password = '$password'";
        $cek = mysqli_query($koneksi, $query);
        
        if (!$cek) {
            // Jika query error
            $_SESSION['error'] = "Database error: " . mysqli_error($koneksi);
        } elseif (mysqli_num_rows($cek) > 0) {
             // Login berhasil
            $data = mysqli_fetch_array($cek);
            
           // Simpan data user ke session
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['username'] = $data['username'];
            
             // Simpan data tambahan jika ada
            if (isset($data['nama_lengkap'])) {
                $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
            }
            if (isset($data['level'])) {
                $_SESSION['level'] = $data['level'];
            }
            
            // Set pesan sukses
            $_SESSION['success'] = "Login berhasil! Selamat datang, " . $data['username'];
            
            // Redirect ke halaman admin
            header("Location: admin.php");
            exit();  // Selalu exit setelah redirect
        } else {
            // Login gagal
            $_SESSION['error'] = "Username atau password salah!";
        }
    }
    
     // Reload halaman untuk menampilkan pesan error
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Ambil pesan error/sukses dari session
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']); // Hapus setelah dibaca
}

if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']); // Hapus setelah dibaca
}

// Debug mode (comment out in production)
// echo "<!-- Debug: Form submitted = " . (isset($_POST['submit']) ? 'YES' : 'NO') . " -->";
// echo "<!-- Debug: Connection status = " . ($koneksi ? 'OK' : 'FAILED') . " -->";

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="Sistem Antrian Praja Tampan - Admin Login">
    <meta name="author" content="Praja Tampan">
    <title>Admin Login - Sistem Antrian Rumah Sakit Texas</title>
    <link rel="shortcut icon" type="image/x-icon" href="../assets/app-assets/images/ico/favicon.ico">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }

        /* Decorative Background Elements */
        .bg-decoration {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
        }

        .circle1 {
            width: 400px;
            height: 400px;
            background: white;
            top: -150px;
            left: -150px;
            animation-delay: 0s;
        }

        .circle2 {
            width: 250px;
            height: 250px;
            background: white;
            bottom: -80px;
            right: -80px;
            animation-delay: 2s;
        }

        .circle3 {
            width: 180px;
            height: 180px;
            background: white;
            top: 50%;
            right: 10%;
            animation-delay: 4s;
        }

        .circle4 {
            width: 120px;
            height: 120px;
            background: white;
            bottom: 20%;
            left: 15%;
            animation-delay: 6s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-30px) rotate(180deg);
            }
        }

        /* Login Container */
        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 480px;
            padding: 20px;
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Glassmorphism Card */
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 55px 45px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.4);
        }

        /* Logo Section */
        .logo-section {
            text-align: center;
            margin-bottom: 45px;
        }

        .logo-placeholder {
            width: 90px;
            height: 90px;
            margin: 0 auto 25px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
            animation: pulse 2.5s infinite;
            transform-style: preserve-3d;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1) rotateY(0deg);
                box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
            }
            50% {
                transform: scale(1.05) rotateY(5deg);
                box-shadow: 0 15px 45px rgba(102, 126, 234, 0.7);
            }
        }

        .logo-placeholder svg {
            width: 45px;
            height: 45px;
            fill: white;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }

        .logo-text {
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 12px;
            letter-spacing: -1px;
        }

        .logo-subtitle {
            font-size: 15px;
            color: #7f8c8d;
            font-weight: 400;
            padding: 0 20px;
            line-height: 1.6;
        }

        /* Alert Messages */
        .alert {
            padding: 16px 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            font-size: 14px;
            display: flex;
            animation: slideDown 0.4s ease;
            align-items: center;
            gap: 12px;
            line-height: 1.5;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert.error {
            background: linear-gradient(135deg, #ffe5e5, #ffcccc);
            color: #c0392b;
            border: 1px solid #e74c3c;
        }

        .alert.success {
            background: linear-gradient(135deg, #e5f7ed, #d4edda);
            color: #27ae60;
            border: 1px solid #2ecc71;
        }

        .alert-icon {
            font-size: 22px;
            font-weight: bold;
            flex-shrink: 0;
        }

        /* Form Styling */
        .login-form {
            margin-top: 35px;
        }

        .form-group {
            position: relative;
            margin-bottom: 28px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 22px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            transition: all 0.3s ease;
            z-index: 1;
        }

        .input-icon svg {
            width: 22px;
            height: 22px;
        }

        .form-input {
            width: 100%;
            padding: 18px 22px 18px 58px;
            border: 2px solid #e8e8e8;
            border-radius: 16px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            background: white;
            color: #2c3e50;
            font-weight: 400;
        }

        .form-input::placeholder {
            color: transparent;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.12);
            transform: translateY(-2px);
        }

        .form-input:focus + .input-icon {
            color: #764ba2;
            transform: translateY(-50%) scale(1.15);
        }

        .form-input:focus ~ .floating-label,
        .form-input:not(:placeholder-shown) ~ .floating-label {
            top: -2px;
            left: 50px;
            font-size: 12px;
            color: #667eea;
            font-weight: 600;
        }

        /* Floating Labels */
        .floating-label {
            position: absolute;
            left: 58px;
            top: 50%;
            transform: translateY(-50%);
            color: #95a5a6;
            font-size: 15px;
            pointer-events: none;
            transition: all 0.3s ease;
            background: white;
            padding: 0 6px;
        }

        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 22px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #95a5a6;
            transition: all 0.3s ease;
            z-index: 2;
            padding: 5px;
            border-radius: 8px;
        }

        .password-toggle:hover {
            color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            transform: translateY(-50%) scale(1.1);
        }

        .password-toggle svg {
            width: 22px;
            height: 22px;
        }

        /* Remember Me */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .remember-me input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: #667eea;
            border-radius: 6px;
        }

        .remember-me label {
            font-size: 14px;
            color: #7f8c8d;
            cursor: pointer;
            user-select: none;
            font-weight: 500;
        }

        /* Login Button */
        .login-button {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            border-radius: 16px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .login-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
        }

        .login-button:active {
            transform: translateY(-1px);
        }

        .login-button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .login-button:active::before {
            width: 350px;
            height: 350px;
        }

        .button-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .button-icon svg {
            width: 20px;
            height: 20px;
        }

        /* Loading Spinner */
        .spinner {
            display: none;
            width: 22px;
            height: 22px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .login-button.loading .button-text {
            display: none;
        }

        .login-button.loading .button-icon {
            display: none;
        }

        .login-button.loading .spinner {
            display: block;
        }

        .login-button:disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }

        /* Footer */
        .login-footer {
            text-align: center;
            margin-top: 32px;
            padding-top: 28px;
            border-top: 1px solid #e8e8e8;
        }

        .footer-text {
            font-size: 13px;
            color: #95a5a6;
            line-height: 1.6;
        }

        .footer-brand {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-brand:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .footer-year {
            font-weight: 600;
            color: #7f8c8d;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .login-container {
                max-width: 90%;
            }

            .login-card {
                padding: 45px 35px;
                border-radius: 25px;
            }

            .logo-placeholder {
                width: 75px;
                height: 75px;
            }

            .logo-placeholder svg {
                width: 38px;
                height: 38px;
            }

            .logo-text {
                font-size: 28px;
            }

            .logo-subtitle {
                font-size: 14px;
            }

            .form-input {
                padding: 16px 20px 16px 54px;
                font-size: 14px;
            }

            .input-icon {
                left: 20px;
            }

            .input-icon svg {
                width: 20px;
                height: 20px;
            }

            .floating-label {
                left: 54px;
                font-size: 14px;
            }

            .password-toggle {
                right: 20px;
            }

            .password-toggle svg {
                width: 20px;
                height: 20px;
            }

            .login-button {
                padding: 16px;
                font-size: 15px;
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 40px 28px;
            }

            .circle1, .circle2, .circle3, .circle4 {
                display: none;
            }

            .logo-section {
                margin-bottom: 35px;
            }

            .form-group {
                margin-bottom: 24px;
            }
        }
    </style>
</head>
<body>
    <!-- Background Decorations -->
    <div class="bg-decoration circle1"></div>
    <div class="bg-decoration circle2"></div>
    <div class="bg-decoration circle3"></div>
    <div class="bg-decoration circle4"></div>

    <!-- Login Container -->
    <div class="login-container">
        <div class="login-card">
            <!-- Bagian logo -->
            <div class="logo-section">
                <div class="logo-placeholder">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                    </svg>
                </div>
                <h1 class="logo-text">Robust</h1>
                <p class="logo-subtitle">Sistem Antrian Rumah Sakit Texas</p>
            </div>

             <!-- Tampilkan pesan error dari PHP -->
            <?php if(!empty($error)): ?>
                <div class="alert error">
                    <span class="alert-icon">⚠️</span>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

             <!-- Tampilkan pesan sukses dari PHP -->
            <?php if(!empty($success)): ?>
                <div class="alert success">
                    <span class="alert-icon">✓</span>
                    <span><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form class="login-form" method="POST" action="" id="loginForm" autocomplete="off">
                <!-- Username Field -->
                <div class="form-group">
                    <div class="input-wrapper">
                        <input 
                            type="text" 
                            name="username" 
                            id="username" 
                            class="form-input" 
                            placeholder=" "
                            autocomplete="off"
                            required
                            aria-label="Username"
                            value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                        >
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                        </span>
                        <label class="floating-label">Masukan Username</label>
                    </div>
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <div class="input-wrapper">
                        <input 
                            type="password" 
                            name="password" 
                            id="password" 
                            class="form-input" 
                            placeholder=" "
                            autocomplete="off"
                            required
                            aria-label="Password"
                        >
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zM9 6c0-1.66 1.34-3 3-3s3 1.34 3 3v2H9V6zm9 14H6V10h12v10zm-6-3c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z"/>
                            </svg>
                        </span>
                        <label class="floating-label">Masukan Password</label>
                        <span class="password-toggle" id="togglePassword" title="Tampilkan/Sembunyikan Password">
                            <svg class="eye-icon" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                            </svg>
                        </span>
                    </div>
                </div>

                 <!-- Ingat saya -->
                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Ingat Saya</label>
                    </div>
                </div>

                <!-- Tombol login -->
                <button type="submit" name="submit" class="login-button" id="loginBtn">
                    <span class="button-content">
                        <span class="button-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M10 17l5-5-5-5v10z"/>
                            </svg>
                        </span>
                        <span class="button-text">Login</span>
                        <div class="spinner"></div>
                    </span>
                </button>
            </form>

            <!-- Footer -->
            <div class="login-footer">
                <p class="footer-text">
                    &copy; <span class="footer-year">2025</span> <a href="#" class="footer-brand">@_prajanugrah</a>. All rights reserved.
                </p>
            </div>
        </div>
    </div>

    <script>
        // Fungsi toggle password
        const togglePassword = document.getElementById('togglePassword');// Ambil elemen toggle
        const passwordInput = document.getElementById('password');// Ambil input password
        const eyeIcon = togglePassword.querySelector('.eye-icon');// Ambil icon mata

        // Event klik untuk toggle password
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            
            // Ubah icon berdasarkan visibilitas
            if (type === 'text') {
                eyeIcon.innerHTML = '<path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/>';// Icon mata tertutup password
            } else {
                eyeIcon.innerHTML = '<path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>'; // Icon mata terbuka
            }
        });

          // Handler submit form - tambah state loading
        const loginForm = document.getElementById('loginForm');// Ambil form
        const loginBtn = document.getElementById('loginBtn');// Ambil tombo
        const usernameInput = document.getElementById('username');// Ambil input username

        // Event submit form
        loginForm.addEventListener('submit', function(e) {
             // Cek jika field terisi
            if (usernameInput.value.trim() !== '' && passwordInput.value.trim() !== '') {
                // Tambah state loading
                loginBtn.classList.add('loading');
                loginBtn.disabled = true;
            }
              // Form akan submit normal ke PHP
        });

        // Ingat username dari localStorage
        const rememberCheckbox = document.getElementById('remember');// Ambil checkbox
        const savedUsername = localStorage.getItem('rememberedUsername');// Cek username tersimpan
        
        if (savedUsername) {
            usernameInput.value = savedUsername;
            rememberCheckbox.checked = true;
        }

            // Simpan username saat submit form
        loginForm.addEventListener('submit', function() {
            if (rememberCheckbox.checked && usernameInput.value.trim() !== '') {
                localStorage.setItem('rememberedUsername', usernameInput.value);// Simpan ke localStorage
            } else {
                localStorage.removeItem('rememberedUsername');// Hapus dari localStorage
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + K to focus username
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                usernameInput.focus();
            }
        });
 // Saat window selesai load
        window.addEventListener('load', function() {
    if (!usernameInput.value) {
        usernameInput.focus();
    } else if (!passwordInput.value) {
        passwordInput.focus();
    }
}); // ← wajib ada kurung tutup di sini