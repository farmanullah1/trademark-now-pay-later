<?php 
$page_title = "Portal Login | Trademark Now";
$page_css = "login.css";
include 'includes/header.php'; 
?>

<section class="auth-section">
    <div class="container auth-container">
        <div class="auth-card shadow-lg">
            <div class="auth-header text-center">
                <h2>Customer Portal Access</h2>
                <p>Log in with your email to view filing progress, upload documents, or approve fee advancements.</p>
            </div>
            
            <form class="auth-form" action="portal.php" method="POST">
                <div class="form-group">
                    <label class="form-label uppercase">Account Email Address</label>
                    <div class="input-icon-wrapper">
                        <input type="email" name="email" id="input-login-email" class="form-control" placeholder="e.g. jane@acmestudio.io" required>
                        <svg xmlns="http://www.w3.org/2000/svg" class="input-icon text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path><rect x="2" y="4" width="20" height="16" rx="2"></rect></svg>
                    </div>
                </div>
                <button type="submit" id="btn-login-submit" class="btn btn-primary btn-block">Authenticate Portal Session</button>
            </form>
            
            <div class="auth-footer border-top-light">
                <div class="help-text">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><path d="M12 17h.01"></path></svg>
                    <span>Don't have an application yet? <a href="apply.php" class="text-blue">Start Filing</a> to automatically register.</span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>