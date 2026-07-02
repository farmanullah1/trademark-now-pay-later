<?php
/*
 * ============================================================
 * LEGAL & COMPLIANCE CENTER PAGE - Trademark Now Pay Later
 * ============================================================
 * File:         legal.php
 * ============================================================
 */
$page = 'legal';
include 'includes/header.php';
?>

<main class="flex-1">
    <div class="bg-slate-50 min-h-screen py-10 font-sans print:bg-white print:py-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <!-- Header Banner -->
            <div class="text-center max-w-3xl mx-auto space-y-4 mb-10">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-extrabold bg-blue-50 text-blue-600 font-mono border border-blue-100 uppercase tracking-wider">Compliance Registry</span>
                <h1 class="text-4xl sm:text-5xl font-black text-slate-900 tracking-tight leading-tight">Legal Center &amp; Policies</h1>
                <p class="text-slate-500 text-sm leading-relaxed">Review the official policies, service conditions, payment compliance guidelines, and government disclaimer disclosures of Trademark Now Pay Later.</p>
            </div>
            
            <?php
            $active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'terms';
            $tabs = [
                'terms' => 'Terms of Service',
                'privacy' => 'Privacy Policy',
                'refund' => 'Refund Policy',
                'authorization' => 'Payment Authorization',
                'sms-terms' => 'SMS Terms',
                'sms-privacy' => 'SMS Privacy Policy',
                'fee-disclosure' => 'Government Fee Disclosure',
                'no-guarantee' => 'No Guarantee Disclaimer'
            ];
            ?>
            
            <div class="row align-items-start g-4">
                <!-- Sidebar aside navigation -->
                <div class="col-lg-3">
                    <aside class="bg-white rounded-2xl border border-slate-200 p-5 space-y-4 print:hidden sticky top-24">
                        <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest font-mono">Policies &amp; Guides</h4>
                        <nav class="d-flex flex-column gap-2">
                            <?php foreach ($tabs as $key => $name): 
                                $is_active = ($active_tab === $key);
                                $class = $is_active 
                                    ? 'text-blue-600 bg-blue-50/50 font-bold border-l-2 border-blue-600' 
                                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50';
                            ?>
                                <a href="legal.php?tab=<?php echo $key; ?>" class="w-full text-left px-3 py-2 rounded-lg text-xs font-semibold transition-all cursor-pointer <?php echo $class; ?>" style="text-decoration: none; display: block;">
                                    <?php echo $name; ?>
                                </a>
                            <?php endforeach; ?>
                        </nav>
                        <div class="border-t border-slate-100 pt-4 flex flex-col gap-1.5 text-[10px] text-slate-400 font-medium">
                            <div class="flex items-center gap-1.5">
                                <img src="images/image (10).svg" class="lucide lucide-shield w-3.5 h-3.5" alt="Shield">
                                <span>SSL Encrypted Session</span>
                            </div>
                            <div class="text-[9px] leading-relaxed pt-1">Trademark Now Pay Later is a private platform, NOT a government entity.</div>
                        </div>
                    </aside>
                </div>
                
                <!-- Main policy pane -->
                <div class="col-lg-9">
                    <main class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-10 print:border-none print:shadow-none">
                        <?php 
                        include 'includes/policies.php';
                        if (isset($policies_content[$active_tab])) {
                            echo $policies_content[$active_tab];
                        } else {
                            echo $policies_content['terms'];
                        }
                        ?>
                    </main>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
