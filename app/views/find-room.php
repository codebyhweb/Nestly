<?php
/** @var $this \core\View */
$this->title = 'Find a Room';
?>

<!-- 1. HERO SECTION -->
<section class="relative pt-32 pb-40 lg:pt-48 lg:pb-48 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0 text-center">
        <img src="/assets/images/heroes/find-room-hero.png" alt="Search for your next home" class="w-full h-full object-cover">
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
                        <span class="ml-1 text-sm font-bold text-white md:ml-2 tracking-wide uppercase">Find a Room</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-5xl lg:text-7xl font-bold mb-6 text-white tracking-tight leading-[1.1]">Renting, reimagined <br>for <span class="text-primary">transparency.</span></h1>
        <p class="text-white/60 text-xl lg:text-2xl max-w-3xl mx-auto leading-relaxed">
            We’ve eliminated the anxiety of property hunting. Direct connections, verified listings, and secure escrow payments—all in one place.
        </p>
    </div>
</section>

<!-- 2. CORE DIFFERENTIATORS -->
<section class="py-12 lg:py-24 bg-light-surface border-y border-gray-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="relative">
                <div class="absolute inset-0 bg-primary/10 blur-[60px] rounded-full"></div>
                <img src="/assets/images/lifestyle/safe-living.png" alt="Happy tenant in new home" class="relative rounded-nestly shadow-2xl border border-white">
            </div>
            <div>
                <h2 class="text-4xl font-bold mb-6 text-dark tracking-tight leading-tight">No more agency scams. <br>Just verified homes.</h2>
                <div class="space-y-8">
                    <div class="flex gap-6">
                        <div class="w-12 h-12 bg-white rounded-[15px] shadow-lg flex items-center justify-center text-primary shrink-0 transition-transform hover:scale-110">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-dark mb-2">Verified Inspections</h4>
                            <p class="text-dark/60 leading-relaxed">Every property on our platform is physically inspected by our team. If it's on Nestly, it's real.</p>
                        </div>
                    </div>
                    <div class="flex gap-6">
                        <div class="w-12 h-12 bg-white rounded-[15px] shadow-lg flex items-center justify-center text-primary shrink-0 transition-transform hover:scale-110">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-dark mb-2">Escrow Protection</h4>
                            <p class="text-dark/60 leading-relaxed">Your inspection fees are held in escrow. They are only released to the agent once you confirm your attendance at the site.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. HOW IT WORKS GRID -->
<section class="py-20 lg:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-20 max-w-2xl mx-auto">
            <h2 class="text-4xl font-bold text-dark tracking-tight mb-4">How we make it easy</h2>
            <p class="text-dark/60 text-lg">Four simple steps to your next verified apartment.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="group p-6 lg:p-8 bg-light-surface rounded-nestly border border-transparent hover:border-primary/20 transition-all">
                <div class="text-5xl font-bold text-primary/10 mb-6 group-hover:text-primary/20 transition-colors">01</div>
                <h3 class="text-xl font-bold text-dark mb-3">Discovery</h3>
                <p class="text-dark/60 text-sm leading-relaxed">Search through curated, high-quality listings in top verified student hubs.</p>
            </div>
            <div class="group p-6 lg:p-8 bg-light-surface rounded-nestly border border-transparent hover:border-primary/20 transition-all">
                <div class="text-5xl font-bold text-primary/10 mb-6 group-hover:text-primary/20 transition-colors">02</div>
                <h3 class="text-xl font-bold text-dark mb-3">Scheduling</h3>
                <p class="text-dark/60 text-sm leading-relaxed">Book an inspection directly through the dashboard. Secure your slot with an escrow payment.</p>
            </div>
            <div class="group p-6 lg:p-8 bg-light-surface rounded-nestly border border-transparent hover:border-primary/20 transition-all">
                <div class="text-5xl font-bold text-primary/10 mb-6 group-hover:text-primary/20 transition-colors">03</div>
                <h3 class="text-xl font-bold text-dark mb-3">Physical Check</h3>
                <p class="text-dark/60 text-sm leading-relaxed">Visit the property. Use our checklist to ensure everything meets your standards.</p>
            </div>
            <div class="group p-6 lg:p-8 bg-light-surface rounded-nestly border border-transparent hover:border-primary/20 transition-all">
                <div class="text-5xl font-bold text-primary/10 mb-6 group-hover:text-primary/20 transition-colors">04</div>
                <h3 class="text-xl font-bold text-dark mb-3">Closure</h3>
                <p class="text-dark/60 text-sm leading-relaxed">Confirm the deal, sign your digital lease, and move in with total peace of mind.</p>
        </div>
    </div>
</section>

<!-- 4. COMPARISON SECTION -->
<section class="py-20 lg:py-24 bg-dark text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-3xl lg:text-5xl font-bold mb-8 tracking-tight">Nestly vs. The Old Way</h2>
                <div class="space-y-6">
                    <div class="flex items-center gap-4 bg-white/5 p-4 rounded-[15px] border border-white/10">
                        <div class="w-8 h-8 rounded-full bg-red-500/20 text-red-500 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </div>
                        <p class="text-white/60">Ghost listings and fake estate agents.</p>
                    </div>
                    <div class="flex items-center gap-4 bg-white/5 p-4 rounded-[15px] border border-white/10">
                        <div class="w-8 h-8 rounded-full bg-red-500/20 text-red-500 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </div>
                        <p class="text-white/60">Risk of losing deposit to "disappearing" landlords.</p>
                    </div>
                    <div class="flex items-center gap-4 bg-primary/10 p-4 rounded-[15px] border border-primary/20">
                        <div class="w-8 h-8 rounded-full bg-primary/20 text-primary flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <p class="text-white font-bold">100% Verified properties & background-checked agents.</p>
                    </div>
                    <div class="flex items-center gap-4 bg-primary/10 p-4 rounded-[15px] border border-primary/20">
                        <div class="w-8 h-8 rounded-full bg-primary/20 text-primary flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <p class="text-white font-bold">Secure escrow payments for total financial safety.</p>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="absolute inset-0 bg-primary/20 blur-[100px] rounded-full"></div>
                <img src="/assets/images/concepts/company-building.png" alt="Secure Housing Infrastructure" class="relative rounded-nestly shadow-2xl border border-white/10 grayscale hover:grayscale-0 transition-all duration-700">
            </div>
        </div>
    </div>
</section>

<!-- 5. CTA SECTION -->
<section class="relative py-24 lg:py-32 overflow-hidden bg-primary w-full">
    <div class="absolute inset-0 bg-[url('/assets/images/lifestyle/safe-living.png')] opacity-10 object-cover mix-blend-overlay"></div>
    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center text-white">
        <h2 class="text-4xl lg:text-6xl font-bold mb-6 tracking-tight">Your verified room awaits.</h2>
        <p class="text-white/80 text-lg lg:text-xl mb-12 max-w-2xl mx-auto leading-relaxed">
            Stop scrolling through unreliable marketplace posts. Join thousands of renters who trust Nestly for their housing needs.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/register" class="bg-white text-primary font-bold px-6 lg:px-12 py-4 text-sm shadow-2xl hover:scale-105 transition-transform inline-block rounded-[15px] font-bold">
                Start Searching
            </a>
            <a href="/about" class="bg-dark/20 backdrop-blur-md text-white border border-white/20 font-bold px-6 lg:px-12 py-4 text-sm hover:bg-dark/40 transition-all inline-block rounded-[15px] font-bold">
                Learn More
            </a>
        </div>
    </div>
</section>
