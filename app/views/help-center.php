<?php
/** @var $this \core\View */
$this->title = 'Help Center';
?>

<!-- 1. HERO SECTION & SEARCH -->
<section class="relative pt-32 pb-40 lg:pt-48 lg:pb-48 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/heroes/about-hero.png" alt="Support team" class="w-full h-full object-cover">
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
                        <span class="ml-1 text-sm font-bold text-white md:ml-2 tracking-wide uppercase">Help Center</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-5xl lg:text-7xl font-bold mb-6 text-white tracking-tight">How can we help?</h1>
        <p class="text-white/60 text-xl lg:text-2xl max-w-2xl mx-auto leading-relaxed mb-10">
            Search our knowledge base for answers regarding payments, safety, and policies.
        </p>

        <div class="w-full max-w-2xl relative shadow-2xl">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-dark/40">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" placeholder="Search for articles, guides, or questions..." class="w-full pl-12 pr-4 py-4 text-sm">
            <button class="absolute inset-y-2 right-2 btn-primary !py-2 !px-6 rounded-[15px] text-sm shadow-md">Search</button>
        </div>
    </div>
</section>

<!-- 2. SECTION -->
<section class="relative z-20 max-w-6xl mx-auto px-6 mb-24 -mt-20 lg:-mt-32">
    <div class="grid md:grid-cols-4 gap-6">
        <a href="#payments" class="bg-white p-6 lg:p-8 rounded-nestly shadow-xl border border-gray-100 hover:-translate-y-2 transition-transform group text-center cursor-pointer">
            <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center text-primary mx-auto mb-6 group-hover:bg-primary group-hover:text-white transition-colors">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 class="font-bold text-dark text-lg mb-2">Escrow & Payments</h3>
            <p class="text-sm text-dark/60 line-clamp-2">Inspection fees, fund security, and withdrawal rules.</p>
        </a>
        <a href="#safety" class="bg-white p-6 lg:p-8 rounded-nestly shadow-xl border border-gray-100 hover:-translate-y-2 transition-transform group text-center cursor-pointer">
            <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center text-primary mx-auto mb-6 group-hover:bg-primary group-hover:text-white transition-colors">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <h3 class="font-bold text-dark text-lg mb-2">Trust & Safety</h3>
            <p class="text-sm text-dark/60 line-clamp-2">Avoiding scams, KYC rules, and reporting bad agents.</p>
        </a>
        <a href="#account" class="bg-white p-6 lg:p-8 rounded-nestly shadow-xl border border-gray-100 hover:-translate-y-2 transition-transform group text-center cursor-pointer">
            <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center text-primary mx-auto mb-6 group-hover:bg-primary group-hover:text-white transition-colors">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
            <h3 class="font-bold text-dark text-lg mb-2">Account Management</h3>
            <p class="text-sm text-dark/60 line-clamp-2">Password resets, data updates, and profile optimization.</p>
        </a>
        <a href="#agents" class="bg-white p-6 lg:p-8 rounded-nestly shadow-xl border border-gray-100 hover:-translate-y-2 transition-transform group text-center cursor-pointer">
            <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center text-primary mx-auto mb-6 group-hover:bg-primary group-hover:text-white transition-colors">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
            <h3 class="font-bold text-dark text-lg mb-2">Agent Resources</h3>
            <p class="text-sm text-dark/60 line-clamp-2">Listing properly, SEO, and tracking inspection fees.</p>
        </a>
    </div>
</section>

<!-- 3. POPULAR ARTICLES -->
<section class="py-20 bg-light-surface border-y border-gray-100">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-dark tracking-tight mb-12">Popular Articles</h2>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="#" class="bg-white border border-gray-100 p-6 rounded-nestly hover:border-primary/50 transition-colors flex items-start gap-4">
                <div class="text-primary mt-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg></div>
                <div>
                    <h4 class="font-bold text-dark mb-1">How exactly does Escrow work?</h4>
                    <p class="text-sm text-dark/60">A step-by-step breakdown of how your funds are held until inspection is complete.</p>
                </div>
            </a>
            <a href="#" class="bg-white border border-gray-100 p-6 rounded-nestly hover:border-primary/50 transition-colors flex items-start gap-4">
                <div class="text-primary mt-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg></div>
                <div>
                    <h4 class="font-bold text-dark mb-1">Retrieving a rejected inspection fee</h4>
                    <p class="text-sm text-dark/60">Instructions on processing refunds directly back to your local bank account.</p>
                </div>
            </a>
            <a href="#" class="bg-white border border-gray-100 p-6 rounded-nestly hover:border-primary/50 transition-colors flex items-start gap-4">
                <div class="text-primary mt-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg></div>
                <div>
                    <h4 class="font-bold text-dark mb-1">Verifying your Agent identity</h4>
                    <p class="text-sm text-dark/60">Understand what documents are required to activate your Agent privileges.</p>
                </div>
            </a>
            <a href="#" class="bg-white border border-gray-100 p-6 rounded-nestly hover:border-primary/50 transition-colors flex items-start gap-4">
                <div class="text-primary mt-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg></div>
                <div>
                    <h4 class="font-bold text-dark mb-1">Editing a Roommate post</h4>
                    <p class="text-sm text-dark/60">How to update your active demographics so you appear in better search results.</p>
                </div>
            </a>
            <a href="#" class="bg-white border border-gray-100 p-6 rounded-nestly hover:border-primary/50 transition-colors flex items-start gap-4">
                <div class="text-primary mt-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg></div>
                <div>
                    <h4 class="font-bold text-dark mb-1">What to do during inspections</h4>
                    <p class="text-sm text-dark/60">Safety tips and mandatory checks to perform when you physically meet an agent.</p>
                </div>
            </a>
            <a href="#" class="bg-white border border-gray-100 p-6 rounded-nestly hover:border-primary/50 transition-colors flex items-start gap-4">
                <div class="text-primary mt-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg></div>
                <div>
                    <h4 class="font-bold text-dark mb-1">I was banned. Can I appeal?</h4>
                    <p class="text-sm text-dark/60">Our zero-tolerance policy guidelines and the appeals contact form.</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- 4. BOTTOM CTA -->
<section class="relative py-24 overflow-hidden bg-white text-center">
    <div class="relative z-10 max-w-2xl mx-auto px-6">
        <h2 class="text-4xl font-bold mb-6 text-dark tracking-tight">Need human assistance?</h2>
        <p class="text-dark/60 text-lg mb-10 leading-relaxed">
            If you have a complex problem regarding a recent transfer, identity match, or suspected fraud, reach out to our dedicated resolution squad.
        </p>
        <a href="/contact" class="btn-primary !py-4 text-sm shadow-xl shadow-primary/20 hover:-translate-y-1 transition-all rounded-[15px] font-bold">
            Contact Support Squad
        </a>
    </div>
</section>



