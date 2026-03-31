<?php
session_start();
include '../koneksi.php';

// Cek login admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// Hitung statistik
$total      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as n FROM aspirasi"))['n'];
$menunggu   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as n FROM aspirasi WHERE status='Menunggu'"))['n'];
$proses     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as n FROM aspirasi WHERE status='Proses'"))['n'];
$selesai    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as n FROM aspirasi WHERE status='Selesai'"))['n'];

// Ambil aspirasi terbaru (5 data)
$q = "SELECT a.*, s.nama, s.kelas, k.ket_kategori 
      FROM aspirasi a
      JOIN siswa s ON a.nis = s.nis
      JOIN kategori k ON a.id_kategori = k.id_kategori
      ORDER BY a.tanggal_buat DESC
      LIMIT 5";
$recent = mysqli_query($conn, $q);
?>
<?php include 'header.php'; ?>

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

<div class="card">
    <div class="card-header">
        <span class="card-title">📋 Aspirasi Terbaru</span>
        <a href="daftar.php" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($recent) == 0): ?>
                    <tr><td colspan="6" style="text-align:center;padding:24px;color:#6b7280;">Belum ada aspirasi masuk</td></tr>
                <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($recent)): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($row['nama']) ?></strong><br>
                            <span style="font-size:11px;color:#6b7280;"><?= $row['kelas'] ?></span>
                        </td>
                        <td><?= htmlspecialchars($row['ket_kategori']) ?></td>
                        <td><?= htmlspecialchars($row['lokasi']) ?></td>
                        <td><span class="badge badge-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></span></td>
                        <td style="font-size:12px;"><?= date('d/m/Y H:i', strtotime($row['tanggal_buat'])) ?></td>
                        <td><a href="detail.php?id=<?= $row['id_aspirasi'] ?>" class="btn btn-primary btn-sm">Detail</a></td>
                    </tr>
                <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
