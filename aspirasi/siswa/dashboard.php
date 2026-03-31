<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../index.php");
    exit;
}

$nis = $_SESSION['nis'];

// Statistik milik siswa ini
$total    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as n FROM aspirasi WHERE nis = $nis"))['n'];
$menunggu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as n FROM aspirasi WHERE nis = $nis AND status='Menunggu'"))['n'];
$proses   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as n FROM aspirasi WHERE nis = $nis AND status='Proses'"))['n'];
$selesai  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as n FROM aspirasi WHERE nis = $nis AND status='Selesai'"))['n'];

// Aspirasi terbaru milik siswa ini (3 data)
$q = "SELECT a.*, k.ket_kategori FROM aspirasi a
      JOIN kategori k ON a.id_kategori = k.id_kategori
      WHERE a.nis = $nis
      ORDER BY a.tanggal_buat DESC
      LIMIT 3";
$recent = mysqli_query($conn, $q);
?>
<?php include 'header.php'; ?>

<!-- Selamat datang -->
<div style="background:linear-gradient(135deg,#f97316,#ea580c);border-radius:14px;padding:20px 24px;color:white;margin-bottom:16px;">
    <div style="font-size:18px;font-weight:800;">Halo, <?= htmlspecialchars(explode(' ', $_SESSION['nama'])[0]) ?>! 👋</div>
    <div style="font-size:13px;opacity:0.9;margin-top:4px;"><?= $_SESSION['kelas'] ?> • NIS: <?= $nis ?></div>
    <div style="margin-top:14px;">
        <a href="buat.php" style="background:white;color:var(--orange);padding:9px 20px;border-radius:8px;font-size:13px;font-weight:800;display:inline-block;">
            + Buat Aspirasi Baru
        </a>
    </div>
</div>

<!-- Statistik -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-num"><?= $total ?></div>
        <div class="stat-label">Total Aspirasi</div>
    </div>
    <div class="stat-card">
        <div class="stat-num" style="color:#d97706"><?= $menunggu ?></div>
        <div class="stat-label">Menunggu</div>
    </div>
    <div class="stat-card">
        <div class="stat-num" style="color:#2563eb"><?= $proses ?></div>
        <div class="stat-label">Diproses</div>
    </div>
    <div class="stat-card">
        <div class="stat-num" style="color:#16a34a"><?= $selesai ?></div>
        <div class="stat-label">Selesai</div>
    </div>
</div>

<!-- Aspirasi Terbaru -->
<div class="card">
    <div class="card-header">
        <span class="card-title">📋 Aspirasi Terbaru</span>
        <a href="histori.php" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (mysqli_num_rows($recent) == 0): ?>
        <div class="empty-state">
            <div class="icon">📭</div>
            <p>Belum ada aspirasi</p>
            <a href="buat.php" class="btn btn-primary btn-sm" style="margin-top:10px;">Buat Aspirasi Pertama</a>
        </div>
        <?php else: ?>
        <?php while ($row = mysqli_fetch_assoc($recent)): ?>
        <div style="padding:14px 18px;border-bottom:1px solid #f3f4f6;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px;">
                <div>
                    <span style="font-size:12px;font-weight:700;color:#6b7280;"><?= htmlspecialchars($row['ket_kategori']) ?></span>
                    <span style="margin:0 6px;color:#d1d5db;">•</span>
                    <span style="font-size:12px;color:#9ca3af;"><?= htmlspecialchars($row['lokasi']) ?></span>
                </div>
                <span class="badge badge-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></span>
            </div>
            <p style="font-size:13px;color:#374151;margin-bottom:8px;"><?= htmlspecialchars(strlen($row['ket'])>80?substr($row['ket'],0,80).'...':$row['ket']) ?></p>
            <?php if ($row['feedback']): ?>
            <div style="background:#fff7ed;padding:8px 12px;border-radius:6px;font-size:12px;color:#92400e;margin-bottom:8px;">
                💬 <strong>Umpan balik:</strong> <?= htmlspecialchars(strlen($row['feedback'])>60?substr($row['feedback'],0,60).'...':$row['feedback']) ?>
            </div>
            <?php endif; ?>
            <div style="font-size:11px;color:#9ca3af;">
                <?= date('d M Y, H:i', strtotime($row['tanggal_buat'])) ?> WIB
                <?php if ($row['tanggal_selesai']): ?>
                • ✅ Selesai: <?= date('d M Y, H:i', strtotime($row['tanggal_selesai'])) ?> WIB
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
