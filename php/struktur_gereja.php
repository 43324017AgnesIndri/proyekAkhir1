<?php
include "koneksi.php";
session_start();

// Proses hapus data
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    if ($id > 0) {
        $query = "SELECT gambar FROM struktur_gereja WHERE id = $id";
        $img_result = mysqli_query($conn, $query);

        if ($img_data = mysqli_fetch_assoc($img_result)) {
            $stmt = $conn->prepare("DELETE FROM struktur_gereja WHERE id = ?");
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                $file_path = "uploads/struktur_gereja/" . $img_data['gambar'];
                if (!empty($img_data['gambar']) && file_exists($file_path)) {
                    unlink($file_path);
                }
                header("Location: struktur_gereja.php?status=success&message=" . urlencode("Struktur Gereja berhasil dihapus"));
                exit;
            } else {
                die("Gagal menghapus data: " . $stmt->error);
            }
        } else {
            header("Location: struktur_gereja.php?status=error&message=" . urlencode("Data tidak ditemukan"));
            exit;
        }
    } else {
        header("Location: struktur_gereja.php?status=error&message=" . urlencode("ID tidak valid"));
        exit;
    }
}

// Ambil semua kategori dari tabel kategori_struktur_gereja
$kategori_list = [];
$kategori_query = mysqli_query($conn, "SELECT id, nama_kategori FROM kategori_struktur_gereja ORDER BY id asc");
while ($row = mysqli_fetch_assoc($kategori_query)) {
    $kategori_list[$row['id']] = $row['nama_kategori'];
}

// Ambil data struktur gereja per kategori
$data_kategori = [];
foreach ($kategori_list as $kategori_id => $nama_kategori) {
    $stmt = $conn->prepare("
        SELECT sg.*, ksg.nama_kategori
        FROM struktur_gereja sg
        JOIN kategori_struktur_gereja ksg ON sg.kategori_id = ksg.id
        WHERE sg.kategori_id = ?
        ORDER BY sg.id DESC
    ");
    $stmt->bind_param("i", $kategori_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data_kategori[$nama_kategori] = $result->fetch_all(MYSQLI_ASSOC);
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<?php
$pageTitle = 'Struktur Gereja | HKBP Tiberias';
include __DIR__ . '/admin_head.php';
?>

<body class="admin-page">
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include "../templates/sidebar.php"; ?>
        <!-- Content Area -->
        <div class="content">
            <div class="content-header">
                <h1>Kelola Struktur Gereja</h1>
                <div class="user-info">
                    <span>Selamat datang, Admin</span>
                </div>
            </div>

            <div class="main-content">
                <div class="section-header">
                    <h2 class="section-title">Dokumentasi Struktur Gereja HKBP Tiberias</h2>
                    <a href="tambah_struktur_gereja.php" class="btn btn-primary btn-tambah">
                        <i class="fas fa-plus"></i> Tambahkan Struktur Gereja
                    </a>
                </div>

                <?php foreach ($data_kategori as $kategori_nama => $struktur_items): ?>
                    <div class="category-section">
                        <h3 class="category-title"><?= htmlspecialchars($kategori_nama) ?></h3>
                        <div class="gallery-grid">
                            <?php if (!empty($struktur_items)): ?>
                                <?php foreach ($struktur_items as $row): ?>
                                    <div class="gallery-card">
                                        <?php
                                        $imagePath = "uploads/struktur_gereja/" . htmlspecialchars($row['gambar']);
                                        if (!empty($row['gambar']) && file_exists($imagePath)) {
                                            echo '<img src="' . $imagePath . '" alt="' . htmlspecialchars($row['nama']) . '" class="gallery-image">';
                                        } else {
                                            echo '<div class="image-placeholder">
                                                <i class="fas fa-image fa-3x"></i>
                                                <p>Gambar tidak ditemukan</p>
                                            </div>';
                                        }
                                        ?>
                                        <div class="gallery-caption">
                                            <h3 class="gallery-title"><?= htmlspecialchars($row['nama']) ?></h3>
                                            <p class="gallery-description"><?= htmlspecialchars($row['deskripsi']) ?></p>
                                            <p class="gallery-category">Kategori: <?= htmlspecialchars($row['nama_kategori']) ?></p>
                                        </div>
                                        <div class="gallery-actions">
                                            <button class="btn-edit"
                                                onclick="window.location.href='edit_struktur_gereja.php?id=<?= $row['id'] ?>'">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button class="btn-delete" onclick="confirmDelete(<?= $row['id'] ?>)">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>Tidak ada data untuk kategori ini.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(id) {
            if (confirm('Apakah Anda yakin ingin menghapus struktur gereja ini?')) {
                window.location.href = 'struktur_gereja.php?action=delete&id=' + id;
            }
        }
    </script>

</body>

</html>