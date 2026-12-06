<?php
$this->title = 'Pricing';
/** @var $this \core\View */
?>

<!-- HERO SECTION -->
<section class="relative pt-32 pb-32 lg:pt-48 lg:pb-48 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/heroes/find-room-hero.png" alt="Nestly Pricing Background" class="w-full h-full object-cover">
        <!-- Dark gradient overlay -->
        <div class="absolute inset-0 bg-dark/80 bg-gradient-to-t from-dark via-dark/80 to-dark/40"></div>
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
                        <span class="ml-1 text-sm font-bold text-white md:ml-2 tracking-wide uppercase">Pricing</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-5xl lg:text-7xl font-bold mb-6 text-white tracking-tight">Simple, transparent pricing.</h1>
        <p class="text-white/60 text-xl lg:text-2xl max-w-2xl mx-auto leading-relaxed">
            No hidden fees. You only pay for what you need to succeed.
        </p>
    </div>
</section>

<!-- PRICING TIERS -->
<section class="relative z-20 lg:-mt-32 max-w-7xl mx-auto px-6 mb-24">
    <div class="grid lg:grid-cols-3 gap-8">
        
        <!-- Agent Pricing -->
        <div class="bg-white p-6 lg:p-10 rounded-nestly border border-gray-100 shadow-2xl shadow-gray-200/50 hover:-translate-y-2 transition-transform duration-300 relative flex flex-col">
            <span class="absolute -top-4 left-1/2 -translate-x-1/2 bg-primary text-white text-xs font-bold uppercase tracking-widest py-1.5 px-4 rounded-full shadow-lg">Trust Verified</span>
            <div class="flex flex-col items-center border-b border-gray-100 pb-8 mb-8 text-center">
                <div class="w-14 h-14 bg-primary/10 rounded-[15px] flex items-center justify-center text-primary mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-dark mb-2">Agent Access</h3>
                <p class="text-dark/50 text-sm">List properties across top verified student hubs.</p>
            </div>
            <ul class="space-y-4 mb-8 flex-1">
                <li class="flex items-center gap-3 text-dark/80 font-medium">
                    <div class="w-5 h-5 rounded-full bg-primary/20 text-primary flex items-center justify-center flex-shrink-0"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                    Low-cost listing tokens
                </li>
                <li class="flex items-center gap-3 text-dark/80 font-medium">
                    <div class="w-5 h-5 rounded-full bg-primary/20 text-primary flex items-center justify-center flex-shrink-0"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                    Withdrawals to any Nigerian Bank
                </li>
                <li class="flex items-center gap-3 text-dark/80 font-medium">
                    <div class="w-5 h-5 rounded-full bg-primary/20 text-primary flex items-center justify-center flex-shrink-0"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                    Featured "Verified" Badge
                </li>
            </ul>
        </div>

        <!-- Roommate Pricing -->
        <div class="bg-dark p-6 lg:p-10 rounded-nestly shadow-2xl hover:-translate-y-2 transition-transform duration-300 relative flex flex-col overflow-hidden">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-primary/30 blur-[50px] rounded-full"></div>
            <div class="flex flex-col items-center border-b border-white/10 pb-8 mb-8 text-center relative z-10">
                <div class="w-14 h-14 bg-white/10 border border-white/10 rounded-[15px] flex items-center justify-center text-white mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Student Matching</h3>
                <p class="text-white/50 text-sm">Find roommates in top universities and cities.</p>
            </div>
            <ul class="space-y-4 mb-8 flex-1 relative z-10">
                <li class="flex items-center gap-3 text-white/90 font-medium">
                    <div class="w-5 h-5 rounded-full bg-primary text-white flex items-center justify-center flex-shrink-0"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                    Localized roommate match
                </li>
                <li class="flex items-center gap-3 text-white/90 font-medium">
                    <div class="w-5 h-5 rounded-full bg-primary text-white flex items-center justify-center flex-shrink-0"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                    Rent split protection
                </li>
            </ul>
        </div>

        <!-- User Access -->
        <div class="bg-gray-50/80 backdrop-blur-sm p-6 lg:p-10 rounded-nestly border-2 border-dashed border-gray-200 opacity-80 hover:opacity-100 transition-all duration-300 relative flex flex-col">
            <div class="flex flex-col items-center border-b border-gray-200 pb-8 mb-8 text-center">
                <div class="w-14 h-14 bg-gray-200 rounded-[15px] flex items-center justify-center text-gray-500 mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-dark mb-2">Platform Fee <span class="text-sm font-normal text-gray-500 ml-1">(Future)</span></h3>
                <p class="text-dark/50 text-sm">One-time ₦ payment to unlock everything.</p>
            </div>
            <ul class="space-y-4 mb-8 flex-1">
                <li class="flex items-center gap-3 text-dark/70 font-medium">
                    <div class="w-5 h-5 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center flex-shrink-0"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                    ₦5,000 activation (estimated)
                </li>
                <li class="flex items-center gap-3 text-dark/70 font-medium">
                    <div class="w-5 h-5 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center flex-shrink-0"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                    Zero hidden "Agreement" fees
                </li>
            </ul>
        </div>


    </div>
</section>

<!-- VALUE JUSTIFICATION -->
<section class="py-24 bg-white border-y border-gray-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-3 gap-12 text-center">
            <div>
                <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center text-primary mx-auto mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-dark mb-3">Better Leads</h3>
                <p class="text-dark/60 leading-relaxed">Stop wasting time on unserious inquiries. We filter for intent automatically.</p>
            </div>
            <div>
                <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center text-primary mx-auto mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-dark mb-3">Safer Transactions</h3>
                <p class="text-dark/60 leading-relaxed">Built-in escrow ensures that both parties are deeply protected from fraud.</p>
            </div>
            <div>
                <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center text-primary mx-auto mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-dark mb-3">Higher Success Rate</h3>
                <p class="text-dark/60 leading-relaxed">Platform verification drives trust, making deals close significantly faster.</p>
            </div>
        </div>
    </div>
</section>

<!-- COMPARISON (Without vs With) -->
<section class="py-24 bg-light-surface">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl lg:text-5xl font-bold text-dark tracking-tight">The Nestly Advantage</h2>
        </div>

        <div class="bg-white rounded-[20px] shadow-[0_20px_50px_rgba(0,0,0,0.1)] overflow-hidden border border-gray-100 grid md:grid-cols-2">
            <!-- Without Nestly -->
            <div class="p-10 lg:p-16 bg-red-50/30">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 bg-red-100 text-red-600 rounded-[15px] flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-red-600 uppercase tracking-[0.2em]">Without Nestly</h3>
                </div>
                <ul class="space-y-6">
                    <li class="flex items-start gap-4">
                        <div class="w-2 h-2 rounded-full bg-red-500 mt-2.5"></div>
                        <p class="text-dark/70 text-lg">Risky, unverified financial transfers.</p>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-2 h-2 rounded-full bg-red-500 mt-2.5"></div>
                        <p class="text-dark/70 text-lg">Chaos-filled offline negotiation.</p>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-2 h-2 rounded-full bg-red-500 mt-2.5"></div>
                        <p class="text-dark/70 text-lg">Zero insurance against property ghosting.</p>
                    </li>
                </ul>
            </div>
            <!-- With Nestly -->
            <div class="p-10 lg:p-16 bg-dark text-white relative flex flex-col justify-center overflow-hidden">
                <div class="absolute inset-0 bg-primary/10 blur-[100px] pointer-events-none rounded-full"></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-12 h-12 bg-primary/20 text-primary rounded-[15px] flex items-center justify-center border border-primary/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-primary uppercase tracking-[0.2em]">With Nestly</h3>
                    </div>
                    <ul class="space-y-6">
                        <li class="flex items-start gap-4">
                            <svg class="w-6 h-6 text-primary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-white/80 text-lg">Funds locked in escrow via Nestly wallet.</p>
                        </li>
                        <li class="flex items-start gap-4">
                            <svg class="w-6 h-6 text-primary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-white/80 text-lg">Verified IDs and bank-level alignment.</p>
                        </li>
                        <li class="flex items-start gap-4">
                            <svg class="w-6 h-6 text-primary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-white/80 text-lg">Instant refund path if property fails audit.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="py-24 bg-white border-b border-gray-100">
    <div class="max-w-4xl mx-auto px-6">
        <h2 class="text-3xl lg:text-4xl font-bold text-dark tracking-tight mb-12 text-center">Frequently Asked Questions</h2>
        
        <div class="space-y-6">
            <div class="border border-gray-100 rounded-nestly p-6 bg-light-surface hover:border-primary/30 transition-colors">
                <h4 class="text-xl font-bold text-dark mb-2">Why do I pay?</h4>
                <p class="text-dark/60 leading-relaxed">Unlike free platforms filled with scammers, our gateway acts as a mandatory friction point that locks out bots and bad actors. This ensures everyone you interact with is a serious, committed user.</p>
            </div>
            
            <div class="border border-gray-100 rounded-nestly p-6 bg-light-surface hover:border-primary/30 transition-colors">
                <h4 class="text-xl font-bold text-dark mb-2">What do I get?</h4>
                <p class="text-dark/60 leading-relaxed">You get access to a moderated ecosystem, complete communication tools, escrow payment holding for safety, and algorithmic matching for properties and roommates.</p>
            </div>

            <div class="border border-gray-100 rounded-nestly p-6 bg-light-surface hover:border-primary/30 transition-colors">
                <h4 class="text-xl font-bold text-dark mb-2">Is it safe?</h4>
                <p class="text-dark/60 leading-relaxed">Absolutely. All initial transactions are held securely until obligations are met. If a viewing fails or you are paired with a fraudulent user, your transactions are reversed automatically.</p>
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
        <h2 class="text-4xl lg:text-6xl font-bold mb-8 text-white tracking-tight">Get started with <span class="text-primary font-bold">Nestly today.</span></h2>
        <p class="text-white/70 text-lg lg:text-xl mb-12 max-w-2xl mx-auto">
            Experience a secure, scam-free ecosystem designed specifically for modern students and young professionals.
        </p>
        <a href="/register" class="btn-primary !py-4 text-sm shadow-2xl shadow-primary/30 border border-white/10 hover:border-white/30 hover:-translate-y-1 transition-all rounded-[15px] font-bold">
            Join Platform
        </a>
    </div>
</section>



