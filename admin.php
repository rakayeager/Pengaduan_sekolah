<?php
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.html");
    exit;
}

$pesan = "";

if (isset($_POST['tambah'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role     = $_POST['role'];

    mysqli_query($conn, "INSERT INTO users (nama, username, password, role) VALUES ('$nama', '$username', '$password', '$role')");
    $pesan = "Akun <b>" . htmlspecialchars($username) . "</b> berhasil ditambahkan!";
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
    $pesan = "Akun berhasil dihapus!";
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC");
$daftar_users = [];
$count_pelapor = 0;
$count_petugas = 0;
$count_admin = 0;
while ($u = mysqli_fetch_assoc($users)) {
    $daftar_users[] = $u;
    if ($u['role'] == 'Pelapor') $count_pelapor++;
    elseif ($u['role'] == 'Petugas') $count_petugas++;
    elseif ($u['role'] == 'Admin') $count_admin++;
}
$total_users = count($daftar_users);
$inisial = strtoupper(substr($_SESSION['nama'], 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Kelola Akun</title>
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
            <div class="brand-icon theme-indigo">
                <i class="bi bi-sliders"></i>
            </div>
            <div>
                <div class="fw-bold" style="font-size: 1.02rem; letter-spacing: -0.01em;">Panel Administrator Sekolah</div>
                <div class="small" style="color: var(--text-muted); font-size: 0.78rem;">Manajemen Akun Pengguna &bull; SMK PGRI 2 Ponorogo</div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 ms-auto">
            <div class="d-none d-sm-flex align-items-center gap-2 pe-2">
                <span class="user-avatar" style="background: rgba(99, 102, 241, 0.16); color: #4f46e5;"><?= htmlspecialchars($inisial) ?></span>
                <div class="lh-sm">
                    <div class="fw-bold small"><?= htmlspecialchars($_SESSION['nama']) ?></div>
                    <div style="font-size: 0.72rem; color: var(--text-muted);">Administrator</div>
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
                <div class="stat-icon indigo"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="stat-value"><?= $total_users ?></div>
                    <div class="stat-label">Total Akun</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="bi bi-person-badge-fill"></i></div>
                <div>
                    <div class="stat-value"><?= $count_pelapor ?></div>
                    <div class="stat-label">Pelapor</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon green"><i class="bi bi-shield-fill-check"></i></div>
                <div>
                    <div class="stat-value"><?= $count_petugas ?></div>
                    <div class="stat-label">Petugas</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon amber"><i class="bi bi-key-fill"></i></div>
                <div>
                    <div class="stat-value"><?= $count_admin ?></div>
                    <div class="stat-label">Admin</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        <!-- Form Tambah Akun -->
        <div class="col-lg-4">
            <div class="glass-card p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-person-plus-fill text-primary fs-5"></i>
                    <h5 class="fw-bold mb-0">Tambah Akun Pengguna</h5>
                </div>
                <p class="small mb-3" style="color: var(--text-muted);">Buat akun baru untuk siswa, petugas layanan, atau administrator.</p>

                <form method="POST">
                    <div class="mb-3">
                        <label for="nama" class="glass-label">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" class="glass-input" placeholder="Contoh: Budi Santoso" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="glass-label">Username</label>
                        <input type="text" id="username" name="username" class="glass-input" placeholder="Contoh: budi123" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="glass-label">Password</label>
                        <input type="text" id="password" name="password" class="glass-input" placeholder="Masukkan password awal" required>
                    </div>
                    <div class="mb-4">
                        <label for="role" class="glass-label">Role / Hak Akses</label>
                        <select id="role" name="role" class="glass-select">
                            <option value="Pelapor">Pelapor</option>
                            <option value="Petugas">Petugas</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>
                    <button type="submit" name="tambah" class="btn-liquid btn-liquid-indigo w-100">
                        <i class="bi bi-person-check-fill"></i>
                        <span>Simpan Akun</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Daftar Akun -->
        <div class="col-lg-8">
            <div class="glass-card p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-person-lines-fill text-primary fs-5"></i>
                        <h5 class="fw-bold mb-0">Daftar Akun Pengguna</h5>
                    </div>
                    <div class="position-relative" style="min-width: 220px;">
                        <input type="text" id="search-admin" class="glass-input ps-5 py-2" placeholder="Cari nama, username, role..." style="font-size: 0.84rem;">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3" style="color: var(--text-muted); font-size: 0.85rem;"></i>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mb-3">
                    <button type="button" class="filter-chip active" data-chip-filter="all">Semua (<?= $total_users ?>)</button>
                    <button type="button" class="filter-chip" data-chip-filter="Pelapor">Pelapor (<?= $count_pelapor ?>)</button>
                    <button type="button" class="filter-chip" data-chip-filter="Petugas">Petugas (<?= $count_petugas ?>)</button>
                    <button type="button" class="filter-chip" data-chip-filter="Admin">Admin (<?= $count_admin ?>)</button>
                </div>

                <div class="glass-table-wrap table-responsive">
                    <table class="glass-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-admin">
                            <?php if ($total_users === 0): ?>
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i class="bi bi-people"></i>
                                            <div class="fw-semibold">Belum ada akun terdaftar</div>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($daftar_users as $u): ?>
                                <?php
                                    $rolePill = $u['role'] == 'Admin' ? 'pill-role-admin' : ($u['role'] == 'Petugas' ? 'pill-role-petugas' : 'pill-role-pelapor');
                                    $searchBlob = $u['id'] . ' ' . $u['nama'] . ' ' . $u['username'] . ' ' . $u['role'];
                                ?>
                                <tr data-searchable="<?= htmlspecialchars($searchBlob) ?>" data-filter="<?= htmlspecialchars($u['role']) ?>">
                                    <td><span class="ticket-code">#<?= $u['id'] ?></span></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($u['nama']) ?></td>
                                    <td style="color: var(--text-secondary);">@<?= htmlspecialchars($u['username']) ?></td>
                                    <td>
                                        <span class="pill-badge <?= $rolePill ?>">
                                            <?= htmlspecialchars($u['role']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                            <a href="admin.php?hapus=<?= $u['id'] ?>" onclick="return confirm('Hapus akun ini?')" class="btn-glass-danger">
                                                <i class="bi bi-trash3"></i>
                                                <span>Hapus</span>
                                            </a>
                                        <?php else: ?>
                                            <span class="pill-badge pill-selesai">
                                                <span class="pill-dot"></span>
                                                Aktif
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <tr id="empty-filter-admin" style="display: none;">
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i class="bi bi-search"></i>
                                            <div class="fw-semibold">Tidak ada akun yang cocok</div>
                                            <div class="small">Coba ubah kata kunci pencarian atau filter role.</div>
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
        searchInputId: 'search-admin',
        tableBodyId: 'tbody-admin',
        filterAttr: 'data-filter',
        emptyRowId: 'empty-filter-admin'
    });
</script>
</body>
</html>
