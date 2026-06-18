<?php
session_start();
require_once 'koneksi.php';

// Jika pemohon sudah login, langsung alihkan ke portal utama
if (isset($_SESSION['pemohon_login'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

// PROSES LOGIN
if (isset($_POST['login'])) {
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $password = $_POST['password'];

    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE nik = '$nik'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        // Pencocokan kata sandi biasa (plain-text)
        if ($password === $row['password']) {
            $_SESSION['pemohon_login'] = true;
            $_SESSION['pemohon_id'] = $row['id'];
            $_SESSION['pemohon_nik'] = $row['nik'];
            $_SESSION['pemohon_nama'] = $row['nama_lengkap'];
            header("Location: index.php");
            exit;
        }
    }
    $error = "NIK atau Kata Sandi salah!";
}

// PROSES REGISTRASI
if (isset($_POST['register'])) {
    $nik = mysqli_real_escape_string($koneksi, $_POST['reg_nik']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['reg_nama']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['reg_nohp']);
    $password = mysqli_real_escape_string($koneksi, $_POST['reg_password']);

    // Cek apakah NIK sudah pernah terdaftar
    $cek_nik = mysqli_query($koneksi, "SELECT id FROM users WHERE nik = '$nik'");
    if (mysqli_num_rows($cek_nik) > 0) {
        $error = "NIK tersebut sudah terdaftar! Silakan login.";
    } else {
        $query_reg = "INSERT INTO users (nik, password, nama_lengkap, no_hp) VALUES ('$nik', '$password', '$nama', '$no_hp')";
        if (mysqli_query($koneksi, $query_reg)) {
            $success = "Akun Anda berhasil dibuat! Silakan masuk.";
        } else {
            $error = "Gagal melakukan pendaftaran akun.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Layanan Mandiri - SI-DAPAT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-tr from-slate-900 via-blue-950 to-slate-900 min-h-screen flex items-center justify-center px-4 py-12">
    
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-slate-100">
        <!-- Header Portal -->
        <div class="bg-blue-600 p-8 text-center text-white relative">
            <div class="inline-flex items-center justify-center w-14 h-14 bg-white/10 rounded-2xl mb-3">
                <i class="fa-solid fa-users text-3xl"></i>
            </div>
            <h1 class="text-2xl font-bold">Portal Mandiri</h1>
            <p class="text-blue-100 text-xs mt-1">SI-DAPAT (Sistem Layanan Dokumen Cepat)</p>
        </div>

        <!-- Tab Toggle -->
        <div class="flex border-b border-slate-100 bg-slate-50">
            <button onclick="toggleForm('login')" id="btn-tab-login" class="flex-1 py-4 text-sm font-bold text-blue-600 border-b-2 border-blue-600 transition-all">
                <i class="fa-solid fa-right-to-bracket mr-1.5"></i> Masuk Log
            </button>
            <button onclick="toggleForm('register')" id="btn-tab-register" class="flex-1 py-4 text-sm font-bold text-slate-400 hover:text-slate-600 transition-all">
                <i class="fa-solid fa-user-plus mr-1.5"></i> Daftar Akun
            </button>
        </div>

        <div class="p-8">
            <!-- Alert Pesan Error / Sukses -->
            <?php if (!empty($error)): ?>
                <div class="mb-5 p-4 bg-red-50 border border-red-200 text-red-600 text-sm rounded-2xl flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-lg"></i>
                    <span><?= $error; ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="mb-5 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-2xl flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-lg"></i>
                    <span><?= $success; ?></span>
                </div>
            <?php endif; ?>

            <!-- FORM LOGIN PEMOHON -->
            <form id="form-login" action="" method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">NIK (16 Digit)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <i class="fa-solid fa-id-card"></i>
                        </span>
                        <input type="text" name="nik" required pattern="[0-9]{16}" maxlength="16"
                            class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-sm transition-all"
                            placeholder="Contoh: 1234567890123456">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" name="password" required
                            class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-sm transition-all"
                            placeholder="Masukkan kata sandi Anda">
                    </div>
                </div>

                <button type="submit" name="login"
                    class="w-full mt-6 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl transition-all shadow-lg shadow-blue-500/20">
                    Masuk ke Layanan
                </button>
            </form>

            <!-- FORM REGISTRASI AKUN BARU -->
            <form id="form-register" action="" method="POST" class="space-y-4 hidden">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">NIK (Nomor Induk Kependudukan)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <i class="fa-solid fa-id-card"></i>
                        </span>
                        <input type="text" name="reg_nik" required pattern="[0-9]{16}" maxlength="16"
                            class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-sm transition-all"
                            placeholder="Sesuai KTP / KK Asli">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap Sesuai Dokumen</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <input type="text" name="reg_nama" required
                            class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-sm transition-all"
                            placeholder="Contoh: Budi Hartono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nomor Handphone (WhatsApp Aktif)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <i class="fa-solid fa-phone"></i>
                        </span>
                        <input type="text" name="reg_nohp" required
                            class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-sm transition-all"
                            placeholder="Contoh: 08123456789">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Buat Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" name="reg_password" required
                            class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-sm transition-all"
                            placeholder="Kata sandi mudah diingat">
                    </div>
                </div>

                <button type="submit" name="register"
                    class="w-full mt-6 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-4 rounded-xl transition-all shadow-lg shadow-emerald-500/20">
                    Selesaikan Pendaftaran
                </button>
            </form>
        </div>
    </div>

    <script>
        function toggleForm(formType) {
            const loginForm = document.getElementById('form-login');
            const regForm = document.getElementById('form-register');
            const tabLogin = document.getElementById('btn-tab-login');
            const tabReg = document.getElementById('btn-tab-register');

            if (formType === 'login') {
                loginForm.classList.remove('hidden');
                regForm.classList.add('hidden');
                
                tabLogin.className = "flex-1 py-4 text-sm font-bold text-blue-600 border-b-2 border-blue-600 transition-all";
                tabReg.className = "flex-1 py-4 text-sm font-bold text-slate-400 hover:text-slate-600 transition-all";
            } else {
                loginForm.classList.add('hidden');
                regForm.classList.remove('hidden');

                tabLogin.className = "flex-1 py-4 text-sm font-bold text-slate-400 hover:text-slate-600 transition-all";
                tabReg.className = "flex-1 py-4 text-sm font-bold text-emerald-600 border-b-2 border-emerald-600 transition-all";
            }
        }
    </script>
</body>
</html>