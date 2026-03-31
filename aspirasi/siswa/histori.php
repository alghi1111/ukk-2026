<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../index.php");
    exit;
}

$nis = $_SESSION['nis'];

// Ambil semua aspirasi siswa ini
$q = "SELECT a.*, k.ket_kategori FROM aspirasi a
      JOIN kategori k ON a.id_kategori = k.id_kategori
      WHERE a.nis = $nis
      ORDER BY a.tanggal_buat DESC";
$result = mysqli_query($conn, $q);
?>
<?php include 'header.php'; ?>

<div class="card">
    <div class="card-header">
        <span class="card-title">📋 Histori Aspirasi Saya</span>
        <span style="font-size:12px;color:#6b7280;"><?= mysqli_num_rows($result) ?> aspirasi</span>
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (mysqli_num_rows($result) == 0): ?>
        <div class="empty-state">
            <div class="icon">📭</div>
            <p>Kamu belum pernah mengirim aspirasi</p>
            <a href="buat.php" class="btn btn-primary btn-sm" style="margin-top:10px;">Buat Aspirasi Sekarang</a>
        </div>
        <?php else: ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div style="padding:16px 18px;border-bottom:1px solid #f3f4f6;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px;">
                <div>
                    <span style="font-size:13px;font-weight:700;color:var(--dark);"><?= htmlspecialchars($row['ket_kategori']) ?></span>
                    <span style="margin:0 8px;color:#d1d5db;">•</span>
                    <span style="font-size:12px;color:#6b7280;">📍 <?= htmlspecialchars($row['lokasi']) ?></span>
                </div>
                <span class="badge badge-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></span>
            </div>
            
            <p style="font-size:13px;color:#374151;margin-bottom:10px;line-height:1.5;"><?= htmlspecialchars($row['ket']) ?></p>
            
            <!-- Progress bar -->
            <div style="margin-bottom:10px;">
                <div style="display:flex;gap:0;height:4px;border-radius:4px;overflow:hidden;background:#e5e7eb;">
                    <div style="width:<?= $row['status']=='Menunggu'?'33%':($row['status']=='Proses'?'66%':'100%') ?>;background:<?= $row['status']=='Selesai'?'#16a34a':'var(--orange)' ?>;transition:width 0.5s;"></div>
                </div>
                <div style="display:flex;justify-content:space-between;margin-top:4px;">
                    <span style="font-size:10px;color:<?= $row['status']!='Menunggu'||$row['status']?'var(--orange)':'#9ca3af' ?>;font-weight:700;">Diterima</span>
                    <span style="font-size:10px;color:<?= $row['status']=='Proses'||$row['status']=='Selesai'?'var(--orange)':'#9ca3af' ?>;font-weight:700;">Diproses</span>
                    <span style="font-size:10px;color:<?= $row['status']=='Selesai'?'#16a34a':'#9ca3af' ?>;font-weight:700;">Selesai</span>
                </div>
            </div>
            
            <?php if ($row['feedback']): ?>
            <div style="background:#fff7ed;border:1px solid #fed7aa;padding:10px 14px;border-radius:8px;margin-bottom:8px;">
                <div style="font-size:11px;font-weight:700;color:#ea580c;margin-bottom:4px;">💬 UMPAN BALIK ADMIN</div>
                <p style="font-size:13px;color:#92400e;line-height:1.5;"><?= nl2br(htmlspecialchars($row['feedback'])) ?></p>
            </div>
            <?php endif; ?>
            
            <div style="font-size:11px;color:#9ca3af;">
                📅 Dikirim: <?= date('d M Y, H:i', strtotime($row['tanggal_buat'])) ?> WIB
                <?php if ($row['tanggal_selesai']): ?>
                &nbsp;•&nbsp; ✅ Selesai: <?= date('d M Y, H:i', strtotime($row['tanggal_selesai'])) ?> WIB
                <?php endif; ?>
            </div>

            <!-- Riwayat input_aspirasi untuk aspirasi ini -->
            <?php
            $id_asp  = (int)$row['id_aspirasi'];
            $q_riwayat = "SELECT * FROM input_aspirasi WHERE id_aspirasi = $id_asp ORDER BY tanggal_input ASC";
            $riwayat   = mysqli_query($conn, $q_riwayat);
            if ($riwayat && mysqli_num_rows($riwayat) > 0): ?>
            <div style="margin-top:12px;">
                <div style="font-size:11px;font-weight:700;color:#6b7280;margin-bottom:6px;">🕒 RIWAYAT PERUBAHAN STATUS</div>
                <div style="border-left:2px solid #e5e7eb;padding-left:12px;display:flex;flex-direction:column;gap:8px;">
                    <?php while ($log = mysqli_fetch_assoc($riwayat)): ?>
                    <div style="position:relative;">
                        <div style="position:absolute;left:-17px;top:4px;width:8px;height:8px;border-radius:50%;background:<?= $log['status_baru']=='Selesai'?'#16a34a':($log['status_baru']=='Proses'?'var(--orange)':'#9ca3af') ?>;"></div>
                        <div style="font-size:11px;color:#9ca3af;"><?= date('d M Y, H:i', strtotime($log['tanggal_input'])) ?> WIB</div>
                        <div style="font-size:12px;color:#374151;margin-top:2px;">
                            Status berubah: <span class="badge badge-<?= strtolower($log['status_lama']) ?>" style="font-size:10px;"><?= $log['status_lama'] ?></span>
                            → <span class="badge badge-<?= strtolower($log['status_baru']) ?>" style="font-size:10px;"><?= $log['status_baru'] ?></span>
                        </div>
                        <?php if ($log['catatan']): ?>
                        <div style="font-size:12px;color:#6b7280;margin-top:2px;">💬 <?= htmlspecialchars($log['catatan']) ?></div>
                        <?php endif; ?>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
