<?php 
$page_title = "Fast Track Application | Trademark Now";
$page_css = "apply.css";
include 'includes/header.php'; 
?>

<section class="apply-section">
    <div class="container">
        
        <div class="apply-header">
            <span class="badge-pill">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon-sm text-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z"></path></svg>
                Fast Track Filing Application
            </span>
            <h1 class="apply-title">AI Assisted Registration Registry</h1>
            
            <div class="progress-tracker">
                <div class="progress-step active">1</div>
                <div class="progress-line"></div>
                <div class="progress-step">2</div>
                <div class="progress-line"></div>
                <div class="progress-step">3</div>
            </div>
            <div class="progress-labels">
                <span class="label-active">Trademark</span>
                <span>Applicant</span>
                <span>Review & Repay</span>
            </div>
        </div>

        <div class="row apply-grid">
            <div class="col-lg-8">
                <div class="apply-card shadow-lg">
                    <div class="step-intro">
                        <h3>Step 1: Your Brand & Classes</h3>
                        <p>Specify what trademark words you are protecting and pick the appropriate goods/services classes</p>
                    </div>

                    <form id="trademark-form" method="POST" action="process_step1.php">
                        
                        <div class="form-group border-bottom-light pb-custom">
                            <label class="form-label">Select Filing Speed & Private Plan</label>
                            <div class="row">
                                <div class="col-md-6 plan-col">
                                    <label class="plan-card active-plan">
                                        <input type="radio" name="plan" value="standard" checked class="hidden-radio">
                                        <div class="plan-header">
                                            <strong>Standard Filing Support</strong>
                                            <span class="plan-price">$199</span>
                                        </div>
                                        <p>AI-assisted vetting & preparation filed in 3 business days.</p>
                                    </label>
                                </div>
                                <div class="col-md-6 plan-col">
                                    <label class="plan-card">
                                        <input type="radio" name="plan" value="urgent" class="hidden-radio">
                                        <div class="plan-header">
                                            <strong>Urgent Rush Filing</strong>
                                            <span class="plan-price">$298</span>
                                        </div>
                                        <p>Priority rush review dispatched in 24 hours guaranteed.</p>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Trademark Wordmark / Brand Name <span class="text-danger">*</span></label>
                            <input type="text" name="trademark_name" class="form-control uppercase-input" placeholder="e.g. ACME FLOW, APEX CLOTHING" required>
                            <span class="input-hint">This text is searched exactly against the USPTO active registers.</span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Select Trademark Classification Categories <span class="text-danger">*</span></label>
                            <p class="input-hint mb-custom">Select which business sectors apply to your trademark. The USPTO organizes files into classes. Selecting more classes expands legal protections but adds class fees.</p>
                            
                            <div class="class-selection-list">
                                <label class="class-item">
                                    <input type="checkbox" name="classes[]" value="9" class="hidden-checkbox">
                                    <div class="custom-checkbox"></div>
                                    <div class="class-info">
                                        <strong>Class 9: Computer Software & Electronics</strong>
                                        <p>Includes downloadable mobile apps, operating systems, digital goods, smart devices, and scientific equipment.</p>
                                    </div>
                                </label>
                                
                                <label class="class-item">
                                    <input type="checkbox" name="classes[]" value="25" class="hidden-checkbox">
                                    <div class="custom-checkbox"></div>
                                    <div class="class-info">
                                        <strong>Class 25: Clothing & Apparel</strong>
                                        <p>Includes footwear, shirts, hats, jackets, athletic wear, and clothing accessories.</p>
                                    </div>
                                </label>

                                <label class="class-item active-class">
                                    <input type="checkbox" name="classes[]" value="42" checked class="hidden-checkbox">
                                    <div class="custom-checkbox checked">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4"><path d="M20 6 9 17l-5-5"></path></svg>
                                    </div>
                                    <div class="class-info">
                                        <strong>Class 42: Technology, SaaS & Software Development</strong>
                                        <p>Includes non-downloadable cloud software, website hosting, design services, research, and technical consulting.</p>
                                    </div>
                                </label>
                                
                                </div>
                        </div>

                        <div class="form-actions border-top-light pt-custom">
                            <button type="submit" class="btn btn-primary">
                                Continue to Applicant Info 
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="ledger-card shadow-lg">
                    <h4 class="ledger-title">Interactive Ledger</h4>
                    
                    <div class="ledger-section border-bottom-dark">
                        <div class="ledger-row">
                            <span>Classes Count Selected</span>
                            <span class="ledger-bold text-white">1</span>
                        </div>
                        <div class="ledger-row">
                            <span>Professional Prep Vetting</span>
                            <span class="ledger-mono">$199.00</span>
                        </div>
                    </div>

                    <div class="ledger-section border-bottom-dark">
                        <div class="ledger-row text-blue-light ledger-bold">
                            <span>Company Advanced Credit</span>
                            <span class="ledger-mono">-$$350.00</span>
                        </div>
                        <p class="ledger-note">We advance one $350 class government filing fee instantly on your behalf today at 0% interest.</p>
                    </div>

                    <div class="ledger-section border-none">
                        <div class="ledger-row align-items-baseline">
                            <span class="ledger-label-uppercase">Charge Due Today</span>
                            <span class="ledger-total">$199</span>
                        </div>
                        <div class="ledger-row">
                            <span class="text-slate-400">Deferred Reimbursement Fee</span>
                            <span class="ledger-bold text-white ledger-mono">$350</span>
                        </div>
                    </div>

                    <div class="ledger-disclaimer">
                        <strong class="text-slate-300">Government notice:</strong>
                        “This is a private trademark filing support platform and is not affiliated with the United States Patent and Trademark Office. Filing does not guarantee registration.”
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>