<?php
session_start();
include 'koneksi.php';

// Kalau sudah login, langsung redirect
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: siswa/dashboard.php");
    }
    exit;
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $role = $_POST['role'];
    
    if ($role == 'admin') {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = md5($_POST['password-admin']);
        
        $query = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_assoc($result);
            $_SESSION['role'] = 'admin';
            $_SESSION['username'] = $data['username'];
            $_SESSION['id'] = $data['id'];
            header("Location: admin/dashboard.php");
            exit;
        } else {
            $pesan = "Username atau password salah!";
        }
        
    } else {
        $nis = mysqli_real_escape_string($conn, $_POST['nis']);
        $password = md5($_POST['password-siswa']);

        $query = "SELECT * FROM siswa WHERE nis = '$nis' AND password = '$password'";
        $result = mysqli_query($conn, $query);

        if (!$result) {
            die("Query Error: " . mysqli_error($conn));
        }

        if (mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_assoc($result);
            
            $_SESSION['role'] = 'siswa';
            $_SESSION['nis'] = $data['nis'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['kelas'] = $data['kelas'];
            
            header("Location: siswa/dashboard.php");
            exit;
        } else {
            $pesan = "NIS atau password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aspirasi Sekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .login-page { padding-top: 40px; align-items: flex-start; }
        @media(min-height:600px) { .login-page { align-items: center; padding-top: 0; } }
    </style>
</head>
<body>
<div class="login-page">
    <div class="login-box">
        <div class="login-header">
            <h2>Aspirasi Sekolah</h2>
            <p>Sampaikan aspirasimu, kami siap mendengar</p>
        </div>
        <div class="login-body">
            
            <?php if ($pesan): ?>
            <div class="alert alert-error">⚠️ <?= $pesan ?></div>
            <?php endif; ?>
            
            <!-- Tab Pilih Role -->
            <div class="role-tabs">
                <button type="button" class="role-tab active" id="tab-siswa" onclick="gantiRole('siswa')">
                     Siswa
                </button>
                <button type="button" class="role-tab" id="tab-admin" onclick="gantiRole('admin')">
                     Admin
                </button>
            </div>
            
            <form method="POST" action="">
                <input type="hidden" name="role" id="input-role" value="siswa">
                
                <!-- Form Siswa -->
                <div id="form-siswa">
                    <div class="form-group">
                        <label class="form-label">NIS (Nomor Induk Siswa)</label>
                        <input type="text" name="nis" id="nis" class="form-control" placeholder="Masukkan NIS kamu" maxlength="10">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password-siswa" class="form-control" placeholder="Password kamu" id="pass-siswa">
                    </div>
                </div>
                
                <!-- Form Admin (tersembunyi dulu) -->
                <div id="form-admin" style="display:none;">
                    <div class="form-group">
                        <label class="form-label">Username Admin</label>
                        <input type="text" name="username" class="form-control" placeholder="Username admin" id="username-admin">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password-admin" class="form-control" placeholder="Password admin" id="pass-admin">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    Masuk →
                </button>
            </form>
            
        </div>
    </div>
</div>

<script>
function gantiRole(role) {
    document.getElementById('input-role').value = role;
    
    if (role == 'siswa') {
        document.getElementById('tab-siswa').classList.add('active');
        document.getElementById('tab-admin').classList.remove('active');
        document.getElementById('form-siswa').style.display = 'block';
        document.getElementById('form-admin').style.display = 'none';
    } else {
        document.getElementById('tab-admin').classList.add('active');
        document.getElementById('tab-siswa').classList.remove('active');
        document.getElementById('form-admin').style.display = 'block';
        document.getElementById('form-siswa').style.display = 'none';
    }
}
</script>
</body>
</html>
