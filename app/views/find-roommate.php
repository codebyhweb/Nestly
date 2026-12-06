<?php
/** @var $this \core\View */
$this->title = 'Find a Roommate';
?>

<!-- 1. HERO SECTION -->
<section class="relative pt-32 pb-40 lg:pt-48 lg:pb-48 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/heroes/find-roommate-hero.png" alt="Students hanging out" class="w-full h-full object-cover">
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
                        <span class="ml-1 text-sm font-bold text-white md:ml-2 tracking-wide uppercase">Find a Roommate</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-5xl lg:text-7xl font-bold mb-6 text-white tracking-tight leading-[1.1]">The perfect match, <br><span class="text-primary font-bold">verified.</span></h1>
        <p class="text-white/60 text-xl lg:text-2xl max-w-3xl mx-auto leading-relaxed">
            Stop rolling the dice with random strangers. Our compatibility system pairs you with verified roommates based on budget, lifestyle, and habits.
        </p>
    </div>
</section>

<!-- 2. CORE DIFFERENTIATORS -->
<section class="py-12 lg:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <span class="inline-block px-4 py-1.5 bg-primary/10 text-primary font-bold text-sm tracking-widest uppercase mb-6 rounded-full">Compatibility First</span>
                <h2 class="text-4xl lg:text-5xl font-bold mb-8 text-dark tracking-tight leading-tight">Living together should <br>be effortless.</h2>
                <div class="space-y-6">
                    <div class="p-6 bg-light-surface rounded-nestly border border-gray-100 transition-all hover:shadow-xl hover:shadow-gray-200/50">
                        <h4 class="text-xl font-bold text-primary mb-2">Budget Alignment</h4>
                        <p class="text-dark/60 leading-relaxed">We sync your contribution limits so you only match with people who can split the rent exactly the way you want.</p>
                    </div>
                    <div class="p-6 bg-light-surface rounded-nestly border border-gray-100 transition-all hover:shadow-xl hover:shadow-gray-200/50">
                        <h4 class="text-xl font-bold text-primary mb-2">Lifestyle Mapping</h4>
                        <p class="text-dark/60 leading-relaxed">Night owl or early bird? Clean freak or relaxed? Our algorithm maps your lifestyle parameters to find your true compatibility score.</p>
                    </div>
                    <div class="p-6 bg-light-surface rounded-nestly border border-gray-100 transition-all hover:shadow-xl hover:shadow-gray-200/50">
                        <h4 class="text-xl font-bold text-primary mb-2">Identity Verification</h4>
                        <p class="text-dark/60 leading-relaxed">Every roommate profile undergoes a strict identity and university/work verification process.</p>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="absolute inset-0 bg-primary/5 blur-[80px] rounded-full"></div>
                <img src="/assets/images/lifestyle/safe-living.png" alt="Compatible roommates" class="relative rounded-nestly shadow-2xl border border-white">
                <div class="absolute -bottom-8 -left-8 bg-white p-6 rounded-nestly shadow-2xl border border-gray-100 hidden lg:block">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-green-500/10 text-green-500 rounded-full flex items-center justify-center font-bold">98%</div>
                        <div>
                            <p class="text-dark font-bold text-sm">Match Found</p>
                            <p class="text-dark/50 text-xs uppercase tracking-widest font-bold">Top Match</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. PILLARS OF MATCHING -->
<section class="py-20 lg:py-24 bg-dark text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-bold mb-6 tracking-tight">How we match you</h2>
            <p class="text-white/50 text-lg">We look deeper than just the rent price.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white/5 border border-white/10 p-6 lg:p-10 rounded-nestly backdrop-blur-sm">
                <div class="w-12 h-12 bg-primary/20 rounded-[15px] flex items-center justify-center text-primary mb-8">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h4 class="text-2xl font-bold mb-4">Financial Sync</h4>
                <p class="text-white/50 leading-relaxed">Ensure you and your future roommate are on the same page regarding electricity, waste, and cleaning bills before you sign anything.</p>
            </div>
            <div class="bg-white/5 border border-white/10 p-6 lg:p-10 rounded-nestly backdrop-blur-sm">
                <div class="w-12 h-12 bg-primary/20 rounded-[15px] flex items-center justify-center text-primary mb-8">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                </div>
                <h4 class="text-2xl font-bold mb-4">Personality Fit</h4>
                <p class="text-white/50 leading-relaxed">Our platform analyzes social habits—whether you prefer a quiet study environment or occasional weekend gatherings.</p>
            </div>
            <div class="bg-white/5 border border-white/10 p-6 lg:p-10 rounded-nestly backdrop-blur-sm">
                <div class="w-12 h-12 bg-primary/20 rounded-[15px] flex items-center justify-center text-primary mb-8">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h4 class="text-2xl font-bold mb-4">Safety First</h4>
                <p class="text-white/50 leading-relaxed">No anonymous profiles. We strictly enforce real-name policies and identity backing for all roommate seekers.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4. CTA SECTION -->
<section class="py-24 lg:py-32 bg-white text-center">
    <div class="max-w-4xl mx-auto px-6">
        <h2 class="text-4xl lg:text-6xl font-bold text-dark mb-8 tracking-tight">Stop paying rent alone.</h2>
        <p class="text-dark/60 text-lg lg:text-xl mb-12 max-w-2xl mx-auto leading-relaxed">
            Create your roommate profile today. It takes less than 2 minutes to join the discovery board and meet your match.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/auth/signup" class="btn-primary !py-4 text-sm shadow-2xl shadow-primary/30 hover:scale-105 transition-transform rounded-[15px] font-bold">
                Create Free Profile
            </a>
            <a href="/login" class="bg-dark text-white font-bold px-6 lg:px-16 py-4 text-sm hover:bg-black transition-all rounded-[15px] font-bold">
                Sign In
            </a>
        </div>
    </div>
</section>

<!-- 5. SUCCESS STORIES (OPTIONAL BUT GOOD FOR STATIC) -->
<section class="py-20 lg:py-24 bg-light-surface border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="relative order-2 lg:order-1">
                 <img src="/assets/images/heroes/modern-student-apartment.png" alt="Success Story" class="rounded-nestly shadow-2xl grayscale hover:grayscale-0 transition-all duration-700">
            </div>
            <div class="order-1 lg:order-2">
                <h2 class="text-4xl font-bold text-dark mb-6 tracking-tight">"Matched in 24 hours."</h2>
                <p class="text-dark/70 text-xl leading-relaxed mb-8 italic">
                    "I was skeptical about living with a stranger, but the match system here paired me with Tola. We both love quiet nights and keeping the kitchen clean. 6 months in, absolutely no regrets!"
                </p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-primary/10 overflow-hidden border border-primary/20"><img src="/assets/images/avatars/sarah-jenkins.png" class="w-full h-full object-cover"></div>
                    <div>
                        <p class="text-dark font-bold">Precious O.</p>
                        <p class="text-primary text-sm font-bold uppercase tracking-widest">Verified Match</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
