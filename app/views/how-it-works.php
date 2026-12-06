<?php
/** @var $this \core\View */
$this->title = 'How It Works';
?>

<!-- HERO SECTION -->
<section class="relative pt-32 pb-24 lg:pt-48 lg:pb-32 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/heroes/find-room-hero.png" alt="Nestly Property keys" class="w-full h-full object-cover">
        <!-- Dark gradient overlay -->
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
                        <span class="ml-1 text-sm font-bold text-white md:ml-2 tracking-wide uppercase">How it Works</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-5xl lg:text-7xl font-bold mb-6 text-white tracking-tight">How Nestly Works</h1>
        <p class="text-white/60 text-xl lg:text-3xl max-w-2xl mx-auto leading-relaxed">
            Simple. Safe. Smart.
        </p>
    </div>
</section>

<!-- THE PLATFORM (RENTERS, AGENTS, ROOMMATES) -->
<section class="relative z-20 -mt-20 lg:-mt-32 max-w-7xl mx-auto px-6 mb-24">
    <div class="bg-white rounded-[20px] shadow-[0_20px_50px_rgba(0,0,0,0.1)] overflow-hidden border border-gray-100 divide-y md:divide-y-0 md:divide-x divide-gray-100 flex flex-col md:flex-row">
        <!-- Renters -->
        <div class="p-6 lg:p-14 flex-1">
            <div class="w-14 h-14 bg-primary/10 rounded-[15px] flex items-center justify-center text-primary mb-8">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <h3 class="text-2xl font-bold text-dark mb-6">For Renters</h3>
            <ul class="space-y-4">
                <li class="flex items-center gap-3 text-dark/70 text-lg">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Search apartments
                </li>
                <li class="flex items-center gap-3 text-dark/70 text-lg">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    View verified listings
                </li>
            </ul>
        </div>

        <!-- Agents -->
        <div class="p-6 lg:p-14 bg-dark text-white flex-1 relative overflow-hidden">
            <div class="absolute inset-x-0 top-0 h-1 bg-primary"></div>
            <div class="w-14 h-14 bg-white/10 rounded-[15px] flex items-center justify-center text-white mb-8 border border-white/10">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
            <h3 class="text-2xl font-bold text-white mb-6">For Agents</h3>
            <ul class="space-y-4">
                <li class="flex items-center gap-3 text-white/80 text-lg">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    List properties
                </li>
                <li class="flex items-center gap-3 text-white/80 text-lg">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Get verified profiles
                </li>
            </ul>
        </div>

        <!-- Roommates -->
        <div class="p-6 lg:p-14 flex-1">
            <div class="w-14 h-14 bg-primary/10 rounded-[15px] flex items-center justify-center text-primary mb-8">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <h3 class="text-2xl font-bold text-dark mb-6">For Roommates</h3>
            <ul class="space-y-4">
                <li class="flex items-center gap-3 text-dark/70 text-lg">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Post requests
                </li>
                <li class="flex items-center gap-3 text-dark/70 text-lg">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Match & connect
                </li>
            </ul>
        </div>
    </div>
</section>

<!-- CORE PILLARS (SECURITY, PAYMENT, TRUST) -->
<section class="py-24 lg:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        
        <!-- SECURE PROCESS -->
        <div class="grid lg:grid-cols-2 gap-16 items-center mb-24 lg:mb-32">
            <div class="order-2 lg:order-1 relative">
                <div class="absolute inset-0 bg-primary/5 blur-[80px] rounded-full"></div>
                <div class="relative bg-light-surface border border-gray-100 p-6 lg:p-8 rounded-nestly shadow-xl">
                     <img src="/assets/images/lifestyle/safe-living.png" alt="Secure Chat" class="rounded-[15px] w-full object-cover h-[300px] mb-6 grayscale hover:grayscale-0 transition-all duration-500">
                     <div class="flex items-center justify-between p-4 bg-white rounded-[15px] border border-gray-100 shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>
                            <span class="font-bold text-dark text-sm">Encrypted End-to-End Chat</span>
                        </div>
                     </div>
                </div>
            </div>
            <div class="order-1 lg:order-2">
                <span class="inline-block px-4 py-1.5 bg-primary/10 text-primary font-bold text-sm tracking-widest uppercase mb-4 rounded-full">01. Interaction</span>
                <h2 id="step-interaction" class="text-3xl lg:text-5xl font-bold text-dark tracking-tight mb-6">Secure Process</h2>
                <ul class="space-y-6">
                    <li class="flex gap-4">
                        <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0 text-primary mt-1">
                            <span class="font-bold">1</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark text-xl mb-1">Chat inside platform</h4>
                            <p class="text-dark/60">Keep all communications inside Nestly to ensure proper documentation.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0 text-primary mt-1">
                            <span class="font-bold">2</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark text-xl mb-1">No external risks</h4>
                            <p class="text-dark/60">Eliminate the dangers of third-party apps and unverified numbers.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0 text-primary mt-1">
                            <span class="font-bold">3</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark text-xl mb-1">Controlled interactions</h4>
                            <p class="text-dark/60">You decide when to meet. Admin oversight protects your safety.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- PAYMENT FLOW -->
        <div class="grid lg:grid-cols-2 gap-16 items-center mb-24 lg:mb-32">
            <div>
                <span class="inline-block px-4 py-1.5 bg-primary/10 text-primary font-bold text-sm tracking-widest uppercase mb-4 rounded-full">02. Escrow</span>
                <h2 id="step-escrow" class="text-3xl lg:text-5xl font-bold text-dark tracking-tight mb-6">Payment Flow</h2>
                <ul class="space-y-6">
                    <li class="flex gap-4">
                        <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0 text-primary mt-1">
                            <span class="font-bold">1</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark text-xl mb-1">Pay inspection fee</h4>
                            <p class="text-dark/60">Initiate transactions safely with our built-in payment processors.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0 text-primary mt-1">
                            <span class="font-bold">2</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark text-xl mb-1">Funds held securely</h4>
                            <p class="text-dark/60">Nestly holds your money in escrow. The agent does not get it yet.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0 text-primary mt-1">
                            <span class="font-bold">3</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark text-xl mb-1">Released after confirmation</h4>
                            <p class="text-dark/60">Only after you confirm the property is real do we release the funds.</p>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="relative">
                <div class="absolute inset-0 bg-primary/5 blur-[80px] rounded-full"></div>
                <div class="relative bg-dark border border-gray-800 p-6 lg:p-8 rounded-nestly shadow-2xl shadow-primary/20">
                     <img src="/assets/images/lifestyle/security-bg.png" alt="Payment Escrow" class="rounded-[15px] w-full object-cover h-[300px] mb-6 opacity-80 hover:opacity-100 transition-all duration-500">
                     <div class="flex items-center justify-between p-4 bg-white/10 border border-white/10 rounded-[15px] backdrop-blur-md">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg></div>
                            <span class="font-bold text-white text-sm">Escrow Locked</span>
                        </div>
                     </div>
                </div>
            </div>
        </div>

        <!-- TRUST SYSTEM -->
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="order-2 lg:order-1 relative">
                <div class="absolute inset-0 bg-primary/5 blur-[80px] rounded-full"></div>
                <div class="relative bg-light-surface border border-gray-100 p-6 lg:p-8 rounded-nestly shadow-xl">
                     <img src="/assets/images/lifestyle/signup-bg.png" alt="Trust Badges" class="rounded-[15px] w-full object-cover h-[300px] mb-6 grayscale hover:grayscale-0 transition-all duration-500">
                     <div class="flex items-center justify-between p-4 bg-white rounded-[15px] border border-gray-100 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-[#1DA1F2]/10 flex items-center justify-center text-[#1DA1F2]"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"></path></svg></div>
                            <span class="font-bold text-dark text-sm">Agent Verified</span>
                        </div>
                     </div>
                </div>
            </div>
            <div class="order-1 lg:order-2">
                <span class="inline-block px-4 py-1.5 bg-primary/10 text-primary font-bold text-sm tracking-widest uppercase mb-4 rounded-full">03. Compliance</span>
                <h2 id="step-compliance" class="text-3xl lg:text-5xl font-bold text-dark tracking-tight mb-6">Trust System</h2>
                <ul class="space-y-6">
                    <li class="flex gap-4">
                        <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0 text-primary mt-1">
                            <span class="font-bold">1</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark text-xl mb-1">Verification badges</h4>
                            <p class="text-dark/60">Identify genuine agents and users immediately via profile badges.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0 text-primary mt-1">
                            <span class="font-bold">2</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark text-xl mb-1">Reporting system</h4>
                            <p class="text-dark/60">Notice something off? Click a button to flag suspicious behavior.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0 text-primary mt-1">
                            <span class="font-bold">3</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark text-xl mb-1">Admin monitoring</h4>
                            <p class="text-dark/60">Our moderation team actively bans bad actors to keep the platform pristine.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

    </div>
</section>

<!-- CTA SECTION -->
<section class="relative py-24 lg:py-32 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/lifestyle/join-nestly-cta.png" alt="Join Nestly" class="w-full h-full object-cover">
        <!-- Dark gradient overlay -->
        <div class="absolute inset-0 bg-dark/80 bg-gradient-to-t from-dark to-primary/20"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-6xl font-bold mb-8 text-white tracking-tight">Start your journey with <span class="text-primary font-bold">Nestly today.</span></h2>
        <p class="text-white/70 text-lg lg:text-xl mb-12 max-w-2xl mx-auto">
            Experience a secure, scam-free ecosystem designed specifically for modern students and young professionals.
        </p>
        <a href="/register" class="btn-primary !py-4 text-sm shadow-2xl shadow-primary/30 border border-white/10 hover:border-white/30 hover:-translate-y-1 transition-all rounded-[15px] font-bold">
            Get Started
        </a>
    </div>
</section>


