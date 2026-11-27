
<?php
session_start();

// ==========================================
// 1. VALIDASI SESSION DAN LOGIN
// ==========================================

if (
    empty($_SESSION['user_id']) ||
    empty($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true
) {
    header("Location: auth/login.php");
    exit;
}

// Timeout session 30 menit
if (
    isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity'] > 1800)
) {
    session_unset();
    session_destroy();

    header("Location: auth/login.php?timeout=true");
    exit;
}

$_SESSION['last_activity'] = time();

// ==========================================
// 2. KONEKSI DATABASE
// ==========================================

require_once __DIR__ . '/koneksi.php';

$user_id = (int) $_SESSION['user_id'];

// Fungsi untuk mengamankan output
function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// ==========================================
// 3. DATA ADMIN
// ==========================================

$stmt = mysqli_prepare(
    $conn,
    "SELECT username FROM users WHERE id = ? LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $username);

$admin = mysqli_stmt_fetch($stmt) ? $username : 'Admin';

mysqli_stmt_close($stmt);

// ==========================================
// 4. FUNGSI MENGHITUNG DATA
// ==========================================

function getTotal($conn, $table) {
    $allowedTables = [
        'jemaat',
        'ayat_harian',
        'program_pelayanan'
    ];

    if (!in_array($table, $allowedTables, true)) {
        return 0;
    }

    $query = "SELECT COUNT(*) AS total FROM `$table`";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        return 0;
    }

    $data = mysqli_fetch_assoc($result);

    return (int)($data['total'] ?? 0);
}

$total_jemaat = getTotal($conn, 'jemaat');
$total_ayat = getTotal($conn, 'ayat_harian');
$total_pelayanan = getTotal($conn, 'program_pelayanan');

// ==========================================
// 5. PENGUMUMAN TERBARU
// ==========================================

$pengumuman = null;

$pengumuman_query = "
    SELECT *
    FROM program_pelayanan
    ORDER BY no DESC
    LIMIT 1
";

$pengumuman_result = mysqli_query($conn, $pengumuman_query);

if ($pengumuman_result) {
    $pengumuman = mysqli_fetch_assoc($pengumuman_result);
}

// ==========================================
// 6. AYAT HARIAN TERBARU
// ==========================================

$ayat = null;

$ayat_query = "
    SELECT *
    FROM ayat_harian
    ORDER BY tanggal_dibuat DESC
    LIMIT 1
";

$ayat_result = mysqli_query($conn, $ayat_query);

if ($ayat_result) {
    $ayat = mysqli_fetch_assoc($ayat_result);
}

// ==========================================
// 7. JADWAL IBADAH TERBARU
// ==========================================

$jadwal_ibadah = [];

$jadwal_query = "
    SELECT *
    FROM jadwal_ibadah
    ORDER BY id DESC
    LIMIT 5
";

$jadwal_result = mysqli_query($conn, $jadwal_query);

if ($jadwal_result) {
    while ($row = mysqli_fetch_assoc($jadwal_result)) {
        $jadwal_ibadah[] = $row;
    }
}

// ==========================================
// 8. TANGGAL DAN WAKTU
// ==========================================

date_default_timezone_set('Asia/Jakarta');

$bulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

$tanggal = date('d') . ' ' . $bulan[(int)date('n')] . ' ' . date('Y');

?>

<!DOCTYPE html>
<html lang="id">

<?php $pageTitle = 'Dashboard Admin | HKBP Tiberias'; $pageStyles = ['dashboard.css']; include __DIR__ . '/admin_head.php'; ?>

<body class="admin-page dashboard-page">

    <!-- SIDEBAR -->
    <?php include __DIR__ . '/../templates/sidebar.php'; ?>

    <main class="main-content">

        <!-- HEADER -->
        <header class="top-header">

            <div class="page-title">
                <h1>Dashboard</h1>
                <p>Ringkasan informasi administrasi HKBP Tiberias.</p>
            </div>

            <div class="header-right">

                <div class="date-display">
                    <i class="fa-regular fa-calendar"></i>
                    <?= e($tanggal); ?>
                </div>

                <div class="admin-profile">
                    <div class="admin-avatar">
                        <?= e(strtoupper(substr($admin, 0, 1))); ?>
                    </div>

                    <div class="admin-info">
                        <strong><?= e($admin); ?></strong>
                        <span>Administrator</span>
                    </div>
                </div>

            </div>

        </header>

        <!-- WELCOME -->
        <section class="welcome-banner">
            <div class="banner-kicker">Panel administrasi gereja</div>
            <h2>
                Selamat Datang, <span><?= e($admin); ?></span>
            </h2>

            <p>
                Selamat bekerja dan melayani melalui panel administrasi
                HKBP Tiberias Lumban Bulbul.
                Kelola informasi gereja dengan mudah melalui dashboard ini.
            </p>
        </section>

        <!-- QUICK ACTIONS -->
        <nav class="quick-actions" aria-label="Pintasan pengelolaan">
            <a class="quick-action" href="jemaat.php">
                <span class="quick-action-icon"><i class="fa-solid fa-users"></i></span>
                <span><strong>Data Jemaat</strong><span>Kelola informasi jemaat</span></span>
                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            </a>
            <a class="quick-action" href="jadwal_ibadah.php">
                <span class="quick-action-icon"><i class="fa-solid fa-calendar-days"></i></span>
                <span><strong>Jadwal Ibadah</strong><span>Atur jadwal pelayanan</span></span>
                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            </a>
            <a class="quick-action" href="program_pelayanan.php">
                <span class="quick-action-icon"><i class="fa-solid fa-folder-open"></i></span>
                <span><strong>Program Pelayanan</strong><span>Perbarui program gereja</span></span>
                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            </a>
        </nav>

        <!-- STATISTICS -->
        <section>

            <div class="section-heading">
                <h3>Ringkasan Data</h3>
                <span>Informasi keseluruhan</span>
            </div>

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon icon-blue">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div class="stat-info">
                        <span>Total Jemaat</span>
                        <h2><?= number_format($total_jemaat, 0, ',', '.'); ?></h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-gold">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>

                    <div class="stat-info">
                        <span>Total Program Pelayanan</span>
                        <h2><?= number_format($total_pelayanan, 0, ',', '.'); ?></h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-green">
                        <i class="fa-solid fa-book-bible"></i>
                    </div>

                    <div class="stat-info">
                        <span>Total Ayat Harian</span>
                        <h2><?= number_format($total_ayat, 0, ',', '.'); ?></h2>
                    </div>
                </div>

            </div>

        </section>

        <!-- INFORMATION -->
        <section>

            <div class="section-heading">
                <h3>Informasi Gereja</h3>
                <span>Data terbaru dari sistem</span>
            </div>

            <div class="content-grid">

                <!-- PENGUMUMAN -->
                <article class="info-card">

                    <div class="card-heading">
                        <div class="heading-icon">
                            <i class="fa-solid fa-bullhorn"></i>
                        </div>

                        <div>
                            <h3>Pengumuman Terbaru</h3>
                            <p>Informasi program pelayanan</p>
                        </div>
                    </div>

                    <div class="info-content">

                        <?php if ($pengumuman): ?>

                            <strong>
                                <?= e($pengumuman['uraian'] ?? ''); ?>
                            </strong>

                            <div class="detail">
                                Bentuk:
                                <?= e($pengumuman['bentuk'] ?? '-'); ?>
                            </div>

                            <div class="detail">
                                Waktu:
                                <?= e($pengumuman['waktu_pelaksanaan'] ?? '-'); ?>
                            </div>

                        <?php else: ?>

                            <div class="empty-state">
                                <i class="fa-regular fa-folder-open"></i>
                                Belum ada pengumuman terbaru.
                            </div>

                        <?php endif; ?>

                    </div>

                </article>

                <!-- AYAT HARIAN -->
                <article class="info-card">

                    <div class="card-heading">
                        <div class="heading-icon">
                            <i class="fa-solid fa-book-bible"></i>
                        </div>

                        <div>
                            <h3>Ayat Harian</h3>
                            <p>Renungan dan firman Tuhan</p>
                        </div>
                    </div>

                    <div class="info-content">

                        <?php if ($ayat): ?>

                            <strong>
                                <?= e($ayat['referensi'] ?? ''); ?>
                            </strong>

                            <div class="detail">
                                <?= e($ayat['ayat'] ?? ''); ?>
                            </div>

                            <div class="date-label">
                                <i class="fa-regular fa-calendar"></i>
                                <?php
                                if (!empty($ayat['tanggal_dibuat'])) {
                                    echo e(date(
                                        'd-m-Y',
                                        strtotime($ayat['tanggal_dibuat'])
                                    ));
                                }
                                ?>
                            </div>

                        <?php else: ?>

                            <div class="empty-state">
                                <i class="fa-solid fa-book-open"></i>
                                Belum ada ayat harian.
                            </div>

                        <?php endif; ?>

                    </div>

                </article>

                <!-- JADWAL IBADAH -->
                <article class="info-card full-width">

                    <div class="card-heading">
                        <div class="heading-icon">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>

                        <div>
                            <h3>Jadwal Ibadah</h3>
                            <p>Daftar jadwal ibadah gereja</p>
                        </div>
                    </div>

                    <?php if (!empty($jadwal_ibadah)): ?>

                        <div class="schedule-list">

                            <?php foreach ($jadwal_ibadah as $jadwal): ?>

                                <div class="schedule-item">

                                    <div class="schedule-marker">
                                        <i class="fa-solid fa-church"></i>
                                    </div>

                                    <div class="schedule-details">

                                        <strong>
                                            <?= e($jadwal['ibadah'] ?? '-'); ?>
                                        </strong>

                                        <span>
                                            <?= e($jadwal['hari'] ?? '-'); ?>
                                            ·
                                            <?= e($jadwal['keterangan'] ?? '-'); ?>
                                        </span>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <div class="empty-state">
                            <i class="fa-regular fa-calendar-xmark"></i>
                            Belum ada jadwal ibadah yang tersedia.
                        </div>

                    <?php endif; ?>

                </article>

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="dashboard-footer">
            <span>© <?= date('Y'); ?> HKBP Tiberias Lumban Bulbul</span>
            <span>Panel Administrasi Gereja</span>
        </footer>

    </main>

</body>
</html>
