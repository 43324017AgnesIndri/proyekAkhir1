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
<html lang="en">
<!--<![endif]-->

<!-- Head BEGIN -->

<head>
  <meta charset="utf-8">
  <title>HKBP TIberias </title>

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

  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link rel="stylesheet" href="style.css">
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap"
    rel="stylesheet">

  <!-- Fonts START -->
  <link
    href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|PT+Sans+Narrow|Source+Sans+Pro:200,300,400,600,700,900&amp;subset=all"
    rel="stylesheet" type="text/css">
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
  <style>
    .container1 {
      display: flex;
      border-bottom: 2px solid #ccc;
      padding: 20px;
    }

    .image {
      flex: 1;
      margin-right: 20px;
    }

    .image img {
      width: 100%;
      max-width: 300px;
      height: auto;
      right: 30px;
    }

    .content {
      flex: 2;
    }

    .tag {
      background-color: #00d1d1;
      color: white;
      padding: 5px 10px;
      display: inline-block;
      font-size: 12px;
      margin-bottom: 10px;
      font-weight: bold;
    }
    .title {
      font-size: 20px;
      font-weight: bold;
    }

    .verse {
      margin: 10px 0;
    }

    .meta {
      font-size: 12px;
      color: gray;
    }

    .site-logo {
      flex-shrink: 0;
    }

    /* Dropdown styling */
    .dropdown-menu {
      position: absolute;
      top: 100%;
      left: 0;
      background: white;
      min-width: 200px;
      box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s;
      z-index: 1000;
    }

    .dropdown:hover .dropdown-menu {
      opacity: 1;
      visibility: visible;
    }


    .ayat-container {
      max-width: 900px;
      margin: 30px auto;
      background: white;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }

    .ayat-header {
      background-color: #2c7be5;
      color: white;
      padding: 20px;
      text-align: center;
    }

    .ayat-footer {
      background-color: #2c7be5;
      color: white;
      padding: 10px;
      text-align: center;
      height: 35px;
      font: 10px;
      color: #ccc;
    }

    .ayat-footer h2 {
      font-size: 15px;

    }

    .ayat-footer a {
      color: black;

    }

    .ayat-header h2 {
      margin: 0;
      font-size: 24px;
    }

    .ayat-content {
      display: flex;
      flex-direction: row;
    }

    .ayat-image {
      flex: 1;
      min-height: 300px;
      background-size: cover;
      background-position: center;
    }

    .ayat-text {
      flex: 1;
      padding: 30px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .ayat-quote {
      font-size: 22px;
      line-height: 1.6;
      margin-bottom: 20px;
      font-style: italic;
      color: #555;
    }

    .ayat-reference {
      font-size: 18px;
      font-weight: bold;
      color: #2c7be5;
      margin-bottom: 15px;
    }

    .ayat-meaning {
      font-size: 16px;
      line-height: 1.5;
      color: #666;
      margin-bottom: 20px;
    }

    .ayat-date {
      font-size: 14px;
      color: #888;
      text-align: right;
      margin-top: 20px;
    }

    .divider {
      width: 80px;
      height: 3px;
      background-color: #2c7be5;
      margin: 15px 0;
    }

    @media (max-width: 768px) {
      .ayat-content {
        flex-directbon: column;
      }

      .ayat-image {
        min-height: 200px;
      }
    }
  </style>
  <link rel="stylesheet" href="php/style10.css">
  <link rel="stylesheet" href="assets/pages/css/home.css?v=5">
</head>
<!-- Head END -->

<!-- Body BEGIN -->

<body class="corporate site-home-page">
  <?php include "templates/navigation.php"; ?>
  <?php
  include "php/koneksi.php";

  $featuredScheduleResult = mysqli_query($conn, "SELECT ibadah, hari, keterangan FROM jadwal_ibadah ORDER BY id ASC");
  if (!$featuredScheduleResult) {
    die("Error mengambil jadwal ibadah: " . mysqli_error($conn));
  }

  $featuredSchedules = [];
  while ($featuredSchedule = mysqli_fetch_assoc($featuredScheduleResult)) {
    $featuredSchedules[] = $featuredSchedule;
  }

  $sundaySchedule = null;
  $partamianganSchedule = null;
  foreach ($featuredSchedules as $featuredSchedule) {
    if ($sundaySchedule === null && stripos($featuredSchedule['ibadah'], 'Ibadah Minggu (Pagi)') !== false) {
      $sundaySchedule = $featuredSchedule;
    }
    if ($partamianganSchedule === null && stripos($featuredSchedule['ibadah'], 'Partamiangan') !== false) {
      $partamianganSchedule = $featuredSchedule;
    }
  }

  $getStartTime = static function ($schedule) {
    if ($schedule === null) {
      return 'Belum tersedia';
    }
    if (preg_match('/\d{1,2}[.:]\d{2}/', $schedule['keterangan'], $timeMatch)) {
      return $timeMatch[0];
    }
    return $schedule['keterangan'];
  };
  ?>

  <!-- BEGIN SLIDER -->
  <section class="page-slider site-home-hero" aria-label="Selamat datang di HKBP Tiberias">
    <div id="carousel-example-generic" class="carousel slide carousel-slider">
      <!-- Indicators -->
      <ol class="carousel-indicators carousel-indicators-frontend">
        <li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li>
        <li data-target="#carousel-example-generic" data-slide-to="1"></li>
        <li data-target="#carousel-example-generic" data-slide-to="2"></li>
      </ol>

      <!-- Wrapper for slides -->
      <div class="carousel-inner" role="listbox">
        <!-- First slide -->
        <div class="item carousel-item-eight active">
          <div class="container">
            <div class="site-home-hero-copy">
              <span class="site-home-hero-label">SELAMAT DATANG</span>
              <h1 class="site-home-hero-title">HKBP Tiberias <span>Lumban Bul-Bul</span></h1>
              <p class="site-home-hero-motto">“Segala kemuliaan hanya bagi Allah”</p>
              <div class="site-home-hero-actions">
                <a class="site-home-button site-home-button-solid" href="#jadwal-ibadah">Jadwal Ibadah</a>
                <a class="site-home-button site-home-button-outline" href="Warta Jemaat.php">Lihat Warta Jemaat</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Second slide -->
        <div class="item carousel-item-nine">
          <div class="container">
            <div class="site-home-hero-copy">
              <span class="site-home-hero-label">SELAMAT DATANG</span>
              <h1 class="site-home-hero-title">HKBP Tiberias <span>Lumban Bul-Bul</span></h1>
              <p class="site-home-hero-motto">“Segala kemuliaan hanya bagi Allah”</p>
              <div class="site-home-hero-actions">
                <a class="site-home-button site-home-button-solid" href="#jadwal-ibadah">Jadwal Ibadah</a>
                <a class="site-home-button site-home-button-outline" href="Warta Jemaat.php">Lihat Warta Jemaat</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Third slide -->
        <div class="item carousel-item-ten">
          <div class="container">
            <div class="site-home-hero-copy">
              <span class="site-home-hero-label">SELAMAT DATANG</span>
              <h1 class="site-home-hero-title">HKBP Tiberias <span>Lumban Bul-Bul</span></h1>
              <p class="site-home-hero-motto">“Segala kemuliaan hanya bagi Allah”</p>
              <div class="site-home-hero-actions">
                <a class="site-home-button site-home-button-solid" href="#jadwal-ibadah">Jadwal Ibadah</a>
                <a class="site-home-button site-home-button-outline" href="Warta Jemaat.php">Lihat Warta Jemaat</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Controls -->
      <a class="left carousel-control carousel-control-shop carousel-control-frontend" href="#carousel-example-generic"
        role="button" data-slide="prev">
        <i class="fa fa-angle-left" aria-hidden="true"></i>
      </a>
      <a class="right carousel-control carousel-control-shop carousel-control-frontend" href="#carousel-example-generic"
        role="button" data-slide="next">
        <i class="fa fa-angle-right" aria-hidden="true"></i>
      </a>
    </div>

    <a class="site-home-scroll-cue" href="#site-home-highlights" aria-label="Gulir ke konten berikutnya">
      <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
    </a>
  </section>
  <!-- END SLIDER -->


  <div class="main site-home-main">
    <section class="site-home-highlights site-home-reveal" id="site-home-highlights" aria-label="Informasi singkat">
      <div class="site-home-container">
        <div class="site-home-highlight-card">
          <span class="site-home-highlight-icon"><i class="fa-solid fa-church" aria-hidden="true"></i></span>
          <div>
            <h2>Ibadah Minggu</h2>
            <p class="site-home-highlight-time"><?= htmlspecialchars($getStartTime($sundaySchedule), ENT_QUOTES, 'UTF-8') ?></p>
            <p class="site-home-highlight-detail"><?= htmlspecialchars($sundaySchedule['hari'] ?? 'Jadwal belum tersedia', ENT_QUOTES, 'UTF-8') ?></p>
          </div>
        </div>
        <div class="site-home-highlight-card">
          <span class="site-home-highlight-icon"><i class="fa-solid fa-hands-praying" aria-hidden="true"></i></span>
          <div>
            <h2>Partamiangan Rabu</h2>
            <p class="site-home-highlight-time"><?= htmlspecialchars($getStartTime($partamianganSchedule), ENT_QUOTES, 'UTF-8') ?></p>
            <p class="site-home-highlight-detail"><?= htmlspecialchars($partamianganSchedule['hari'] ?? 'Jadwal belum tersedia', ENT_QUOTES, 'UTF-8') ?></p>
          </div>
        </div>
        <div class="site-home-highlight-card">
          <span class="site-home-highlight-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
          <div>
            <h2>Lokasi</h2>
            <p class="site-home-highlight-time">Lumban Bulbul, Balige</p>
            <p class="site-home-highlight-detail">HKBP Tiberias</p>
          </div>
        </div>
      </div>
    </section>

    <?php
    // Correct the table name in the query
    $query = "SELECT a.*, u.username 
          FROM ayat_harian a 
          JOIN users u ON a.user_id = u.id
          ORDER BY a.tanggal_dibuat DESC 
          LIMIT 1";
    $result = mysqli_query($conn, $query);

    // Check if the query executed successfully
    if (!$result) {
      die("Error dalam query: " . mysqli_error($conn));
    }

    $ayat_harian = mysqli_fetch_assoc($result);

    // If no data is found, provide default values
    if (!$ayat_harian) {
      $ayat_harian = [
        'ayat' => 'Tidak ada ayat harian untuk hari ini',
        'referensi' => 'Tidak ada referensi',
        'penjelasan' => 'Silakan tambahkan ayat harian melalui admin panel',
        'tanggal_dibuat' => date('Y-m-d')
      ];
    }
    ?>

    <section class="site-home-verse-section site-home-reveal" aria-label="Ayat harian">
      <div class="site-home-container">
        <div class="ayat-container site-home-verse-card">
          <div class="ayat-header">
            <h2>AYAT HARIAN</h2>
          </div>

          <div class="ayat-content">
            <!-- Gambar Ayat -->
            <div class="ayat-image">
              <img src="php/uploads/ayat/Gambar ayat harian 1.1.jpg" alt="Gambar Ayat"
                class="site-home-verse-image">
            </div>

            <!-- Teks Ayat -->
            <div class="ayat-text">
              <i class="fa-solid fa-quote-left site-home-quote-icon" aria-hidden="true"></i>
              <div class="ayat-quote">"<?php echo htmlspecialchars($ayat_harian['ayat']); ?>"</div>
              <div class="divider"></div>
              <div class="ayat-reference"><?php echo htmlspecialchars($ayat_harian['referensi']); ?></div>
              <time class="ayat-date" datetime="<?php echo htmlspecialchars(substr($ayat_harian['tanggal_dibuat'], 0, 10), ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo htmlspecialchars($ayat_harian['tanggal_dibuat'], ENT_QUOTES, 'UTF-8'); ?>
              </time>
              <div class="ayat-footer">
                <h2><b><a href="ayat_harian.php">Ayat Harian Sebelumnya <span aria-hidden="true">→</span></a></b></h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="site-home-welcome site-home-reveal" aria-labelledby="site-home-welcome-title">
      <div class="site-home-container">
        <div class="site-home-welcome-heading">
          <span class="site-home-welcome-label">TENTANG KAMI</span>
          <h1 class="text-judul" id="site-home-welcome-title">Syalom, Selamat Datang</h1>
        </div>

        <div class="site-home-welcome-grid">
          <div class="site-home-welcome-photo-column">
            <div class="site-home-welcome-photo">
              <span class="site-home-photo-glow" aria-hidden="true"></span>
              <div class="site-home-welcome-photo-window">
                <picture>
                  <source media="(max-width: 1023px)" srcset="assets/pages/img/frontend-slider/Gambar%208.jpg">
                  <img alt="Gambar HKBP Tiberias Lumban Bulbul" src="assets/pages/img/frontend-slider/Gambar 7.jpg"
                    class="site-home-welcome-photo-image">
                </picture>
              </div>
              <span class="site-home-photo-badge" aria-hidden="true">
                <i class="fa-solid fa-cross"></i>
              </span>
            </div>
          </div>

          <div class="site-home-welcome-copy">
            <p class="site-home-welcome-lead">HKBP Tiberias Lumban Bulbul adalah salah satu gereja Protestan yang menjadi bagian dari Huria Kristen Batak Protestan (HKBP). Terletak di Lumban Bulbul, Balige. Gereja ini berperan sebagai tempat ibadah serta pusat persekutuan bagi jemaat dalam bertumbuh di dalam iman kepada Kristus.</p>
            <p>Sebagai gereja yang aktif, HKBP Tiberias Lumban Bulbul menyelenggarakan berbagai kegiatan rohani seperti ibadah mingguan, pelayanan kasih, persekutuan doa, sekolah minggu, serta kegiatan untuk remaja dan pemuda. Kami percaya bahwa gereja bukan hanya tempat untuk beribadah, tetapi juga rumah bagi setiap umat untuk bertumbuh dalam kasih dan pengenalan akan Tuhan.</p>
            <p>Melalui website ini, Anda dapat menemukan informasi tentang jadwal ibadah, renungan harian, berita gereja, serta berbagai kegiatan yang dapat memperkuat iman dan kebersamaan kita sebagai umat Tuhan.</p>
            <blockquote class="site-home-welcome-quote">
              <i class="fa-solid fa-quote-right site-home-welcome-quote-icon" aria-hidden="true"></i>
              <p>"Hendaklah kamu berakar di dalam Dia dan dibangun di atas Dia, hendaklah kamu bertambah teguh dalam iman yang telah diajarkan kepadamu, dan hendaklah hatimu melimpah dengan syukur."</p>
              <cite>Kolose 2:7</cite>
            </blockquote>
            <p>Kami mengundang Anda untuk bergabung dalam persekutuan kami, bertumbuh bersama dalam kasih Tuhan, dan menjadi berkat bagi sesama.</p>
            <a class="site-home-welcome-cta" href="#jadwal-ibadah">Lihat Jadwal Ibadah <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <p class="site-home-blessing"><strong>Tuhan Yesus memberkati!</strong></p>
          </div>
        </div>
      </div>
    </section>



      <!-- BEGIN SERVICE BOX -->
      <!-- END SERVICE BOX -->
      <!-- BEGIN BLOCKQUOTE BLOCK -->
      <!-- END BLOCKQUOTE BLOCK -->
      <!-- Kata Pengantar -->
      <!-- Jadwal Ibadah -->

      <?php
      include "php/koneksi.php";
      $result = mysqli_query($conn, "SELECT * FROM jadwal_ibadah ORDER BY id DESC");
      if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id = $_GET['id'];

        $stmt = $conn->prepare("DELETE FROM jadwal_ibadah WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
          header("Location: jadwal_ibadah.php?status=deleted");
          exit;
        } else {
          die("Error menghapus data: " . $stmt->error);
        }
      }
      $current_page = basename($_SERVER['PHP_SELF']);
      ?>
      <section class="site-home-schedule-section site-home-schedule site-home-reveal" id="jadwal-ibadah">
        <div class="site-home-container">
          <h2 class="site-home-section-title">Jadwal Ibadah HKBP Tiberias</h2>
          <div class="text-center">
            <div class="table-responsive">
              <table class="table table-bordered table-striped site-home-schedule-table">
                <thead class="table-warning">
                  <tr>
                    <th class="text-center">No</th>
                    <th>IBADAH</th>
                    <th>HARI</th>
                    <th>KETERANGAN</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php $id = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                      <tr style="--row-index: <?= $id - 1 ?>;">
                        <td class="site-home-schedule-number" data-label="No"><?php echo $id++; ?></td>
                        <td class="site-home-schedule-name" data-label="Ibadah"><?php echo htmlspecialchars($row['ibadah']); ?></td>
                        <td data-label="Hari">
                          <span class="site-home-schedule-badge">
                            <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                            <?php echo htmlspecialchars($row['hari']); ?>
                          </span>
                        </td>
                        <td data-label="Keterangan">
                          <span class="site-home-schedule-badge">
                            <i class="fa-regular fa-clock" aria-hidden="true"></i>
                            <?php echo htmlspecialchars($row['keterangan']); ?>
                          </span>
                        </td>
                      </tr>
                    <?php endwhile; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="4" style="text-align: center;">Belum ada data Jadwal Ibadah</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </section>


      <!-- Jadwal Ibadah -->

      <!-- Sejarah Gereja-->


      <!-- Sejarah Gereja-->


      <!-- BEGIN TABS AND TESTIMONIALS -->

      <!-- END TABS -->

      <!-- TESTIMONIALS -->

      <!-- Carousel nav -->
      <a class="left-btn" href="#myCarousel" data-slide="prev"></a>
      <a class="right-btn" href="#myCarousel" data-slide="next"></a>
    </div>
  </div>
  <!-- END TESTIMONIALS -->
  </div>
  <!-- END TABS AND TESTIMONIALS -->

  <!-- BEGIN STEPS -->

  <!-- END STEPS -->

  <!-- BEGIN CLIENTS -->

  <!-- END CLIENTS -->
  </div>
  </div>

  <!-- BEGIN PRE-FOOTER -->
  <?php include "templates/footer.php"; ?>
  </div>
  </div>

  <!-- END FOOTER -->
  <!-- Load javascripts at bottom, this will reduce page load time -->
  <!-- BEGIN CORE PLUGINS (REQUIRED FOR ALL PAGES) -->
  <!--[if lt IE 9]>
    <script src="assets/plugins/respond.min.js"></script>
    <![endif]-->
  <script>
    function toggleBox(element) {
      element.classList.toggle('active');
    }
  </script>
  <script src="assets/plugins/jquery.min.js" type="text/javascript"></script>
  <script src="assets/plugins/jquery-migrate.min.js" type="text/javascript"></script>
  <script src="assets/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
  <script>
    (function () {
      var carousel = document.getElementById('carousel-example-generic');
      if (!carousel) return;

      var startX = 0;
      var startY = 0;
      carousel.addEventListener('touchstart', function (event) {
        var touch = event.changedTouches[0];
        startX = touch.clientX;
        startY = touch.clientY;
      }, { passive: true });

      carousel.addEventListener('touchend', function (event) {
        var touch = event.changedTouches[0];
        var deltaX = touch.clientX - startX;
        var deltaY = touch.clientY - startY;
        if (Math.abs(deltaX) < 40 || Math.abs(deltaX) < Math.abs(deltaY)) return;

        var direction = deltaX < 0 ? 'next' : 'prev';
        var control = carousel.querySelector('[data-slide="' + direction + '"]');
        if (control) control.click();
      }, { passive: true });
    })();
  </script>
  <script>
    (function () {
      var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var revealSections = document.querySelectorAll('.site-home-reveal');
      var verseDate = document.querySelector('.site-home-verse-card .ayat-date');

      if (verseDate) {
        var dateParts = verseDate.dateTime.slice(0, 10).split('-');
        if (dateParts.length === 3) {
          var localDate = new Date(Number(dateParts[0]), Number(dateParts[1]) - 1, Number(dateParts[2]));
          verseDate.textContent = localDate.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
          });
        }
      }

      if (!reducedMotion && 'IntersectionObserver' in window) {
        document.body.classList.add('site-home-motion-enabled');
        var revealObserver = new IntersectionObserver(function (entries, observer) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              observer.unobserve(entry.target);
            }
          });
        }, { threshold: 0.12, rootMargin: '0px 0px -24px 0px' });

        revealSections.forEach(function (section) {
          revealObserver.observe(section);
        });
        var welcomeSection = document.querySelector('.site-home-welcome');
        window.setTimeout(function () {
          if (welcomeSection && !welcomeSection.classList.contains('is-visible')) {
            welcomeSection.classList.add('is-visible');
            revealObserver.unobserve(welcomeSection);
          }
        }, 1500);
      } else {
        revealSections.forEach(function (section) {
          section.classList.add('is-visible');
        });
      }

    })();
  </script>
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