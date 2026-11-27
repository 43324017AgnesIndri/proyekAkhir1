<?php
include "php/koneksi.php";

// Proses hapus data jika action = delete dan id tersedia
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
  $id = (int) $_GET['id'];

  // Cek apakah ID valid
  if ($id > 0) {
    // Ambil nama file PDF sebelum hapus dari database
    $query = "SELECT file_pdf FROM warta_jemaat WHERE id = $id";
    $file_result = mysqli_query($conn, $query);

    if ($file_data = mysqli_fetch_assoc($file_result)) {
      $stmt = $conn->prepare("DELETE FROM warta_jemaat WHERE id = ?");
      $stmt->bind_param("i", $id);

      if ($stmt->execute()) {
        // Hapus file PDF dari folder uploads
        $file_path = "php/uploads/warta_jemaat/" . $file_data['file_pdf'];
        if (!empty($file_data['file_pdf']) && file_exists($file_path)) {
          unlink($file_path);
        }
        header("Location: warta_jemaat.php?status=success&message=" . urlencode("Warta Jemaat berhasil dihapus"));
        exit;
      } else {
        die("Gagal menghapus data: " . $stmt->error);
      }
    } else {
      header("Location: warta_jemaat.php?status=error&message=" . urlencode("Data tidak ditemukan"));
      exit;
    }
  } else {
    header("Location: warta_jemaat.php?status=error&message=" . urlencode("ID tidak valid"));
    exit;
  }
}

// Ambil semua data warta jemaat tanpa filter user_id
$query = "SELECT * FROM warta_jemaat ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<!--
Template: Metronic Frontend Freebie - Responsive HTML Template Based On Twitter Bootstrap 3.3.4
Version: 1.0.0
Author: KeenThemes
Website: http://www.keenthemes.com/
Contact: support@keenthemes.com
Follow: www.twitter.com/keenthemes
Like: www.facebook.com/keenthemes
Purchase Premium Metronic Admin Theme: http://themeforest.net/item/metronic-responsive-admin-dashboard-template/4021469?ref=keenthemes
-->
<!--[if IE 8]> <html lang="en" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="id">
<!--<![endif]-->

<!-- Head BEGIN -->

<head>
  <meta charset="utf-8">
  <title>Warta Jemaat | HKBP Tiberias</title>

  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

  <meta content="Metronic Shop UI description" name="description">
  <meta content="Metronic Shop UI keywords" name="keywords">
  <meta content="keenthemes" name="author">

  <meta property="og:site_name" content="-CUSTOMER VALUE-">
  <meta property="og:title" content="-CUSTOMER VALUE-">
  <meta property="og:description" content="-CUSTOMER VALUE-">
  <meta property="og:type" content="website">
  <meta property="og:image" content="-CUSTOMER VALUE-"><!-- link to image for socio -->
  <meta property="og:url" content="-CUSTOMER VALUE-">

  <link rel="shortcut icon" href="favicon.ico">

  <!-- Fonts START -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <!-- Fonts END -->

  <!-- Global styles START -->
  <link href="assets/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <!-- Global styles END -->

  <!-- Page level plugin styles START -->
  <link href="assets/pages/css/animate.css" rel="stylesheet">
  <link href="assets/plugins/fancybox/source/jquery.fancybox.css" rel="stylesheet">
  <link href="assets/plugins/owl.carousel/assets/owl.carousel.css" rel="stylesheet">
  <!-- Page level plugin styles END -->

  <!-- Theme styles START -->
  <link href="assets/pages/css/components.css" rel="stylesheet">
  <link href="assets/pages/css/slider.css" rel="stylesheet">
  <link href="assets/corporate/css/style.css" rel="stylesheet">
  <link href="assets/corporate/css/style-responsive.css" rel="stylesheet">
  <link href="assets/corporate/css/themes/red.css" rel="stylesheet" id="style-color">
  <link href="assets/corporate/css/custom.css?v=9" rel="stylesheet">
  <!-- Theme styles END -->
  <link href="assets/pages/css/inner-pages.css?v=6" rel="stylesheet">
</head>
<!-- Head END -->


<!-- Body BEGIN -->

<body class="corporate site-inner-page site-warta-page">
  <?php include "templates/navigation.php"; ?>
  <section class="warta-page" aria-label="Warta Jemaat">
    <article class="warta-card warta-announcement" data-reveal>
      <h2 class="warta-section-title">Pengumuman</h2>
      <h3 class="warta-announcement-title">Warta Jemaat HKBP Tiberias</h3>
      <span class="warta-title-rule" aria-hidden="true"></span>
      <p class="warta-intro">Berikut adalah pengumuman dan informasi terkini:</p>
      <ul class="warta-announcement-grid">
        <li class="warta-announcement-item">
          <span class="warta-announcement-icon"><i class="fa fa-university" aria-hidden="true"></i></span>
          <span class="warta-announcement-copy"><strong>Ibadah Minggu:</strong><span> Setiap pukul 07.00 WIB dan 10.00 WIB di Gereja.</span></span>
        </li>
        <li class="warta-announcement-item">
          <span class="warta-announcement-icon"><i class="fa fa-hand-o-up" aria-hidden="true"></i></span>
          <span class="warta-announcement-copy"><strong>Persekutuan Doa:</strong><span> Jumat pukul 18.00 WIB (Pemuda) &amp; Sabtu pukul 17.00 WIB (Kelompok Kategorial).</span></span>
        </li>
        <li class="warta-announcement-item">
          <span class="warta-announcement-icon"><i class="fa fa-heart" aria-hidden="true"></i></span>
          <span class="warta-announcement-copy"><strong>Pelayanan Sosial:</strong><span> Kunjungan rutin ke jemaat yang membutuhkan.</span></span>
        </li>
        <li class="warta-announcement-item">
          <span class="warta-announcement-icon"><i class="fa fa-book" aria-hidden="true"></i></span>
          <span class="warta-announcement-copy"><strong>Pendaftaran Katekisasi:</strong><span> Dibuka setiap bulan pertama.</span></span>
        </li>
      </ul>
    </article>

    <article class="warta-card warta-archive" data-reveal>
      <h2 class="warta-section-title">Warta Jemaat / Tingting</h2>
      <span class="warta-title-rule" aria-hidden="true"></span>
      <div class="warta-toolbar">
        <div class="warta-year-filters" id="warta-year-filters" role="group" aria-label="Filter tahun warta">
          <button type="button" class="warta-year-filter is-active" data-year="all" aria-pressed="true">Semua</button>
        </div>
        <label class="warta-search">
          <i class="fa fa-search" aria-hidden="true"></i>
          <input id="warta-search" type="search" placeholder="Cari warta..." autocomplete="off" aria-label="Cari warta">
        </label>
      </div>

      <div class="warta-list-wrap">
        <table class="warta-list">
          <tbody id="warta-list-body">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <?php
              $judulWarta = (string) $row['judul'];
              $keteranganWarta = (string) $row['keterangan'];
              $tahunWarta = preg_match('/\b\d{4}\b/', $keteranganWarta, $tahunMatch) ? $tahunMatch[0] : '';
              ?>
              <tr data-title="<?= htmlspecialchars($judulWarta, ENT_QUOTES, 'UTF-8'); ?>" data-detail="<?= htmlspecialchars($keteranganWarta, ENT_QUOTES, 'UTF-8'); ?>" data-year="<?= htmlspecialchars($tahunWarta, ENT_QUOTES, 'UTF-8'); ?>">
                <td class="warta-file-cell"><span class="warta-file-icon"><i class="fa fa-file-text-o" aria-hidden="true"></i></span></td>
                <td class="warta-copy-cell">
                  <div class="warta-item-heading">
                    <span class="warta-item-title"><?= htmlspecialchars($judulWarta, ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="warta-latest" hidden>Terbaru</span>
                  </div>
                  <span class="warta-item-date"><i class="fa fa-calendar" aria-hidden="true"></i><span><?= htmlspecialchars($keteranganWarta, ENT_QUOTES, 'UTF-8'); ?></span></span>
                </td>
                <td class="warta-action-cell">
                  <?php if (!empty($row['file_pdf'])): ?>
                    <?php $pdfUrl = 'php/uploads/warta_jemaat/' . htmlspecialchars($row['file_pdf'], ENT_QUOTES, 'UTF-8'); ?>
                    <a class="warta-action warta-action--view" href="<?= $pdfUrl; ?>" target="_blank" rel="noopener"><i class="fa fa-eye" aria-hidden="true"></i><span>Lihat PDF</span></a>
                    <a class="warta-action warta-action--download" href="<?= $pdfUrl; ?>" download><i class="fa fa-download" aria-hidden="true"></i><span>Unduh</span></a>
                  <?php else: ?>
                    <span class="warta-no-file">Tidak ada</span>
                    <button class="warta-action warta-action--view" type="button" disabled title="File belum tersedia"><i class="fa fa-eye" aria-hidden="true"></i><span>Lihat PDF</span></button>
                    <button class="warta-action warta-action--download" type="button" disabled title="File belum tersedia"><i class="fa fa-download" aria-hidden="true"></i><span>Unduh</span></button>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
        <div class="warta-empty" id="warta-empty" hidden>
          <span class="warta-empty-icon"><i class="fa fa-file-text-o" aria-hidden="true"></i><i class="fa fa-times" aria-hidden="true"></i></span>
          <p id="warta-empty-text">Belum ada warta jemaat.</p>
          <span class="sr-only">Tidak ada data warta jemaat.</span>
        </div>
      </div>
      <button class="warta-load-more" id="warta-load-more" type="button" hidden>Muat lebih banyak</button>
    </article>

    <nav class="warta-page-links" aria-label="Halaman terkait">
      <a href="jemaat.php">← Jemaat</a>
      <a href="Struktur Gereja.php">Struktur Gereja →</a>
    </nav>
  </section>

  <script>
    (function () {
      var listBody = document.getElementById("warta-list-body");
      var allRows = Array.prototype.slice.call(listBody.querySelectorAll("tr"));
      var yearFilters = document.getElementById("warta-year-filters");
      var searchInput = document.getElementById("warta-search");
      var emptyState = document.getElementById("warta-empty");
      var emptyText = document.getElementById("warta-empty-text");
      var loadMoreButton = document.getElementById("warta-load-more");
      var activeYear = "all";
      var visibleLimit = 10;
      var monthNumbers = {
        januari: 0, februari: 1, maret: 2, april: 3, mei: 4, juni: 5,
        juli: 6, agustus: 7, september: 8, oktober: 9, november: 10, desember: 11
      };

      function parseIndonesianDate(value) {
        var match = value.match(/\b(\d{1,2})\s+(Januari|Februari|Maret|April|Mei|Juni|Juli|Agustus|September|Oktober|November|Desember)\s+(\d{4})\b/i);
        if (!match) return null;
        var date = new Date(Number(match[3]), monthNumbers[match[2].toLocaleLowerCase("id-ID")], Number(match[1]));
        return isNaN(date.getTime()) ? null : date.getTime();
      }

      allRows.forEach(function (row, index) {
        row.dataset.originalIndex = String(index);
        row.dataset.timestamp = String(parseIndonesianDate(row.dataset.detail) || "");
      });

      var datedRows = allRows.filter(function (row) { return row.dataset.timestamp !== ""; });
      var undatedRows = allRows.filter(function (row) { return row.dataset.timestamp === ""; });
      datedRows.sort(function (a, b) { return Number(b.dataset.timestamp) - Number(a.dataset.timestamp); });
      var sortedRows = datedRows.concat(undatedRows);

      var years = Array.from(new Set(allRows.map(function (row) { return row.dataset.year; }).filter(Boolean))).sort(function (a, b) {
        return Number(b) - Number(a);
      });
      years.forEach(function (year) {
        var button = document.createElement("button");
        button.type = "button";
        button.className = "warta-year-filter";
        button.dataset.year = year;
        button.textContent = year;
        button.setAttribute("aria-pressed", "false");
        yearFilters.appendChild(button);
      });

      function getFilteredRows() {
        var query = searchInput.value.trim().toLocaleLowerCase("id-ID");
        return sortedRows.filter(function (row) {
          var matchesYear = activeYear === "all" || row.dataset.year === activeYear;
          var searchable = (row.dataset.title + " " + row.dataset.detail).toLocaleLowerCase("id-ID");
          return matchesYear && searchable.indexOf(query) !== -1;
        });
      }

      function render() {
        var filteredRows = getFilteredRows();
        var displayedRows = filteredRows.slice(0, visibleLimit);
        var displayedSet = new Set(displayedRows);
        var orderedRows = displayedRows.concat(allRows.filter(function (row) { return !displayedSet.has(row); }));
        orderedRows.forEach(function (row) {
          row.hidden = !displayedSet.has(row);
          row.classList.toggle("is-latest", row === filteredRows[0]);
          row.style.setProperty("--warta-row-delay", Math.min(displayedRows.indexOf(row), 7) * 60 + "ms");
          row.querySelector(".warta-latest").hidden = row !== filteredRows[0];
          listBody.appendChild(row);
        });

        emptyState.hidden = filteredRows.length > 0;
        emptyText.textContent = allRows.length === 0 ? "Belum ada warta jemaat." : "Warta tidak ditemukan.";
        loadMoreButton.hidden = filteredRows.length <= visibleLimit;
      }

      yearFilters.addEventListener("click", function (event) {
        var button = event.target.closest(".warta-year-filter");
        if (!button) return;
        activeYear = button.dataset.year;
        visibleLimit = 10;
        yearFilters.querySelectorAll(".warta-year-filter").forEach(function (filter) {
          var active = filter === button;
          filter.classList.toggle("is-active", active);
          filter.setAttribute("aria-pressed", String(active));
        });
        render();
      });
      searchInput.addEventListener("input", function () {
        visibleLimit = 10;
        render();
      });
      loadMoreButton.addEventListener("click", function () {
        visibleLimit += 10;
        render();
      });
      render();

      var cards = Array.prototype.slice.call(document.querySelectorAll(".warta-card[data-reveal]"));
      var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      if (reduceMotion || !("IntersectionObserver" in window)) {
        cards.forEach(function (card) { card.classList.add("is-visible"); });
      } else {
        document.body.classList.add("warta-motion-ready");
        var observer = new IntersectionObserver(function (entries, currentObserver) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add("is-visible");
              currentObserver.unobserve(entry.target);
            }
          });
        }, { threshold: 0.08 });
        cards.forEach(function (card) { observer.observe(card); });
      }
    }());
  </script>



    <!-- BEGIN PRE-FOOTER -->
    <?php include "templates/footer.php"; ?>
      <!-- END FOOTER -->

      <!-- Load javascripts at bottom, this will reduce page load time -->
      <!-- BEGIN CORE PLUGINS (REQUIRED FOR ALL PAGES) -->
      <!--[if lt IE 9]>
<script src="assets/plugins/respond.min.js"></script>
<![endif]-->
      <script src="assets/plugins/jquery.min.js" type="text/javascript"></script>
      <script src="assets/plugins/jquery-migrate.min.js" type="text/javascript"></script>
      <script src="assets/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
      <!-- END CORE PLUGINS -->

      <!-- BEGIN PAGE LEVEL JAVASCRIPTS (REQUIRED ONLY FOR CURRENT PAGE) -->
      <script src="assets/plugins/fancybox/source/jquery.fancybox.pack.js" type="text/javascript"></script>
      <!-- pop up -->

      <script src="assets/corporate/scripts/layout.js" type="text/javascript"></script>
      <script type="text/javascript">
        jQuery(document).ready(function () {
          Layout.init();
          Layout.initTwitter();
        });
      </script>
      <!-- END PAGE LEVEL JAVASCRIPTS -->
</body>
<!-- END BODY -->

</html>