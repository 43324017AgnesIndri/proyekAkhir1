<?php
if (!isset($current_page)) {
    $current_page = basename($_SERVER['PHP_SELF']);
}
?>
<nav class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-church fa-2x"></i>
        <h3>Admin Gereja</h3>
    </div>
    <ul class="sidebar-menu">
        <li>
            <a href="dashboard.php" class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i><span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="ayat_harian_admin.php" class="<?= ($current_page == 'ayat_harian_admin.php') ? 'active' : '' ?>">
                <i class="fas fa-bible"></i><span>Ayat Harian</span>
            </a>
        </li>
        <li>
            <a href="jadwal_ibadah.php" class="<?= ($current_page == 'jadwal_ibadah.php') ? 'active' : '' ?>">
                <i class="fas fa-calendar-alt"></i><span>Jadwal Ibadah</span>
            </a>
        </li>
        <li>
            <a href="program_pelayanan.php" class="<?= ($current_page == 'program_pelayanan.php') ? 'active' : '' ?>">
                <i class="fas fa-folder"></i><span>Program Pelayanan</span>
            </a>
        </li>
        <li>
            <a href="galeri.php" class="<?= ($current_page == 'galeri.php') ? 'active' : '' ?>">
                <i class="fas fa-images"></i><span>Galeri</span>
            </a>
        </li>
        <li>
            <a href="jemaat.php" class="<?= ($current_page == 'jemaat.php') ? 'active' : '' ?>">
                <i class="fas fa-users"></i><span>Jemaat</span>
            </a>
        </li>
        <li>
            <a href="warta_jemaat.php" class="<?= ($current_page == 'warta_jemaat.php') ? 'active' : '' ?>">
                <i class="fas fa-address-book"></i><span>Warta Jemaat</span>
            </a>
        </li>
        <li class="dropdown <?= ($current_page == 'struktur_gereja.php' || $current_page == 'kategori_struktur_gereja.php') ? 'active' : '' ?>">
            <a href="javascript:void(0);" class="dropdown-toggle">
                <i class="fas fa-landmark"></i><span>Kategori Struktur Gereja</span><i class="fas fa-chevron-down toggle-icon"></i>
            </a>
            <ul class="dropdown-menu">
                <li>
                    <a href="kategori_struktur_gereja.php" class="<?= ($current_page == 'kategori_struktur_gereja.php') ? 'active' : '' ?>">
                        <span>Kategori Struktur Gereja</span>
                    </a>
                </li>
                <li>
                    <a href="struktur_gereja.php" class="<?= ($current_page == 'struktur_gereja.php') ? 'active' : '' ?>">
                        <span>Dokumentasi Struktur Gereja</span>
                    </a>
                </li>
            </ul>
        </li>
        <li class="dropdown <?= ($current_page == 'koor.php' || $current_page == 'acara_koor.php') ? 'active' : '' ?>">
            <a href="javascript:void(0);" class="dropdown-toggle">
                <i class="fas fa-folder"></i><span>Kategori Koor</span><i class="fas fa-chevron-down toggle-icon"></i>
            </a>
            <ul class="dropdown-menu">
                <li>
                    <a href="koor.php" class="<?= ($current_page == 'koor.php') ? 'active' : '' ?>">
                        <span>Kategori Koor</span>
                    </a>
                </li>
                <li>
                    <a href="acara_koor.php" class="<?= ($current_page == 'acara_koor.php') ? 'active' : '' ?>">
                        <span>Dokumentasi Koor</span>
                    </a>
                </li>
            </ul>
        </li>
        <li>
            <a href="event_galeri.php" class="<?= ($current_page == 'event_galeri.php') ? 'active' : '' ?>">
                <i class="fas fa-images"></i><span>Event Galeri</span>
            </a>
        </li>
        <li>
            <a href="remaja_naposo.php" class="<?= ($current_page == 'remaja_naposo.php') ? 'active' : '' ?>">
                <i class="fas fa-users"></i><span>Remaja Naposo</span>
            </a>
        </li>
        <li>
            <a href="auth/logout.php">
                <i class="fas fa-sign-out-alt"></i><span>Keluar</span>
            </a>
        </li>
    </ul>
</nav>
<style>
    .dropdown-menu {
        display: none;
        list-style: none;
        padding-left: 20px;
        margin: 5px 0;
        transition: all 0.3s ease;
    }
    .dropdown.active .dropdown-menu {
        display: block;
    }
    .toggle-icon {
        float: right;
        transition: transform 0.3s ease;
    }
    .dropdown.active .toggle-icon {
        transform: rotate(180deg);
    }
</style>
<script>
    document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
        toggle.addEventListener('click', function () {
            const parent = this.parentElement;
            parent.classList.toggle('active');
        });
    });
</script>