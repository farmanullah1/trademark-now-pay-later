<?php
/*
 * ============================================================
 * TRADEMARK SEARCH PAGE - Trademark Now Pay Later
 * ============================================================
 * Description: AI-assisted USPTO trademark search interface.
 * File:         trademark-search.php
 * ============================================================
 */
$page = 'trademark-search';
include 'includes/header.php';
?>
<link rel="stylesheet" href="assets/css/trademark-search.css">

<main class="main-content">
    <div class="bg-slate-50 min-h-screen py-16 font-sans">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto space-y-3 mb-10">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-extrabold bg-blue-50 text-blue-600 font-mono">
                    <img src="images/image (14).svg" class="lucide lucide-sparkles w-3.5 h-3.5 text-blue-500" alt="Sparkles" style="width: 24px; height: 24px;">
                    AI-ASSISTED USPTO DATABASE CHECK
                </span>
                <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">Direct Trademark Diagnostic Vetting</h1>
                <p class="text-slate-500 text-xs">Query the active registers of the United States Patent and Trademark Office. Identify direct spelling, phonetic similarities, and class category overlaps instantly.</p>
            </div>

            <div class="bg-white rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/40 p-6 sm:p-8 space-y-6">
                <form id="searchForm" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                        <div class="col-sm-8 space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">Enter Proposed Trademark Word / Name</label>
                            <div class="relative">
                                <input id="search-query-input" name="query" placeholder="e.g. ACME FLOW, CRYPTO SHIELD" class="w-full pl-11 pr-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 font-bold uppercase text-slate-900 tracking-wide bg-white" type="text" value="" required>
                                <img src="images/image (13).svg" class="lucide lucide-search w-4 h-4 text-slate-400 absolute left-4 top-3.5" alt="Search" style="width: 24px; height: 24px;">
                            </div>
                        </div>
                        <div class="col-sm-4 space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">Primary Business Class</label>
                            <select id="search-class-select" name="class" class="w-full px-3 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 bg-white text-slate-700 font-semibold cursor-pointer">
                                <option value="9">Class 9 (goods)</option>
                                <option value="25">Class 25 (goods)</option>
                                <option value="35">Class 35 (services)</option>
                                <option value="36">Class 36 (services)</option>
                                <option value="41">Class 41 (services)</option>
                                <option value="42" selected>Class 42 (services)</option>
                                <option value="43">Class 43 (services)</option>
                                <option value="45">Class 45 (services)</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" id="btn-search-database" class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md transition-all cursor-pointer flex items-center gap-1.5">
                            Execute Diagnostic Scan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>