<?php
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Pelapor') {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];
$pesan = "";

if (isset($_POST['kirim'])) {
    $category_id = $_POST['category_id'];
    $judul       = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi         = mysqli_real_escape_string($conn, $_POST['isi']);
    $tanggal     = date('Y-m-d');

    $hitung = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM complaints"))['total'] + 1;
    $nomor_pengaduan = "ADU-" . date('Ymd') . "-" . str_pad($hitung, 3, "0", STR_PAD_LEFT);

    $sql = "INSERT INTO complaints (nomor_pengaduan, user_id, category_id, judul, isi, tanggal, status) 
            VALUES ('$nomor_pengaduan', '$user_id', '$category_id', '$judul', '$isi', '$tanggal', 'Baru')";
    if (mysqli_query($conn, $sql)) {
        $pesan = "Pengaduan berhasil dikirim dengan Nomor: <b>$nomor_pengaduan</b>";
    }
}

$kategori = mysqli_query($conn, "SELECT * FROM categories");
$pengaduan_saya = mysqli_query($conn, "
    SELECT c.*, k.nama_kategori 
    FROM complaints c 
    JOIN categories k ON c.category_id = k.id 
    WHERE c.user_id = '$user_id' 
    ORDER BY c.id DESC
");

$daftar_pengaduan = [];
$count_baru = 0;
$count_proses = 0;
$count_selesai = 0;
while ($r = mysqli_fetch_assoc($pengaduan_saya)) {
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
    <title>Dashboard Pelapor — Pengaduan Sekolah</title>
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
            <div class="brand-icon theme-blue">
                <i class="bi bi-chat-square-heart-fill"></i>
            </div>
            <div>
                <div class="fw-bold" style="font-size: 1.02rem; letter-spacing: -0.01em;">Layanan Pengaduan Sekolah</div>
                <div class="small" style="color: var(--text-muted); font-size: 0.78rem;">Portal Pelapor &bull; SMK PGRI 2 Ponorogo</div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 ms-auto">
            <div class="d-none d-sm-flex align-items-center gap-2 pe-2">
                <span class="user-avatar"><?= htmlspecialchars($inisial) ?></span>
                <div class="lh-sm">
                    <div class="fw-bold small"><?= htmlspecialchars($_SESSION['nama']) ?></div>
                    <div style="font-size: 0.72rem; color: var(--text-muted);">Pelapor</div>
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
                <div class="stat-icon blue"><i class="bi bi-inboxes-fill"></i></div>
                <div>
                    <div class="stat-value"><?= $total_adu ?></div>
                    <div class="stat-label">Total Pengaduan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon red"><i class="bi bi-stars"></i></div>
                <div>
                    <div class="stat-value"><?= $count_baru ?></div>
                    <div class="stat-label">Menunggu (Baru)</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon amber"><i class="bi bi-hourglass-split"></i></div>
                <div>
                    <div class="stat-value"><?= $count_proses ?></div>
                    <div class="stat-label">Sedang Diproses</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon green"><i class="bi bi-patch-check-fill"></i></div>
                <div>
                    <div class="stat-value"><?= $count_selesai ?></div>
                    <div class="stat-label">Selesai</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        <!-- Form Buat Pengaduan -->
        <div class="col-lg-4">
            <div class="glass-card p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-pencil-square text-primary fs-5"></i>
                    <h5 class="fw-bold mb-0">Buat Pengaduan Baru</h5>
                </div>
                <p class="small mb-3" style="color: var(--text-muted);">Sampaikan keluhan, saran, atau kendala fasilitas sekolah dengan jelas.</p>

                <form method="POST">
                    <div class="mb-3">
                        <label for="category_id" class="glass-label">Kategori</label>
                        <select id="category_id" name="category_id" class="glass-select" required>
                            <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                                <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="judul" class="glass-label">Judul Pengaduan</label>
                        <input type="text" id="judul" name="judul" class="glass-input" placeholder="Contoh: Proyektor Kelas XII RPL Mati" required>
                    </div>
                    <div class="mb-4">
                        <label for="isi" class="glass-label">Isi Laporan</label>
                        <textarea id="isi" name="isi" rows="4" class="glass-textarea" placeholder="Jelaskan detail lokasi, kronologi, atau kendala yang dialami..." required></textarea>
                    </div>
                    <button type="submit" name="kirim" class="btn-liquid btn-liquid-blue w-100">
                        <i class="bi bi-send-fill"></i>
                        <span>Kirim Pengaduan</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Riwayat Pengaduan -->
        <div class="col-lg-8">
            <div class="glass-card p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-clock-history text-primary fs-5"></i>
                        <h5 class="fw-bold mb-0">Riwayat Pengaduan Saya</h5>
                    </div>
                    <div class="position-relative" style="min-width: 220px;">
                        <input type="text" id="search-pelapor" class="glass-input ps-5 py-2" placeholder="Cari nomor, judul, kategori..." style="font-size: 0.84rem;">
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
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Judul &amp; Isi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-pelapor">
                            <?php if ($total_adu === 0): ?>
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i class="bi bi-inbox"></i>
                                            <div class="fw-semibold">Belum ada pengaduan</div>
                                            <div class="small">Gunakan formulir di samping untuk membuat pengaduan pertama Anda.</div>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($daftar_pengaduan as $row): ?>
                                <?php
                                    $pillClass = $row['status'] == 'Baru' ? 'pill-baru' : ($row['status'] == 'Diproses' ? 'pill-diproses' : 'pill-selesai');
                                    $searchBlob = $row['nomor_pengaduan'] . ' ' . $row['nama_kategori'] . ' ' . $row['judul'] . ' ' . $row['isi'] . ' ' . $row['status'];
                                ?>
                                <tr data-searchable="<?= htmlspecialchars($searchBlob) ?>" data-filter="<?= htmlspecialchars($row['status']) ?>">
                                    <td><span class="ticket-code"><?= htmlspecialchars($row['nomor_pengaduan']) ?></span></td>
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
                                </tr>
                                <?php endforeach; ?>
                                <tr id="empty-filter-pelapor" style="display: none;">
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i class="bi bi-search"></i>
                                            <div class="fw-semibold">Tidak ada hasil yang cocok</div>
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
    </div>
</div>

<script src="assets/js/liquid-ui.js"></script>
<script>
    initTableFilter({
        searchInputId: 'search-pelapor',
        tableBodyId: 'tbody-pelapor',
        filterAttr: 'data-filter',
        emptyRowId: 'empty-filter-pelapor'
    });
</script>
</body>
</html>
