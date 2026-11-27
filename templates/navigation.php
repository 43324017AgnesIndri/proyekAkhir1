<?php
$siteCurrentPage = rawurldecode(basename($_SERVER['SCRIPT_NAME'] ?? ''));
$siteIsHistoryPage = strcasecmp($siteCurrentPage, 'Sejarah gereja.php') === 0;
$siteIsHomePage = $siteCurrentPage === 'index.php';
$siteHasPageMain = !$siteIsHomePage;
$siteAboutPages = ['Visi&misi.php', 'Sejarah gereja.php', 'program pelayanan.php', 'Galeri.php'];
$siteActivityPages = ['Remaja Naposo.php', 'Event.php', 'Koor.php'];
$siteIsAboutPage = $siteIsHistoryPage || in_array($siteCurrentPage, $siteAboutPages, true);
$siteIsActivityPage = in_array($siteCurrentPage, $siteActivityPages, true);
$sitePageBanner = [
    'jemaat.php' => ['title' => 'Jemaat', 'icon' => 'fa-users'],
    'Warta Jemaat.php' => ['title' => 'Warta Jemaat', 'icon' => 'fa-newspaper-o'],
    'Struktur Gereja.php' => ['title' => 'Struktur Gereja', 'icon' => 'fa-sitemap'],
    'Peta.php' => ['title' => 'Peta/Maps', 'icon' => 'fa-map-marker'],
    'Visi&misi.php' => ['title' => 'Visi & Misi', 'icon' => 'fa-bullseye'],
    'Sejarah gereja.php' => ['title' => 'Sejarah Gereja', 'icon' => 'fa-university'],
    'program pelayanan.php' => ['title' => 'Program Pelayanan', 'icon' => 'fa-heart'],
    'Galeri.php' => ['title' => 'Galeri', 'icon' => 'fa-picture-o'],
    'Remaja Naposo.php' => ['title' => 'Remaja Naposo', 'icon' => 'fa-child'],
    'Event.php' => ['title' => 'Event', 'icon' => 'fa-calendar'],
    'Koor.php' => ['title' => 'Koor', 'icon' => 'fa-music'],
];
$sitePage = $siteIsHistoryPage ? $sitePageBanner['Sejarah gereja.php'] : ($sitePageBanner[$siteCurrentPage] ?? ['title' => 'HKBP Tiberias', 'icon' => 'fa-university']);
?>
<style>
    .table-warning {
        background-color: rgb(224, 107, 10);
        color: white;
    }

    .header-navigation-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: nowrap;
        /* Pastikan tidak wrap di desktop */
    }

    .logo-toggle-wrapper {
        display: flex;
        align-items: center;
        width: 100%;
        justify-content: space-between;
    }

    .site-logo {
        display: flex;
        align-items: center;
        margin-right: 10px;
        /* Tambahan agar logo tidak terlalu besar */
        min-width: 100px;
        align-self: flex-start;
        /* Jaga posisi vertikal sejajar */
    }

    .site-logo img.logo-img {
        display: block;
        max-height: 60px;
        width: auto;
        height: auto;
        vertical-align: middle;
        /* Pastikan logo rata tengah */
    }

    .header-navigation {
        flex: 1;
        display: flex;
        align-items: center;
    }

    .header-navigation ul {
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        gap: 8px; /* Perkecil jarak antar menu */
        align-items: center;
    }

    .header-navigation ul li {
        position: relative;
        min-width: 120px;
        /* Tambahan agar tiap menu punya ruang cukup */
        text-align: center;
    }

    .header-navigation ul li a {
        text-decoration: none;
        color: #333;
        padding: 8px 10px; /* Perkecil padding */
        display: block;
        transition: color 0.3s;
        white-space: nowrap;
        /* Tambahan agar dua kata tidak turun baris */
        text-align: center;
    }

    .header-navigation ul li a:hover {
        color: #007bff;
    }

    .dropdown-menu {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        background: white;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        list-style: none;
        padding: 10px 0;
        margin: 0;
        z-index: 1000;
    }

    .dropdown:hover .dropdown-menu {
        display: block;
    }

    .dropdown-menu li a {
        padding: 10px 20px;
        color: #333;
        white-space: nowrap;
    }

    .dropdown-menu li a:hover {
        background-color: #f8f9fa;
        color: #007bff;
    }

    .menu-search {
        position: relative;
    }

    .search-box {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        background: white;
        padding: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        z-index: 1000;
    }

    .search-box.active {
        display: block;
    }

    .search-btn {
        cursor: pointer;
        font-size: 15px;
        color: #333;
    }

    .search-btn:hover {
        color: #007bff;
    }

    .mobi-toggler {
        display: none;
        font-size: 28px;
        cursor: pointer;
        background: none;
        border: none;
        color: #333;
        margin-left: 10px;
        /* Pastikan toggle ada di kanan logo */
    }

    /* Responsiveness */
    @media (max-width: 768px) {
        .header-navigation-container {
            flex-direction: column;
            align-items: flex-start;
            flex-wrap: wrap;
            /* Boleh wrap di mobile */
        }

        .logo-toggle-wrapper {
            width: 100%;
        }

        .header-navigation {
            width: 100%;
            display: none;
            flex-direction: column;
            margin-top: 10px;
        }

        .header-navigation.active {
            display: flex;
        }

        .header-navigation ul {
            flex-direction: column;
            gap: 0;
            width: 100%;
        }

        .header-navigation ul li {
            min-width: 0;
            /* Reset agar mobile tetap responsif */
            width: 100%;
            border-bottom: 1px solid #eee;
        }

        .header-navigation ul li:last-child {
            border-bottom: none;
        }

        .header-navigation ul li a {
            white-space: normal;
            text-align: left;
            padding-left: 25px;
        }

        .dropdown-menu {
            position: static;
            box-shadow: none;
            display: none;
            background: #fff;
        }

        .dropdown.open > .dropdown-menu {
            display: block;
        }

        .menu-search {
            margin-top: 10px;
        }

        .site-logo {
            margin-bottom: 10px;
        }

        .mobi-toggler {
            display: block;
        }
    }

    .site-pre-header {
        padding: 8px 0 !important;
        border: 0 !important;
        background: linear-gradient(100deg, #102b4e 0%, #17486c 62%, #236578 100%) !important;
        color: #f4f7fb !important;
        font-family: Arial, Helvetica, sans-serif !important;
        font-size: 14px;
        letter-spacing: 0.02em;
        animation: site-nav-reveal 0.45s ease both;
    }

    .site-pre-header > .container,
    .site-main-header > .container {
        width: 100% !important;
        max-width: none !important;
        box-sizing: border-box;
        padding-right: clamp(16px, 2vw, 32px) !important;
        padding-left: clamp(16px, 2vw, 32px) !important;
    }

    .site-pre-header .row {
        display: flex;
        align-items: center;
        margin: 0;
    }

    .site-pre-header .additional-shop-info,
    .site-pre-header .additional-nav {
        float: none;
        width: 100%;
        padding: 0;
    }

    .site-pre-header .list-inline {
        margin: 0;
    }

    .site-pre-header li {
        padding: 2px 0 !important;
        border: 0 !important;
    }

    .site-pre-header .fa {
        margin-right: 8px;
        color: #f1d49e;
    }

    .site-main-header {
        position: relative;
        z-index: 20;
        margin-bottom: 0 !important;
        border: 0 !important;
        background: linear-gradient(180deg, #fff 0%, #f8fafc 100%) !important;
        box-shadow: 0 8px 24px rgba(16, 43, 78, 0.1) !important;
        animation: site-nav-reveal 0.55s 0.06s ease both;
    }

    .site-main-header > .container {
        min-height: 94px;
        padding-top: 10px !important;
        padding-bottom: 10px !important;
    }

    .site-main-header .header-navigation-container {
        width: 100%;
        gap: 20px;
    }

    .site-main-header .logo-toggle-wrapper {
        width: auto;
        flex: 0 0 auto;
        justify-content: flex-start;
    }

    .site-main-header .site-logo {
        min-width: 82px;
        margin: 0 18px 0 0;
        align-self: center;
    }

    .site-main-header .site-logo img {
        max-height: 68px;
    }

    .site-main-header .header-navigation {
        flex: 1 1 auto;
        min-width: 0;
        font-family: Arial, Helvetica, sans-serif !important;
        font-size: 15px !important;
        font-weight: 600;
        letter-spacing: 0.035em;
    }

    .site-main-header .header-navigation > ul {
        justify-content: space-between;
        gap: clamp(5px, 0.55vw, 12px);
    }

    .site-main-header .header-navigation > ul > li {
        min-width: 0;
        margin: 0;
    }

    .site-main-header .header-navigation > ul > li > a {
        position: relative;
        padding: 16px 13px !important;
        border-radius: 10px;
        color: #30455d !important;
        font-size: 14px !important;
        font-weight: 700;
        text-align: center;
        transition: color 0.2s ease, background 0.2s ease, transform 0.2s ease;
    }

    .site-main-header .header-navigation > ul > li > a::after {
        position: absolute;
        right: 14px;
        bottom: 7px;
        left: 14px;
        height: 2px;
        border-radius: 2px;
        background: #12305a;
        content: "";
        transform: scaleX(0);
        transform-origin: center;
        transition: transform 0.2s ease;
    }

    .site-main-header .header-navigation > ul > li.dropdown > a > .fa-angle-down {
        margin-left: 5px;
        transition: transform 0.2s ease;
    }

    .site-main-header .header-navigation > ul > li.dropdown:hover > a > .fa-angle-down,
    .site-main-header .header-navigation > ul > li.dropdown:focus-within > a > .fa-angle-down,
    .site-main-header .header-navigation > ul > li.dropdown.open > a > .fa-angle-down {
        transform: rotate(180deg);
    }

    .site-main-header .header-navigation > ul > li > a:hover,
    .site-main-header .header-navigation > ul > li.open > a,
    .site-main-header .header-navigation > ul > li.active > a {
        background: #edf3f7 !important;
        color: #173e67 !important;
    }

    .site-main-header .header-navigation > ul > li > a:hover::after,
    .site-main-header .header-navigation > ul > li.active > a::after,
    .site-main-header .header-navigation > ul > li.open > a::after {
        transform: scaleX(1);
    }

    .site-main-header .header-navigation .dropdown-menu {
        top: 100%;
        min-width: 250px;
        padding: 9px;
        overflow: visible;
        border: 1px solid #e6ebf0;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.98);
        box-shadow: 0 18px 42px rgba(16, 43, 78, 0.2);
        backdrop-filter: blur(12px);
        transform-origin: top left;
    }

    .site-main-header .header-navigation > ul > li:hover > .dropdown-menu,
    .site-main-header .header-navigation > ul > li:focus-within > .dropdown-menu {
        display: block;
        animation: site-dropdown-reveal 0.2s ease both;
    }

    .site-main-header .header-navigation .dropdown-menu::before {
        position: absolute;
        top: -7px;
        left: 24px;
        width: 12px;
        height: 12px;
        border-top: 1px solid #e6ebf0;
        border-left: 1px solid #e6ebf0;
        background: #fff;
        content: "";
        transform: rotate(45deg);
    }

    .site-main-header .header-navigation .dropdown-menu li {
        min-width: 0;
        text-align: left;
        animation: site-dropdown-item 0.24s both;
    }

    .site-main-header .header-navigation .dropdown-menu li:nth-child(2) {
        animation-delay: 0.025s;
    }

    .site-main-header .header-navigation .dropdown-menu li:nth-child(3) {
        animation-delay: 0.05s;
    }

    .site-main-header .header-navigation .dropdown-menu li:nth-child(4) {
        animation-delay: 0.075s;
    }

    .site-main-header .header-navigation .dropdown-menu li > a {
        position: relative;
        padding: 11px 14px !important;
        border-radius: 8px;
        color: #3c5066 !important;
        font-size: 14px !important;
        font-weight: 600;
        text-align: left;
        transition: color 0.2s ease, background 0.2s ease, transform 0.2s ease;
    }

    .site-main-header .header-navigation .dropdown-menu li > a:hover {
        background: #edf3f7 !important;
        color: #173e67 !important;
        transform: translateX(3px);
    }

    .site-main-header .menu-search > a {
        color: #173e67 !important;
    }

    .site-main-header .search-box {
        min-width: 260px;
        padding: 12px;
        border: 1px solid #e6ebf0;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 16px 34px rgba(16, 43, 78, 0.16);
    }

    .site-main-header .mobi-toggler {
        display: none !important;
        color: #173e67;
    }

    @media (max-width: 1023.98px) {
        .site-main-header > .container {
            display: block;
            padding-top: 12px !important;
            padding-bottom: 12px !important;
        }

        .site-main-header .header-navigation-container {
            align-items: stretch;
            flex-direction: column;
            gap: 0;
        }

        .site-main-header .logo-toggle-wrapper {
            width: 100%;
            justify-content: space-between;
        }

        .site-main-header .mobi-toggler {
            display: block !important;
        }

        .site-main-header .header-navigation {
            display: none !important;
            width: 100%;
            flex: 0 0 auto;
            box-sizing: border-box;
            margin: 12px 0 0 !important;
            padding: 8px 12px !important;
            border: 1px solid #e6ebf0;
            border-radius: 12px;
            background: #fff !important;
            box-shadow: 0 10px 24px rgba(16, 43, 78, 0.08);
        }

        .site-main-header .header-navigation.active {
            display: flex !important;
        }

        .site-main-header .header-navigation > ul {
            width: 100%;
            align-items: stretch;
            flex-direction: column;
            gap: 2px;
        }

        .site-main-header .header-navigation > ul > li {
            width: 100%;
            border: 0 !important;
            text-align: left;
        }

        .site-main-header .header-navigation > ul > li > a {
            padding: 12px 14px !important;
            text-align: left;
        }

        .site-main-header .header-navigation > ul > li > a::after {
            display: none;
        }

        .site-main-header .header-navigation .dropdown-menu {
            position: static;
            width: 100%;
            margin: 0 0 8px !important;
            padding: 4px 8px !important;
            border: 0;
            border-radius: 10px;
            background: #f7f9fb !important;
            box-shadow: none;
            animation: none;
        }

        .site-main-header .header-navigation .dropdown-menu::before {
            display: none;
        }

        .site-main-header .header-navigation > ul > li:hover > .dropdown-menu {
            display: none;
        }

        .site-main-header .header-navigation > ul > li.open > .dropdown-menu {
            display: block;
            animation: site-mobile-dropdown-reveal 0.2s ease both;
        }

        .site-main-header .header-navigation .dropdown-menu li > a {
            margin: 0 !important;
        }

        .site-main-header .menu-search {
            margin: 0 !important;
        }

        .site-main-header .search-box {
            position: static;
            width: 100%;
            margin: 8px 0;
            box-shadow: none;
        }
    }

    @keyframes site-nav-reveal {
        from {
            opacity: 0;
            transform: translateY(-8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes site-dropdown-reveal {
        from {
            opacity: 0;
            transform: translateY(8px) scale(0.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes site-dropdown-item {
        from {
            opacity: 0;
            transform: translateY(4px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes site-mobile-dropdown-reveal {
        from {
            opacity: 0;
            transform: translateY(-4px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .site-pre-header,
        .site-main-header,
        .site-main-header .header-navigation .dropdown-menu,
        .site-main-header .header-navigation .dropdown-menu li {
            animation: none !important;
        }

        .site-main-header *,
        .site-pre-header * {
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>
<style>
    .site-pre-header {
        height: 36px;
        box-sizing: border-box;
        padding: 0 !important;
        background: linear-gradient(100deg, #102b4e 0%, #17486c 62%, #236578 100%) !important;
        color: #f4f7fb !important;
        font-family: Arial, Helvetica, sans-serif !important;
        font-size: 13px;
        letter-spacing: 0.01em;
    }

    .site-topbar-inner {
        display: flex;
        width: 100%;
        height: 100%;
        align-items: center;
        justify-content: space-between;
    }

    .site-topbar-contact {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .site-topbar-contact a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #f4f7fb;
        text-decoration: none;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    .site-topbar-contact a:hover {
        color: #f1d49e;
    }

    .site-topbar-contact i {
        color: #f1d49e;
    }

    .site-main-header {
        position: sticky;
        top: 0;
        z-index: 1000;
        height: 72px;
        margin: 0 !important;
        border: 0 !important;
        background: #fff !important;
        box-shadow: 0 4px 16px rgba(15, 40, 80, 0.08) !important;
        transition: height 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
    }

    .site-main-header > .container {
        width: 100% !important;
        max-width: none !important;
        height: 100%;
        min-height: 0;
        box-sizing: border-box;
        padding: 0 24px !important;
    }

    .site-main-header .header-navigation-container {
        display: grid;
        width: 100%;
        height: 100%;
        grid-template-columns: auto minmax(0, 1fr);
        align-items: center;
        gap: 20px;
    }

    .site-main-header .logo-toggle-wrapper {
        display: flex;
        width: auto;
        align-items: center;
        justify-content: flex-start;
    }

    .site-brand {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: #102b4e;
        text-decoration: none;
        white-space: nowrap;
    }

    .site-brand:hover,
    .site-brand:focus {
        color: #102b4e;
        text-decoration: none;
    }

    .site-brand img {
        display: block;
        width: 44px;
        height: 44px;
        object-fit: contain;
    }

    .site-brand-copy {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .site-brand-name {
        color: #102b4e;
        font-size: 16px;
        font-weight: 700;
    }

    .site-brand-subtitle {
        margin-top: 3px;
        color: #7a8796;
        font-size: 11px;
        font-weight: 400;
    }

    .site-main-header .header-navigation {
        display: grid !important;
        min-width: 0;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 12px;
        font-family: Arial, Helvetica, sans-serif !important;
        font-size: 14px !important;
        font-weight: 600;
        letter-spacing: 0.04em;
    }

    .site-main-header .header-navigation > ul {
        display: flex;
        min-width: 0;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .site-main-header .header-navigation > ul > li {
        position: relative;
        min-width: 0;
        margin: 0;
        text-align: left;
    }

    .site-main-header .header-navigation > ul > li > a {
        position: relative;
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 10px 16px !important;
        border-radius: 0;
        background: transparent !important;
        color: #30455d !important;
        font-size: 14px !important;
        font-weight: 600;
        letter-spacing: 0.04em;
        line-height: 1.3;
        text-align: center;
        text-decoration: none;
        white-space: nowrap;
        transition: color 0.2s ease;
    }

    .site-main-header .header-navigation > ul > li > a::after {
        position: absolute;
        right: 16px;
        bottom: 4px;
        left: 16px;
        height: 2px;
        border-radius: 2px;
        background: #12305a;
        content: "";
        transform: scaleX(0);
        transform-origin: center;
        transition: transform 0.2s ease;
    }

    .site-main-header .header-navigation > ul > li > a:hover,
    .site-main-header .header-navigation > ul > li > a:focus,
    .site-main-header .header-navigation > ul > li.open > a,
    .site-main-header .header-navigation > ul > li.active > a {
        background: transparent !important;
        color: #102b4e !important;
    }

    .site-main-header .header-navigation > ul > li > a:hover::after,
    .site-main-header .header-navigation > ul > li > a:focus::after,
    .site-main-header .header-navigation > ul > li.open > a::after,
    .site-main-header .header-navigation > ul > li.active > a::after {
        transform: scaleX(1);
    }

    .site-main-header .header-navigation > ul > li.dropdown > a > .fa-angle-down {
        margin: 0;
        transition: transform 0.2s ease;
    }

    .site-main-header .header-navigation > ul > li.dropdown:hover > a > .fa-angle-down,
    .site-main-header .header-navigation > ul > li.dropdown:focus-within > a > .fa-angle-down,
    .site-main-header .header-navigation > ul > li.dropdown.open > a > .fa-angle-down {
        transform: rotate(180deg);
    }

    .site-main-header .header-navigation > ul > li.dropdown::after {
        position: absolute;
        top: 100%;
        left: 0;
        display: none;
        width: 100%;
        height: 12px;
        content: "";
    }

    .site-main-header .header-navigation > ul > li.dropdown:hover::after,
    .site-main-header .header-navigation > ul > li.dropdown:focus-within::after {
        display: block;
    }

    .site-main-header .header-navigation .dropdown-menu {
        position: absolute;
        top: calc(100% + 12px);
        left: 0;
        display: grid !important;
        width: 300px;
        min-width: 300px;
        gap: 4px;
        margin: 0 !important;
        padding: 8px;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 12px 32px rgba(15, 40, 80, 0.15);
        list-style: none;
        opacity: 0;
        pointer-events: none;
        text-transform: none;
        transform: translateY(-8px);
        transform-origin: top left;
        transition: opacity 0.2s ease-out, transform 0.2s ease-out, visibility 0.2s ease-out;
        visibility: hidden;
        z-index: 1001;
    }

    .site-main-header .header-navigation > ul > li:hover > .dropdown-menu,
    .site-main-header .header-navigation > ul > li:focus-within > .dropdown-menu,
    .site-main-header .header-navigation > ul > li.open > .dropdown-menu {
        animation: site-dropdown-open 0.2s ease-out both;
        opacity: 1;
        pointer-events: auto;
        transform: translateY(0);
        visibility: visible;
    }

    .site-main-header .header-navigation .dropdown-menu::before {
        position: absolute;
        top: -7px;
        left: 26px;
        width: 12px;
        height: 12px;
        border-top: 1px solid #e8edf3;
        border-left: 1px solid #e8edf3;
        background: #fff;
        content: "";
        transform: rotate(45deg);
    }

    .site-main-header .header-navigation .dropdown-menu > li {
        min-width: 0;
        margin: 0;
        padding: 0;
        border: 0;
        list-style: none;
    }

    .site-main-header .header-navigation .dropdown-menu > li > a {
        display: flex;
        min-height: 56px;
        align-items: center;
        gap: 12px;
        padding: 8px !important;
        border-radius: 9px;
        background: transparent;
        color: #30455d !important;
        letter-spacing: 0;
        text-align: left;
        text-decoration: none;
        white-space: normal;
        transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .site-dropdown-icon {
        position: relative;
        display: inline-flex;
        width: 36px;
        min-width: 36px;
        height: 36px;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #eaf2fb;
        color: #102b4e;
        font-size: 16px;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .site-dropdown-icon .fa-heart {
        position: absolute;
        margin: -13px 0 0 13px;
        font-size: 9px;
    }

    .site-dropdown-copy {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 3px;
    }

    .site-dropdown-title {
        color: #243b55;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.25;
        text-transform: none;
    }

    .site-dropdown-description {
        color: #7a8796;
        font-size: 12px;
        font-weight: 400;
        letter-spacing: 0;
        line-height: 1.35;
        text-transform: none;
    }

    .site-main-header .header-navigation .dropdown-menu > li > a:hover,
    .site-main-header .header-navigation .dropdown-menu > li > a:focus {
        background: #f2f7fd !important;
        color: #102b4e !important;
        transform: translateX(4px);
    }

    .site-main-header .header-navigation .dropdown-menu > li > a:hover .site-dropdown-icon,
    .site-main-header .header-navigation .dropdown-menu > li > a:focus .site-dropdown-icon {
        background: #102b4e;
        color: #fff;
    }

    .site-header-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        letter-spacing: 0;
    }

    .site-main-header .menu-search {
        position: relative;
        margin: 0;
    }

    .site-main-header .menu-search > .search-btn {
        display: inline-flex;
        width: 40px;
        height: 40px;
        align-items: center;
        justify-content: center;
        padding: 0 !important;
        border-radius: 50%;
        color: #102b4e !important;
        font-size: 16px !important;
    }

    .site-main-header .menu-search > .search-btn::after {
        display: none;
    }

    .site-main-header .search-box {
        top: calc(100% + 10px);
        right: 0;
        min-width: 260px;
        padding: 12px;
        border: 1px solid #e6ebf0;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 12px 32px rgba(15, 40, 80, 0.15);
    }

    .site-schedule-cta {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        padding: 0 18px;
        border: 1px solid #102b4e;
        border-radius: 999px;
        background: #102b4e;
        color: #fff !important;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.01em;
        text-transform: none;
        text-decoration: none;
        white-space: nowrap;
        transition: background 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .site-schedule-cta:hover,
    .site-schedule-cta:focus {
        background: #173e67;
        box-shadow: 0 6px 16px rgba(16, 43, 78, 0.2);
        color: #fff !important;
        text-decoration: none;
        transform: translateY(-1px);
    }

    #jadwal-ibadah {
        scroll-margin-top: 80px;
    }

    .site-main-header .mobi-toggler {
        display: none !important;
    }

    .site-main-header.is-scrolled {
        height: 64px;
        background: rgba(255, 255, 255, 0.9) !important;
        backdrop-filter: blur(14px);
        box-shadow: 0 4px 16px rgba(15, 40, 80, 0.09) !important;
    }

    @media (max-width: 1023.98px) {
        .site-main-header {
            height: auto;
            min-height: 72px;
        }

        .site-main-header > .container {
            height: auto;
            min-height: 72px;
            padding-right: 20px !important;
            padding-left: 20px !important;
        }

        .site-main-header .header-navigation-container {
            display: flex;
            height: auto;
            align-items: stretch;
            flex-direction: column;
            gap: 0;
        }

        .site-main-header .logo-toggle-wrapper {
            width: 100%;
            height: 72px;
            justify-content: space-between;
        }

        .site-main-header.is-scrolled .logo-toggle-wrapper {
            height: 64px;
        }

        .site-main-header .mobi-toggler {
            display: inline-flex !important;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            margin: 0;
            border: 1px solid #dfe7ef;
            border-radius: 12px;
            background: #fff;
            color: #102b4e;
            font-size: 18px;
        }

        .site-main-header .header-navigation {
            display: none !important;
            width: 100%;
            grid-template-columns: 1fr;
            gap: 0;
            margin: 0 0 12px !important;
            padding: 8px 12px 12px !important;
            border: 1px solid #e5ebf2;
            border-radius: 14px;
            background: #fff !important;
            box-shadow: 0 12px 28px rgba(15, 40, 80, 0.1);
        }

        .site-main-header .header-navigation.active {
            display: flex !important;
            flex-direction: column;
            align-items: stretch;
        }

        .site-main-header .header-navigation > ul {
            width: 100%;
            align-items: stretch;
            flex-direction: column;
            gap: 0;
        }

        .site-main-header .header-navigation > ul > li {
            width: 100%;
            border: 0 !important;
        }

        .site-main-header .header-navigation > ul > li > a {
            min-height: 44px;
            justify-content: space-between;
            padding: 10px 12px !important;
            text-align: left;
        }

        .site-main-header .header-navigation > ul > li > a::after {
            display: none;
        }

        .site-main-header .header-navigation .dropdown-menu {
            position: static;
            display: none !important;
            width: auto;
            min-width: 0;
            gap: 4px;
            margin: 0 0 8px 12px !important;
            padding: 4px;
            border: 0;
            border-radius: 10px;
            background: #f8fafc;
            box-shadow: none;
            opacity: 1;
            pointer-events: auto;
            transform: none;
            visibility: visible;
        }

        .site-main-header .header-navigation > ul > li.open > .dropdown-menu {
            display: grid !important;
            animation: site-dropdown-open 0.2s ease-out both;
        }

        .site-main-header .header-navigation .dropdown-menu::before,
        .site-main-header .header-navigation > ul > li.dropdown::after {
            display: none;
        }

        .site-header-actions {
            width: 100%;
            justify-content: space-between;
            margin-top: 8px;
            padding: 12px 4px 0;
            border-top: 1px solid #e8edf3;
        }

        .site-main-header .search-box {
            position: static;
            width: 100%;
            min-width: 0;
            margin-top: 8px;
            box-shadow: none;
        }
    }

    @media (max-width: 480px) {
        .site-pre-header > .container {
            padding-right: 12px !important;
            padding-left: 12px !important;
        }

        .site-topbar-contact {
            gap: 8px;
            font-size: 10px;
        }

        .site-topbar-contact a {
            gap: 4px;
            white-space: nowrap;
        }

    }

    @media (max-width: 380px) {
        .site-topbar-contact {
            gap: 4px;
            font-size: 9px;
        }

        .site-topbar-contact a {
            gap: 3px;
        }

    }

    @keyframes site-dropdown-open {
        from {
            opacity: 0;
            transform: translateY(-8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .site-main-header,
        .site-main-header *,
        .site-pre-header * {
            animation: none !important;
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
        }
    }

    .site-inner-page {
        min-height: 100vh;
        background: #f5f8fc;
    }

    .site-inner-page .page-slider {
        display: none !important;
    }

    .site-page-banner {
        position: relative;
        display: flex;
        height: 180px;
        align-items: center;
        overflow: hidden;
        box-sizing: border-box;
        padding: 24px max(24px, calc((100% - 1170px) / 2));
        color: #fff;
        background-image: linear-gradient(100deg, rgba(15, 40, 80, 0.85), rgba(15, 40, 80, 0.85)), url("assets/pages/img/frontend-slider/Gambar 8.jpg");
        background-position: center 48%;
        background-size: cover;
    }

    .site-page-banner-content {
        position: relative;
        z-index: 1;
    }

    .site-page-banner h1 {
        margin: 0 0 8px;
        color: #fff;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 32px;
        font-weight: 700;
        line-height: 1.2;
    }

    .site-page-breadcrumb {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: rgba(255, 255, 255, 0.84);
        font-size: 13px;
    }

    .site-page-breadcrumb a {
        color: #fff;
        text-decoration: none;
    }

    .site-page-breadcrumb a:hover {
        text-decoration: underline;
    }

    .site-page-banner-icon {
        position: absolute;
        top: 50%;
        right: max(24px, calc((100% - 1170px) / 2));
        color: #fff;
        font-size: 110px;
        opacity: 0.1;
        transform: translateY(-50%);
    }

    .site-page-content {
        position: relative;
        z-index: 2;
        width: min(1200px, calc(100% - 48px));
        min-height: 220px;
        box-sizing: border-box;
        margin: -40px auto 48px;
        padding: 32px;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 12px 36px rgba(15, 40, 80, 0.09);
    }

    .site-home-page .carousel-indicators-frontend {
        display: block !important;
    }

    .site-main-header .header-navigation > ul > li.active > a {
        font-weight: 700 !important;
    }

    @media (max-width: 767px) {
        .site-page-banner {
            height: 120px;
            padding: 18px 20px;
            background-position: center;
        }

        .site-page-banner h1 {
            margin-bottom: 5px;
            font-size: 24px;
        }

        .site-page-breadcrumb {
            gap: 6px;
            font-size: 11px;
        }

        .site-page-banner-icon {
            right: 18px;
            font-size: 76px;
        }

        .site-page-content {
            width: calc(100% - 24px);
            margin: -40px auto 32px;
            padding: 20px 16px;
            border-radius: 16px;
        }

        .site-home-page .page-slider.margin-bottom-40 {
            height: min(60vh, 420px);
            max-height: 420px;
            min-height: 0;
            overflow: hidden;
        }

        .site-home-page .carousel-slider,
        .site-home-page .carousel-slider .carousel-inner,
        .site-home-page .carousel-slider .item {
            height: 100%;
            min-height: 0;
        }

        .site-home-page .carousel-slider .carousel-control {
            display: none !important;
        }

        .site-home-page .carousel-indicators-frontend {
            bottom: 10px;
        }
    }

    @media (max-width: 1023.98px) {
        .site-main-header {
            background: #fff !important;
        }
    }
</style>
<!-- BEGIN TOP BAR -->
<div class="pre-header site-pre-header">
    <div class="container">
        <div class="site-topbar-inner">
            <div class="site-topbar-contact">
                <a href="tel:+6282162118932"><i class="fa fa-phone" aria-hidden="true"></i><span>+6282162118932</span></a>
                <a href="mailto:hkbptiberias@gmail.com"><i class="fa fa-envelope-o" aria-hidden="true"></i><span>hkbptiberias@gmail.com</span></a>
            </div>
        </div>
    </div>
</div>
<!-- END TOP BAR -->

<!-- BEGIN HEADER & NAVIGATION -->
<div class="header site-main-header">
    <div class="container">
        <div class="header-navigation-container">
            <div class="logo-toggle-wrapper">
                <a class="site-brand" href="index.php">
                    <img src="assets/corporate/img/logos/LOGO HKBP.png" width="44" height="44" alt="Logo HKBP Tiberias">
                    <span class="site-brand-copy">
                        <span class="site-brand-name">HKBP Tiberias</span>
                        <span class="site-brand-subtitle">Lumban Bulbul, Balige</span>
                    </span>
                </a>
                <button class="mobi-toggler" type="button" aria-label="Toggle Navigation" aria-controls="site-navigation" aria-expanded="false"><i class="fa fa-bars" aria-hidden="true"></i></button>
            </div>
            <nav class="header-navigation" id="site-navigation">
                <ul>
                    <li class="<?= $siteIsHomePage ? 'active' : '' ?>"><a href="index.php">Home</a></li>
                    <li class="dropdown<?= $siteIsAboutPage ? ' active' : '' ?>">
                        <a href="#" aria-haspopup="true" aria-expanded="false">Tentang <i class="fa fa-angle-down"></i></a>
                        <ul class="dropdown-menu">
                            <li class="<?= $siteCurrentPage === 'Visi&misi.php' ? 'active' : '' ?>"><a href="Visi&misi.php"><span class="site-dropdown-icon"><i class="fa fa-bullseye" aria-hidden="true"></i></span><span class="site-dropdown-copy"><span class="site-dropdown-title">Visi &amp; Misi</span><span class="site-dropdown-description">Arah dan tujuan pelayanan</span></span></a></li>
                            <li class="<?= $siteIsHistoryPage ? 'active' : '' ?>"><a href="Sejarah gereja.php"><span class="site-dropdown-icon"><i class="fa fa-university" aria-hidden="true"></i></span><span class="site-dropdown-copy"><span class="site-dropdown-title">Sejarah Gereja</span><span class="site-dropdown-description">Perjalanan gereja kami</span></span></a></li>
                            <li class="<?= $siteCurrentPage === 'program pelayanan.php' ? 'active' : '' ?>"><a href="program pelayanan.php"><span class="site-dropdown-icon"><i class="fa-solid fa-handshake" aria-hidden="true"></i><i class="fa fa-heart" aria-hidden="true"></i></span><span class="site-dropdown-copy"><span class="site-dropdown-title">Program Pelayanan</span><span class="site-dropdown-description">Kegiatan dan pelayanan jemaat</span></span></a></li>
                            <li class="<?= $siteCurrentPage === 'Galeri.php' ? 'active' : '' ?>"><a href="Galeri.php"><span class="site-dropdown-icon"><i class="fa fa-image" aria-hidden="true"></i></span><span class="site-dropdown-copy"><span class="site-dropdown-title">Galeri</span><span class="site-dropdown-description">Dokumentasi kegiatan</span></span></a></li>
                        </ul>
                    </li>
                    <li class="<?= $siteCurrentPage === 'jemaat.php' ? 'active' : '' ?>"><a href="jemaat.php">Jemaat</a></li>
                    <li class="<?= $siteCurrentPage === 'Warta Jemaat.php' ? 'active' : '' ?>"><a href="Warta Jemaat.php">Warta Jemaat</a></li>
                    <li class="<?= $siteCurrentPage === 'Struktur Gereja.php' ? 'active' : '' ?>"><a href="Struktur Gereja.php">Struktur Gereja</a></li>
                    <li class="dropdown<?= $siteIsActivityPage ? ' active' : '' ?>">
                        <a href="#" aria-haspopup="true" aria-expanded="false">Kegiatan Gereja <i class="fa fa-angle-down"></i></a>
                        <ul class="dropdown-menu">
                            <li class="<?= $siteCurrentPage === 'Remaja Naposo.php' ? 'active' : '' ?>"><a href="Remaja Naposo.php"><span class="site-dropdown-icon"><i class="fa fa-users" aria-hidden="true"></i></span><span class="site-dropdown-copy"><span class="site-dropdown-title">Remaja Naposo</span><span class="site-dropdown-description">Pelayanan dan kegiatan pemuda</span></span></a></li>
                            <li class="<?= $siteCurrentPage === 'Event.php' ? 'active' : '' ?>"><a href="Event.php"><span class="site-dropdown-icon"><i class="fa fa-calendar" aria-hidden="true"></i></span><span class="site-dropdown-copy"><span class="site-dropdown-title">Event</span><span class="site-dropdown-description">Agenda dan kegiatan gereja</span></span></a></li>
                            <li class="<?= $siteCurrentPage === 'Koor.php' ? 'active' : '' ?>"><a href="Koor.php"><span class="site-dropdown-icon"><i class="fa fa-music" aria-hidden="true"></i></span><span class="site-dropdown-copy"><span class="site-dropdown-title">Koor</span><span class="site-dropdown-description">Pelayanan pujian dan paduan suara</span></span></a></li>
                        </ul>
                    </li>
                    <li class="<?= $siteCurrentPage === 'Peta.php' ? 'active' : '' ?>"><a href="Peta.php">Peta/Maps</a></li>
                </ul>
                <div class="site-header-actions">
                    <div class="menu-search">
                        <a href="javascript:void(0);" class="search-btn" aria-label="Buka pencarian"><i class="fa fa-search" aria-hidden="true"></i></a>
                        <div class="search-box">
                            <form onsubmit="return searchContent();">
                                <input type="text" id="searchInput" placeholder="Search..." required>
                                <button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
                            </form>
                        </div>
                    </div>
                    <a class="site-schedule-cta" href="index.php#jadwal-ibadah">Jadwal Ibadah</a>
                </div>
            </nav>
        </div>
    </div>
</div>
<!-- END HEADER & NAVIGATION -->

<script>
    function searchContent() {
        const input = document.getElementById("searchInput").value.toLowerCase();
        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
        let found = false;

        // Hapus highlight sebelumnya
        document.querySelectorAll(".highlight").forEach(el => {
            el.outerHTML = el.innerHTML;
        });

        // Cari dan sorot hasil
        while (walker.nextNode()) {
            const node = walker.currentNode;
            const parent = node.parentNode;

            if (node.nodeValue.toLowerCase().includes(input)) {
                const regex = new RegExp(`(${input})`, "gi");
                const highlightedHTML = node.nodeValue.replace(regex, '<span class="highlight">$1</span>');
                const tempDiv = document.createElement("div");
                tempDiv.innerHTML = highlightedHTML;

                while (tempDiv.firstChild) {
                    parent.insertBefore(tempDiv.firstChild, node);
                }
                parent.removeChild(node);
                found = true;
            }
        }

        if (found) {
            const firstResult = document.querySelector(".highlight");
            if (firstResult) {
                firstResult.scrollIntoView({ behavior: "smooth", block: "center" });
            }
            alert(`Hasil pencarian untuk: "${input}" telah disorot.`);
        } else {
            alert(`Tidak ada hasil ditemukan untuk: "${input}".`);
        }

        return false; // Mencegah reload halaman
    }

    // Tambahkan CSS untuk highlight
    const style = document.createElement("style");
    style.innerHTML = `
        .highlight {
            background-color: yellow;
            font-weight: bold;
        }
    `;
    document.head.appendChild(style);

    document.querySelector('.search-btn').addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector('.search-box').classList.toggle('active');
    });

    // Toggle menu for mobile
    document.querySelector('.mobi-toggler').addEventListener('click', function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        var navigation = document.querySelector('.header-navigation');
        var isExpanded = navigation.classList.toggle('active');
        this.setAttribute('aria-expanded', String(isExpanded));
    });

    // Dropdown toggle for mobile
    document.querySelectorAll('.header-navigation .dropdown > a').forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (window.innerWidth < 1024) {
                e.preventDefault();
                var parent = this.parentElement;
                var isOpen = !parent.classList.contains('open');
                document.querySelectorAll('.header-navigation .dropdown.open').forEach(function (openDropdown) {
                    openDropdown.classList.remove('open');
                    openDropdown.querySelector(':scope > a').setAttribute('aria-expanded', 'false');
                });
                if (isOpen) {
                    parent.classList.add('open');
                }
                this.setAttribute('aria-expanded', String(isOpen));
            }
        });
    });

    var siteHeader = document.querySelector('.site-main-header');
    var updateStickyHeader = function () {
        siteHeader.classList.toggle('is-scrolled', window.scrollY > 40);
    };

    window.addEventListener('scroll', updateStickyHeader, { passive: true });
    updateStickyHeader();
</script>
<?php if (!$siteIsHomePage): ?>
<section class="site-page-banner" aria-labelledby="site-page-title">
    <div class="site-page-banner-content">
        <h1 id="site-page-title"><?= htmlspecialchars($sitePage['title'], ENT_QUOTES, 'UTF-8') ?></h1>
        <nav class="site-page-breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Beranda</a>
            <span aria-hidden="true">›</span>
            <span aria-current="page"><?= htmlspecialchars($sitePage['title'], ENT_QUOTES, 'UTF-8') ?></span>
        </nav>
    </div>
    <?php if (!$siteIsHistoryPage): ?>
    <i class="site-page-banner-icon fa <?= htmlspecialchars($sitePage['icon'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i>
    <?php endif; ?>
</section>
<main class="site-page-content">
<?php endif; ?>