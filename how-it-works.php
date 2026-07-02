<?php
/*
 * ============================================================
 * HOW IT WORKS PAGE - Trademark Now Pay Later
 * ============================================================
 * Description: Step-by-step explanation of the filing process.
 * File:         how-it-works.php
 * ============================================================
 */
$page = 'how-it-works';
include 'includes/header.php';
?>
<link rel="stylesheet" href="assets/css/how-it-works.css">

<main class="main-content">
    <div class="bg-slate-50 min-h-screen py-16 font-sans">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <!-- Header -->
            <div class="text-center max-w-2xl mx-auto space-y-4">
                <span class="text-blue-600 text-xs font-extrabold font-mono uppercase tracking-widest">The Roadmap</span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">How Trademark Now Pay Later Works</h1>
                <p class="text-slate-500 text-sm leading-relaxed">Protecting your corporate identity shouldn't compromise short-term cashflow. We finance your government fees, so you can submit your filing today and pay later.</p>
            </div>

            <!-- Steps Grid -->
            <div class="row pt-6 g-4">
                <!-- Step 1 -->
                <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-100 shadow-xl shadow-slate-100/30 flex flex-col justify-between hover:border-blue-100 transition-all group">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-4xl font-mono font-black text-slate-100 group-hover:text-blue-500/10 transition-colors">01</span>
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-blue-500 bg-blue-50">
                                <img src="images/image (13).svg" class="lucide lucide-search w-6 h-6" alt="Search" style="width: 24px; height: 24px;">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <h3 class="font-bold text-slate-900 text-base">Instant AI Vetting</h3>
                            <p class="text-xs text-slate-500 leading-relaxed font-medium">Input your brand wordmark into our vetting engine. Our neural linguistic models analyze phonetic matches, translation conflicts, and trademark category databases in real-time.</p>
                        </div>
                    </div>
                    <div class="border-t border-slate-50 pt-4 mt-6 flex items-center justify-between text-[10px] font-mono uppercase tracking-wider text-slate-400 font-bold">
                        <span class="flex items-center gap-1"><img src="images/image (13).svg" class="lucide lucide-clock w-3.5 h-3.5 text-slate-300" alt="Clock" style="width: 24px; height: 24px;"> TIMELINE</span>
                        <span class="text-blue-600">Minutes</span>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-100 shadow-xl shadow-slate-100/30 flex flex-col justify-between hover:border-blue-100 transition-all group">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-4xl font-mono font-black text-slate-100 group-hover:text-blue-500/10 transition-colors">02</span>
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-purple-500 bg-purple-50">
                                <img src="images/image (1).svg" class="lucide lucide-shield-check w-6 h-6" alt="Shield check" style="width: 24px; height: 24px;">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <h3 class="font-bold text-slate-900 text-base">Attorney Clearance</h3>
                            <p class="text-xs text-slate-500 leading-relaxed font-medium">A dedicated, certified trademark specialist attorney inspects your specimen material, confirms class category classifications, and clears your mark to guarantee maximum success probability.</p>
                        </div>
                    </div>
                    <div class="border-t border-slate-50 pt-4 mt-6 flex items-center justify-between text-[10px] font-mono uppercase tracking-wider text-slate-400 font-bold">
                        <span class="flex items-center gap-1"><img src="images/image (13).svg" class="lucide lucide-clock w-3.5 h-3.5 text-slate-300" alt="Clock" style="width: 24px; height: 24px;"> TIMELINE</span>
                        <span class="text-blue-600">24 - 48 Hours</span>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-100 shadow-xl shadow-slate-100/30 flex flex-col justify-between hover:border-blue-100 transition-all group">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-4xl font-mono font-black text-slate-100 group-hover:text-blue-500/10 transition-colors">03</span>
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-emerald-500 bg-emerald-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-landmark w-6 h-6" aria-hidden="true"><path d="M10 18v-7"/><path d="M11.12 2.198a2 2 0 0 1 1.76.006l7.866 3.847c.476.233.31.949-.22.949H3.474c-.53 0-.695-.716-.22-.949z"/><path d="M14 18v-7"/><path d="M18 18v-7"/><path d="M3 22h18"/><path d="M6 18v-7"/></svg>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <h3 class="font-bold text-slate-900 text-base">0% APR Fee Advancement</h3>
                            <p class="text-xs text-slate-500 leading-relaxed font-medium">Our proprietary finance ledger advances your first $350 USPTO class government filing fee on your behalf. There is zero interest, zero fees, and zero impact on credit scores.</p>
                        </div>
                    </div>
                    <div class="border-t border-slate-50 pt-4 mt-6 flex items-center justify-between text-[10px] font-mono uppercase tracking-wider text-slate-400 font-bold">
                        <span class="flex items-center gap-1"><img src="images/image (13).svg" class="lucide lucide-clock w-3.5 h-3.5 text-slate-300" alt="Clock" style="width: 24px; height: 24px;"> TIMELINE</span>
                        <span class="text-blue-600">Immediate</span>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-100 shadow-xl shadow-slate-100/30 flex flex-col justify-between hover:border-blue-100 transition-all group">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-4xl font-mono font-black text-slate-100 group-hover:text-blue-500/10 transition-colors">04</span>
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-amber-500 bg-amber-50">
                                <img src="images/image (2).svg" class="lucide lucide-file-check w-6 h-6" alt="File check" style="width: 24px; height: 24px;">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <h3 class="font-bold text-slate-900 text-base">USPTO Filing Submission</h3>
                            <p class="text-xs text-slate-500 leading-relaxed font-medium">We compile, structure, and dispatch your formal application packages electronically straight to the United States Patent and Trademark Office database registers.</p>
                        </div>
                    </div>
                    <div class="border-t border-slate-50 pt-4 mt-6 flex items-center justify-between text-[10px] font-mono uppercase tracking-wider text-slate-400 font-bold">
                        <span class="flex items-center gap-1"><img src="images/image (13).svg" class="lucide lucide-clock w-3.5 h-3.5 text-slate-300" alt="Clock" style="width: 24px; height: 24px;"> TIMELINE</span>
                        <span class="text-blue-600">Same Business Day</span>
                    </div>
                </div>

                <!-- Step 5 -->
                <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-100 shadow-xl shadow-slate-100/30 flex flex-col justify-between hover:border-blue-100 transition-all group">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-4xl font-mono font-black text-slate-100 group-hover:text-blue-500/10 transition-colors">05</span>
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-blue-500 bg-blue-50">
                                <img src="images/image (10).svg" class="lucide lucide-zap w-6 h-6" alt="Zap" style="width: 24px; height: 24px;">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <h3 class="font-bold text-slate-900 text-base">Serial Number Issued &amp; Deferred Repay</h3>
                            <p class="text-xs text-slate-500 leading-relaxed font-medium">Upon successful database enrollment, the USPTO generates your official application Serial Number. Once the code is verified, we process your pre-authorized $350 advancement repayment.</p>
                        </div>
                    </div>
                    <div class="border-t border-slate-50 pt-4 mt-6 flex items-center justify-between text-[10px] font-mono uppercase tracking-wider text-slate-400 font-bold">
                        <span class="flex items-center gap-1"><img src="images/image (13).svg" class="lucide lucide-clock w-3.5 h-3.5 text-slate-300" alt="Clock" style="width: 24px; height: 24px;"> TIMELINE</span>
                        <span class="text-blue-600">Post-Submission</span>
                    </div>
                </div>

                <!-- Step 6 -->
                <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-100 shadow-xl shadow-slate-100/30 flex flex-col justify-between hover:border-blue-100 transition-all group">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-4xl font-mono font-black text-slate-100 group-hover:text-blue-500/10 transition-colors">06</span>
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-emerald-500 bg-emerald-50">
                                <img src="images/image (13).svg" class="lucide lucide-circle-check w-6 h-6" alt="Circle check" style="width: 24px; height: 24px;">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <h3 class="font-bold text-slate-900 text-base">USPTO Examination &amp; Registration</h3>
                            <p class="text-xs text-slate-500 leading-relaxed font-medium">The USPTO examining attorney inspects the files, registers the publication notice, and issues your final physical and digital Trademark Certificate of Registration.</p>
                        </div>
                    </div>
                    <div class="border-t border-slate-50 pt-4 mt-6 flex items-center justify-between text-[10px] font-mono uppercase tracking-wider text-slate-400 font-bold">
                        <span class="flex items-center gap-1"><img src="images/image (13).svg" class="lucide lucide-clock w-3.5 h-3.5 text-slate-300" alt="Clock" style="width: 24px; height: 24px;"> TIMELINE</span>
                        <span class="text-blue-600">9 - 12 Months</span>
                    </div>
                </div>
            </div>

            <!-- CTA Banner -->
            <div class="bg-slate-900 rounded-3xl text-white p-8 sm:p-12 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-80 h-80 bg-blue-500/10 rounded-full filter blur-3xl pointer-events-none"></div>
                <div class="max-w-2xl space-y-6 relative z-10">
                    <span class="inline-flex items-center gap-1 text-[10px] font-bold font-mono tracking-wider bg-emerald-500/20 text-emerald-400 px-2.5 py-1 rounded">0% INTEREST • NO RISK</span>
                    <h2 class="text-2xl sm:text-4xl font-black tracking-tight text-white leading-tight">Secure priority date ranking immediately</h2>
                    <p class="text-slate-400 text-sm leading-relaxed">Filing trademark documents establishes a critical "Priority Date" at the USPTO. Any competitors attempting to file similar words after this date are automatically blocked. Secure yours today.</p>
                    <div class="pt-2 flex flex-col sm:flex-row gap-4">
                        <button class="px-6 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-lg shadow-blue-500/20 transition-all cursor-pointer flex items-center justify-center gap-1.5">
                            File Your Mark Now ($199) <img src="images/image (1).svg" class="lucide lucide-arrow-right w-3.5 h-3.5" alt="Arrow right" style="width: 24px; height: 24px;">
                        </button>
                        <button class="px-6 py-3.5 rounded-xl border border-slate-700 text-slate-300 hover:text-white hover:bg-slate-800 font-bold text-xs transition-all cursor-pointer flex items-center justify-center gap-1.5">Run Search Check</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>