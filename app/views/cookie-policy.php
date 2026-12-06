<?php
/** @var $this \core\View */
$this->title = 'Cookie Policy';
?>

<!-- 1. HERO SECTION -->
<section class="relative pt-32 pb-40 lg:pt-48 lg:pb-48 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/lifestyle/security-bg.png" alt="Cookies Background" class="w-full h-full object-cover">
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
                        <span class="ml-1 text-sm font-bold text-white md:ml-2 tracking-wide uppercase">Cookie Policy</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-5xl lg:text-7xl font-bold mb-6 text-white tracking-tight">Cookie Policy.</h1>
        <p class="text-white/60 text-xl lg:text-2xl max-w-2xl mx-auto leading-relaxed">
            Understanding how we use technology to <span class="text-primary font-bold">improve and secure</span> your browsing.
        </p>
    </div>
</section>

<!-- 2. CONTENT SECTION -->
<section class="relative z-20 py-20 lg:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-16">
            
            <!-- Sidebar Navigation -->
            <aside class="lg:w-1/4 hidden lg:block">
                <div class="sticky top-32 space-y-1">
                    <p class="text-xs font-bold text-dark/30 uppercase tracking-[0.2em] mb-4">Sections</p>
                    <a href="#what" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">1. What are Cookies?</a>
                    <a href="#how" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">2. How We Use Them</a>
                    <a href="#third-party" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">3. Third Parties</a>
                    <a href="#managing" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">4. Managing Cookies</a>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="lg:w-3/4">
                <div class="prose prose-lg prose-headings:font-bold prose-headings:text-dark prose-headings:tracking-tight prose-a:text-primary hover:prose-a:underline max-w-none text-dark/70 leading-relaxed">
                    
                    <div id="introduction" class="mb-12">
                        <p class="lead text-2xl text-dark font-medium mb-8">This Cookie Policy explains how Nestly ("we", "us", and "our") uses cookies and similar technologies when you visit our platform or use our services. We use cookies to ensure the platform functions correctly, to understand how you use it, and to improve your experience.</p>
                        <div class="flex items-center gap-4 p-4 bg-primary/5 rounded-nestly border border-primary/10 mb-10 w-fit">
                            <span class="text-xs font-bold text-primary uppercase tracking-wider">Last Updated: May 2026</span>
                        </div>
                    </div>

                    <hr class="my-12 border-gray-100">

                    <section id="what" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">1</span>
                            What are Cookies?
                        </h2>
                        <p>Cookies are small text files stored on your device (computer or mobile device) when you visit our website. They are widely used to make websites work efficiently, provide a secure experience, and yield reporting information regarding user behavior. They help us remember your preferences and improve your navigation experience.</p>
                    </section>

                    <section id="how" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">2</span>
                            How We Use Cookies
                        </h2>
                        <p>Nestly uses cookies for several vital platform functionalities. We categorize them as follows:</p>
                        <div class="grid gap-6 mt-8">
                            <div class="p-6 bg-light-surface rounded-nestly border border-gray-100 flex gap-6 items-start">
                                <div class="w-12 h-12 bg-primary/10 text-primary rounded-[15px] flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-dark font-bold mb-1">Essential Cookies</h4>
                                    <p class="text-sm">Necessary for authentication, secure sessions, maintaining your login state, and managing escrow payments. These cannot be disabled as the platform cannot function without them.</p>
                                </div>
                            </div>
                            <div class="p-6 bg-light-surface rounded-nestly border border-gray-100 flex gap-6 items-start">
                                <div class="w-12 h-12 bg-dark/5 text-dark rounded-[15px] flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-dark font-bold mb-1">Performance & Analytics Cookies</h4>
                                    <p class="text-sm">Helps us understand how users interact with our site, which pages are visited most, and identify any errors. This helps us improve the platform's user experience.</p>
                                </div>
                            </div>
                            <div class="p-6 bg-light-surface rounded-nestly border border-gray-100 flex gap-6 items-start">
                                <div class="w-12 h-12 bg-accent/10 text-accent rounded-[15px] flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-dark font-bold mb-1">Functional Cookies</h4>
                                    <p class="text-sm">Used to remember your preferences (like language or region) and provide enhanced, more personal features.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section id="third-party" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">3</span>
                            Third-Party Cookies
                        </h2>
                        <p>Because Nestly operates robust security and payment integrations, some cookies on your device are placed by approved third parties. For example, our payment gateway providers and analytics partners may place cookies to help detect fraud or analyze traffic.</p>
                    </section>

                    <section id="managing" class="scroll-mt-32 border-t border-gray-100 pt-12 mt-12">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">4</span>
                            Managing Your Cookies
                        </h2>
                        <p>You have the right to decide whether to accept or decline non-essential cookies. You can amend your web browser controls to accept or refuse them. If you choose to reject essential cookies, the platform will be unable to securely authenticate your session or process payments.</p>
                    </section>
                    
                    <div class="mt-16 p-6 lg:p-8 bg-dark rounded-nestly text-white flex flex-col md:flex-row items-center justify-between gap-6">
                        <div>
                            <h4 class="text-white font-bold mb-1">Privacy Questions?</h4>
                            <p class="text-sm text-white/60">Our data protection officer is here to help.</p>
                        </div>
                        <a href="mailto:privacy@nestly.com" class="btn-primary !py-3 !px-6 lg:px-8 text-sm border border-white/10 shadow-none">Email DPO</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. BOTTOM CTA -->
<section class="relative py-24 lg:py-32 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/lifestyle/join-nestly-cta.png" alt="Join Nestly" class="w-full h-full object-cover">
        <!-- Dark gradient overlay -->
        <div class="absolute inset-0 bg-dark/80 bg-gradient-to-t from-dark to-primary/20"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-6xl font-bold mb-8 text-white tracking-tight">Your data, <span class="text-primary font-bold">your control.</span></h2>
        <p class="text-white/70 text-lg lg:text-xl mb-12 max-w-2xl mx-auto">
            Nestly is built on a foundation of transparency. Explore how we protect your information every step of the way.
        </p>
        <a href="/privacy-policy" class="btn-primary !py-4 text-sm shadow-2xl shadow-primary/30 border border-white/10 hover:border-white/30 hover:-translate-y-1 transition-all rounded-[15px] font-bold">
            Read Privacy Policy
        </a>
    </div>
</section>
