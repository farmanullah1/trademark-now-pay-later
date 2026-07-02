<?php
/*
 * ============================================================
 * HEADER - Trademark Now Pay Later
 * ============================================================
 * Description: Site header with navigation, branding, and action buttons.
 *              Uses Bootstrap 5 for layout with custom styling.
 * File:         includes/header.php
 * ============================================================
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trademark Now Pay Later - AI Assisted Registration</title>

    <!-- ============================================================
         CDN: Bootstrap 5
         ============================================================ -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ============================================================
         CDN: Font Awesome 6 (Free)
         ============================================================ -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- ============================================================
         CDN: jQuery 3.7.1
         ============================================================ -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- ============================================================
         CDN: jQuery Validation Plugin 1.19.5
         ============================================================ -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

    <!-- ============================================================
         CDN: Bootstrap 5 JS Bundle
         ============================================================ -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ============================================================
         CUSTOM STYLES
         ============================================================ -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- ============================================================
         GOOGLE FONTS (Inter + JetBrains Mono)
         ============================================================ -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

    <!-- ============================================================
         HEADER / NAVIGATION
         ============================================================ -->
    <header class="site-header">
        <div class="header-top">
            <div class="container">
                <div class="header-inner">
                    <!-- Logo -->
                    <a href="index.php" class="header-logo" style="text-decoration: none;">
                        <div class="logo-icon">
                            <img src="images/image.svg" alt="Trademark Now Pay Later Logo" style="width: 100%; height: 100%;">
                        </div>
                        <div class="logo-text">
                            <div class="logo-brand">
                                <span class="logo-main">Trademark <span class="logo-accent">Now</span></span>
                                <span class="logo-divider">|</span>
                                <span class="logo-sub">Pay Later</span>
                            </div>
                            <span class="logo-tagline">AI Assisted Registration</span>
                        </div>
                    </a>

                    <!-- Desktop Actions -->
                    <div class="header-actions d-none d-md-flex">
                        <a href="login.php" class="btn btn-ghost btn-sm">Customer Portal Login</a>
                        <a href="start-filing.php" class="btn btn-primary btn-sm btn-start">Start for $199 <img src="images/image (1).svg" class="lucide lucide-arrow-right" alt="Arrow Right" style="width: 14px; height: 14px; margin-left: 4px; vertical-align: middle;"></a>
                    </div>

                    <!-- Mobile Menu Toggle -->
                    <button class="mobile-toggle d-md-none" id="mobileToggle" aria-label="Toggle navigation">
                        <img src="images/image (2).svg" class="lucide lucide-menu" alt="Menu" style="width: 20px; height: 20px;">
                    </button>
                </div>
            </div>
        </div>

        <!-- Navigation Bar -->
        <nav class="header-nav d-none d-md-block">
            <div class="container">
                <ul class="nav-list">
                    <li><a href="index.php" class="nav-link <?php echo ($page == 'home') ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="start-filing.php" class="nav-link <?php echo ($page == 'start-filing') ? 'active' : ''; ?>">Start Filing</a></li>
                    <li><a href="how-it-works.php" class="nav-link <?php echo ($page == 'how-it-works') ? 'active' : ''; ?>">How It Works</a></li>
                    <li><a href="trademark-search.php" class="nav-link <?php echo ($page == 'trademark-search') ? 'active' : ''; ?>">Trademark Search</a></li>
                    <li><a href="pricing.php" class="nav-link <?php echo ($page == 'pricing') ? 'active' : ''; ?>">Pricing</a></li>
                    <li><a href="scam-alerts.php" class="nav-link <?php echo ($page == 'scam-alerts') ? 'active' : ''; ?>">Scam Alerts</a></li>
                    <li><a href="trademark-news.php" class="nav-link <?php echo ($page == 'trademark-news') ? 'active' : ''; ?>">Trademark News</a></li>
                    <li><a href="resources.php" class="nav-link <?php echo ($page == 'resources') ? 'active' : ''; ?>">Resources</a></li>
                    <li><a href="contact.php" class="nav-link <?php echo ($page == 'contact') ? 'active' : ''; ?>">Contact</a></li>
                </ul>
            </div>
        </nav>

        <!-- Mobile Navigation (hidden by default) -->
        <div class="mobile-nav" id="mobileNav">
            <ul class="mobile-nav-list">
                <li><a href="index.php" class="nav-link <?php echo ($page == 'home') ? 'active' : ''; ?>">Home</a></li>
                <li><a href="start-filing.php" class="nav-link <?php echo ($page == 'start-filing') ? 'active' : ''; ?>">Start Filing</a></li>
                <li><a href="how-it-works.php" class="nav-link <?php echo ($page == 'how-it-works') ? 'active' : ''; ?>">How It Works</a></li>
                <li><a href="trademark-search.php" class="nav-link <?php echo ($page == 'trademark-search') ? 'active' : ''; ?>">Trademark Search</a></li>
                <li><a href="pricing.php" class="nav-link <?php echo ($page == 'pricing') ? 'active' : ''; ?>">Pricing</a></li>
                <li><a href="scam-alerts.php" class="nav-link <?php echo ($page == 'scam-alerts') ? 'active' : ''; ?>">Scam Alerts</a></li>
                <li><a href="trademark-news.php" class="nav-link <?php echo ($page == 'trademark-news') ? 'active' : ''; ?>">Trademark News</a></li>
                <li><a href="resources.php" class="nav-link <?php echo ($page == 'resources') ? 'active' : ''; ?>">Resources</a></li>
                <li><a href="contact.php" class="nav-link <?php echo ($page == 'contact') ? 'active' : ''; ?>">Contact</a></li>
            </ul>
            <div class="mobile-actions">
                <a href="login.php" class="btn btn-ghost btn-sm btn-block">Customer Portal Login</a>
                <a href="start-filing.php" class="btn btn-primary btn-sm btn-block">Start for $199</a>
            </div>
        </div>
    </header>

    <!-- ============================================================
     SPACER FOR FIXED HEADER
     ============================================================ -->
    <div class="header-spacer"></div>