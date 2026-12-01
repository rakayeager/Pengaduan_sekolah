<?php
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Petugas') {
    header("Location: login.html");
    exit;
}

$pesan = "";
if (isset($_POST['ubah_status'])) {
    $id     = $_POST['id'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE complaints SET status='$status' WHERE id='$id'");
    $pesan = "Status pengaduan berhasil diperbarui menjadi <b>" . htmlspecialchars($status) . "</b>!";
}

$semua_pengaduan = mysqli_query($conn, "
    SELECT c.*, u.nama AS nama_pelapor, k.nama_kategori 
    FROM complaints c 
    JOIN users u ON c.user_id = u.id 
    JOIN categories k ON c.category_id = k.id 
    ORDER BY c.id DESC
");

$daftar_pengaduan = [];
$count_baru = 0;
$count_proses = 0;
$count_selesai = 0;
while ($r = mysqli_fetch_assoc($semua_pengaduan)) {
    $daftar_pengaduan[] = $r;
    if ($r['status'] == 'Baru') $count_baru++;
    elseif ($r['status'] == 'Diproses') $count_proses++;
    elseif ($r['status'] == 'Selesai') $count_selesai++;
}
$total_adu = count($daftar_pengaduan);
$inisial = strtoupper(substr($_SESSION['nama'], 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas — Pengaduan Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/liquid-glass.css" rel="stylesheet">
</head>
<body>

<div class="liquid-bg" aria-hidden="true">
    <div class="liquid-orb liquid-orb-1"></div>
    <div class="liquid-orb liquid-orb-2"></div>
    <div class="liquid-orb liquid-orb-3"></div>
    <div class="liquid-orb liquid-orb-4"></div>
</div>

<div class="app-shell container py-3 py-md-4">
    <!-- Floating Liquid Glass Navbar -->
    <nav class="glass-navbar d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="brand-icon theme-emerald">
                <i class="bi bi-shield-check"></i>
            </div>
            <div>
                <div class="fw-bold" style="font-size: 1.02rem; letter-spacing: -0.01em;">Panel Petugas Layanan Sekolah</div>
                <div class="small" style="color: var(--text-muted); font-size: 0.78rem;">Penanganan Pengaduan &bull; SMK PGRI 2 Ponorogo</div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 ms-auto">
            <div class="d-none d-sm-flex align-items-center gap-2 pe-2">
                <span class="user-avatar" style="background: rgba(16, 185, 129, 0.16); color: #059669;"><?= htmlspecialchars($inisial) ?></span>
                <div class="lh-sm">
                    <div class="fw-bold small"><?= htmlspecialchars($_SESSION['nama']) ?></div>
                    <div style="font-size: 0.72rem; color: var(--text-muted);">Petugas</div>
                </div>
            </div>
            <button type="button" onclick="toggleLiquidTheme()" class="btn-glass" title="Ganti Tema">
                <i id="theme-icon" class="bi bi-moon-stars-fill"></i>
            </button>
            <a href="logout.php" class="btn-glass-danger">
                <i class="bi bi-box-arrow-right"></i>
                <span class="d-none d-sm-inline">Logout</span>
            </a>
        </div>
    </nav>

    <?php if ($pesan): ?>
        <div class="glass-alert glass-alert-success mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div><?= $pesan ?></div>
        </div>
    <?php endif; ?>

    <!-- Summary Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="bi bi-collection-fill"></i></div>
                <div>
                    <div class="stat-value"><?= $total_adu ?></div>
                    <div class="stat-label">Total Masuk</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon red"><i class="bi bi-bell-fill"></i></div>
                <div>
                    <div class="stat-value"><?= $count_baru ?></div>
                    <div class="stat-label">Perlu Tindakan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon amber"><i class="bi bi-arrow-repeat"></i></div>
                <div>
                    <div class="stat-value"><?= $count_proses ?></div>
                    <div class="stat-label">Sedang Diproses</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon green"><i class="bi bi-check2-circle"></i></div>
                <div>
                    <div class="stat-value"><?= $count_selesai ?></div>
                    <div class="stat-label">Selesai</div>
                </div>
            </div>
        </div>
    </div>

    <div class="glass-card p-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-list-check text-success fs-5"></i>
                <h5 class="fw-bold mb-0">Daftar Semua Pengaduan Masuk</h5>
            </div>
            <div class="position-relative" style="min-width: 240px;">
                <input type="text" id="search-petugas" class="glass-input ps-5 py-2" placeholder="Cari nomor, pelapor, judul..." style="font-size: 0.84rem;">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3" style="color: var(--text-muted); font-size: 0.85rem;"></i>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-3">
            <button type="button" class="filter-chip active" data-chip-filter="all">Semua (<?= $total_adu ?>)</button>
            <button type="button" class="filter-chip" data-chip-filter="Baru">Baru (<?= $count_baru ?>)</button>
            <button type="button" class="filter-chip" data-chip-filter="Diproses">Diproses (<?= $count_proses ?>)</button>
            <button type="button" class="filter-chip" data-chip-filter="Selesai">Selesai (<?= $count_selesai ?>)</button>
        </div>

        <div class="glass-table-wrap table-responsive">
            <table class="glass-table">
                <thead>
                    <tr>
                        <th>No. Pengaduan</th>
                        <th>Pelapor</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Judul &amp; Isi</th>
                        <th>Status Saat Ini</th>
                        <th style="min-width: 210px;">Ubah Status</th>
                    </tr>
                </thead>
                <tbody id="tbody-petugas">
                    <?php if ($total_adu === 0): ?>
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <div class="fw-semibold">Belum ada pengaduan masuk</div>
                                    <div class="small">Semua laporan dari pelapor akan muncul di sini.</div>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($daftar_pengaduan as $row): ?>
                        <?php
                            $pillClass = $row['status'] == 'Baru' ? 'pill-baru' : ($row['status'] == 'Diproses' ? 'pill-diproses' : 'pill-selesai');
                            $searchBlob = $row['nomor_pengaduan'] . ' ' . $row['nama_pelapor'] . ' ' . $row['nama_kategori'] . ' ' . $row['judul'] . ' ' . $row['isi'] . ' ' . $row['status'];
                        ?>
                        <tr data-searchable="<?= htmlspecialchars($searchBlob) ?>" data-filter="<?= htmlspecialchars($row['status']) ?>">
                            <td><span class="ticket-code"><?= htmlspecialchars($row['nomor_pengaduan']) ?></span></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($row['nama_pelapor']) ?></div>
                            </td>
                            <td class="text-nowrap small" style="color: var(--text-secondary);"><?= htmlspecialchars($row['tanggal']) ?></td>
                            <td><span class="small fw-semibold"><?= htmlspecialchars($row['nama_kategori']) ?></span></td>
                            <td>
                                <div class="fw-bold mb-1"><?= htmlspecialchars($row['judul']) ?></div>
                                <div class="small" style="color: var(--text-secondary); line-height: 1.45;"><?= nl2br(htmlspecialchars($row['isi'])) ?></div>
                            </td>
                            <td>
                                <span class="pill-badge <?= $pillClass ?>">
                                    <span class="pill-dot"></span>
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" class="d-flex align-items-center gap-2">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <select name="status" class="glass-select py-1 px-2" style="font-size: 0.82rem; border-radius: 10px !important;">
                                        <option value="Baru" <?= $row['status']=='Baru'?'selected':'' ?>>Baru</option>
                                        <option value="Diproses" <?= $row['status']=='Diproses'?'selected':'' ?>>Diproses</option>
                                        <option value="Selesai" <?= $row['status']=='Selesai'?'selected':'' ?>>Selesai</option>
                                    </select>
                                    <button type="submit" name="ubah_status" class="btn-liquid btn-liquid-emerald py-1 px-3" style="font-size: 0.8rem; border-radius: 10px;">
                                        <i class="bi bi-check2"></i>
                                        <span>Simpan</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <tr id="empty-filter-petugas" style="display: none;">
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-search"></i>
                                    <div class="fw-semibold">Tidak ada pengaduan yang cocok</div>
                                    <div class="small">Coba ubah kata kunci pencarian atau filter status.</div>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="assets/js/liquid-ui.js"></script>
<script>
    initTableFilter({
        searchInputId: 'search-petugas',
        tableBodyId: 'tbody-petugas',
        filterAttr: 'data-filter',
        emptyRowId: 'empty-filter-petugas'
    });
</script>
</body>
</html>
