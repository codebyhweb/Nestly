<?php
/** @var $this \core\View */
$this->title = 'Security';
?>

<!-- 1. HERO SECTION -->
<section class="relative pt-32 pb-40 lg:pt-48 lg:pb-48 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/lifestyle/security-bg.png" alt="Cybersecurity Server Farm" class="w-full h-full object-cover">
        <!-- Dark gradient overlay -->
        <div class="absolute inset-0 bg-dark/80 bg-gradient-to-t from-dark to-dark/40"></div>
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
                        <span class="ml-1 text-sm font-bold text-white md:ml-2 tracking-wide uppercase">Security</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-5xl lg:text-7xl font-bold mb-6 text-white tracking-tight">Impenetrable.</h1>
        <p class="text-white/60 text-xl lg:text-2xl max-w-2xl mx-auto leading-relaxed">
            Enterprise-grade infrastructure guarding every interaction, message, and transaction on Nestly.
        </p>
    </div>
</section>

<!-- 2. SECTION -->
<section class="relative z-20 max-w-6xl mx-auto px-6 mb-24 -mt-20 lg:-mt-32">
    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white p-8 lg:p-6 rounded-nestly shadow-2xl border border-gray-100 flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center text-primary mb-6">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h3 class="font-bold text-dark text-xl mb-3">256-bit Encryption</h3>
            <p class="text-sm text-dark/60 leading-relaxed">Every HTTP request across Nestly is shielded with AES-256 TLS encryption. Your passwords, messages, and searches are unreadable to anyone listening in.</p>
        </div>
        <div class="bg-dark p-8 lg:p-6 rounded-nestly shadow-2xl border border-dark/50 flex flex-col items-center text-center relative overflow-hidden">
            <div class="absolute inset-0 bg-primary/20 blur-[80px] pointer-events-none rounded-full"></div>
            <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center text-primary mb-6 relative z-10">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
            <h3 class="font-bold text-white text-xl mb-3 relative z-10">Secure Escrow Storage</h3>
            <p class="text-sm text-white/60 leading-relaxed relative z-10">Your deposited funds don't sit in our checking account. They are locked securely in dedicated, CBN-compliant escrow wallets engineered explicitly for tracking and protection.</p>
        </div>
        <div class="bg-white p-8 lg:p-6 rounded-nestly shadow-2xl border border-gray-100 flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center text-primary mb-6">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <h3 class="font-bold text-dark text-xl mb-3">Distributed Backups</h3>
            <p class="text-sm text-dark/60 leading-relaxed">User and property verification records are backed up across multiple geographical Availability Zones every hour, preventing data loss in the event of hardware failures.</p>
        </div>
    </div>
</section>

<!-- 3. COMPLIANCE STANDARDS -->
<section class="py-20 bg-light-surface border-y border-gray-100">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-3xl lg:text-4xl font-bold text-dark tracking-tight mb-4">Regulatory Compliance</h2>
        <p class="text-dark/60 text-lg mb-16 max-w-2xl mx-auto">We strictly adhere to local and federal policies to guarantee operations are entirely above board.</p>
        
        <div class="grid md:grid-cols-2 gap-8 border-t border-gray-200">
            <div class="p-6 lg:p-8 border-b md:border-b-0 md:border-r border-gray-200 text-left">
                <h4 class="text-xl font-bold text-dark mb-4 tracking-wide uppercase">NDPR Compliant</h4>
                <p class="text-dark/60 leading-relaxed">The Nigerian Data Protection Regulation frameworks are fully active across our database ecosystem. We execute routine data-purging for terminated accounts and strictly compartmentalize personally identifiable KYC data from routine agent browsing metrics.</p>
            </div>
            <div class="p-6 lg:p-8 text-left">
                <h4 class="text-xl font-bold text-dark mb-4 tracking-wide uppercase">AML Directive Enforcement</h4>
                <p class="text-dark/60 leading-relaxed">We employ mandatory Anti-Money Laundering checks specifically on the Escrow pipeline. All withdrawal bank accounts must perfectly mirror the biometrically verified name of the agent withdrawing the funds.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4. BOTTOM CTA -->
<section class="relative py-24 overflow-hidden border-t border-gray-100 bg-white text-center">
    <div class="absolute inset-0 z-0 flex justify-center items-center pointer-events-none opacity-50">
        <div class="w-[800px] h-[800px] bg-primary/5 rounded-full blur-[100px]"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-6">
        <h2 class="text-4xl font-bold mb-6 text-dark tracking-tight">Discovered a vulnerability?</h2>
        <p class="text-dark/60 text-lg mb-10 leading-relaxed max-w-2xl mx-auto">
            Our Bug Bounty program rewards ethical hackers and security researchers who confidentially submit vulnerabilities found in the Nestly architecture.
        </p>
        <a href="mailto:security@nestly.com" class="btn-primary !py-4 text-sm shadow-xl shadow-primary/20 hover:-translate-y-1 transition-all rounded-[15px] font-bold">
            Report to Security Team
        </a>
    </div>
</section>



