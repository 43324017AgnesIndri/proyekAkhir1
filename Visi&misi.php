<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Visi &amp; Misi | HKBP Tiberias</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <link rel="shortcut icon" href="favicon.ico">
    <link href="assets/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/pages/css/components.css" rel="stylesheet">
    <link href="assets/corporate/css/style.css" rel="stylesheet">
    <link href="assets/corporate/css/style-responsive.css" rel="stylesheet">
    <link href="assets/corporate/css/themes/red.css" rel="stylesheet" id="style-color">
    <link href="assets/corporate/css/custom.css?v=9" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="assets/pages/css/inner-pages.css?v=1" rel="stylesheet">
</head>
<body class="corporate site-inner-page site-vision-page">
    <?php include "templates/navigation.php"; ?>

    <section class="inner-feature-grid inner-reveal" aria-label="Visi dan Misi">
        <article class="inner-feature-card inner-feature-card--vision inner-feature-card--reveal">
            <span class="inner-feature-icon" aria-hidden="true"><i class="fa fa-bullseye"></i></span>
            <span class="inner-feature-label">Visi:</span>
            <p class="inner-feature-statement">Menjadi Berkat Bagi Dunia</p>
        </article>
        <article class="inner-feature-card inner-feature-card--mission inner-feature-card--reveal">
            <span class="inner-feature-icon" aria-hidden="true"><i class="fa fa-compass"></i></span>
            <span class="inner-feature-label">Misi:</span>
            <p class="inner-feature-statement">Menjadikan Murid Kristus Pelaku Firman</p>
        </article>
    </section>

    <section class="inner-mission-section inner-reveal" aria-label="Langkah misi">
        <div class="inner-section-title inner-section-title--eyebrow">
            <span class="inner-section-title__label">LANGKAH MISI</span>
            <span class="inner-section-title__rule" aria-hidden="true"></span>
        </div>
        <ol class="inner-numbered-grid">
            <li class="inner-numbered-card">Beribadah kepada Allah Tri Tunggal Bapa, Anak, dan Roh Kudus, dan bersekutu dengan saudara-saudara seiman.</li>
            <li class="inner-numbered-card">Mendidik jemaat supaya sungguh-sungguh menjadi anak Allah dan warga negara yang baik.</li>
            <li class="inner-numbered-card">Mengabarkan Injil kepada yang belum mengenal Kristus dan yang sudah menjauh dari gereja.</li>
            <li class="inner-numbered-card">Mendoakan dan menyampaikan pesan kenabian kepada masyarakat dan Negara.</li>
            <li class="inner-numbered-card">Menggarami dan menerangi budaya Batak, Indonesia dan Global dengan Injil.</li>
            <li class="inner-numbered-card">Memulihkan harkat dan martabat orang kecil dan tersisih melalui pendidikan, kesehatan, dan pemberdayaan ekonomi masyarakat.</li>
            <li class="inner-numbered-card">Membangun dan mengembangkan kerjasama antar gereja dan dialog lintas agama.</li>
            <li class="inner-numbered-card">Mengembangkan penatalayanan (pelayan, organisasi, administrasi, keuangan, dan aset) dan melaksanakan pembangunan gereja dan lingkungan hidup.</li>
        </ol>
    </section>

    <section class="inner-principles-section inner-reveal" aria-labelledby="inner-principles-title">
        <div class="inner-section-title inner-section-title--centered">
            <h2 class="inner-section-title__heading" id="inner-principles-title">Prinsip HKBP:</h2>
            <span class="inner-section-title__rule" aria-hidden="true"></span>
        </div>
        <div class="inner-icon-grid">
            <article class="inner-icon-card">
                <span class="inner-icon-card__icon inner-icon-card__icon--hand-heart" aria-hidden="true">
                    <i class="fa fa-hand-o-right"></i><i class="fa fa-heart"></i>
                </span>
                <strong>Melayani, bukan dilayani</strong>
            </article>
            <article class="inner-icon-card">
                <span class="inner-icon-card__icon" aria-hidden="true"><i class="fa fa-sun-o"></i></span>
                <strong>Menjadi garam dan terang</strong>
            </article>
            <article class="inner-icon-card">
                <span class="inner-icon-card__icon inner-icon-card__scale" aria-hidden="true">⚖</span>
                <strong>Menegakkan keadilan, perdamaian, dan keutuhan ciptaan</strong>
            </article>
            <article class="inner-icon-card">
                <span class="inner-icon-card__icon" aria-hidden="true"><i class="fa fa-users"></i></span>
                <strong>Sikap inklusif, dialogis, dan terbuka</strong>
            </article>
            <article class="inner-icon-card">
                <span class="inner-icon-card__icon" aria-hidden="true"><i class="fa fa-heart"></i></span>
                <strong>Kasih dan cara-cara tanpa kekerasan</strong>
            </article>
            <article class="inner-icon-card">
                <span class="inner-icon-card__icon" aria-hidden="true"><i class="fa fa-eye"></i></span>
                <strong>Transparansi dan akuntabilitas</strong>
            </article>
        </div>
    </section>

    <?php include "templates/footer.php"; ?>
    <script src="assets/plugins/jquery.min.js"></script>
    <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/corporate/scripts/layout.js"></script>
    <script>
        (function () {
            if (!("IntersectionObserver" in window) || window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
                return;
            }

            var cards = document.querySelectorAll(".inner-numbered-card, .inner-icon-card");
            cards.forEach(function (card, index) {
                card.style.setProperty("--inner-delay", (index % 8) * 80 + "ms");
            });

            var targets = document.querySelectorAll(".inner-reveal, .inner-feature-card--reveal, .inner-numbered-card, .inner-icon-card");
            if (!targets.length) {
                return;
            }

            document.documentElement.classList.add("inner-motion-ready");
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });

            targets.forEach(function (target) {
                observer.observe(target);
            });
        }());
    </script>
</body>
</html>
