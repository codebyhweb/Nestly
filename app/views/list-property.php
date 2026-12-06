<?php

/** @var $this \core\View */
$this->title = 'List Your Property';
?>

<!-- 1. HERO SECTION -->
<section class="relative pt-32 pb-24 lg:pt-48 lg:pb-32 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/heroes/find-room-hero.png" alt="Agent listing building" class="w-full h-full object-cover">
        <!-- Dark gradient overlay -->
        <div class="absolute inset-0 bg-dark/80 bg-gradient-to-t from-dark to-dark/50"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 text-center flex flex-col items-center">


        <!-- Premium Breadcrumb -->
        <nav class="flex justify-center mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3 bg-white/5 backdrop-blur-md px-6 py-2 rounded-full border border-white/10 shadow-xl">
                <li class="inline-flex items-center">
                    <a href="/" class="inline-flex items-center text-sm font-medium text-white/60 hover:text-white transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                        </svg>
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center text-white/40">
                        <svg class="w-4 h-4 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        <span class="ml-1 text-sm font-bold text-white md:ml-2 tracking-wide uppercase">List a Property</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-5xl lg:text-7xl font-bold mb-6 text-white tracking-tight">Turn property into profit.</h1>
        <p class="text-white/60 text-xl lg:text-3xl max-w-2xl mx-auto leading-relaxed">
            Reach thousands of verified, serious renters waiting for a place like yours.
        </p>
    </div>
</section>

<!-- 2. PREMIUM VALUE PROPOSITION -->
<section class="relative z-20 max-w-7xl mx-auto px-6 py-12 lg:py-20">
    <div class="grid lg:grid-cols-2 gap-10 items-center">
        <!-- Image Column -->
        <div class="relative min-h-[400px] lg:min-h-full overflow-hidden">
            <img src="/assets/images/lifestyle/agent-success.png" alt="Successful Agent" class="absolute inset-0 w-full h-full object-cover">
            <!-- Glass Overlay Info -->
            <div class="absolute bottom-8 left-8 right-8 glass-card bg-white/10 backdrop-blur-xl p-6 rounded-[15px] border border-white/20 shadow-2xl">
                <div class="flex items-center gap-4 text-white">
                    <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-lg leading-tight text-white">Verified Agent Badge</p>
                        <p class="text-white/70 text-sm">Join the elite top 5% of trusted agents.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Column -->
        <div class="py-10 lg:py-0 lg:pl-0 flex flex-col justify-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary/10 text-primary font-bold text-sm mb-6 w-fit">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
                </span>
                Agent-First Platform
            </div>

            <h2 class="text-4xl lg:text-5xl font-bold text-dark mb-8 tracking-tight">Why the best agents <br><span class="text-primary font-black">choose Nestly.</span></h2>

            <div class="space-y-8 mb-12">
                <div class="flex gap-5">
                    <div class="w-10 h-10 rounded-[15px] bg-gray-50 flex items-center justify-center shrink-0 border border-gray-100">
                        <svg class="w-5 h-5 text-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-dark text-lg mb-1">Pre-qualified renters</h4>
                        <p class="text-dark/60">Every renter is identity-verified before they can even message you. No more endless, fruitless chats.</p>
                    </div>
                </div>
                <div class="flex gap-5">
                    <div class="w-10 h-10 rounded-[15px] bg-gray-50 flex items-center justify-center shrink-0 border border-gray-100">
                        <svg class="w-5 h-5 text-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-dark text-lg mb-1">Guaranteed Inspection Fees</h4>
                        <p class="text-dark/60">Fees are held in escrow. You get paid automatically when the user arrives. Your time is valuable.</p>
                    </div>
                </div>
                <div class="flex gap-5">
                    <div class="w-10 h-10 rounded-[15px] bg-gray-50 flex items-center justify-center shrink-0 border border-gray-100">
                        <svg class="w-5 h-5 text-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-dark text-lg mb-1">Unmatched Closure Rates</h4>
                        <p class="text-dark/60">Our high-trust environment means renters are ready to pay. Close deals in record time.</p>
                    </div>
                </div>
            </div>

            <a href="/auth/signup?type=agent" class="btn-primary !py-4 text-sm font-bold shadow-2xl shadow-primary/30 flex items-center justify-center gap-3 group border border-primary rounded-[15px] font-bold">
                Apply for Agent Beta
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- 3. HOW TO LIST (STEP BY STEP) -->
<section class="py-24 lg:py-32 bg-white border-y border-gray-100 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col items-center text-center mb-24">
            <h2 class="text-3xl lg:text-5xl font-bold text-dark tracking-tight mb-6">Listing is simple.</h2>
            <p class="text-dark/50 text-lg lg:text-xl max-w-2xl mx-auto leading-relaxed">We've streamlined the process so you can focus on closing deals, not managing messy paperwork.</p>
        </div>

        <div class="space-y-32 lg:space-y-48">
            <!-- Step 1 -->
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="order-2 lg:order-1 relative">
                    <div class="absolute -inset-10 bg-primary/5 blur-[100px] rounded-full"></div>
                    <div class="relative rounded-nestly overflow-hidden shadow-xl border border-white">
                        <img src="/assets/images/heroes/modern-student-apartment.png" alt="Create Account" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-dark/40 to-transparent"></div>
                    </div>
                    <!-- Step Indicator -->
                    <div class="absolute -top-6 -left-6 w-20 h-20 bg-dark text-white rounded-[15px] flex items-center justify-center font-bold text-3xl shadow-2xl border-4 border-white">01</div>
                </div>
                <div class="order-1 lg:order-2">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-[15px] flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-3xl lg:text-4xl font-bold text-dark mb-6">Create your Agent Profile</h3>
                    <p class="text-dark/60 text-lg leading-relaxed mb-8">Register in minutes with your professional details. Our onboarding is designed to highlight your expertise and build immediate trust with renters.</p>
                    <ul class="space-y-4">
                        <li class="flex items-center gap-3 text-dark/70 font-medium">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div>
                            Quick ID Verification
                        </li>
                        <li class="flex items-center gap-3 text-dark/70 font-medium">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div>
                            Professional Agency Branding
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="order-1">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-[15px] flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-3xl lg:text-4xl font-bold text-dark mb-6">KYC Verification</h3>
                    <p class="text-dark/60 text-lg leading-relaxed mb-8">We take safety seriously. Our admins quickly verify your identity to grant the "Verified" badge, giving you instant credibility in the marketplace.</p>
                    <div class="p-6 bg-light-surface rounded-[15px] border border-gray-100 inline-flex items-center gap-4">
                        <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <p class="font-bold text-dark">Verified Badge = 3x more inquiries</p>
                    </div>
                </div>
                <div class="order-2 relative">
                    <div class="absolute -inset-10 bg-primary/5 blur-[100px] rounded-full"></div>
                    <div class="relative rounded-nestly overflow-hidden shadow-xl border border-white">
                        <img src="/assets/images/heroes/find-roommate-hero.png" alt="KYC Verification" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-dark/40 to-transparent"></div>
                    </div>
                    <div class="absolute -top-6 -right-6 w-20 h-20 bg-dark text-white rounded-[15px] flex items-center justify-center font-bold text-3xl shadow-2xl border-4 border-white">02</div>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="order-2 lg:order-1 relative">
                    <div class="absolute -inset-10 bg-primary/5 blur-[100px] rounded-full"></div>
                    <div class="relative rounded-nestly overflow-hidden shadow-xl border border-white">
                        <img src="/assets/images/heroes/about-hero.png" alt="Upload Properties" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-dark/40 to-transparent"></div>
                    </div>
                    <div class="absolute -top-6 -left-6 w-20 h-20 bg-dark text-white rounded-[15px] flex items-center justify-center font-bold text-3xl shadow-2xl border-4 border-white">03</div>
                </div>
                <div class="order-1 lg:order-2">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-[15px] flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                    <h3 class="text-3xl lg:text-4xl font-bold text-dark mb-6">Upload Properties</h3>
                    <p class="text-dark/60 text-lg leading-relaxed mb-8">Add high-quality photos, detailed descriptions, and transparent pricing. Our listing tool is optimized for the best display on all devices.</p>
                    <a href="/auth/signup?type=agent" class="text-primary font-bold hover:underline inline-flex items-center gap-2">
                        Start your first listing
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="order-1">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-[15px] flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-3xl lg:text-4xl font-bold text-dark mb-6">Get Paid Fast</h3>
                    <p class="text-dark/60 text-lg leading-relaxed mb-8">Manage escrow-locked inspection fees and close deals securely. Funds are released instantly to your wallet upon successful meeting confirmation.</p>
                    <div class="flex items-center gap-8">
                        <div>
                            <p class="text-2xl font-bold text-dark">100%</p>
                            <p class="text-sm text-dark/50">Payment Security</p>
                        </div>
                        <div class="w-px h-10 bg-gray-100"></div>
                        <div>
                            <p class="text-2xl font-bold text-dark">Instant</p>
                            <p class="text-sm text-dark/50">Withdrawals</p>
                        </div>
                    </div>
                </div>
                <div class="order-2 relative">
                    <div class="absolute -inset-10 bg-primary/5 blur-[100px] rounded-full"></div>
                    <div class="relative rounded-nestly overflow-hidden shadow-xl border border-white">
                        <img src="/assets/images/heroes/cta-bg.png" alt="Get Paid" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-dark/40 to-transparent"></div>
                    </div>
                    <div class="absolute -top-6 -right-6 w-20 h-20 bg-dark text-white rounded-[15px] flex items-center justify-center font-bold text-3xl shadow-2xl border-4 border-white">04</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. PLATFORM STATS -->
<section class="py-20 lg:py-24 bg-dark text-white text-center">
    <div class="max-w-7xl mx-auto px-6">
        <p class="text-primary font-bold uppercase tracking-widest text-sm mb-4">The Nestly Network</p>
        <h2 class="text-3xl lg:text-5xl font-bold mb-16 tracking-tight">Built for scale and volume.</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 lg:gap-12 divide-x divide-white/10">
            <div>
                <p class="text-5xl lg:text-7xl font-bold text-white mb-2">5k+</p>
                <p class="text-white/60 font-medium">Active Renters</p>
            </div>
            <div>
                <p class="text-5xl lg:text-7xl font-bold text-white mb-2">₦20m</p>
                <p class="text-white/60 font-medium">Escrow Flow Monthly</p>
            </div>
            <div>
                <p class="text-5xl lg:text-7xl font-bold text-white mb-2">48h</p>
                <p class="text-white/60 font-medium">Avg. Listing Closure</p>
            </div>
            <div>
                <p class="text-5xl lg:text-7xl font-bold text-white mb-2">99%</p>
                <p class="text-white/60 font-medium">Success Rate</p>
            </div>
        </div>
    </div>
</section>

<!-- 5. FAQ FOR AGENTS -->
<section class="py-20 lg:py-24 bg-light-surface">
    <div class="max-w-4xl mx-auto px-6">
        <h2 class="text-3xl lg:text-4xl font-bold text-dark tracking-tight mb-12 text-center">Agent FAQ</h2>

        <div class="space-y-6">
            <div class="bg-white border border-gray-100 rounded-nestly p-6 lg:p-8 shadow-sm">
                <h4 class="text-xl font-bold text-dark mb-3">How do inspection fees work?</h4>
                <p class="text-dark/60 leading-relaxed text-sm">The user deposits the fee into the Nestly Escrow wallet. Once the user clicks "Arrived for Inspection" on the platform during your physical meeting, the funds are instantly released tracking-free into your withdrawable balance.</p>
            </div>
            <div class="bg-white border border-gray-100 rounded-nestly p-6 lg:p-8 shadow-sm">
                <h4 class="text-xl font-bold text-dark mb-3">Is it free to list properties?</h4>
                <p class="text-dark/60 leading-relaxed text-sm">We operate on a 'pay-per-listing' or subscription system depending on your tier, keeping the platform free from junk listings and ensuring only serious agents dominate the search results. See our Pricing page for details.</p>
            </div>
            <div class="bg-white border border-gray-100 rounded-nestly p-6 lg:p-8 shadow-sm">
                <h4 class="text-xl font-bold text-dark mb-3">What happens if a user tries to bypass the platform?</h4>
                <p class="text-dark/60 leading-relaxed text-sm">Any attempt by users or agents to bypass the escrow protection system violates our terms. Agents can report bypass attempts directly in the dashboard, safeguarding your lead.</p>
            </div>
        </div>
    </div>
</section>

<!-- 6. BOTTOM CTA -->
<section class="relative py-24 lg:py-32 overflow-hidden bg-white border-t border-gray-100 text-center">
    <div class="relative z-10 max-w-4xl mx-auto px-6">
        <h2 class="text-4xl lg:text-5xl font-bold mb-6 text-dark tracking-tight">Ready to boost your earnings?</h2>
        <p class="text-dark/60 text-lg lg:text-xl mb-12 max-w-2xl mx-auto leading-relaxed">
            Take control of your real estate leads with the most advanced property trust engine in the country.
        </p>
        <a href="/auth/signup?type=agent" class="btn-primary !py-4 text-sm shadow-2xl shadow-primary/30 border border-transparent hover:-translate-y-1 transition-all inline-flex items-center gap-2 rounded-[15px] font-bold">
            Create Free Account
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
            </svg>
        </a>
    </div>
</section>
