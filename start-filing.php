<?php
/*
 * ============================================================
 * START FILING PAGE - Trademark Now Pay Later
 * ============================================================
 * Description: Multi-step application form for trademark filing.
 *              Includes class selection, pricing calculator,
 *              and deferred fee display.
 * File:         start-filing.php
 * ============================================================
 */
$page = 'start-filing';
include 'includes/header.php';
?>

<!-- Page-specific CSS -->
<link rel="stylesheet" href="assets/css/start-filing.css">

<main class="main-content">
    <div class="bg-slate-50 min-h-screen py-10 font-sans">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <!-- Header -->
            <div class="text-center space-y-3 mb-8">
                <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full uppercase tracking-wider font-mono">
                    <img src="images/image (14).svg" class="lucide lucide-sparkles w-3.5 h-3.5" alt="Sparkles" style="width: 24px; height: 24px;">
                    Fast Track Filing Application
                </span>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">AI Assisted Registration Registry</h1>
                <!-- Stepper -->
                <div class="flex items-center justify-center gap-2 max-w-md mx-auto pt-4">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs transition-colors duration-200 bg-blue-600 text-white shadow-sm shadow-blue-100">1</div>
                    <div class="flex-1 h-0.5 transition-colors duration-200 bg-slate-200"></div>
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs transition-colors duration-200 bg-slate-200 text-slate-500">2</div>
                    <div class="flex-1 h-0.5 transition-colors duration-200 bg-slate-200"></div>
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs transition-colors duration-200 bg-slate-200 text-slate-500">3</div>
                </div>
                <div class="grid grid-cols-3 text-[10px] font-bold font-mono tracking-widest text-slate-400 uppercase max-w-md mx-auto pt-1">
                    <span class="text-blue-600">Trademark</span>
                    <span>Applicant</span>
                    <span>Review &amp; Repay</span>
                </div>
            </div>

            <!-- Main Form + Sidebar -->
            <div class="row align-items-start g-4">
                <!-- Form Column -->
                <div class="col-lg-8 bg-white rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/40 p-6 sm:p-8 space-y-6">
                    <form id="filingForm" class="space-y-6">
                        <!-- Step 1 -->
                        <div>
                            <h3 class="font-bold text-slate-950 text-base">Step 1: Your Brand &amp; Classes</h3>
                            <p class="text-xs text-slate-400">Specify what trademark words you are protecting and pick the appropriate goods/services classes</p>
                        </div>

                        <!-- Filing Speed -->
                        <div class="space-y-2 border-b border-slate-100 pb-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">Select Filing Speed &amp; Private Plan</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="p-3.5 rounded-xl border cursor-pointer transition-all border-blue-600 bg-blue-50/10 text-slate-950 ring-1 ring-blue-500/20" data-plan="standard">
                                    <div class="flex justify-between items-center">
                                        <strong class="text-xs font-black">Standard Filing Support</strong>
                                        <span class="text-xs font-mono font-black text-blue-600">$199</span>
                                    </div>
                                    <p class="text-[10px] text-slate-400 leading-normal mt-1">AI-assisted vetting &amp; preparation filed in 3 business days.</p>
                                </div>
                                <div class="p-3.5 rounded-xl border cursor-pointer transition-all border-slate-200 bg-white text-slate-600 hover:bg-slate-50" data-plan="urgent">
                                    <div class="flex justify-between items-center">
                                        <strong class="text-xs font-black">Urgent Rush Filing</strong>
                                        <span class="text-xs font-mono font-black text-blue-600">$298</span>
                                    </div>
                                    <p class="text-[10px] text-slate-400 leading-normal mt-1">Priority rush review dispatched in 24 hours guaranteed.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Trademark Name -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">Trademark Wordmark / Brand Name <span class="text-rose-500">*</span></label>
                            <input id="input-trademark" name="trademark" placeholder="e.g. ACME FLOW, APEX CLOTHING" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 bg-white font-extrabold text-slate-900 tracking-wide uppercase" type="text" value="" required>
                            <span class="text-[10px] text-slate-400 block font-medium">This text is searched exactly against the USPTO active registers.</span>
                        </div>

                        <!-- Classes -->
                        <div class="space-y-3">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">Select Trademark Classification Categories <span class="text-rose-500">*</span></label>
                            <p class="text-[11px] text-slate-500 leading-normal">Select which business sectors apply to your trademark. The USPTO organizes files into classes. Selecting more classes expands legal protections but adds class fees.</p>
                            <div class="space-y-2.5 max-h-80 overflow-y-auto border border-slate-100 p-2 rounded-xl">
                                <!-- Class items (simplified) -->
                                <div class="p-3 rounded-xl border cursor-pointer transition-all flex items-start gap-3 bg-white border-slate-200 text-slate-600 hover:bg-slate-50" data-class="9">
                                    <div class="w-4.5 h-4.5 rounded border mt-0.5 flex items-center justify-center flex-shrink-0 transition-colors border-slate-300"></div>
                                    <div><strong class="text-xs font-bold block">Class 9: Computer Software &amp; Electronics</strong><p class="text-[10px] text-slate-400 leading-normal mt-0.5">Includes downloadable mobile apps, operating systems, digital goods, smart devices, and scientific equipment.</p></div>
                                </div>
                                <div class="p-3 rounded-xl border cursor-pointer transition-all flex items-start gap-3 bg-white border-slate-200 text-slate-600 hover:bg-slate-50" data-class="25">
                                    <div class="w-4.5 h-4.5 rounded border mt-0.5 flex items-center justify-center flex-shrink-0 transition-colors border-slate-300"></div>
                                    <div><strong class="text-xs font-bold block">Class 25: Clothing &amp; Apparel</strong><p class="text-[10px] text-slate-400 leading-normal mt-0.5">Includes footwear, shirts, hats, jackets, athletic wear, and clothing accessories.</p></div>
                                </div>
                                <div class="p-3 rounded-xl border cursor-pointer transition-all flex items-start gap-3 bg-white border-slate-200 text-slate-600 hover:bg-slate-50" data-class="35">
                                    <div class="w-4.5 h-4.5 rounded border mt-0.5 flex items-center justify-center flex-shrink-0 transition-colors border-slate-300"></div>
                                    <div><strong class="text-xs font-bold block">Class 35: Advertising, Business &amp; Retail</strong><p class="text-[10px] text-slate-400 leading-normal mt-0.5">Includes online retail stores, marketing services, business consulting, and office administration.</p></div>
                                </div>
                                <div class="p-3 rounded-xl border cursor-pointer transition-all flex items-start gap-3 bg-white border-slate-200 text-slate-600 hover:bg-slate-50" data-class="36">
                                    <div class="w-4.5 h-4.5 rounded border mt-0.5 flex items-center justify-center flex-shrink-0 transition-colors border-slate-300"></div>
                                    <div><strong class="text-xs font-bold block">Class 36: Insurance &amp; Financial Services</strong><p class="text-[10px] text-slate-400 leading-normal mt-0.5">Includes banking, credit card services, financial planning, real estate, and investment services.</p></div>
                                </div>
                                <div class="p-3 rounded-xl border cursor-pointer transition-all flex items-start gap-3 bg-white border-slate-200 text-slate-600 hover:bg-slate-50" data-class="41">
                                    <div class="w-4.5 h-4.5 rounded border mt-0.5 flex items-center justify-center flex-shrink-0 transition-colors border-slate-300"></div>
                                    <div><strong class="text-xs font-bold block">Class 41: Education, Training &amp; Entertainment</strong><p class="text-[10px] text-slate-400 leading-normal mt-0.5">Includes online courses, entertainment portals, video streaming, coaching, sporting events, and publishing.</p></div>
                                </div>
                                <div class="p-3 rounded-xl border cursor-pointer transition-all flex items-start gap-3 bg-blue-50/50 border-blue-200 text-slate-900" data-class="42">
                                    <div class="w-4.5 h-4.5 rounded border mt-0.5 flex items-center justify-center flex-shrink-0 transition-colors bg-blue-600 border-blue-600 text-white"><img src="images/image (10).svg" class="lucide lucide-check w-3.5 h-3.5 stroke-[4]" alt="Check" style="width: 24px; height: 24px;"></div>
                                    <div><strong class="text-xs font-bold block">Class 42: Technology, SaaS &amp; Software Development</strong><p class="text-[10px] text-slate-400 leading-normal mt-0.5">Includes non-downloadable cloud software, website hosting, design services, research, and technical consulting.</p></div>
                                </div>
                                <div class="p-3 rounded-xl border cursor-pointer transition-all flex items-start gap-3 bg-white border-slate-200 text-slate-600 hover:bg-slate-50" data-class="43">
                                    <div class="w-4.5 h-4.5 rounded border mt-0.5 flex items-center justify-center flex-shrink-0 transition-colors border-slate-300"></div>
                                    <div><strong class="text-xs font-bold block">Class 43: Restaurants, Hotels &amp; Food Services</strong><p class="text-[10px] text-slate-400 leading-normal mt-0.5">Includes cafes, catering, transient lodging, and bar services.</p></div>
                                </div>
                                <div class="p-3 rounded-xl border cursor-pointer transition-all flex items-start gap-3 bg-white border-slate-200 text-slate-600 hover:bg-slate-50" data-class="45">
                                    <div class="w-4.5 h-4.5 rounded border mt-0.5 flex items-center justify-center flex-shrink-0 transition-colors border-slate-300"></div>
                                    <div><strong class="text-xs font-bold block">Class 45: Legal, Personal &amp; Security Services</strong><p class="text-[10px] text-slate-400 leading-normal mt-0.5">Includes social networking, legal aid, IP protection licensing, and personal security consulting.</p></div>
                                </div>
                            </div>
                        </div>

                        <!-- Next button -->
                        <div class="flex justify-end pt-4 border-t border-slate-100">
                            <button type="submit" id="btn-step1-next" class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md flex items-center gap-1.5 cursor-pointer">
                                Continue to Applicant Info <img src="images/image (1).svg" class="lucide lucide-arrow-right w-3.5 h-3.5" alt="Arrow right" style="width: 24px; height: 24px;">
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Sidebar Ledger -->
                <div class="col-lg-4 bg-slate-900 rounded-3xl p-5 sm:p-6 text-white space-y-6">
                    <h4 class="text-xs font-bold font-mono tracking-widest text-blue-400 uppercase">Interactive Ledger</h4>
                    <div class="space-y-3.5 border-b border-slate-800 pb-4 text-xs text-slate-300">
                        <div class="flex justify-between"><span>Classes Count Selected</span><span class="font-bold text-white" id="classCount">1</span></div>
                        <div class="flex justify-between"><span>Professional Prep Vetting</span><span class="font-mono" id="prepFee">$199.00</span></div>
                    </div>
                    <div class="space-y-1.5 border-b border-slate-800 pb-4 text-xs">
                        <div class="flex justify-between text-blue-300 font-bold">
                            <span>Company Advanced Credit</span>
                            <span class="font-mono" id="advancedCredit">-$$350.00</span>
                        </div>
                        <p class="text-[10px] text-slate-400 leading-normal">We advance one $350 class government filing fee instantly on your behalf today at 0% interest.</p>
                    </div>
                    <div class="space-y-4">
                        <div class="flex justify-between items-baseline">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">Charge Due Today</span>
                            <span class="text-2xl font-black text-blue-400 font-mono" id="dueToday">$199</span>
                        </div>
                        <div class="flex justify-between items-baseline text-xs">
                            <span class="text-slate-400">Deferred Reimbursement Fee</span>
                            <span class="font-bold text-white font-mono" id="deferredFee">$350</span>
                        </div>
                    </div>
                    <div class="text-[10px] text-slate-400 bg-slate-800/50 p-3 rounded-xl border border-slate-800 leading-normal">
                        <strong class="text-slate-300 block mb-0.5">Government notice:</strong>
                        “This is a private trademark filing support platform and is not affiliated with the United States Patent and Trademark Office. Filing does not guarantee registration.”
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>