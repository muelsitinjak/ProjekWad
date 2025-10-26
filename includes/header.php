<?php
/**
 * Header Template
 */
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'Solusi B2B terbaik untuk pertumbuhan bisnis yang berkelanjutan'; ?>">
    <link rel="stylesheet" href="/b2b-lead-generation/assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="/b2b-lead-generation/assets/images/favicon.ico">
</head>
<body>
    <!-- Navigation -->
    <header class="header">
        <nav class="nav">
            <div class="container">
                <div class="nav-brand">
                    <a href="/b2b-lead-generation/" class="logo">
                        <img src="/b2b-lead-generation/assets/images/logo.png" alt="B2B Solutions" onerror="this.style.display='none'">
                        <span>B2B Solutions</span>
                    </a>
                </div>
                
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="/b2b-lead-generation/" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="/b2b-lead-generation/pages/products.php" class="nav-link">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a href="/b2b-lead-generation/pages/about.php" class="nav-link">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a href="/b2b-lead-generation/pages/services.php" class="nav-link">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a href="/b2b-lead-generation/pages/contact.php" class="nav-link">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a href="/b2b-lead-generation/admin/login.php" class="nav-link admin-login">Admin</a>
                    </li>
                </ul>

                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </nav>
    </header>

    <main class="main-content">