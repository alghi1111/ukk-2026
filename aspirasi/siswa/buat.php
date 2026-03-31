<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../index.php");
    exit;
}

$nis = $_SESSION['nis'];
$pesan = "";
$tipe_pesan = "success";

// Proses kirim aspirasi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_kategori = (int)$_POST['id_kategori'];
    $lokasi      = mysqli_real_escape_string($conn, trim($_POST['lokasi']));
    $ket         = mysqli_real_escape_string($conn, trim($_POST['ket']));
    
    if ($id_kategori == 0 || $lokasi == '' || $ket == '') {
        $pesan = "Semua field wajib diisi!";
        $tipe_pesan = "error";
    } else {
        $q = "INSERT INTO aspirasi (nis, id_kategori, lokasi, ket, status, tanggal_buat)
              VALUES ($nis, $id_kategori, '$lokasi', '$ket', 'Menunggu', NOW())";
        
        if (mysqli_query($conn, $q)) {
            $pesan = "Aspirasi kamu berhasil dikirim! Kami akan segera menindaklanjuti.";
            // Reset form setelah berhasil
        } else {
            $pesan = "Gagal mengirim aspirasi, coba lagi!";
            $tipe_pesan = "error";
        }
    }
}

// Ambil kategori
$kategori_list = mysqli_query($conn, "SELECT * FROM kategori ORDER BY ket_kategori");
?>
<?php include 'header.php'; ?>

<?php if ($pesan): ?>
<div class="alert alert-<?= $tipe_pesan ?>">
    <?= $tipe_pesan == 'success' ? '✅' : '❌' ?> <?= $pesan ?>
</div>
<?php endif; ?>

<div class="card" style="max-width:600px;margin:0 auto;">
    <div class="card-header">
        <span class="card-title">✏️ Form Aspirasi Siswa</span>
    </div>
    <div class="card-body">
        
        <!-- Info pengirim -->
        <div style="background:var(--orange-bg);border-radius:8px;padding:12px 16px;margin-bottom:18px;display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:16px;flex-shrink:0;">
                <?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?>
            </div>
            <div>
                <div style="font-weight:700;font-size:14px;"><?= htmlspecialchars($_SESSION['nama']) ?></div>
                <div style="font-size:12px;color:#6b7280;"><?= $_SESSION['kelas'] ?> • NIS: <?= $nis ?></div>
            </div>
        </div>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Kategori Pengaduan <span style="color:red">*</span></label>
                <select name="id_kategori" class="form-control">
                    <option value="">-- Pilih Kategori --</option>
                    <?php while ($k = mysqli_fetch_assoc($kategori_list)): ?>
                    <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['ket_kategori']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Lokasi / Tempat <span style="color:red">*</span></label>
                <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Kelas XII RPL 1, Toilet Lantai 2, Lab Komputer" maxlength="50">
                <div style="font-size:11px;color:#6b7280;margin-top:3px;">Tulis lokasi yang spesifik</div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Keterangan Pengaduan <span style="color:red">*</span></label>
                <textarea name="ket" class="form-control" rows="5" placeholder="Ceritakan masalah yang kamu temukan secara jelas dan lengkap..." maxlength="200" id="ket-input"></textarea>
                <div style="display:flex;justify-content:space-between;margin-top:3px;">
                    <span style="font-size:11px;color:#6b7280;">Jelaskan masalah secara detail</span>
                    <span style="font-size:11px;color:#6b7280;" id="counter">0/200</span>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">
                📤 Kirim Aspirasi
            </button>
        </form>
        
    </div>
</div>

<script>
var ketInput = document.getElementById('ket-input');
var counter  = document.getElementById('counter');

if (ketInput) {
    ketInput.addEventListener('input', function() {
        var len = this.value.length;
        counter.textContent = len + '/200';
        if (len > 180) {
            counter.style.color = '#dc2626';
        } else {
            counter.style.color = '#6b7280';
        }
    });
}
</script>

<?php include 'footer.php'; ?>
