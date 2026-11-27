<?php
include "php/koneksi.php";
$result = mysqli_query($conn, "SELECT * FROM program_pelayanan ORDER BY no DESC");
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['no'])) {
  $no = $_GET['no'];

  $stmt = $conn->prepare("DELETE FROM program_pelayanan WHERE no = ?");
  $stmt->bind_param("i", $no);

  if ($stmt->execute()) {
    header("Location: program_pelayanan.php?status=deleted");
    exit;
  } else {
    die("Error menghapus data: " . $stmt->error);
  }
}
$current_page = basename($_SERVER['PHP_SELF']);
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
<!--[if IE 8]> <html lang="id" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="id" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="id">
<!--<![endif]-->

<!-- Head BEGIN -->

<head>
  <meta charset="utf-8">
  <title>Program Pelayanan | HKBP Tiberias</title>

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

  <!-- Global styles START -->
  <link href="assets/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <!-- Global styles END -->

  <!-- Page level plugin styles START -->
  <link href="assets/plugins/fancybox/source/jquery.fancybox.css" rel="stylesheet">
  <!-- Page level plugin styles END -->

  <!-- Theme styles START -->
  <link href="assets/pages/css/components.css" rel="stylesheet">
  <link href="assets/corporate/css/style.css" rel="stylesheet">
  <link href="assets/corporate/css/style-responsive.css" rel="stylesheet">
  <link href="assets/corporate/css/themes/red.css" rel="stylesheet" id="style-color">
  <link href="assets/corporate/css/custom.css?v=9" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link href="assets/pages/css/inner-pages.css?v=3" rel="stylesheet">
  <!-- Theme styles END -->
</head>
<!-- Head END -->

<!-- Body BEGIN -->
<body class="corporate site-inner-page site-program-page">
  <?php include "templates/navigation.php"; ?>
  <section class="program-page">
    <div class="program-table-toolbar">
      <p class="program-table-count" id="program-table-count" aria-live="polite"></p>
      <label class="program-search">
        <i class="fa fa-search" aria-hidden="true"></i>
        <input id="program-search" type="search" placeholder="Cari program..." autocomplete="off" aria-label="Cari program">
      </label>
    </div>
    <div class="program-table-wrap">
      <table class="program-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>Uraian</th>
            <th>Bentuk</th>
            <th>Waktu Pelaksanaan</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php $no = 1; ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><span class="program-number"><?php echo $no++; ?></span></td>
                <td><?php echo htmlspecialchars($row['uraian']); ?></td>
                <td data-label="Bentuk"><?php echo htmlspecialchars($row['bentuk']); ?></td>
                <td data-label="Waktu Pelaksanaan">
                  <?php if (trim($row['waktu_pelaksanaan']) === '-'): ?>
                    <span class="kosong">–</span>
                  <?php else: ?>
                    <span class="badge-waktu"><?php echo htmlspecialchars($row['waktu_pelaksanaan']); ?></span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php endif; ?>
          <tr class="program-empty-row" hidden>
            <td colspan="4">Program tidak ditemukan</td>
          </tr>
        </tbody>
      </table>
    </div>
    <nav class="program-page-links" aria-label="Halaman terkait">
      <a href="Sejarah gereja.php">← Sejarah Gereja</a>
      <a href="Galeri.php">Galeri →</a>
    </nav>
  </section>
  <script>
    (function () {
      var searchInput = document.getElementById("program-search");
      var tableBody = document.querySelector(".program-table tbody");
      var countLabel = document.getElementById("program-table-count");
      var emptyRow = tableBody.querySelector(".program-empty-row");
      var rows = Array.prototype.slice.call(tableBody.querySelectorAll("tr:not(.program-empty-row)"));

      countLabel.textContent = rows.length + " program pelayanan";
      emptyRow.hidden = rows.length > 0;

      searchInput.addEventListener("input", function () {
        var query = this.value.trim().toLowerCase();
        var visibleCount = 0;

        rows.forEach(function (row) {
          var matches = row.textContent.toLowerCase().indexOf(query) !== -1;
          row.hidden = !matches;
          if (matches) {
            visibleCount += 1;
          }
        });

        emptyRow.hidden = visibleCount > 0;
      });
    }());
  </script>
<?php include "templates/footer.php"; ?>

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