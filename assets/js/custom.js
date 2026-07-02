/**
 * ================================================================
 * CUSTOM.JS - Trademark Now Pay Later
 * ================================================================
 * Description: All custom JavaScript for the Trademark Now Pay Later
 *              website. Includes jQuery Validation for forms,
 *              FAQ accordion, portal tabs, mobile menu toggle,
 *              and other interactive functionality.
 * ================================================================
 */

;(function($) {
    'use strict';

    // =============================================================
    // 1.  DOCUMENT READY
    // =============================================================
    $(document).ready(function() {

        // =============================================================
        // 2.  MOBILE MENU TOGGLE
        // =============================================================
        $('#mobileToggle').on('click', function(e) {
            e.stopPropagation();
            $('#mobileNav').toggleClass('open');
            // Toggle aria-expanded for accessibility
            var expanded = $(this).attr('aria-expanded') === 'true' ? 'false' : 'true';
            $(this).attr('aria-expanded', expanded);
        });

        // Close mobile menu when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.site-header').length) {
                $('#mobileNav').removeClass('open');
                $('#mobileToggle').attr('aria-expanded', 'false');
            }
        });

        // Close mobile menu on nav link click (for better UX)
        $('.mobile-nav-list .nav-link').on('click', function() {
            $('#mobileNav').removeClass('open');
            $('#mobileToggle').attr('aria-expanded', 'false');
        });

        // =============================================================
        // 3.  FAQ ACCORDION
        // =============================================================
        $('.faq-question').on('click', function() {
            var $parent = $(this).closest('.faq-item');
            var isOpen = $parent.hasClass('open');

            // Close all other FAQ items
            $('.faq-item').removeClass('open');

            // Toggle the clicked one
            if (!isOpen) {
                $parent.addClass('open');
            }
        });

        // Open first FAQ item by default
        $('.faq-item').first().addClass('open');

        // =============================================================
        // 4.  PORTAL TABS
        // =============================================================
        $('.portal-tab').on('click', function() {
            var tabId = $(this).data('tab');

            // Update tab active state
            $('.portal-tab').removeClass('active');
            $(this).addClass('active');

            // Update pane visibility
            $('.portal-pane').removeClass('active');
            $('#pane-' + tabId).addClass('active');
        });

        // =============================================================
        // 5.  SEARCH FORM VALIDATION (jQuery Validation)
        // =============================================================
        $('#searchForm').validate({
            rules: {
                trademark: {
                    required: true,
                    minlength: 2,
                    maxlength: 60
                },
                description: {
                    required: false,
                    maxlength: 120
                }
            },
            messages: {
                trademark: {
                    required: 'Please enter a trademark name to search.',
                    minlength: 'Trademark name must be at least 2 characters.'
                },
                description: {
                    maxlength: 'Description cannot exceed 120 characters.'
                }
            },
            errorElement: 'span',
            errorClass: 'text-danger small d-block mt-1',
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function(form) {
                // Simulate search submission
                var $btn = $(form).find('.search-btn');
                var originalText = $btn.html();

                // Show loading state
                $btn.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Searching...'
                );

                // Simulate API call / search
                setTimeout(function() {
                    // Restore button
                    $btn.prop('disabled', false).html(originalText);
                    // Show a simple success toast or alert
                    alert('Trademark search initiated! Check the results in your dashboard.');
                }, 1800);
            }
        });

        // =============================================================
        // 6.  PRICING CALCULATOR LOGIC
        // =============================================================
        function updatePricingCalculator(count) {
            $('#class-counter').text(count);
            for (var i = 1; i <= 4; i++) {
                var $btn = $('#class-btn-' + i);
                if (i === count) {
                    $btn.addClass('bg-blue-600 border-blue-600 text-white shadow-md shadow-blue-100 scale-[1.02]').removeClass('bg-white border-slate-200 text-slate-700 hover:border-slate-300 hover:bg-slate-50');
                } else {
                    $btn.removeClass('bg-blue-600 border-blue-600 text-white shadow-md shadow-blue-100 scale-[1.02]').addClass('bg-white border-slate-200 text-slate-700 hover:border-slate-300 hover:bg-slate-50');
                }
            }
            $('#class-decrease').prop('disabled', count <= 1);
            var advanced = count * 350;
            $('#due-today').text('$199');
            $('#advanced-amount').text('-$$' + advanced + '.00');
            $('#deferred-repay').text('$' + advanced);
        }

        $('[id^="class-btn-"]').on('click', function() {
            var count = parseInt($(this).attr('id').replace('class-btn-', ''));
            updatePricingCalculator(count);
        });

        $('#class-increase').on('click', function() {
            var current = parseInt($('#class-counter').text());
            updatePricingCalculator(current + 1);
        });

        $('#class-decrease').on('click', function() {
            var current = parseInt($('#class-counter').text());
            if (current > 1) {
                updatePricingCalculator(current - 1);
            }
        });

        // =============================================================
        // 7.  FILING FORM CALCULATOR & PLAN SELECTOR
        // =============================================================
        var currentPlanFee = 199;

        $('[data-plan]').on('click', function() {
            var plan = $(this).data('plan');
            $('[data-plan]').removeClass('border-blue-600 bg-blue-50/10 text-slate-950 ring-1 ring-blue-500/20').addClass('border-slate-200 bg-white text-slate-600 hover:bg-slate-50');
            $(this).addClass('border-blue-600 bg-blue-50/10 text-slate-950 ring-1 ring-blue-500/20').removeClass('border-slate-200 bg-white text-slate-600 hover:bg-slate-50');
            currentPlanFee = (plan === 'urgent') ? 298 : 199;
            updateFilingLedger();
        });

        $('[data-class]').on('click', function() {
            var $item = $(this);
            var $checkbox = $item.find('div.rounded.border');
            if ($item.hasClass('bg-blue-50/50')) {
                $item.removeClass('bg-blue-50/50 border-blue-200 text-slate-900').addClass('bg-white border-slate-200 text-slate-600 hover:bg-slate-50');
                $checkbox.removeClass('bg-blue-600 border-blue-600 text-white').addClass('border-slate-300').empty();
            } else {
                $item.addClass('bg-blue-50/50 border-blue-200 text-slate-900').removeClass('bg-white border-slate-200 text-slate-600 hover:bg-slate-50');
                $checkbox.addClass('bg-blue-600 border-blue-600 text-white').removeClass('border-slate-300')
                         .html('<img src="images/image (10).svg" class="lucide lucide-check w-3.5 h-3.5 stroke-[4]" alt="Check" style="width: 14px; height: 14px;">');
            }
            updateFilingLedger();
        });

        function updateFilingLedger() {
            var selectedClasses = $('[data-class].bg-blue-50/50').length;
            var displayClasses = Math.max(1, selectedClasses);
            var govFee = displayClasses * 350;
            $('#classCount').text(displayClasses);
            $('#prepFee').text('$' + currentPlanFee + '.00');
            $('#advancedCredit').text('-$$' + govFee + '.00');
            $('#dueToday').text('$' + currentPlanFee);
            $('#deferredFee').text('$' + govFee);
        }

        // =============================================================
        // 8.  PORTAL DEMO BUTTON & MISC INTERACTIONS
        // =============================================================
        $('.portal-demo-btn').on('click', function(e) {
            e.preventDefault();
            alert('Exploring the live demo portal dashboard. This would open a full demo environment.');
        });

        $('.scam-btn').on('click', function(e) {
            // Let the natural navigation go to scam-alerts.php if it is a link
            if ($(this).attr('href')) {
                return;
            }
            e.preventDefault();
            alert('Learn how to avoid trademark scams. Navigating to scam center...');
        });

        $('.notice-link').on('click', function(e) {
            e.preventDefault();
            alert('Contact support for a customized multi-class filing quote.');
        });

        $('.hero-card-badge').on('mouseenter', function() {
            $(this).css('transform', 'scale(1.02)');
        }).on('mouseleave', function() {
            $(this).css('transform', 'scale(1)');
        });

        // =============================================================
        // 13. PROGRESS BAR ANIMATION (on scroll / visibility)
        // =============================================================
        var progressBar = $('.progress-bar-fill');
        if (progressBar.length) {
            // Simple animation: when the hero card is visible, animate the bar
            var observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        var targetWidth = progressBar.css('width');
                        progressBar.css('width', '0%');
                        setTimeout(function() {
                            progressBar.css('width', targetWidth);
                        }, 200);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.3 });

            observer.observe(progressBar[0]);
        }

        // =============================================================
        // 14. CONSOLE WELCOME (for developers)
        // =============================================================
        console.log('=== Trademark Now Pay Later ===');
        console.log('Website built with Bootstrap 5, jQuery, and custom CSS/JS.');
        console.log('For support, contact: support@trademarknowpaylater.com');

    }); // end document ready

})(jQuery);