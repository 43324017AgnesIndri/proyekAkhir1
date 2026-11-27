<?php
include "koneksi.php";

// Proses hapus data jika action = delete dan id tersedia
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Cek apakah ID valid
    if ($id > 0) {
        // Ambil nama file gambar sebelum hapus dari database
        $query = "SELECT gambar FROM event_galeri WHERE id = $id";
        $img_result = mysqli_query($conn, $query);

        if ($img_data = mysqli_fetch_assoc($img_result)) {
            $stmt = $conn->prepare("DELETE FROM event_galeri WHERE id = ?");
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                // Hapus file gambar dari folder uploads
                if (!empty($img_data['gambar']) && file_exists("uploads/" . $img_data['gambar'])) {
                    unlink("uploads/" . $img_data['gambar']);
                }
                header("Location: event_galeri.php?status=success&message=" . urlencode("Event Galeri berhasil dihapus"));
                exit;
            } else {
                die("Gagal menghapus data: " . $stmt->error);
            }
        } else {
            header("Location: event_galeri.php?status=error&message=" . urlencode("Data tidak ditemukan"));
            exit;
        }
    } else {
        header("Location: event_galeri.php?status=error&message=" . urlencode("ID tidak valid"));
        exit;
    }
}

// Ambil semua data event galeri
$result = mysqli_query($conn, "SELECT * FROM event_galeri ORDER BY id DESC");

// Cek halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<?php
$pageTitle = 'Event Galeri | HKBP Tiberias';
include __DIR__ . '/admin_head.php';
?>

<body class="admin-page">
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include "../templates/sidebar.php"; ?>
        <!-- Content Area -->
        <div class="content">
            <div class="content-header">
                <h1>Kelola Event Galeri</h1>
                <div class="user-info">
                    <span>Selamat datang, Admin</span>
                </div>
            </div>

            <div class="main-content">
                <div class="section-header">
                    <h2 class="section-title">Dokumentasi Kegiatan HKBP Tiberias</h2>
                    <a href="tambah_event_galeri.php" class="btn btn-primary btn-tambah">
                        <i class="fas fa-plus"></i> Tambah Event Galeri
                    </a>
                </div>

                <div class="gallery-grid">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <div class="gallery-card">
                                <?php
                                $imagePath = "uploads/" . htmlspecialchars($row['gambar']);
                                if (!empty($row['gambar']) && file_exists($imagePath)) {
                                    echo '<img src="'.$imagePath.'" alt="'.htmlspecialchars($row['nama']).'" class="gallery-image">';
                                } else {
                                    echo '<div class="image-placeholder">
                                        <i class="fas fa-image fa-3x"></i>
                                        <p>Gambar tidak ditemukan</p>
                                    </div>';
                                }
                                ?>
                                <div class="gallery-caption">
                                    <h3 class="gallery-title"><?php echo htmlspecialchars($row['nama']); ?></h3>
                                    <p class="gallery-description"><?php echo htmlspecialchars($row['deskripsi']); ?></p>
                                </div>
                                <div class="gallery-actions">
                                    <button class="btn-edit" onclick="window.location.href='edit_event_galeri.php?id=<?php echo $row['id']; ?>'">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn-delete" onclick="confirmDelete(<?php echo $row['id']; ?>)">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>Belum ada galeri ditambahkan.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Tambahkan skrip confirm delete di bawah sini -->
    <script>
    function confirmDelete(id) {
        if (confirm('Apakah Anda yakin ingin menghapus event galeri ini?')) {
            window.location.href = 'event_galeri.php?action=delete&id=' + id;
        }
    }
    </script>
</body>
</html>