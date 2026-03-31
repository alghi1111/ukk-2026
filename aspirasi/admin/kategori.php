<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$pesan = "";
$tipe_pesan = "success";

// Tambah kategori
if (isset($_POST['aksi']) && $_POST['aksi'] == 'tambah') {
    $ket = mysqli_real_escape_string($conn, trim($_POST['ket_kategori']));
    
    if ($ket == '') {
        $pesan = "Nama kategori tidak boleh kosong!";
        $tipe_pesan = "error";
    } else {
        $q = "INSERT INTO kategori (ket_kategori) VALUES ('$ket')";
        if (mysqli_query($conn, $q)) {
            $pesan = "Kategori '$ket' berhasil ditambahkan!";
        } else {
            $pesan = "Gagal menambahkan kategori!";
            $tipe_pesan = "error";
        }
    }
}

// Edit kategori
if (isset($_POST['aksi']) && $_POST['aksi'] == 'edit') {
    $id  = (int)$_POST['id_kategori'];
    $ket = mysqli_real_escape_string($conn, trim($_POST['ket_kategori']));
    
    if ($ket == '') {
        $pesan = "Nama kategori tidak boleh kosong!";
        $tipe_pesan = "error";
    } else {
        $q = "UPDATE kategori SET ket_kategori = '$ket' WHERE id_kategori = $id";
        if (mysqli_query($conn, $q)) {
            $pesan = "Kategori berhasil diperbarui!";
        } else {
            $pesan = "Gagal memperbarui kategori!";
            $tipe_pesan = "error";
        }
    }
}

// Hapus kategori
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    
    // Cek dulu apakah ada aspirasi yang pakai kategori ini
    $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as n FROM aspirasi WHERE id_kategori = $id"));
    
    if ($cek['n'] > 0) {
        $pesan = "Kategori tidak bisa dihapus karena masih digunakan oleh " . $cek['n'] . " aspirasi!";
        $tipe_pesan = "error";
    } else {
        mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = $id");
        $pesan = "Kategori berhasil dihapus!";
    }
}

// Ambil semua kategori
$list = mysqli_query($conn, "SELECT k.*, (SELECT COUNT(*) FROM aspirasi a WHERE a.id_kategori = k.id_kategori) as jumlah FROM kategori k ORDER BY k.ket_kategori");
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
            <span class="card-title">➕ Tambah Kategori</span>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <input type="hidden" name="aksi" value="tambah">
                <div class="form-group">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="ket_kategori" class="form-control" placeholder="Contoh: Kerusakan Kelas" maxlength="30">
                    <div style="font-size:11px;color:#6b7280;margin-top:3px;">Maksimal 30 karakter</div>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Tambah Kategori</button>
            </form>
        </div>
    </div>
    
    <!-- Daftar Kategori -->
    <div class="card" style="flex:1;min-width:280px;">
        <div class="card-header">
            <span class="card-title">🏷️ Daftar Kategori</span>
            <span style="font-size:12px;color:#6b7280;"><?= mysqli_num_rows($list) ?> kategori</span>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Aspirasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $no = 1; while ($k = mysqli_fetch_assoc($list)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($k['ket_kategori']) ?></strong></td>
                            <td>
                                <span class="badge" style="background:#fff7ed;color:#ea580c;"><?= $k['jumlah'] ?> aspirasi</span>
                            </td>
                            <td style="display:flex;gap:6px;">
                                <button onclick="bukaEdit(<?= $k['id_kategori'] ?>, '<?= htmlspecialchars($k['ket_kategori'], ENT_QUOTES) ?>')" class="btn btn-blue btn-sm">Edit</button>
                                <?php if ($k['jumlah'] == 0): ?>
                                <a href="kategori.php?hapus=<?= $k['id_kategori'] ?>" class="btn btn-red btn-sm" onclick="return konfirmasiHapus('Hapus kategori ini?')">Hapus</a>
                                <?php else: ?>
                                <button class="btn btn-sm" style="background:#e5e7eb;color:#9ca3af;cursor:not-allowed;" title="Tidak bisa dihapus, masih dipakai">Hapus</button>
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

<!-- Modal Edit -->
<div class="modal-overlay" id="modal-edit">
    <div class="modal-box">
        <div class="modal-header">
            <span class="modal-title">✏️ Edit Kategori</span>
            <span class="modal-close" onclick="closeModal('modal-edit')">✕</span>
        </div>
        <form method="POST" action="">
            <input type="hidden" name="aksi" value="edit">
            <input type="hidden" name="id_kategori" id="edit-id">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="ket_kategori" id="edit-nama" class="form-control" maxlength="30">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline btn-sm" onclick="closeModal('modal-edit')">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaEdit(id, nama) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-nama').value = nama;
    openModal('modal-edit');
}
</script>

<?php include 'footer.php'; ?>
