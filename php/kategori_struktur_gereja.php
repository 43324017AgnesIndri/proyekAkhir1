<?php
include "koneksi.php";
session_start(); // Tambahkan ini kalau session belum dimulai

// Ambil data koor
$result = mysqli_query($conn, "SELECT * FROM kategori_struktur_gereja ORDER BY id DESC");

// Handle hapus data
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM kategori_struktur_gereja WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: kategori_struktur_gereja.php?status=deleted");
        exit;
    } else {
        die("Error menghapus data: " . $stmt->error);
    }
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<?php
$pageTitle = 'Kategori Struktur Gereja | HKBP Tiberias';
include __DIR__ . '/admin_head.php';
?>

<body class="admin-page">
    <div class="wrapper">
        <!-- Sidebar -->
         <?php include "../templates/sidebar.php"; ?>
        <!-- Content Area -->
        <div class="content">
            <div class="content-header">
                <h1>Kelola Kategori Struktur Gereja</h1>
                <div class="user-info">
                    <span>Selamat datang, Admin</span>
                </div>
            </div>

            <div class="main-content" style="margin-top: 1.5rem;">
                <h2 class="section-title">Daftar Kategori Struktur Gereja</h2>

                <a href="tambah_kategori_struktur_gereja.php" class="btn btn-primary btn-tambah">
                    <i class="fas fa-plus"></i> Tambahkan Kategori Struktur Gereja
                </a>

                <div class="table-container" style="margin-top: 20px;">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama kategori</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            mysqli_data_seek($result, 0);
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['nama_kategori']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['keterangan']) . "</td>";
                                echo "<td>";
                                echo "<a href='edit_kategori_struktur_gereja.php?id=" . $row['id'] . "' class='btn btn-sm btn-edit'><i class='fas fa-edit'></i> Edit</a> ";
                                echo "<button onclick='confirmDelete(" . $row['id'] . ")' class='btn btn-sm btn-delete'><i class='fas fa-trash'></i> Hapus</button>";
                                echo "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <script>
        function confirmDelete(id) {
            if (confirm('Apakah Anda yakin ingin menghapus dokumentasi kategori_struktur_gereja ini?')) {
                window.location.href = 'kategori_struktur_gereja.php?action=delete&id=' + id;
            }
        }
    </script>
</body>

</html>