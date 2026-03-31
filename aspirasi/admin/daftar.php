<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// Filter
$filter_status   = isset($_GET['status']) ? $_GET['status'] : '';
$filter_kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$filter_bulan    = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$filter_nis      = isset($_GET['nis']) ? trim($_GET['nis']) : '';

// Build query dengan filter
$where = "WHERE 1=1";
if ($filter_status != '')   $where .= " AND a.status = '" . mysqli_real_escape_string($conn, $filter_status) . "'";
if ($filter_kategori != '') $where .= " AND a.id_kategori = '" . mysqli_real_escape_string($conn, $filter_kategori) . "'";
if ($filter_bulan != '')    $where .= " AND DATE_FORMAT(a.tanggal_buat, '%Y-%m') = '" . mysqli_real_escape_string($conn, $filter_bulan) . "'";
if ($filter_nis != '')      $where .= " AND a.nis = '" . mysqli_real_escape_string($conn, $filter_nis) . "'";

$q = "SELECT a.*, s.nama, s.kelas, k.ket_kategori 
      FROM aspirasi a
      JOIN siswa s ON a.nis = s.nis
      JOIN kategori k ON a.id_kategori = k.id_kategori
      $where
      ORDER BY a.tanggal_buat DESC";

$result = mysqli_query($conn, $q);

// Ambil semua kategori untuk filter
$kategori_list = mysqli_query($conn, "SELECT * FROM kategori ORDER BY ket_kategori");
?>
<?php include 'header.php'; ?>

<div class="card" style="margin-bottom:16px;">
    <div class="card-header">
        <span class="card-title">📋 Semua Aspirasi</span>
        <span style="font-size:12px;color:#6b7280;"><?= mysqli_num_rows($result) ?> data ditemukan</span>
    </div>
    <div class="card-body" style="padding:14px 18px;">
        <form method="GET" action="">
            <div class="filter-bar" style="padding:0;box-shadow:none;background:transparent;margin-bottom:0;">
                <div class="filter-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="Menunggu" <?= $filter_status=='Menunggu'?'selected':'' ?>>Menunggu</option>
                        <option value="Proses" <?= $filter_status=='Proses'?'selected':'' ?>>Proses</option>
                        <option value="Selesai" <?= $filter_status=='Selesai'?'selected':'' ?>>Selesai</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Kategori</label>
                    <select name="kategori" class="form-control">
                        <option value="">Semua Kategori</option>
                        <?php mysqli_data_seek($kategori_list, 0); while ($k = mysqli_fetch_assoc($kategori_list)): ?>
                        <option value="<?= $k['id_kategori'] ?>" <?= $filter_kategori==$k['id_kategori']?'selected':'' ?>><?= htmlspecialchars($k['ket_kategori']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Bulan</label>
                    <input type="month" name="bulan" class="form-control" value="<?= $filter_bulan ?>">
                </div>
                <div class="filter-group">
                    <label>NIS Siswa</label>
                    <input type="text" name="nis" class="form-control" placeholder="Cari NIS..." value="<?= htmlspecialchars($filter_nis) ?>">
                </div>
                <div class="filter-group" style="justify-content:flex-end;">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary btn-sm">🔍 Filter</button>
                </div>
                <?php if ($filter_status || $filter_kategori || $filter_bulan || $filter_nis): ?>
                <div class="filter-group" style="justify-content:flex-end;">
                    <label>&nbsp;</label>
                    <a href="daftar.php" class="btn btn-outline btn-sm">✕ Reset</a>
                </div>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Siswa</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Tanggal Masuk</th>
                        <th>Selesai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                $no = 1;
                if (mysqli_num_rows($result) == 0): ?>
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <div class="icon">📭</div>
                                <p>Belum ada aspirasi sesuai filter</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <strong><?= htmlspecialchars($row['nama']) ?></strong><br>
                            <span style="font-size:11px;color:#6b7280;"><?= $row['kelas'] ?> | NIS: <?= $row['nis'] ?></span>
                        </td>
                        <td><?= htmlspecialchars($row['ket_kategori']) ?></td>
                        <td><?= htmlspecialchars($row['lokasi']) ?></td>
                        <td style="max-width:180px;">
                            <span title="<?= htmlspecialchars($row['ket']) ?>">
                                <?= htmlspecialchars(strlen($row['ket']) > 50 ? substr($row['ket'], 0, 50).'...' : $row['ket']) ?>
                            </span>
                        </td>
                        <td><span class="badge badge-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></span></td>
                        <td style="font-size:12px;white-space:nowrap;"><?= date('d/m/Y H:i', strtotime($row['tanggal_buat'])) ?></td>
                        <td style="font-size:12px;white-space:nowrap;">
                            <?= $row['tanggal_selesai'] ? date('d/m/Y H:i', strtotime($row['tanggal_selesai'])) : '<span style="color:#9ca3af;">-</span>' ?>
                        </td>
                        <td>
                            <a href="detail.php?id=<?= $row['id_aspirasi'] ?>" class="btn btn-primary btn-sm">Detail</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
