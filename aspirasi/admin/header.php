<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Aspirasi Sekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="navbar-brand">
        <div class="icon-brand">📣</div>
        Aspirasi Sekolah
    </div>
    <div class="navbar-right">
        <div class="user-info">
            <div class="avatar">A</div>
            <span><?= $_SESSION['username'] ?></span>
        </div>
        <a href="../logout.php" class="btn-logout">Keluar</a>
    </div>
</div>

<!-- Clock Bar -->
<div class="clock-bar">
    <span id="realtime-clock">Memuat waktu...</span>
</div>

<div class="admin-layout">
    <!-- Sidebar -->
    <div class="sidebar">
        <ul class="sidebar-menu">
            <li>
                <a href="dashboard.php" <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'class="active"' : '' ?>>
                    <span class="menu-icon">🏠</span> Dashboard
                </a>
            </li>
            <li>
                <a href="daftar.php" <?= basename($_SERVER['PHP_SELF']) == 'daftar.php' ? 'class="active"' : '' ?>>
                    <span class="menu-icon">📋</span> Semua Aspirasi
                </a>
            </li>
            <li>
                <a href="kategori.php" <?= basename($_SERVER['PHP_SELF']) == 'kategori.php' ? 'class="active"' : '' ?>>
                    <span class="menu-icon">🏷️</span> Kategori
                </a>
            </li>
            <li>
                <a href="siswa.php" <?= basename($_SERVER['PHP_SELF']) == 'siswa.php' ? 'class="active"' : '' ?>>
                    <span class="menu-icon">🎓</span> Data Siswa
                </a>
            </li>
        </ul>
    </div>

    <!-- Konten utama -->
    <div class="admin-main">
