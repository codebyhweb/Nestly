<?php
/** @var $this \core\View */
$this->title = 'Trust & Safety';
?>

<!-- 1. HERO SECTION -->
<section class="relative pt-32 pb-40 lg:pt-48 lg:pb-48 overflow-hidden bg-dark">
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/lifestyle/security-bg.png" alt="Security and Trust" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-dark/80 bg-gradient-to-t from-dark to-dark/50"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 text-center flex flex-col items-center">
        

                <!-- Premium Breadcrumb -->
        <nav class="flex justify-center mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3 bg-white/5 backdrop-blur-md px-6 py-2 rounded-full border border-white/10 shadow-xl">
                <li class="inline-flex items-center">
                    <a href="/" class="inline-flex items-center text-sm font-medium text-white/60 hover:text-white transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center text-white/40">
                        <svg class="w-4 h-4 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <span class="ml-1 text-sm font-bold text-white md:ml-2 tracking-wide uppercase">Trust & Safety</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-5xl lg:text-7xl font-bold mb-6 text-white tracking-tight">Trust is our foundation.</h1>
        <p class="text-white/60 text-xl lg:text-2xl max-w-2xl mx-auto leading-relaxed">
            We built Nestly because renting shouldn't feel like a gamble. Experience a 100% scam-free ecosystem.
        </p>
    </div>
</section>

<!-- 2. THE PROBLEM VS SOLUTION OVERLAY -->
<section class="relative z-20 -mt-20 max-w-6xl mx-auto px-6 mb-24">
    <div class="bg-white rounded-[20px] shadow-[0_20px_50px_rgba(0,0,0,0.1)] overflow-hidden border border-gray-100 grid md:grid-cols-2">
        <!-- The Old Way -->
        <div class="p-10 lg:p-16 bg-red-50/30 flex flex-col justify-center">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-12 h-12 bg-red-100 text-red-600 rounded-[15px] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3.L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-red-600 uppercase tracking-[0.2em]">The Old Way</h3>
            </div>
            
            <ul class="space-y-6">
                <li class="flex items-start gap-4">
                    <span class="w-2 h-2 rounded-full bg-red-500 mt-2.5 flex-shrink-0"></span>
                    <p class="text-dark/70 text-lg leading-relaxed">Blindly paying "commitment fees" to anonymous agents on social media.</p>
                </li>
                <li class="flex items-start gap-4">
                    <span class="w-2 h-2 rounded-full bg-red-500 mt-2.5 flex-shrink-0"></span>
                    <p class="text-dark/70 text-lg leading-relaxed">Risking your safety by meeting unverified individuals at remote property sites.</p>
                </li>
                <li class="flex items-start gap-4">
                    <span class="w-2 h-2 rounded-full bg-red-500 mt-2.5 flex-shrink-0"></span>
                    <p class="text-dark/70 text-lg leading-relaxed">Dealing with the emotional trauma of property "ghosting" and zero refunds.</p>
                </li>
            </ul>
        </div>
        
        <!-- The Nestly Way -->
        <div class="p-10 lg:p-16 bg-dark text-white relative flex flex-col justify-center overflow-hidden">
            <div class="absolute inset-0 bg-primary/10 blur-[100px] pointer-events-none rounded-full"></div>
            
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 bg-primary/20 text-primary rounded-[15px] flex items-center justify-center border border-primary/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-primary uppercase tracking-[0.2em]">The Nestly Way</h3>
                </div>
                
                <ul class="space-y-6">
                    <li class="flex items-start gap-4">
                        <svg class="w-6 h-6 text-primary flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <p class="text-white/80 text-lg leading-relaxed">Native Escrow integration. We hold your funds until the key is in your hand.</p>
                    </li>
                    <li class="flex items-start gap-4">
                        <svg class="w-6 h-6 text-primary flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <p class="text-white/80 text-lg leading-relaxed">Aggressive KYC profiling ensures you only interact with verified humans.</p>
                    </li>
                    <li class="flex items-start gap-4">
                        <svg class="w-6 h-6 text-primary flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <p class="text-white/80 text-lg leading-relaxed">Transparent tracking. Dispute funds effortlessly if inspection fails.</p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- 3. HOW ESCROW WORKS -->
<section class="py-20 lg:py-24 bg-light-surface">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-3xl lg:text-4xl font-bold text-dark tracking-tight mb-4">Nestly Escrow Protection</h2>
        <p class="text-dark/60 text-lg mb-16 max-w-2xl mx-auto">Our proprietary wallet system ensures money never exchanges hands until both parties are physically present and satisfied.</p>
        
        <div class="grid md:grid-cols-4 gap-8 relative items-center justify-center">
            <div class="hidden md:block absolute top-[45px] left-16 right-16 h-1 border-t-2 border-dashed border-primary/20 z-0"></div>
            
            <div class="relative z-10 bg-white p-6 lg:p-8 rounded-nestly shadow-lg border border-gray-100 h-full flex flex-col items-center">
                <div class="w-16 h-16 bg-light-surface rounded-full flex items-center justify-center text-primary mb-6 border border-gray-200">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h4 class="font-bold text-dark text-xl mb-2">1. Deposit</h4>
                <p class="text-sm text-dark/60">Renter deposits the inspection fee or rent into their Nestly wallet lock.</p>
            </div>

            <div class="relative z-10 bg-white p-6 lg:p-8 rounded-nestly shadow-lg border border-gray-100 h-full flex flex-col items-center">
                <div class="w-16 h-16 bg-light-surface rounded-full flex items-center justify-center text-primary mb-6 border border-gray-200">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path></svg>
                </div>
                <h4 class="font-bold text-dark text-xl mb-2">2. Meet</h4>
                <p class="text-sm text-dark/60">Both parties meet physically at the verified property location.</p>
            </div>

            <div class="relative z-10 bg-white p-6 lg:p-8 rounded-nestly shadow-lg border border-gray-100 h-full flex flex-col items-center">
                <div class="w-16 h-16 bg-primary text-white shadow-xl shadow-primary/30 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h4 class="font-bold text-dark text-xl mb-2">3. Approve</h4>
                <p class="text-sm text-dark/60">Renter clicks "Approve" inside the platform, confirming the property is real.</p>
            </div>

            <div class="relative z-10 bg-dark text-white p-6 lg:p-8 rounded-nestly shadow-lg border border-dark/50 h-full flex flex-col items-center">
                <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center text-primary mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h4 class="font-bold text-white text-xl mb-2">4. Transfer</h4>
                <p class="text-sm text-white/60">Funds are instantly transferred natively to the agent's account.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4. PROFILE VERIFICATION STANDARDS -->
<section class="py-20 lg:py-24 bg-white border-y border-gray-100">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
        <div>
            <h2 class="text-3xl lg:text-4xl font-bold text-dark tracking-tight mb-8">Verification Standards</h2>
            <p class="text-dark/60 text-lg leading-relaxed mb-8">
                Everyone on Nestly is a real person. Period. We mandate strict Anti-Money Laundering (AML) and Know Your Customer (KYC) protocols for anyone executing a transaction on the platform.
            </p>
            
            <div class="space-y-6">
                <div class="flex gap-4 items-start">
                    <div class="w-10 h-10 bg-primary/10 text-primary rounded-full flex items-center justify-center flex-shrink-0 mt-1">1</div>
                    <div>
                        <h4 class="font-bold text-dark text-lg md:text-xl">Identity Match</h4>
                        <p class="text-sm text-dark/50 mt-1">Cross-referencing government-issued IDs with live facial recognition photos.</p>
                    </div>
                </div>
                <div class="flex gap-4 items-start">
                    <div class="w-10 h-10 bg-primary/10 text-primary rounded-full flex items-center justify-center flex-shrink-0 mt-1">2</div>
                    <div>
                        <h4 class="font-bold text-dark text-lg md:text-xl">Bank Alignment</h4>
                        <p class="text-sm text-dark/50 mt-1">All withdrawal accounts must explicitly match the verified name locked into the KYC record.</p>
                    </div>
                </div>
                <div class="flex gap-4 items-start">
                    <div class="w-10 h-10 bg-primary/10 text-primary rounded-full flex items-center justify-center flex-shrink-0 mt-1">3</div>
                    <div>
                        <h4 class="font-bold text-dark text-lg md:text-xl">Ongoing Monitoring</h4>
                        <p class="text-sm text-dark/50 mt-1">We utilize automated systems combined with manual Admin Audits to track behavioral anomalies.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="relative">
            <img src="/assets/images/lifestyle/safe-living.png" alt="Verification Concept" class="rounded-nestly shadow-2xl relative z-10 w-full object-cover h-[500px]">
            <div class="absolute -bottom-8 -left-8 w-48 h-48 bg-primary/20 blur-[60px] rounded-full"></div>
            <div class="absolute top-1/2 -right-8 w-64 h-64 bg-dark/10 blur-[80px] rounded-full"></div>
        </div>
    </div>
</section>

<!-- 5. ZERO TOLERANCE POLICY -->
<section class="py-20 lg:py-24 bg-red-600 text-white text-center">
    <div class="max-w-4xl mx-auto px-6 relative z-10">
        <svg class="w-16 h-16 mx-auto mb-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        <h2 class="text-3xl lg:text-5xl font-bold mb-6 tracking-tight">Zero Tolerance for Scams.</h2>
        <p class="text-white/90 text-lg lg:text-xl mb-10 leading-relaxed font-medium">
            Nestly enforces immediate, permanent bans for any user or agent caught attempting fraudulent behavior. This includes uploading fake properties, requesting payments outside the escrow system, or falsifying documents. Don't test us.
        </p>
        <div class="bg-dark/20 backdrop-blur-sm border border-white/20 p-6 rounded-nestly max-w-sm mx-auto">
            <p class="text-sm uppercase tracking-widest font-bold text-white/60 mb-2">Current Enforcement</p>
            <p class="text-3xl font-bold text-white">100% Success Rate</p>
            <p class="text-sm font-medium mt-1">in retaining user deposits from flagged agents.</p>
        </div>
    </div>
</section>

<!-- 6. BOTTOM CTA -->
<section class="relative py-24 lg:py-32 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/heroes/about-hero.png" alt="Students safely renting" class="w-full h-full object-cover">
        <!-- Dark gradient overlay -->
        <div class="absolute inset-0 bg-dark/80 bg-gradient-to-t from-dark to-primary/20"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-6xl font-bold mb-8 text-white tracking-tight">Rent with Confidence.</h2>
        <p class="text-white/70 text-lg lg:text-xl mb-12 max-w-2xl mx-auto">
            Join thousands of users who have found their dream spaces and matches securely through Nestly.
        </p>
        <a href="/register" class="btn-primary !py-4 text-sm shadow-2xl shadow-primary/30 border border-white/10 hover:border-white/30 hover:-translate-y-1 transition-all rounded-[15px] font-bold">
            Join the Secure Platform
        </a>
    </div>
</section>


