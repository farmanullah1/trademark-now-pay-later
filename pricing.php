<?php
/*
 * ============================================================
 * PRICING PAGE - Trademark Now Pay Later
 * ============================================================
 * Description: Transparent pricing breakdown with class selector
 *              and deferred fee calculator.
 * File:         pricing.php
 * ============================================================
 */
$page = 'pricing';
include 'includes/header.php';
?>
<link rel="stylesheet" href="assets/css/pricing.css">

<main class="main-content">
    <div class="bg-slate-50 min-h-screen py-16 font-sans">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <!-- Header -->
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <span class="text-blue-600 text-xs font-extrabold font-mono uppercase tracking-widest">Transparent Pricing</span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">Protect your brand today, repay government fees later</h1>
                <p class="text-slate-500 text-sm leading-relaxed">We finance your government filing expenses with <strong class="text-slate-800">0% APR</strong>. Only repay the advanced government class fee after your official serial number is generated.</p>
            </div>

            <div class="row align-items-start g-5">
                <!-- Left: Included services -->
                <div class="col-lg-7 space-y-8 bg-white rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/30 p-6 sm:p-8">
                    <div class="space-y-2">
                        <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full uppercase tracking-wider font-mono">
                            <img src="images/image (14).svg" class="lucide lucide-sparkles w-3.5 h-3.5" alt="Sparkles" style="width: 24px; height: 24px;">
                            What is included in the $199 fee?
                        </span>
                        <h3 class="font-extrabold text-slate-950 text-xl">Full-Suite Vetting &amp; Professional Support</h3>
                        <p class="text-xs text-slate-500">We do the heavy lifting to ensure your application clears USPTO examination seamlessly.</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex items-start gap-2.5 text-xs text-slate-600">
                            <div class="bg-emerald-50 text-emerald-600 p-1 rounded-lg border border-emerald-100 flex-shrink-0 mt-0.5"><img src="images/image (10).svg" class="lucide lucide-check w-3.5 h-3.5 stroke-[4]" alt="Check" style="width: 24px; height: 24px;"></div>
                            <span class="font-semibold leading-normal">Comprehensive Phonetic &amp; Spelling AI Search</span>
                        </div>
                        <div class="flex items-start gap-2.5 text-xs text-slate-600">
                            <div class="bg-emerald-50 text-emerald-600 p-1 rounded-lg border border-emerald-100 flex-shrink-0 mt-0.5"><img src="images/image (10).svg" class="lucide lucide-check w-3.5 h-3.5 stroke-[4]" alt="Check" style="width: 24px; height: 24px;"></div>
                            <span class="font-semibold leading-normal">Specialist Attorney Specimen Review</span>
                        </div>
                        <div class="flex items-start gap-2.5 text-xs text-slate-600">
                            <div class="bg-emerald-50 text-emerald-600 p-1 rounded-lg border border-emerald-100 flex-shrink-0 mt-0.5"><img src="images/image (10).svg" class="lucide lucide-check w-3.5 h-3.5 stroke-[4]" alt="Check" style="width: 24px; height: 24px;"></div>
                            <span class="font-semibold leading-normal">Classification Mapping &amp; Filing Structuring</span>
                        </div>
                        <div class="flex items-start gap-2.5 text-xs text-slate-600">
                            <div class="bg-emerald-50 text-emerald-600 p-1 rounded-lg border border-emerald-100 flex-shrink-0 mt-0.5"><img src="images/image (10).svg" class="lucide lucide-check w-3.5 h-3.5 stroke-[4]" alt="Check" style="width: 24px; height: 24px;"></div>
                            <span class="font-semibold leading-normal">Immediate Submission to the USPTO Registers</span>
                        </div>
                        <div class="flex items-start gap-2.5 text-xs text-slate-600">
                            <div class="bg-emerald-50 text-emerald-600 p-1 rounded-lg border border-emerald-100 flex-shrink-0 mt-0.5"><img src="images/image (10).svg" class="lucide lucide-check w-3.5 h-3.5 stroke-[4]" alt="Check" style="width: 24px; height: 24px;"></div>
                            <span class="font-semibold leading-normal">Deferred $350 Government Fee Repayment Plan</span>
                        </div>
                        <div class="flex items-start gap-2.5 text-xs text-slate-600">
                            <div class="bg-emerald-50 text-emerald-600 p-1 rounded-lg border border-emerald-100 flex-shrink-0 mt-0.5"><img src="images/image (10).svg" class="lucide lucide-check w-3.5 h-3.5 stroke-[4]" alt="Check" style="width: 24px; height: 24px;"></div>
                            <span class="font-semibold leading-normal">Integrated Trademark Scam Shield Filter</span>
                        </div>
                        <div class="flex items-start gap-2.5 text-xs text-slate-600">
                            <div class="bg-emerald-50 text-emerald-600 p-1 rounded-lg border border-emerald-100 flex-shrink-0 mt-0.5"><img src="images/image (10).svg" class="lucide lucide-check w-3.5 h-3.5 stroke-[4]" alt="Check" style="width: 24px; height: 24px;"></div>
                            <span class="font-semibold leading-normal">Real-time Milestone Status Alerts</span>
                        </div>
                        <div class="flex items-start gap-2.5 text-xs text-slate-600">
                            <div class="bg-emerald-50 text-emerald-600 p-1 rounded-lg border border-emerald-100 flex-shrink-0 mt-0.5"><img src="images/image (10).svg" class="lucide lucide-check w-3.5 h-3.5 stroke-[4]" alt="Check" style="width: 24px; height: 24px;"></div>
                            <span class="font-semibold leading-normal">Direct Support Portal &amp; Attorney Chat access</span>
                        </div>
                    </div>
                    <div class="p-5 rounded-2xl bg-blue-50/50 border border-blue-100 space-y-2.5">
                        <h4 class="text-xs font-extrabold text-blue-900 flex items-center gap-1.5">
                            <img src="images/image (19).svg" class="lucide lucide-info w-4 h-4 text-blue-500" alt="Info" style="width: 24px; height: 24px;">
                            How government fee financing works
                        </h4>
                        <p class="text-[11px] text-blue-700 leading-relaxed font-semibold">The USPTO charges a mandatory $350 filing fee per classification class. Rather than charging you $549+ immediately, Trademark Now Pay Later finances the first class government fee of $350. We pay the USPTO instantly. You only repay us the $350 after we secure your official Serial Number.</p>
                    </div>
                </div>

                <!-- Right: Pricing Calculator -->
                <div class="col-lg-5">
                    <div class="bg-white rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/50 p-6 sm:p-8">
                        <div class="space-y-6">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <div>
                                    <h4 class="font-sans font-bold text-slate-900 text-lg">Financing Breakdown</h4>
                                    <p class="text-xs text-slate-400">Select number of trademark classes to view the billing timeline</p>
                                </div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-600 font-mono">
                                    <img src="images/image (14).svg" class="lucide lucide-sparkles w-3.5 h-3.5" alt="Sparkles" style="width: 24px; height: 24px;">
                                    AI-Assisted Plan
                                </span>
                            </div>

                            <!-- Class Selector -->
                            <div class="space-y-3">
                                <label class="block text-sm font-semibold text-slate-700">How many trademark classes are you filing under?</label>
                                <div class="flex items-center gap-2">
                                    <button type="button" id="class-btn-1" class="flex-1 py-3 px-4 rounded-xl font-bold font-sans text-sm transition-all duration-200 border cursor-pointer bg-blue-600 border-blue-600 text-white shadow-md shadow-blue-100 scale-[1.02]">1 Class</button>
                                    <button type="button" id="class-btn-2" class="flex-1 py-3 px-4 rounded-xl font-bold font-sans text-sm transition-all duration-200 border cursor-pointer bg-white border-slate-200 text-slate-700 hover:border-slate-300 hover:bg-slate-50">2 Classes</button>
                                    <button type="button" id="class-btn-3" class="flex-1 py-3 px-4 rounded-xl font-bold font-sans text-sm transition-all duration-200 border cursor-pointer bg-white border-slate-200 text-slate-700 hover:border-slate-300 hover:bg-slate-50">3 Classes</button>
                                    <button type="button" id="class-btn-4" class="flex-1 py-3 px-4 rounded-xl font-bold font-sans text-sm transition-all duration-200 border cursor-pointer bg-white border-slate-200 text-slate-700 hover:border-slate-300 hover:bg-slate-50">4 Classes</button>
                                    <div class="flex items-center border border-slate-200 rounded-xl bg-white px-2 py-1.5 h-12">
                                        <button type="button" id="class-decrease" disabled class="w-8 h-8 flex items-center justify-center font-bold text-slate-500 hover:text-slate-900 disabled:opacity-30 cursor-pointer">-</button>
                                        <span class="w-8 text-center font-extrabold text-slate-900 font-mono text-base" id="class-counter">1</span>
                                        <button type="button" id="class-increase" class="w-8 h-8 flex items-center justify-center font-bold text-slate-500 hover:text-slate-900 cursor-pointer">+</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Timeline -->
                            <div class="relative border border-slate-100 bg-slate-50/70 rounded-2xl p-5 space-y-4">
                                <h5 class="text-xs font-bold font-mono text-slate-400 uppercase tracking-widest flex items-center gap-2">
                                    <img src="images/image (13).svg" class="lucide lucide-clock w-3.5 h-3.5 text-blue-500" alt="Clock" style="width: 24px; height: 24px;">
                                    Payment Timeline &amp; Cashflow Protection
                                </h5>
                                <div class="flex items-start gap-4 relative">
                                    <div class="w-8 h-8 rounded-full bg-blue-600 text-white font-black text-sm flex items-center justify-center flex-shrink-0 z-10 shadow-sm shadow-blue-200">1</div>
                                    <div class="flex-1">
                                        <div class="flex justify-between items-baseline"><span class="text-sm font-bold text-slate-900">Due Today</span><span class="text-lg font-black text-blue-600 font-mono" id="due-today">$199</span></div>
                                        <p class="text-xs text-slate-500 mt-1">Covers our premium AI-assisted service filing fee ($199).</p>
                                    </div>
                                </div>
                                <div class="absolute left-9 top-14 bottom-22 w-0.5 bg-slate-200 z-0"></div>
                                <div class="flex items-start gap-4 relative">
                                    <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 border border-slate-300 font-bold text-sm flex items-center justify-center flex-shrink-0 z-10">2</div>
                                    <div class="flex-1">
                                        <div class="flex justify-between items-baseline"><span class="text-sm font-bold text-slate-800">Advanced by Company</span><span class="text-sm font-bold text-slate-500 font-mono" id="advanced-amount">-$$350</span></div>
                                        <p class="text-xs text-slate-500 mt-1 italic">We pay the first USPTO class government fee of $350 on your behalf immediately. Keep your cash today.</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-4 relative">
                                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-300 font-bold text-sm flex items-center justify-center flex-shrink-0 z-10">3</div>
                                    <div class="flex-1">
                                        <div class="flex justify-between items-baseline"><span class="text-sm font-bold text-slate-900">Due After Serial Issuance</span><span class="text-lg font-black text-slate-900 font-mono" id="deferred-repay">$350</span></div>
                                        <p class="text-xs text-slate-500 mt-1">Repay the advanced government fee <strong class="text-slate-700">only after</strong> the USPTO officially registers and issues your application serial number.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Financial Summary -->
                            <div class="bg-slate-900 rounded-2xl p-5 text-white shadow-xl space-y-3.5">
                                <h5 class="text-[10px] font-bold font-mono tracking-widest uppercase text-slate-400">Financial Summary</h5>
                                <div class="flex justify-between text-xs text-slate-300">
                                    <span>Premium Service Support Fee</span>
                                    <span class="font-mono font-medium" id="service-fee">$199.00</span>
                                </div>
                                <div class="flex justify-between text-xs text-slate-300">
                                    <span>USPTO Gov Filing Fees (<span id="class-count-label">1</span> class x $350)</span>
                                    <span class="font-mono font-medium" id="gov-fee-total">$350.00</span>
                                </div>
                                <div class="flex justify-between text-xs text-blue-300 border-t border-slate-800 pt-2.5">
                                    <span class="flex items-center gap-1.5">Company Advanced Credit<span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-blue-500/20 text-blue-300">0% APR</span></span>
                                    <span class="font-mono font-medium" id="advanced-credit">-$350.00</span>
                                </div>
                                <div class="flex justify-between items-baseline border-t border-slate-700 pt-3">
                                    <span class="text-sm font-bold text-white">Total Estimated Cost</span>
                                    <div class="text-right">
                                        <div class="text-xl font-black font-mono" id="total-cost">$549</div>
                                        <p class="text-[10px] text-slate-400">All fees included</p>
                                    </div>
                                </div>
                                <div class="mt-4 p-3 rounded-xl bg-slate-800 text-[11px] text-slate-300 border-l-2 border-emerald-500 space-y-1.5 leading-relaxed">
                                    <p class="font-bold text-slate-200">Pre-Authorization Agreement</p>
                                    <p>“I authorize Trademark Now Pay Later to charge my saved payment method for the advanced USPTO government filing fee of $350 once my USPTO serial number is issued.”</p>
                                </div>
                            </div>
                            <div class="text-[11px] text-slate-400 leading-normal bg-slate-50 border border-slate-100 p-3 rounded-xl">
                                <strong class="text-slate-500 block mb-0.5">Government Disclaimer:</strong>
                                “This is a private trademark filing support platform and is not affiliated with the United States Patent and Trademark Office. Filing does not guarantee registration.”
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comparison Table -->
            <div class="space-y-6">
                <div class="text-center max-w-xl mx-auto space-y-2">
                    <h3 class="text-2xl font-black text-slate-900 tracking-tight">Market Cost Comparison</h3>
                    <p class="text-slate-500 text-xs">See how our cashflow-protected filing structures stand up against standard legal services.</p>
                </div>
                <div class="border border-slate-100 rounded-3xl overflow-hidden bg-white shadow-xl shadow-slate-100/30">
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left text-xs">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 border-b border-slate-100 font-mono text-[10px] font-bold uppercase">
                                    <th class="p-4">Filing Method</th>
                                    <th class="p-4">Upfront Cost</th>
                                    <th class="p-4">Processing Time</th>
                                    <th class="p-4">Financing Option</th>
                                    <th class="p-4">Attorney Oversight</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                                <tr class="hover:bg-slate-50/50">
                                    <td class="p-4"><strong class="block text-slate-900 font-bold">Traditional IP Attorney</strong></td>
                                    <td class="p-4 font-mono text-slate-600">$1,500 - $3,000</td>
                                    <td class="p-4">Weeks</td>
                                    <td class="p-4 text-xs font-semibold">None (Full Payment Upfront)</td>
                                    <td class="p-4 text-xs font-semibold text-slate-500">No guarantee, high hourly retainers</td>
                                </tr>
                                <tr class="hover:bg-slate-50/50 bg-blue-50/20 font-semibold">
                                    <td class="p-4"><strong class="block text-slate-900 text-blue-600 font-extrabold">Trademark Now Pay Later</strong><span class="inline-block mt-1 px-1.5 py-0.5 rounded text-[8px] font-bold font-mono bg-blue-100 text-blue-700">BEST CHOICE</span></td>
                                    <td class="p-4 font-mono text-blue-600 font-black text-sm">$199</td>
                                    <td class="p-4">Same-Day Submission</td>
                                    <td class="p-4 text-xs font-semibold">Deferred government fee repayment</td>
                                    <td class="p-4 text-xs font-semibold text-slate-500">No hidden fees. Full vetting included</td>
                                </tr>
                                <tr class="hover:bg-slate-50/50">
                                    <td class="p-4"><strong class="block text-slate-900 font-bold">Traditional Filing Portals</strong></td>
                                    <td class="p-4 font-mono text-slate-600">$550 - $700</td>
                                    <td class="p-4">Several Days</td>
                                    <td class="p-4 text-xs font-semibold">None (Full Payment Upfront)</td>
                                    <td class="p-4 text-xs font-semibold text-slate-500">Automated filings, zero attorney eyes</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>