<?php
/*
 * ============================================================
 * TRADEMARK NOW PAY LATER - Index Page
 * ============================================================
 * Description: Homepage for the trademark filing support platform.
 *              Built with Bootstrap 5, jQuery, and custom CSS/JS.
 * File:         index.php
 * Includes:     header.php, footer.php
 * Assets:       assets/css/style.css, assets/js/custom.js
 * ============================================================
 */
$page = 'home';
include 'includes/header.php';
?>

<!-- ============================================================
     MAIN CONTENT
     ============================================================ -->
<main class="main-content">

    <!-- ============================================================
         HERO SECTION
         ============================================================ -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <!-- Hero Text -->
                <div class="col-lg-6 text-center text-lg-start">
                    <span class="badge-hero">
                        <img src="images/image (14).svg" class="lucide lucide-sparkles" alt="Sparkles" style="width: 24px; height: 24px;">
                        Trademark Filing Support Since 2019
                    </span>
                    <h1 class="hero-title">Start Your Trademark Application for <span class="text-primary-brand">$199</span> Today</h1>
                    <p class="hero-subtitle">AI assisted trademark registration with a secure customer portal, clear pricing, and status tracking from filing to serial number.</p>
                    <div class="hero-actions">
                        <button class="btn btn-primary btn-hero">Start for $199 <img src="images/image (1).svg" class="lucide lucide-arrow-right" alt="Arrow right" style="width: 24px; height: 24px;"></button>
                        <button class="btn btn-outline-secondary btn-hero"><img src="images/image (13).svg" class="lucide lucide-search" alt="Search" style="width: 24px; height: 24px;"> Search My Trademark</button>
                    </div>
                    <div class="hero-disclaimer">
                        <img src="images/image (19).svg" class="lucide lucide-info" alt="Info" style="width: 24px; height: 24px;">
                        <span>Not affiliated with the USPTO. Private support application.</span>
                    </div>
                </div>
                <!-- Hero Card -->
                <div class="col-lg-6">
                    <div class="hero-card">
                        <div class="hero-card-header">
                            <div class="hero-card-status">
                                <span class="status-dot"></span>
                                <span class="status-label">TRADEMARK STATUS: PREPARATION</span>
                            </div>
                            <span class="status-serial">SERIAL: PENDING FILING</span>
                        </div>
                        <div class="hero-card-body">
                            <div class="hero-card-top">
                                <div>
                                    <span class="class-badge">CLASS 042 (TECHNOLOGY SAAS)</span>
                                    <h3 class="brand-name">SAASIFY NOW</h3>
                                    <p class="brand-owner">Owner: Saasify Ventures LLC</p>
                                </div>
                                <span class="status-pill">Pre-payment authorized</span>
                            </div>
                            <div class="milestone-tracker">
                                <div class="milestone-header">
                                    <span>Filing Milestone Tracker</span>
                                    <span class="text-primary-brand">Pending Serial #</span>
                                </div>
                                <div class="progress-bar-track">
                                    <div class="progress-bar-fill" style="width:45%;"></div>
                                </div>
                                <div class="milestone-steps">
                                    <span class="active">Drafted</span>
                                    <span class="active">Reviewed</span>
                                    <span class="active-warning">Ready to File</span>
                                    <span>USPTO Filed</span>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="doc-card">
                                        <span class="doc-label">Uploaded Documents</span>
                                        <div class="doc-name">
                                            <img src="images/image (11).svg" class="lucide lucide-file-text" alt="File text" style="width: 24px; height: 24px;">
                                            logo_artwork.png
                                        </div>
                                        <p class="doc-desc">Valid specimens attached for Class 42 usage.</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="doc-card">
                                        <span class="doc-label">
                                            <img src="images/image (14).svg" class="lucide lucide-sparkles" alt="Sparkles" style="width: 24px; height: 24px;">
                                            AI Class Suggestion
                                        </span>
                                        <div class="doc-name text-primary-brand">Class 042 (Computer Software SaaS)</div>
                                        <p class="doc-desc">98% confidence matching your Goods and Services input.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="hero-card-badge">
                            <img src="images/image (1).svg" class="lucide lucide-circle-check-big" alt="Circle check big" style="width: 24px; height: 24px;">
                            <div>
                                <span class="badge-label">FEES SECURED</span>
                                <span class="badge-value">$350 USPTO Fee Deferred</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         STATS STRIP
         ============================================================ -->
    <section class="stats-strip">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-item">
                        <span class="stat-number">2019</span>
                        <span class="stat-label">SUPPORTING FILERS SINCE</span>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-item">
                        <span class="stat-number"><img src="images/image (10).svg" class="lucide lucide-shield" alt="Shield" style="width: 24px; height: 24px;"> Private</span>
                        <span class="stat-label">FILING SUPPORT PLATFORM</span>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-item">
                        <span class="stat-number">SSL Encrypted</span>
                        <span class="stat-label">SECURE CUSTOMER PORTAL</span>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-item">
                        <span class="stat-number">$199 / $298</span>
                        <span class="stat-label">TRANSPARENT PRIVATE FEES</span>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-item">
                        <span class="stat-number">SMS + Email</span>
                        <span class="stat-label">FILING STATUS NOTIFICATIONS</span>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-item">
                        <span class="stat-number text-rose-400">No Affiliation</span>
                        <span class="stat-label">WITHOUT FEDERAL GOVERNMENT</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         HOW IT WORKS
         ============================================================ -->
    <section class="how-it-works">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-badge">Innovative Pricing Flow</span>
                <h2 class="section-title">How the Trademark Now Pay Later Model Works</h2>
                <p class="section-desc">We separate our private filing support fees from government fees, ensuring zero roadblocks for active businesses.</p>
            </div>
            <div class="row g-4 pt-4">
                <div class="col-md-6 col-lg-4">
                    <div class="step-card">
                        <span class="step-number">1</span>
                        <div class="step-icon"><img src="images/image (11).svg" class="lucide lucide-file-text" alt="File text" style="width: 24px; height: 24px;"></div>
                        <h4 class="step-title">Complete Application</h4>
                        <p class="step-desc">Submit trademark details, logos, specimens, and classification information in under 5 minutes.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="step-card">
                        <span class="step-number">2</span>
                        <div class="step-icon"><img src="images/image (12).svg" class="lucide lucide-credit-card" alt="Credit card" style="width: 24px; height: 24px;"></div>
                        <h4 class="step-title">Pay $199 Today</h4>
                        <p class="step-desc">Process our private assistance and vetting service fee today to initiate manual review.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="step-card">
                        <span class="step-number">3</span>
                        <div class="step-icon"><img src="images/image (13).svg" class="lucide lucide-clock" alt="Clock" style="width: 24px; height: 24px;"></div>
                        <h4 class="step-title">Prepare &amp; File</h4>
                        <p class="step-desc">Our operations staff compile, verify, and file your paperwork within 3 business days.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="step-card">
                        <span class="step-number">4</span>
                        <div class="step-icon"><img src="images/image (14).svg" class="lucide lucide-sparkles" alt="Sparkles" style="width: 24px; height: 24px;"></div>
                        <h4 class="step-title">USPTO Serial #</h4>
                        <p class="step-desc">Your official serial number is generated by the federal United States registry.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="step-card">
                        <span class="step-number">5</span>
                        <div class="step-icon"><img src="images/image (1).svg" class="lucide lucide-circle-check-big" alt="Circle check big" style="width: 24px; height: 24px;"></div>
                        <h4 class="step-title">Government Fee</h4>
                        <p class="step-desc">Your pre-authorized payment method is automatically processed for the $350 USPTO class fee.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="step-card">
                        <span class="step-number">6</span>
                        <div class="step-icon"><img src="images/image (13).svg" class="lucide lucide-user" alt="User" style="width: 24px; height: 24px;"></div>
                        <h4 class="step-title">Track Progress</h4>
                        <p class="step-desc">Receive instant status timelines, certificates, and alerts in your secure dashboard portal.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         PRICING SECTION
         ============================================================ -->
    <section class="pricing-section">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-badge">Straightforward Pricing</span>
                <h2 class="section-title">Select Your Private Trademark Assistance Plan</h2>
                <p class="section-desc">Simple private service fees with automatic deferred government fee processing.</p>
            </div>
            <div class="row g-4 justify-content-center">
                <!-- Standard Plan -->
                <div class="col-lg-5">
                    <div class="pricing-card">
                        <div class="pricing-card-header">
                            <div>
                                <h3 class="pricing-title">Standard Trademark Filing</h3>
                                <p class="pricing-subtitle">Our most popular filing support program</p>
                            </div>
                            <span class="pricing-tag">3-DAY PROCESSING</span>
                        </div>
                        <div class="pricing-price">
                            <span class="price-amount">$199</span>
                            <span class="price-period">Today</span>
                        </div>
                        <div class="pricing-features">
                            <h4 class="features-heading">Package Includes:</h4>
                            <ul class="features-list">
                                <li><img src="images/image (1).svg" class="lucide lucide-circle-check-big" alt="Circle check big" style="width: 24px; height: 24px;"> AI-assisted trademark application</li>
                                <li><img src="images/image (1).svg" class="lucide lucide-circle-check-big" alt="Circle check big" style="width: 24px; height: 24px;"> Application preparation</li>
                                <li><img src="images/image (1).svg" class="lucide lucide-circle-check-big" alt="Circle check big" style="width: 24px; height: 24px;"> Trademark classification assistance</li>
                                <li><img src="images/image (1).svg" class="lucide lucide-circle-check-big" alt="Circle check big" style="width: 24px; height: 24px;"> Customer portal access</li>
                                <li><img src="images/image (1).svg" class="lucide lucide-circle-check-big" alt="Circle check big" style="width: 24px; height: 24px;"> Secure document upload</li>
                                <li><img src="images/image (1).svg" class="lucide lucide-circle-check-big" alt="Circle check big" style="width: 24px; height: 24px;"> Email and SMS updates</li>
                                <li><img src="images/image (1).svg" class="lucide lucide-circle-check-big" alt="Circle check big" style="width: 24px; height: 24px;"> Application filed within 3 business days</li>
                            </ul>
                        </div>
                        <div class="pricing-footer">
                            <p class="pricing-disclaimer">After your USPTO serial number is issued, your authorized payment method will automatically be charged the applicable USPTO government filing fee of $350 per class.</p>
                            <button class="btn btn-primary btn-block">Select Standard Plan</button>
                        </div>
                    </div>
                </div>
                <!-- Urgent Plan -->
                <div class="col-lg-5">
                    <div class="pricing-card pricing-card-featured">
                        <span class="featured-badge">RECOMMENDED FOR RUSH</span>
                        <div class="pricing-card-header">
                            <div>
                                <h3 class="pricing-title">Urgent Filing</h3>
                                <p class="pricing-subtitle text-primary-brand">Priority 24-hour dispatch queue</p>
                            </div>
                            <span class="pricing-tag urgent">24-HOUR RUSH</span>
                        </div>
                        <div class="pricing-price">
                            <span class="price-amount">$298</span>
                            <span class="price-period">Today</span>
                        </div>
                        <div class="pricing-features">
                            <h4 class="features-heading">Everything in Standard, plus:</h4>
                            <ul class="features-list">
                                <li><img src="images/image (1).svg" class="lucide lucide-circle-check-big" alt="Circle check big" style="width: 24px; height: 24px;"> <strong>Priority specialist review</strong></li>
                                <li><img src="images/image (1).svg" class="lucide lucide-circle-check-big" alt="Circle check big" style="width: 24px; height: 24px;"> <strong>Rush processing</strong></li>
                                <li><img src="images/image (1).svg" class="lucide lucide-circle-check-big" alt="Circle check big" style="width: 24px; height: 24px;"> <strong>Filing within 24 hours guaranteed</strong></li>
                                <li><img src="images/image (1).svg" class="lucide lucide-circle-check-big" alt="Circle check big" style="width: 24px; height: 24px;"> <strong>Priority customer support channel</strong></li>
                            </ul>
                        </div>
                        <div class="pricing-footer">
                            <p class="pricing-disclaimer">Includes a $99 rush processing fee. After your USPTO serial number is issued, your authorized payment method will automatically be charged the applicable USPTO government filing fee of $350 per class.</p>
                            <button class="btn btn-dark btn-block">Select Urgent Plan</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pricing-notice">
                <img src="images/image (19).svg" class="lucide lucide-info" alt="Info" style="width: 24px; height: 24px;">
                <div><strong>Multi-class trademark application notice:</strong> For multi-class trademark applications, please use our live chat inside your portal or <button class="notice-link">contact support</button> for a customized filing quote before submission.</div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         AI SEARCH / VETTING SECTION
         ============================================================ -->
    <section class="search-section">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-badge">AI Risk Vetting Playground</span>
                <h2 class="section-title">Phonetic &amp; Direct Trademark Search Vetting</h2>
                <p class="section-desc">Run our customized AI risk analyzer tool to scan mock USPTO conflict patterns instantly.</p>
            </div>
            <div class="search-card">
                <form id="searchForm" class="search-form">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label-sm">Trademark Wordmark Name</label>
                            <div class="input-icon-wrapper">
                                <img src="images/image (13).svg" class="lucide lucide-search input-icon" alt="Search" style="width: 24px; height: 24px;">
                                <input type="text" name="trademark" class="form-control" placeholder="Enter brand name (e.g., Acme, Crypto, Saasify)..." required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label-sm">Class of Goods</label>
                            <select name="class" class="form-select">
                                <option value="009">Class 009 (Technology/Software)</option>
                                <option value="025">Class 025 (Clothing/Apparel)</option>
                                <option value="035">Class 035 (Advertising/Retail)</option>
                                <option value="042" selected>Class 042 (SaaS Services)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-sm">Goods &amp; Services Description</label>
                            <input type="text" name="description" class="form-control" placeholder="Describe your product usage..." value="SaaS software platform and digital web application services">
                        </div>
                    </div>
                    <div class="search-actions">
                        <span class="search-status">
                            <img src="images/image (14).svg" class="lucide lucide-sparkles" alt="Sparkles" style="width: 24px; height: 24px;">
                            VETTING COGNITIVE ANALYSIS READY
                        </span>
                        <button type="submit" class="btn btn-dark search-btn">Search Trademark <img src="images/image (1).svg" class="lucide lucide-arrow-right" alt="Arrow right" style="width: 24px; height: 24px;"></button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- ============================================================
         PORTAL WORKSPACE
         ============================================================ -->
    <section class="portal-section">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-badge">Portal Experience</span>
                <h2 class="section-title">Interactive Customer Portal Workspace</h2>
                <p class="section-desc">Click the workspace tabs below to experience a preview of our deep dashboard utility built for active tracking.</p>
            </div>
            <div class="portal-card">
                <!-- Tabs -->
                <ul class="portal-tabs" id="portalTabs" role="tablist">
                    <li class="portal-tab active" role="tab" data-tab="overview">
                        <img src="images/image (1).svg" class="lucide lucide-circle-check-big" alt="Circle check big" style="width: 24px; height: 24px;">
                        Overview
                    </li>
                    <li class="portal-tab" role="tab" data-tab="status">
                        <img src="images/image (13).svg" class="lucide lucide-clock" alt="Clock" style="width: 24px; height: 24px;">
                        Trademark Status
                    </li>
                    <li class="portal-tab" role="tab" data-tab="documents">
                        <img src="images/image (11).svg" class="lucide lucide-file-text" alt="File text" style="width: 24px; height: 24px;">
                        Documents
                    </li>
                    <li class="portal-tab" role="tab" data-tab="payments">
                        <img src="images/image (12).svg" class="lucide lucide-credit-card" alt="Credit card" style="width: 24px; height: 24px;">
                        Payments
                    </li>
                    <li class="portal-tab" role="tab" data-tab="messages">
                        <img src="images/image (10).svg" class="lucide lucide-message-square" alt="Message square" style="width: 24px; height: 24px;">
                        Messages
                    </li>
                    <li class="portal-tab" role="tab" data-tab="alerts">
                        <img src="images/image (1).svg" class="lucide lucide-bell" alt="Bell" style="width: 24px; height: 24px;">
                        Alerts
                    </li>
                    <li class="portal-tab" role="tab" data-tab="support">
                        <img src="images/image (19).svg" class="lucide lucide-circle-question-mark" alt="Circle question mark" style="width: 24px; height: 24px;">
                        Support Help
                    </li>
                </ul>
                <!-- Tab Content -->
                <div class="portal-content">
                    <div class="portal-pane active" id="pane-overview">
                        <div class="row g-3">
                            <div class="col-sm-6 col-lg-3">
                                <div class="portal-info-card">
                                    <span class="portal-info-label">TRADEMARK NAME</span>
                                    <span class="portal-info-value">ACME FLOW</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="portal-info-card">
                                    <span class="portal-info-label">APPLICANT OWNER</span>
                                    <span class="portal-info-value">Jane Cooper</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="portal-info-card">
                                    <span class="portal-info-label">SERIAL NUMBER</span>
                                    <span class="portal-info-value text-primary-brand">USPTO-97812044</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="portal-info-card">
                                    <span class="portal-info-label">GOV FEE STATUS</span>
                                    <span class="portal-info-value text-emerald-600">Charged &amp; Settled</span>
                                </div>
                            </div>
                        </div>
                        <div class="portal-action-card">
                            <div>
                                <strong class="portal-action-title">Action Required: Upload Design Specimen</strong>
                                <p class="portal-action-desc">Provide an image illustrating how the logo is viewed on your actual SaaS platform.</p>
                            </div>
                            <button class="btn btn-primary btn-sm">Resolve Task Now</button>
                        </div>
                    </div>
                    <div class="portal-pane" id="pane-status">
                        <p class="portal-placeholder">Trademark status details will appear here.</p>
                    </div>
                    <div class="portal-pane" id="pane-documents">
                        <p class="portal-placeholder">Uploaded documents will appear here.</p>
                    </div>
                    <div class="portal-pane" id="pane-payments">
                        <p class="portal-placeholder">Payment history and invoices will appear here.</p>
                    </div>
                    <div class="portal-pane" id="pane-messages">
                        <p class="portal-placeholder">Messages from your support team will appear here.</p>
                    </div>
                    <div class="portal-pane" id="pane-alerts">
                        <p class="portal-placeholder">Recent alerts and notifications will appear here.</p>
                    </div>
                    <div class="portal-pane" id="pane-support">
                        <p class="portal-placeholder">Support resources and contact options will appear here.</p>
                    </div>
                </div>
                <div class="portal-footer">
                    <button class="btn btn-primary portal-demo-btn">Explore Live Demo Portal Dashboard <img src="images/image (1).svg" class="lucide lucide-arrow-right" alt="Arrow right" style="width: 24px; height: 24px;"></button>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         SCAM ALERTS / SECURITY SECTION
         ============================================================ -->
    <section class="scam-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5 text-center text-lg-start">
                    <span class="scam-badge">
                        <img src="images/image (2).svg" class="lucide lucide-shield-alert" alt="Shield alert" style="width: 24px; height: 24px;">
                        Active Consumer Warning
                    </span>
                    <h2 class="scam-title">Protect Your Brand From Deceptive Trademark Scams</h2>
                    <p class="scam-desc">Trademark applicants are frequently targeted by malicious scam entities mailing realistic physical invoices and official-looking renewal notices.</p>
                    <button class="btn btn-white scam-btn">Learn How to Avoid Trademark Scams <img src="images/image (1).svg" class="lucide lucide-arrow-right" alt="Arrow right" style="width: 24px; height: 24px;"></button>
                </div>
                <div class="col-lg-7">
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="scam-card">
                                <div class="scam-icon"><img src="images/image (2).svg" class="lucide lucide-octagon-alert" alt="Octagon alert" style="width: 24px; height: 24px;"></div>
                                <h4 class="scam-card-title">Deceptive Private Invoices</h4>
                                <p class="scam-card-desc">Scammers harvest newly filed serial records to mail premium $1,500+ paper invoices demanding immediate payments for fake "Global Trademark Registries".</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="scam-card">
                                <div class="scam-icon"><img src="images/image (2).svg" class="lucide lucide-octagon-alert" alt="Octagon alert" style="width: 24px; height: 24px;"></div>
                                <h4 class="scam-card-title">Misleading Renewal Letters</h4>
                                <p class="scam-card-desc">Entities with official-looking names (e.g. "Patent and Trademark Agency") issue urgent letters warning you that your mark will expire unless you pay immediate renewal fees.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="scam-card">
                                <div class="scam-icon"><img src="images/image (2).svg" class="lucide lucide-octagon-alert" alt="Octagon alert" style="width: 24px; height: 24px;"></div>
                                <h4 class="scam-card-title">Fake USPTO Inquiries</h4>
                                <p class="scam-card-desc">Deceptive emails mimicking federal examiners ask you to immediately click links to process payment processing or risk application cancellation.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="scam-card scam-card-shield">
                                <div class="scam-icon"><img src="images/image (10).svg" class="lucide lucide-shield" alt="Shield" style="width: 24px; height: 24px;"></div>
                                <h4 class="scam-card-title text-blue-300">How We Shield You</h4>
                                <p class="scam-card-desc text-blue-200/80">We act as your dedicated digital barrier. Our operations specialists verify every document, block junk physical mail, and secure your filings.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         NEWS / BLOG SECTION
         ============================================================ -->
    <section class="news-section">
        <div class="container">
            <div class="news-header">
                <div>
                    <span class="section-badge">Educational Hub</span>
                    <h2 class="section-title">Latest Intellectual Property Updates &amp; News</h2>
                </div>
                <button class="btn btn-outline-secondary btn-sm news-btn">Browse News Feed</button>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="news-card">
                        <div class="news-card-body">
                            <div class="news-meta">
                                <span>USPTO Updates</span>
                                <span>June 28, 2026</span>
                            </div>
                            <h3 class="news-title">New USPTO TEAS Electronic Filing Requirements</h3>
                            <p class="news-desc">Federal examiners implement upgraded security protocols for electronic filings. Explore how this impacts application processing times.</p>
                        </div>
                        <div class="news-card-footer">
                            <span class="news-read-time">4 MIN READ</span>
                            <button class="news-read-link">Read Article</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="news-card">
                        <div class="news-card-body">
                            <div class="news-meta">
                                <span>Scam Alerts</span>
                                <span>June 24, 2026</span>
                            </div>
                            <h3 class="news-title">Mailed Invoice Scams Rising Nationwide</h3>
                            <p class="news-desc">The USPTO releases warning checklists detailing a spike in realistic physical letters demanding immediate registration renewals.</p>
                        </div>
                        <div class="news-card-footer">
                            <span class="news-read-time">5 MIN READ</span>
                            <button class="news-read-link">Read Article</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="news-card">
                        <div class="news-card-body">
                            <div class="news-meta">
                                <span>Filing Tips</span>
                                <span>June 18, 2026</span>
                            </div>
                            <h3 class="news-title">Small Business Brand Protection Strategies</h3>
                            <p class="news-desc">Filing early prevents expensive brand disputes. Discover how trademarking prior to launching preserves corporate equity.</p>
                        </div>
                        <div class="news-card-footer">
                            <span class="news-read-time">3 MIN READ</span>
                            <button class="news-read-link">Read Article</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         FAQ SECTION
         ============================================================ -->
    <section class="faq-section">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-badge">FAQ Center</span>
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-desc">Get direct, honest answers regarding our private assistance program, payment methods, and legal limits.</p>
            </div>
            <div class="faq-list">
                <!-- FAQ Item 1 -->
                <div class="faq-item">
                    <button class="faq-question">
                        <span>Is Trademark Now Pay Later affiliated with the USPTO?</span>
                        <img src="images/image (10).svg" class="lucide lucide-chevron-down faq-chevron" alt="Chevron down" style="width: 24px; height: 24px;">
                    </button>
                    <div class="faq-answer">
                        No. Trademark Now Pay Later is a private filing support platform helping business owners with research, classification, tracking, and application preparation since 2019. We are not a government agency, not affiliated with the USPTO, and we do not issue official registrations ourselves. We act as a software assistant and processing service.
                    </div>
                </div>
                <!-- FAQ Item 2 -->
                <div class="faq-item">
                    <button class="faq-question">
                        <span>How does the $199 standard filing fee and $350 government fee work?</span>
                        <img src="images/image (10).svg" class="lucide lucide-chevron-down faq-chevron" alt="Chevron down" style="width: 24px; height: 24px;">
                    </button>
                    <div class="faq-answer">
                        The $199 is our private service fee for application preparation, classification assistance, document review, and portal access. The $350 is the USPTO government filing fee per class, which is automatically charged to your authorized payment method after your serial number is issued. This allows you to start the process with a smaller upfront payment.
                    </div>
                </div>
                <!-- FAQ Item 3 -->
                <div class="faq-item">
                    <button class="faq-question">
                        <span>Are the private fees and USPTO fees refundable?</span>
                        <img src="images/image (10).svg" class="lucide lucide-chevron-down faq-chevron" alt="Chevron down" style="width: 24px; height: 24px;">
                    </button>
                    <div class="faq-answer">
                        Our private service fees are non-refundable once our team has begun processing your application, as we invest significant time and resources into each filing. USPTO government fees are non-refundable once filed with the federal government. Please review our full refund policy for detailed terms.
                    </div>
                </div>
                <!-- FAQ Item 4 -->
                <div class="faq-item">
                    <button class="faq-question">
                        <span>Does submitting an application guarantee trademark registration?</span>
                        <img src="images/image (10).svg" class="lucide lucide-chevron-down faq-chevron" alt="Chevron down" style="width: 24px; height: 24px;">
                    </button>
                    <div class="faq-answer">
                        No. Filing a trademark application does not guarantee registration. The USPTO has the final authority to approve or reject applications based on their examination criteria, including likelihood of confusion, descriptiveness, and other factors. Our service helps you prepare and file a strong application, but we cannot guarantee approval.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         CTA / FINAL SECTION
         ============================================================ -->
    <section class="cta-section">
        <div class="container text-center">
            <span class="cta-badge">
                <img src="images/image (13).svg" class="lucide lucide-award" alt="Award" style="width: 24px; height: 24px;">
                Start Vetting in 5 Minutes
            </span>
            <h2 class="cta-title">Ready to Secure and Lock Your Intellectual Property?</h2>
            <p class="cta-desc">Join thousands of small business owners who protect their commercial identity. Pay our flat private service fee today and defer government fees until after filing.</p>
            <div class="cta-actions">
                <button class="btn btn-primary btn-cta">Start My Application For $199 <img src="images/image (1).svg" class="lucide lucide-arrow-right" alt="Arrow right" style="width: 24px; height: 24px;"></button>
                <button class="btn btn-outline-secondary btn-cta">Message Operations Staff</button>
            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>