<?php
/** @var $this \core\View */
$this->title = 'Privacy Policy';
?>

<!-- 1. HERO SECTION -->
<section class="relative pt-32 pb-40 lg:pt-48 lg:pb-48 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/lifestyle/security-bg.png" alt="Privacy Background" class="w-full h-full object-cover">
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
                        <span class="ml-1 text-sm font-bold text-white md:ml-2 tracking-wide uppercase">Privacy Policy</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-5xl lg:text-7xl font-bold mb-6 text-white tracking-tight">Your Privacy.</h1>
        <p class="text-white/60 text-xl lg:text-2xl max-w-2xl mx-auto leading-relaxed">
            Transparent data practices building the foundation of <span class="text-primary font-bold">digital trust.</span>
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
                    <p class="text-xs font-bold text-dark/30 uppercase tracking-[0.2em] mb-4">Contents</p>
                    <a href="#introduction" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">Introduction</a>
                    <a href="#collection" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">1. Data Collection</a>
                    <a href="#usage" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">2. Usage Policy</a>
                    <a href="#sharing" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">3. Data Sharing</a>
                    <a href="#retention" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">4. Retention & Deletion</a>
                    <a href="#rights" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">5. Your Legal Rights</a>
                    <a href="#contact" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">6. Contact DPO</a>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="lg:w-3/4">
                <div class="prose prose-lg prose-headings:font-bold prose-headings:text-dark prose-headings:tracking-tight prose-a:text-primary hover:prose-a:underline max-w-none text-dark/70 leading-relaxed">
                    
                    <div id="introduction" class="mb-12">
                        <p class="lead text-2xl text-dark font-medium mb-8">At Nestly (operated by H-Web Technologies Limited), we take your privacy extremely seriously. This Privacy Policy outlines what data we collect through the platform, how we process it, and how your information is kept secure in compliance with the Nigeria Data Protection Act and other relevant regulations.</p>
                        <div class="flex items-center gap-4 p-4 bg-primary/5 rounded-nestly border border-primary/10 mb-10 w-fit">
                            <span class="text-xs font-bold text-primary uppercase tracking-wider">Last Updated: May 2026</span>
                        </div>
                    </div>

                    <hr class="my-12 border-gray-100">

                    <section id="collection" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">1</span>
                            Information We Collect
                        </h2>
                        <p>When you register to use the Nestly platform, whether as a student seeking a room, a working professional seeking a roommate, or an agent listing a property, we require certain information to provide a secure environment.</p>
                        <div class="grid md:grid-cols-2 gap-6 mt-8">
                            <div class="p-6 bg-light-surface rounded-nestly border border-gray-100">
                                <h4 class="text-dark font-bold mb-2">Account Data</h4>
                                <p class="text-sm">Name, Email Address, Phone Number, profile picture, and hashed credentials.</p>
                            </div>
                            <div class="p-6 bg-light-surface rounded-nestly border border-gray-100">
                                <h4 class="text-dark font-bold mb-2">Verification Data (KYC)</h4>
                                <p class="text-sm">Government-issued ID (NIN), face biometrics, and institutional proof (e.g., student ID).</p>
                            </div>
                            <div class="p-6 bg-light-surface rounded-nestly border border-gray-100">
                                <h4 class="text-dark font-bold mb-2">Financial Data</h4>
                                <p class="text-sm">Bank Account numbers and transaction history for Escrow settlements. We use PCI-DSS compliant processors.</p>
                            </div>
                            <div class="p-6 bg-light-surface rounded-nestly border border-gray-100">
                                <h4 class="text-dark font-bold mb-2">Platform Activity</h4>
                                <p class="text-sm">Search history, messages, property interaction metrics, and roommate preferences.</p>
                            </div>
                        </div>
                    </section>

                    <section id="usage" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">2</span>
                            How We Use Your Information
                        </h2>
                        <p>We process your data strictly to facilitate the successful operation of the Nestly rental matching ecosystem. Our legal bases for processing include the performance of a contract, compliance with legal obligations, and your consent. Usage includes:</p>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-primary mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Verifying your identity to maintain our <strong>Zero-Tolerance scam-free policy.</strong></span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-primary mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Facilitating the <strong>Escrow transaction logic</strong> (deposits and payouts) and preventing fraud.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-primary mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Matching Roommates accurately using your provided demographics and lifestyle preferences.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-primary mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Improving our services and sending you relevant updates (with your consent).</span>
                            </li>
                        </ul>
                    </section>

                    <section id="sharing" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">3</span>
                            Data Sharing & Third Parties
                        </h2>
                        <p>We <strong>do not sell</strong> your personal data to third parties. We only share information under the following required circumstances:</p>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-primary mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span><strong>With Other Users:</strong> Limited profile information is visible to other users to facilitate roommate matching and property inquiries.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-primary mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span><strong>Payment Processors:</strong> Necessary data is shared with CBN-licensed banking partners to process payments.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-primary mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span><strong>ID Verification Services:</strong> Secure transmission to approved partners for KYC verification.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-primary mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span><strong>Legal Authorities:</strong> When required by law or to protect our rights.</span>
                            </li>
                        </ul>
                    </section>

                    <section id="retention" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">4</span>
                            Data Retention & Deletion
                        </h2>
                        <p>We retain your data for as long as your account is active. If you choose to delete your account, your profile data will be expunged. However, due to Nigerian Anti-Money Laundering (AML) regulations and financial record-keeping requirements, we are required to retain transaction records and identity data for a period of up to 5 years after account closure.</p>
                    </section>

                    <section id="rights" class="scroll-mt-32 mb-16 border-t border-gray-100 pt-12">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">5</span>
                            Your Rights
                        </h2>
                        <p>Under the Nigeria Data Protection Act (NDPA), you have the right to request access to the personal data we hold about you, the right to request correction of inaccurate data, the right to erasure (subject to retention obligations), and the right to object to processing based on legitimate interests.</p>
                    </section>
                    
                    <section id="contact" class="scroll-mt-32 bg-dark rounded-nestly p-8 lg:p-6 text-white">
                        <h2 class="text-3xl text-white mb-6">Contact Us</h2>
                        <p class="text-white/60 mb-8">If you have any questions or concerns regarding this Privacy Policy, please contact our Data Protection Officer at:</p>
                        <div class="grid sm:grid-cols-2 gap-8">
                            <div>
                                <h4 class="text-primary font-bold uppercase tracking-widest text-xs mb-2">Email Support</h4>
                                <a href="mailto:privacy@nestly.com" class="text-xl font-bold hover:text-primary transition-colors">privacy@nestly.com</a>
                            </div>
                            <div>
                                <h4 class="text-primary font-bold uppercase tracking-widest text-xs mb-2">Office Address</h4>
                                <p class="text-lg font-bold">H-Web Technologies Limited, Lagos, Nigeria.</p>
                            </div>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. BOTTOM CTA -->
<section class="relative py-24 lg:py-32 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/lifestyle/security-bg.png" alt="Join Nestly" class="w-full h-full object-cover">
        <!-- Dark gradient overlay -->
        <div class="absolute inset-0 bg-dark/80 bg-gradient-to-t from-dark to-primary/20"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-6xl font-bold mb-8 text-white tracking-tight">Security is a <span class="text-primary font-bold">shared responsibility.</span></h2>
        <p class="text-white/70 text-lg lg:text-xl mb-12 max-w-2xl mx-auto">
            Learn more about how we protect your interactions and financial transactions across the platform.
        </p>
        <a href="/trust-safety" class="btn-primary !py-4 text-sm shadow-2xl shadow-primary/30 border border-white/10 hover:border-white/30 hover:-translate-y-1 transition-all rounded-[15px] font-bold">
            Explore Trust & Safety
        </a>
    </div>
</section>
