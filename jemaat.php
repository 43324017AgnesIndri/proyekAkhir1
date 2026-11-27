<?php
include "php/koneksi.php";
$result = mysqli_query($conn, "SELECT * FROM jemaat ORDER BY id DESC");
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
  $id = $_GET['id'];

  $stmt = $conn->prepare("DELETE FROM jemaat WHERE id = ?");
  $stmt->bind_param("i", $id);

  if ($stmt->execute()) {
    header("Location: jemaat.php?status=deleted");
    exit;
  } else {
    die("Error menghapus data: " . $stmt->error);
  }
}
$current_page = basename($_SERVER['PHP_SELF']);

function jemaat_h($value)
{
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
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
  <title>Jemaat | HKBP Tiberias</title>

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
  <link href="assets/pages/css/inner-pages.css?v=6" rel="stylesheet">
  <!-- Theme styles END -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">

</head>
<!-- Head END -->


<!-- JavaScript -->


<!-- Body BEGIN -->

<body class="corporate site-inner-page site-jemaat-page">
  <?php include "templates/navigation.php"; ?>
  <section class="jemaat-directory" aria-label="Direktori jemaat">
    <div class="jemaat-summary" aria-label="Ringkasan jemaat">
      <article class="jemaat-summary-card">
        <span class="jemaat-summary-icon"><i class="fa fa-users" aria-hidden="true"></i></span>
        <span class="jemaat-summary-copy"><strong data-summary="total">0</strong><span>Total Jemaat</span></span>
      </article>
      <article class="jemaat-summary-card">
        <span class="jemaat-summary-icon"><i class="fa fa-male" aria-hidden="true"></i></span>
        <span class="jemaat-summary-copy"><strong data-summary="male">0</strong><span>Laki-Laki</span></span>
      </article>
      <article class="jemaat-summary-card">
        <span class="jemaat-summary-icon"><i class="fa fa-female" aria-hidden="true"></i></span>
        <span class="jemaat-summary-copy"><strong data-summary="female">0</strong><span>Perempuan</span></span>
      </article>
    </div>

    <div class="jemaat-toolbar">
      <label class="jemaat-search">
        <i class="fa fa-search" aria-hidden="true"></i>
        <input id="jemaat-search" type="search" placeholder="Cari nama, tempat lahir, atau alamat..." autocomplete="off" aria-label="Cari nama, tempat lahir, atau alamat">
      </label>
      <div class="jemaat-filters" role="group" aria-label="Filter jenis kelamin">
        <button type="button" class="jemaat-filter is-active" data-gender="all" aria-pressed="true">Semua</button>
        <button type="button" class="jemaat-filter" data-gender="male" aria-pressed="false">Laki-Laki</button>
        <button type="button" class="jemaat-filter" data-gender="female" aria-pressed="false">Perempuan</button>
      </div>
      <div class="jemaat-toolbar-meta">
        <span id="jemaat-result-count" aria-live="polite">0 anggota ditemukan</span>
        <label class="jemaat-page-size">
          <span class="sr-only">Tampilkan per halaman</span>
          <select id="jemaat-page-size" aria-label="Tampilkan per halaman">
            <option value="10">Tampilkan 10</option>
            <option value="25">Tampilkan 25</option>
            <option value="50">Tampilkan 50</option>
          </select>
        </label>
      </div>
    </div>

    <div class="jemaat-wrap">
      <table class="jemaat-table">
        <thead>
          <tr>
            <th scope="col" class="jemaat-no-heading">No</th>
            <th scope="col" class="sortable" data-sort="name" tabindex="0" aria-sort="none">Nama <span class="jemaat-sort-indicator" aria-hidden="true"></span></th>
            <th scope="col">Jenis Kelamin</th>
            <th scope="col">Tempat Lahir</th>
            <th scope="col">Alamat</th>
          </tr>
        </thead>
        <tbody id="jemaat-table-body">
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <?php
            $nama = trim((string) $row['nama']);
            $namaParts = preg_split('/\s+/', $nama, -1, PREG_SPLIT_NO_EMPTY);
            $initials = '';
            if (!empty($namaParts)) {
              preg_match_all('/\p{L}/u', $namaParts[0], $firstLetters);
              $initials .= isset($firstLetters[0][0]) ? $firstLetters[0][0] : '';
              if (count($namaParts) > 1) {
                preg_match_all('/\p{L}/u', $namaParts[1], $secondLetters);
                $initials .= isset($secondLetters[0][0]) ? $secondLetters[0][0] : '';
              }
            }
            $alamat = (string) $row['alamat'];
            $alamatTampilan = preg_replace('/\bJl\.\s*/i', 'Jl. ', $alamat);
            $alamatTampilan = preg_replace('/,\s*/', ', ', $alamatTampilan);
            $jenisKelamin = (string) $row['jenis_kelamin'];
            $genderClass = preg_match('/perempuan|wanita/i', $jenisKelamin) ? 'perempuan' : 'laki';
            ?>
            <tr
              data-gender="<?php echo preg_match('/perempuan|wanita/i', $jenisKelamin) ? 'female' : (preg_match('/laki|pria/i', $jenisKelamin) ? 'male' : 'other'); ?>"
              data-search-name="<?php echo jemaat_h($nama); ?>"
              data-search-place="<?php echo jemaat_h($row['tempat_lahir']); ?>"
              data-search-address="<?php echo jemaat_h($alamat); ?>"
              data-sort-name="<?php echo jemaat_h($nama); ?>">
              <td class="jemaat-no"><?php echo jemaat_h($row['id']); ?></td>
              <td class="jemaat-name-column">
                <span class="jemaat-name-cell">
                  <span class="avatar-inisial" aria-hidden="true"><?php echo jemaat_h($initials); ?></span>
                  <span class="jemaat-name"><?php echo jemaat_h($nama); ?></span>
                </span>
              </td>
              <td class="jemaat-gender-cell" data-label="Jenis Kelamin"><span class="badge-gender <?php echo $genderClass; ?>"><?php echo jemaat_h($jenisKelamin); ?></span></td>
              <td data-label="Tempat Lahir"><?php echo jemaat_h($row['tempat_lahir']); ?></td>
              <td class="jemaat-address-cell" data-label="Alamat" title="<?php echo jemaat_h($alamat); ?>"><span class="jemaat-address"><?php echo jemaat_h($alamatTampilan); ?></span></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <div class="jemaat-empty" id="jemaat-empty" hidden>
        <span class="jemaat-empty-icon" aria-hidden="true"><i class="fa fa-users"></i><i class="fa fa-ban"></i></span>
        <p>Data jemaat tidak ditemukan.</p>
      </div>
    </div>

    <div class="jemaat-pagination">
      <p id="jemaat-range" aria-live="polite"></p>
      <nav id="jemaat-page-buttons" aria-label="Navigasi halaman jemaat"></nav>
    </div>

    <nav class="jemaat-page-links" aria-label="Halaman terkait">
      <a href="index.php">← Beranda</a>
      <a href="Warta Jemaat.php">Warta Jemaat →</a>
    </nav>
  </section>
  <script>
    (function () {
      var tableBody = document.getElementById("jemaat-table-body");
      var rows = Array.prototype.slice.call(tableBody.querySelectorAll("tr"));
      var searchInput = document.getElementById("jemaat-search");
      var resultCount = document.getElementById("jemaat-result-count");
      var pageSizeSelect = document.getElementById("jemaat-page-size");
      var emptyMessage = document.getElementById("jemaat-empty");
      var rangeLabel = document.getElementById("jemaat-range");
      var pageButtons = document.getElementById("jemaat-page-buttons");
      var activeGender = "all";
      var page = 1;
      var sortKey = "";
      var sortDirection = 1;
      var numberFormatter = new Intl.NumberFormat("id-ID");
      var reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

      function genderCounts() {
        return rows.reduce(function (counts, row) {
          if (row.dataset.gender === "male") counts.male += 1;
          if (row.dataset.gender === "female") counts.female += 1;
          return counts;
        }, { total: rows.length, male: 0, female: 0 });
      }

      function animateCount(element, target) {
        if (reducedMotion) {
          element.textContent = numberFormatter.format(target);
          return;
        }
        var start = window.performance.now();
        var duration = 500;
        function frame(now) {
          var progress = Math.min((now - start) / duration, 1);
          element.textContent = numberFormatter.format(Math.round(target * progress));
          if (progress < 1) window.requestAnimationFrame(frame);
        }
        window.requestAnimationFrame(frame);
      }

      var counts = genderCounts();
      animateCount(document.querySelector('[data-summary="total"]'), counts.total);
      animateCount(document.querySelector('[data-summary="male"]'), counts.male);
      animateCount(document.querySelector('[data-summary="female"]'), counts.female);

      function filteredRows() {
        var query = searchInput.value.trim().toLocaleLowerCase("id-ID");
        return rows.filter(function (row) {
          var genderMatches = activeGender === "all" || row.dataset.gender === activeGender;
          var text = [
            row.dataset.searchName,
            row.dataset.searchPlace,
            row.dataset.searchAddress
          ].join(" ").toLocaleLowerCase("id-ID");
          return genderMatches && text.indexOf(query) !== -1;
        });
      }

      function updateSortIndicators() {
        Array.prototype.forEach.call(document.querySelectorAll(".jemaat-table th[data-sort]"), function (heading) {
          heading.setAttribute("aria-sort", heading.dataset.sort === sortKey ? (sortDirection === 1 ? "ascending" : "descending") : "none");
          heading.querySelector(".jemaat-sort-indicator").textContent = heading.dataset.sort === sortKey ? (sortDirection === 1 ? "↑" : "↓") : "↕";
        });
      }

      function render() {
        var visibleRows = filteredRows();
        if (sortKey) {
          visibleRows.sort(function (a, b) {
            return a.dataset.sortName.localeCompare(b.dataset.sortName, "id") * sortDirection;
          });
        }

        var pageSize = Number(pageSizeSelect.value);
        var pageCount = Math.ceil(visibleRows.length / pageSize);
        page = Math.min(Math.max(page, 1), Math.max(pageCount, 1));
        var firstIndex = (page - 1) * pageSize;
        var pageRows = visibleRows.slice(firstIndex, firstIndex + pageSize);
        var pageRowSet = new Set(pageRows);

        var displayRows = pageRows.concat(rows.filter(function (row) {
          return !pageRowSet.has(row);
        }));
        displayRows.forEach(function (row) {
          row.hidden = !pageRowSet.has(row);
          if (pageRowSet.has(row)) {
            row.style.setProperty("--jemaat-row-delay", Math.min(pageRows.indexOf(row), 9) * 40 + "ms");
          }
          tableBody.appendChild(row);
        });
        emptyMessage.hidden = visibleRows.length > 0;
        resultCount.textContent = numberFormatter.format(visibleRows.length) + " anggota ditemukan";

        var firstVisible = visibleRows.length ? firstIndex + 1 : 0;
        var lastVisible = Math.min(firstIndex + pageSize, visibleRows.length);
        rangeLabel.textContent = "Menampilkan " + numberFormatter.format(firstVisible) + "–" + numberFormatter.format(lastVisible) + " dari " + numberFormatter.format(visibleRows.length);
        renderPagination(pageCount, visibleRows.length);
        updateSortIndicators();
      }

      function renderPagination(pageCount, visibleCount) {
        pageButtons.innerHTML = "";
        if (visibleCount <= Number(pageSizeSelect.value)) return;
        pageButtons.className = "jemaat-page-buttons";

        function addButton(label, targetPage, disabled, current) {
          var button = document.createElement("button");
          button.type = "button";
          button.className = "jemaat-page-button" + (current ? " is-active" : "");
          button.textContent = label;
          button.disabled = disabled;
          if (current) button.setAttribute("aria-current", "page");
          button.addEventListener("click", function () {
            page = targetPage;
            render();
          });
          pageButtons.appendChild(button);
        }

        addButton("Sebelumnya", page - 1, page <= 1, false);
        for (var pageNumber = 1; pageNumber <= pageCount; pageNumber += 1) {
          addButton(String(pageNumber), pageNumber, false, pageNumber === page);
        }
        addButton("Berikutnya", page + 1, page >= pageCount, false);
      }

      searchInput.addEventListener("input", function () {
        page = 1;
        render();
      });
      pageSizeSelect.addEventListener("change", function () {
        page = 1;
        render();
      });
      Array.prototype.forEach.call(document.querySelectorAll(".jemaat-filter"), function (button) {
        button.addEventListener("click", function () {
          activeGender = button.dataset.gender;
          page = 1;
          document.querySelectorAll(".jemaat-filter").forEach(function (filter) {
            var active = filter === button;
            filter.classList.toggle("is-active", active);
            filter.setAttribute("aria-pressed", String(active));
          });
          render();
        });
      });
      Array.prototype.forEach.call(document.querySelectorAll(".jemaat-table th[data-sort]"), function (heading) {
        function toggleSort() {
          if (sortKey === heading.dataset.sort) sortDirection *= -1;
          else {
            sortKey = heading.dataset.sort;
            sortDirection = 1;
          }
          page = 1;
          render();
        }
        heading.addEventListener("click", toggleSort);
        heading.addEventListener("keydown", function (event) {
          if (event.key === "Enter" || event.key === " ") {
            event.preventDefault();
            toggleSort();
          }
        });
      });
      render();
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
  <script src="assets/plugins/fancybox/source/jquery.fancybox.pack.js" type="text/javascript"></script><!-- pop up -->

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