<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa - Aspirasi Sekolah</title>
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
            <div class="avatar"><?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?></div>
            <div>
                <div style="font-weight:700;font-size:13px;"><?= htmlspecialchars($_SESSION['nama']) ?></div>
                <div style="font-size:11px;opacity:0.8;"><?= $_SESSION['kelas'] ?></div>
            </div>
        </div>
        <a href="../logout.php" class="btn-logout">Keluar</a>
    </div>
</div>

<!-- Clock Bar -->
<div class="clock-bar">
    <span id="realtime-clock">Memuat waktu...</span>
</div>

<!-- Nav Tab -->
<div style="background:white;border-bottom:1px solid #e5e7eb;padding:0 16px;">
    <div style="display:flex;gap:0;max-width:960px;margin:0 auto;">
        <a href="dashboard.php" style="padding:12px 18px;font-size:13px;font-weight:700;border-bottom:2px solid <?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'var(--orange)':'transparent' ?>;color:<?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'var(--orange)':'#6b7280' ?>;">🏠 Beranda</a>
        <a href="buat.php" style="padding:12px 18px;font-size:13px;font-weight:700;border-bottom:2px solid <?= basename($_SERVER['PHP_SELF'])=='buat.php'?'var(--orange)':'transparent' ?>;color:<?= basename($_SERVER['PHP_SELF'])=='buat.php'?'var(--orange)':'#6b7280' ?>;">✏️ Buat Aspirasi</a>
        <a href="histori.php" style="padding:12px 18px;font-size:13px;font-weight:700;border-bottom:2px solid <?= basename($_SERVER['PHP_SELF'])=='histori.php'?'var(--orange)':'transparent' ?>;color:<?= basename($_SERVER['PHP_SELF'])=='histori.php'?'var(--orange)':'#6b7280' ?>;">📋 Histori</a>
    </div>
</div>

<div class="container">
<div class="page-content">
