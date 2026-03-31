<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pesan = "";
$tipe_pesan = "success";

// Proses update status dan feedback
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status   = mysqli_real_escape_string($conn, $_POST['status']);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);

    // Ambil status lama sebelum update
    $q_lama = "SELECT status FROM aspirasi WHERE id_aspirasi = $id";
    $r_lama = mysqli_query($conn, $q_lama);
    $status_lama = 'Menunggu';
    if ($r_lama && mysqli_num_rows($r_lama) > 0) {
        $status_lama = mysqli_fetch_assoc($r_lama)['status'];
    }
    
    // Kalau status jadi Selesai, simpan waktu selesai
    $set_selesai = "";
    if ($status == 'Selesai') {
        $set_selesai = ", tanggal_selesai = NOW()";
    } elseif ($status != 'Selesai') {
        $set_selesai = ", tanggal_selesai = NULL";
    }
    
    $q = "UPDATE aspirasi SET status = '$status', feedback = '$feedback' $set_selesai WHERE id_aspirasi = $id";
    
    if (mysqli_query($conn, $q)) {
        // Catat log ke tabel input_aspirasi
        $catatan = mysqli_real_escape_string($conn, $feedback);
        $admin   = mysqli_real_escape_string($conn, $_SESSION['username'] ?? 'admin');
        $q_log   = "INSERT INTO input_aspirasi (id_aspirasi, status_lama, status_baru, catatan, diinput_oleh)
                    VALUES ($id, '$status_lama', '$status', '$catatan', '$admin')";
        mysqli_query($conn, $q_log);

        $pesan = "Aspirasi berhasil diperbarui!";
    } else {
        $pesan = "Gagal memperbarui data!";
        $tipe_pesan = "error";
    }
}

// Ambil riwayat log input_aspirasi
$q_log_list = "SELECT * FROM input_aspirasi WHERE id_aspirasi = $id ORDER BY tanggal_input DESC";
$log_list   = mysqli_query($conn, $q_log_list);

// Ambil data aspirasi
$q = "SELECT a.*, s.nama, s.kelas, k.ket_kategori 
      FROM aspirasi a
      JOIN siswa s ON a.nis = s.nis
      JOIN kategori k ON a.id_kategori = k.id_kategori
      WHERE a.id_aspirasi = $id";
$result = mysqli_query($conn, $q);

if (mysqli_num_rows($result) == 0) {
    header("Location: daftar.php");
    exit;
}

$row = mysqli_fetch_assoc($result);
?>
<?php include 'header.php'; ?>

<?php if ($pesan): ?>
<div class="alert alert-<?= $tipe_pesan ?>">
    <?= $tipe_pesan == 'success' ? '✅' : '❌' ?> <?= $pesan ?>
</div>
<?php endif; ?>

<div style="display:flex;gap:16px;flex-wrap:wrap;">

    <!-- Detail Aspirasi -->
    <div class="card" style="flex:1;min-width:280px;">
        <div class="card-header">
            <span class="card-title">📄 Detail Aspirasi #<?= $id ?></span>
            <span class="badge badge-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></span>
        </div>
        <div class="card-body">
            <table style="width:100%;font-size:13px;border:none;">
                <tr>
                    <td style="padding:6px 0;color:#6b7280;width:110px;">Nama Siswa</td>
                    <td style="padding:6px 0;font-weight:700;">: <?= htmlspecialchars($row['nama']) ?></td>
                </tr>
                <tr>
                    <td style="padding:6px 0;color:#6b7280;">Kelas</td>
                    <td style="padding:6px 0;">: <?= $row['kelas'] ?></td>
                </tr>
                <tr>
                    <td style="padding:6px 0;color:#6b7280;">NIS</td>
                    <td style="padding:6px 0;">: <?= $row['nis'] ?></td>
                </tr>
                <tr>
                    <td style="padding:6px 0;color:#6b7280;">Kategori</td>
                    <td style="padding:6px 0;">: <?= htmlspecialchars($row['ket_kategori']) ?></td>
                </tr>
                <tr>
                    <td style="padding:6px 0;color:#6b7280;">Lokasi</td>
                    <td style="padding:6px 0;">: <?= htmlspecialchars($row['lokasi']) ?></td>
                </tr>
                <tr>
                    <td style="padding:6px 0;color:#6b7280;">Tanggal Masuk</td>
                    <td style="padding:6px 0;">: <?= date('d M Y, H:i', strtotime($row['tanggal_buat'])) ?> WIB</td>
                </tr>
                <?php if ($row['tanggal_selesai']): ?>
                <tr>
                    <td style="padding:6px 0;color:#6b7280;">Selesai</td>
                    <td style="padding:6px 0;color:#16a34a;font-weight:700;">: <?= date('d M Y, H:i', strtotime($row['tanggal_selesai'])) ?> WIB</td>
                </tr>
                <?php endif; ?>
            </table>
            
            <div style="margin-top:14px;padding:12px;background:#f9fafb;border-radius:8px;">
                <div style="font-size:11px;font-weight:700;color:#6b7280;margin-bottom:6px;">KETERANGAN ASPIRASI</div>
                <p style="font-size:13px;line-height:1.6;"><?= nl2br(htmlspecialchars($row['ket'])) ?></p>
            </div>
            
            <?php if ($row['feedback']): ?>
            <div style="margin-top:12px;padding:12px;background:#fff7ed;border-radius:8px;border-left:3px solid #f97316;">
                <div style="font-size:11px;font-weight:700;color:#ea580c;margin-bottom:6px;">UMPAN BALIK ADMIN</div>
                <p style="font-size:13px;line-height:1.6;"><?= nl2br(htmlspecialchars($row['feedback'])) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Form Update -->
    <div class="card" style="flex:1;min-width:280px;">
        <div class="card-header">
            <span class="card-title">✏️ Perbarui Status & Umpan Balik</span>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Status Penyelesaian</label>
                    <select name="status" class="form-control">
                        <option value="Menunggu" <?= $row['status']=='Menunggu'?'selected':'' ?>>⏳ Menunggu</option>
                        <option value="Proses" <?= $row['status']=='Proses'?'selected':'' ?>>🔄 Sedang Diproses</option>
                        <option value="Selesai" <?= $row['status']=='Selesai'?'selected':'' ?>>✅ Selesai</option>
                    </select>
                    <div style="font-size:11px;color:#6b7280;margin-top:4px;">
                        * Waktu selesai otomatis tercatat saat status diubah ke "Selesai"
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Umpan Balik / Komentar Admin</label>
                    <textarea name="feedback" class="form-control" rows="5" placeholder="Tulis umpan balik untuk siswa..."><?= htmlspecialchars($row['feedback'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block">
                    💾 Simpan Perubahan
                </button>
            </form>
            
            <div style="margin-top:12px;">
                <a href="daftar.php" class="btn btn-outline btn-block">← Kembali ke Daftar</a>
            </div>
        </div>
    </div>
    
</div>

<!-- Riwayat Perubahan Status (input_aspirasi) -->
<div class="card" style="margin-top:16px;">
    <div class="card-header">
        <span class="card-title">🕒 Riwayat Perubahan Status</span>
        <span style="font-size:12px;color:#6b7280;"><?= mysqli_num_rows($log_list) ?> entri</span>
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (mysqli_num_rows($log_list) == 0): ?>
        <div class="empty-state" style="padding:30px;">
            <div class="icon">📋</div>
            <p>Belum ada riwayat perubahan status</p>
        </div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal & Waktu</th>
                        <th>Status Sebelum</th>
                        <th>Status Sesudah</th>
                        <th>Catatan / Umpan Balik</th>
                        <th>Diinput Oleh</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no = 1; while ($log = mysqli_fetch_assoc($log_list)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td style="font-size:12px;white-space:nowrap;"><?= date('d/m/Y H:i', strtotime($log['tanggal_input'])) ?></td>
                        <td><span class="badge badge-<?= strtolower($log['status_lama']) ?>"><?= $log['status_lama'] ?></span></td>
                        <td><span class="badge badge-<?= strtolower($log['status_baru']) ?>"><?= $log['status_baru'] ?></span></td>
                        <td style="max-width:250px;font-size:13px;">
                            <?= $log['catatan'] ? htmlspecialchars($log['catatan']) : '<span style="color:#9ca3af;">-</span>' ?>
                        </td>
                        <td style="font-size:13px;"><?= htmlspecialchars($log['diinput_oleh']) ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
