<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Trademark Now | Pay Later'; ?></title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap-grid.min.css">
    
    <link rel="stylesheet" href="assets/css/style.css">
    
    <?php if(isset($page_css)): ?>
        <link rel="stylesheet" href="assets/css/<?php echo $page_css; ?>">
    <?php endif; ?>
</head>
<body class="site-body">
    <div id="root" class="site-wrapper">
        <header class="site-header">
            <div class="header-top border-bottom-light">
                <div class="container">
                    <div class="header-top-inner">
                        <div class="brand-logo" onclick="window.location.href='index.php'">
                            <div class="logo-icon">
                                <svg viewBox="0 0 100 100" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M50 12 L85 24 C85 58 68 78 50 88 C32 78 15 58 15 24 Z" fill="#0F172A" stroke="#2563EB" stroke-width="5" stroke-linejoin="round"></path>
                                    <circle cx="35" cy="40" r="2.5" fill="#3B82F6" opacity="0.6"></circle>
                                    <circle cx="65" cy="40" r="2.5" fill="#3B82F6" opacity="0.6"></circle>
                                    <line x1="35" y1="40" x2="50" y2="40" stroke="#3B82F6" stroke-width="1.5" stroke-dasharray="3,3" opacity="0.6"></line>
                                    <line x1="65" y1="40" x2="50" y2="40" stroke="#3B82F6" stroke-width="1.5" stroke-dasharray="3,3" opacity="0.6"></line>
                                    <text x="50" y="48" text-anchor="middle" font-family="system-ui, sans-serif" font-size="26" font-weight="900" fill="#FFFFFF" letter-spacing="-1">TM</text>
                                    <path d="M32 58 L46 70 L72 38" fill="none" stroke="#10B981" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <circle cx="72" cy="38" r="4.5" fill="#10B981"></circle>
                                    <circle cx="72" cy="38" r="8" fill="none" stroke="#10B981" stroke-width="1" opacity="0.5"></circle>
                                </svg>
                            </div>
                            <div class="brand-text">
                                <div class="brand-title">
                                    Trademark <span class="text-blue">Now</span> <span class="brand-divider">|</span> <span class="text-muted">Pay Later</span>
                                </div>
                                <span class="brand-subtitle">AI Assisted Registration</span>
                            </div>
                        </div>

                        <div class="header-actions desktop-only">
                            <button class="btn btn-text" onclick="window.location.href='login.php'">Customer Portal Login</button>
                            <button class="btn btn-primary" onclick="window.location.href='apply.php'">
                                Start for $199 
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-sm"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="header-nav desktop-only">
                <div class="container">
                    <nav class="main-nav">
                        <a href="index.php" class="nav-link active">Home</a>
                        <a href="apply.php" class="nav-link">Start Filing</a>
                        <a href="#" class="nav-link">How It Works</a>
                        <a href="#" class="nav-link">Trademark Search</a>
                        <a href="#" class="nav-link">Pricing</a>
                        <a href="#" class="nav-link">Scam Alerts</a>
                        <a href="#" class="nav-link">Trademark News</a>
                        <a href="#" class="nav-link">Resources</a>
                        <a href="#" class="nav-link">Contact</a>
                    </nav>
                </div>
            </div>
        </header>
        
        <div class="header-spacer"></div>
        
        <main class="site-main">