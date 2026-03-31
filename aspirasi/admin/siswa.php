<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$pesan = "";
$tipe_pesan = "success";

// Tambah siswa
if (isset($_POST['aksi']) && $_POST['aksi'] == 'tambah') {
    $nis      = (int)$_POST['nis'];
    $nama     = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $kelas    = mysqli_real_escape_string($conn, trim($_POST['kelas']));
    $password = md5($_POST['password']);
    
    if ($nis == 0 || $nama == '' || $kelas == '' || $_POST['password'] == '') {
        $pesan = "Semua field wajib diisi!";
        $tipe_pesan = "error";
    } else {
        $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nis FROM siswa WHERE nis = $nis"));
        if ($cek) {
            $pesan = "NIS $nis sudah terdaftar!";
            $tipe_pesan = "error";
        } else {
            $q = "INSERT INTO siswa (nis, nama, kelas, password) VALUES ($nis, '$nama', '$kelas', '$password')";
            if (mysqli_query($conn, $q)) {
                $pesan = "Siswa $nama berhasil ditambahkan!";
            } else {
                $pesan = "Gagal menambahkan siswa!";
                $tipe_pesan = "error";
            }
        }
    }
}

// Hapus siswa
if (isset($_GET['hapus'])) {
    $nis = (int)$_GET['hapus'];
    $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as n FROM aspirasi WHERE nis = $nis"));
    if ($cek['n'] > 0) {
        $pesan = "Siswa tidak bisa dihapus karena punya " . $cek['n'] . " aspirasi!";
        $tipe_pesan = "error";
    } else {
        mysqli_query($conn, "DELETE FROM siswa WHERE nis = $nis");
        $pesan = "Siswa berhasil dihapus!";
    }
}

$list = mysqli_query($conn, "SELECT s.*, (SELECT COUNT(*) FROM aspirasi a WHERE a.nis = s.nis) as jumlah FROM siswa s ORDER BY s.nama");
?>
<?php include 'header.php'; ?>

<?php if ($pesan): ?>
<div class="alert alert-<?= $tipe_pesan ?>">
    <?= $tipe_pesan == 'success' ? '✅' : '❌' ?> <?= $pesan ?>
</div>
<?php endif; ?>

<div style="display:flex;gap:16px;flex-wrap:wrap;">
    
    <!-- Form Tambah -->
    <div class="card" style="width:280px;flex-shrink:0;">
        <div class="card-header">
            <span class="card-title">➕ Tambah Siswa</span>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <input type="hidden" name="aksi" value="tambah">
                <div class="form-group">
                    <label class="form-label">NIS (10 digit)</label>
                    <input type="number" name="nis" class="form-control" placeholder="Contoh: 1234567890" maxlength="10">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama siswa">
                </div>
                <div class="form-group">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="kelas" class="form-control" placeholder="Contoh: XII RPL 1">
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Password awal">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Tambah Siswa</button>
            </form>
        </div>
    </div>
    
    <!-- Daftar Siswa -->
    <div class="card" style="flex:1;min-width:280px;">
        <div class="card-header">
            <span class="card-title">🎓 Data Siswa</span>
            <span style="font-size:12px;color:#6b7280;"><?= mysqli_num_rows($list) ?> siswa</span>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Aspirasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $no = 1; while ($s = mysqli_fetch_assoc($list)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><code><?= $s['nis'] ?></code></td>
                            <td><strong><?= htmlspecialchars($s['nama']) ?></strong></td>
                            <td><?= $s['kelas'] ?></td>
                            <td>
                                <a href="daftar.php?nis=<?= $s['nis'] ?>" style="color:var(--orange);font-weight:700;"><?= $s['jumlah'] ?> aspirasi</a>
                            </td>
                            <td>
                                <?php if ($s['jumlah'] == 0): ?>
                                <a href="siswa.php?hapus=<?= $s['nis'] ?>" class="btn btn-red btn-sm" onclick="return konfirmasiHapus('Hapus siswa ini?')">Hapus</a>
                                <?php else: ?>
                                <span style="font-size:11px;color:#9ca3af;">Ada aspirasi</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
</div>

<?php include 'footer.php'; ?>
