<?php
/** @var $this \core\View */
$this->title = 'Terms of Service';
?>

<!-- 1. HERO SECTION -->
<section class="relative pt-32 pb-40 lg:pt-48 lg:pb-48 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/lifestyle/security-bg.png" alt="Terms Background" class="w-full h-full object-cover">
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
                        <span class="ml-1 text-sm font-bold text-white md:ml-2 tracking-wide uppercase">Terms of Service</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-5xl lg:text-7xl font-bold mb-6 text-white tracking-tight">Our Agreement.</h1>
        <p class="text-white/60 text-xl lg:text-2xl max-w-2xl mx-auto leading-relaxed">
            The rules of engagement for a <span class="text-primary font-bold">fair and secure</span> renting experience.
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
                    <p class="text-xs font-bold text-dark/30 uppercase tracking-[0.2em] mb-4">Agreement Sections</p>
                    <a href="#acceptance" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">1. Acceptance</a>
                    <a href="#escrow" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">2. Escrow & Payments</a>
                    <a href="#obligations" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">3. Agent Obligations</a>
                    <a href="#conduct" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">4. User Conduct</a>
                    <a href="#termination" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">5. Termination Policy</a>
                    <a href="#liability" class="block py-2 text-dark/60 hover:text-primary transition-colors font-medium border-l-2 border-transparent hover:border-primary pl-4">6. Liability & Legal</a>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="lg:w-3/4">
                <div class="prose prose-lg prose-headings:font-bold prose-headings:text-dark prose-headings:tracking-tight prose-a:text-primary hover:prose-a:underline max-w-none text-dark/70 leading-relaxed">
                    
                    <div id="introduction" class="mb-12">
                        <p class="lead text-2xl text-dark font-medium mb-8">Welcome to Nestly. By accessing or using our platform, you agree to comply with and be bound by the following Terms of Service. Please review them carefully.</p>
                        <div class="flex items-center gap-4 p-4 bg-primary/5 rounded-nestly border border-primary/10 mb-10 w-fit">
                            <span class="text-xs font-bold text-primary uppercase tracking-wider">Last Updated: May 2026</span>
                        </div>
                    </div>

                    <hr class="my-12 border-gray-100">

                    <section id="acceptance" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">1</span>
                            Acceptance of Terms & Eligibility
                        </h2>
                        <p>By creating an account on Nestly (whether as a Renter, Roommate Seeker, or Agent), you form a legally binding contract with H-Web Technologies Limited. You represent that you are at least 18 years of age and have the legal capacity to enter into this agreement. If you are under 18, you may only use the platform with the consent and supervision of a parent or legal guardian. If you do not agree to these terms, you must immediately cease use of the platform and delete your account.</p>
                    </section>

                    <section id="escrow" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">2</span>
                            Escrow & Transactions Policy
                        </h2>
                        <p>The core value of Nestly is secure payments via Escrow. You agree to the following regarding financial interactions:</p>
                        <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-r-nestly my-8 text-red-900">
                            <h4 class="font-bold mb-2">No External Payments</h4>
                            <p class="text-sm">Requesting or fulfilling inspection fees, deposits, or any other payments outside the Nestly platform completely violates these Terms and will result in an <strong>immediate permanent ban.</strong> This is to protect you from fraud.</p>
                        </div>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-primary mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span><strong>Authorization:</strong> Nestly holds deposited funds (such as inspection fees) until you physically verify a property and authorize release through your app dashboard.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-primary mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span><strong>Disputes:</strong> Nestly holds the ultimate authority to mediate disputes regarding escrowed funds and refund or route the funds based on internal investigations and evidence provided by both parties.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-primary mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span><strong>Third-Party Processors:</strong> We use licensed third-party payment processors to handle transactions. We do not store your full card details.</span>
                            </li>
                        </ul>
                    </section>

                    <section id="obligations" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">3</span>
                            Agent Obligations & KYC
                        </h2>
                        <p>Agents utilizing the platform to list properties agree that:</p>
                        <ul class="space-y-4">
                            <li>All uploaded properties are real, accurately described, currently available, and the Agent holds the direct mandate or authority to rent the property.</li>
                            <li>Uploading stock photos that do not represent the actual property, artificially inflating prices, or engaging in bait-and-switch tactics are strictly prohibited.</li>
                            <li>Agents must undergo mandatory Know Your Customer (KYC) ID checks and verification before listed properties are visible to the public.</li>
                            <li>Agents must comply with all local housing laws and regulations.</li>
                        </ul>
                    </section>

                    <section id="conduct" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">4</span>
                            User Conduct & Roommate Matching
                        </h2>
                        <p>Users participating in the Roommate Ecosystem agree to communicate respectfully. Nestly does not tolerate harassment, discrimination based on race, religion, gender, or tribe, or abusive language. We reserve the right to ban users flagged for inappropriate behavior without prior warning.</p>
                        <p>Users are responsible for their own safety when meeting potential roommates offline. Nestly facilitates the connection but does not guarantee compatibility or safety.</p>
                    </section>

                    <section id="termination" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">5</span>
                            Termination Policy
                        </h2>
                        <p>Nestly reserves the absolute right to suspend, lock, or permanently delete any account that violates these Terms or engages in fraudulent activity. Funds locked in Escrow during a ban for fraudulent activity may be frozen indefinitely to cooperate with law enforcement agencies or pending resolution of disputes.</p>
                    </section>

                    <section id="liability" class="scroll-mt-32 border-t border-gray-100 pt-12">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">6</span>
                            Limitation of Liability
                        </h2>
                        <p>While Nestly provides the verification layer and escrow structure, we are not the landlord, property owner, or roommate. H-Web Technologies Limited will not be held liable for damages, injuries, or losses incurred during physical property viewings, resulting from signed tenancy agreements negotiated off the platform, or arising from interactions with other users.</p>
                        <p>The platform is provided "as is" without warranties of any kind, either express or implied. We do not guarantee that the platform will always be available or error-free.</p>
                    </section>
                    
                    <div class="mt-16 p-6 lg:p-8 bg-light-surface rounded-nestly border border-gray-100 flex flex-col md:flex-row items-center justify-between gap-6">
                        <div>
                            <h4 class="text-dark font-bold mb-1">Questions about these terms?</h4>
                            <p class="text-sm text-dark/60">Our legal team is available to clarify any points of the agreement.</p>
                        </div>
                        <a href="mailto:legal@nestly.com" class="btn-primary !py-3 !px-6 lg:px-8 text-sm">Contact Legal Team</a>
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
        <img src="/assets/images/lifestyle/security-bg.png" alt="Join Nestly" class="w-full h-full object-cover">
        <!-- Dark gradient overlay -->
        <div class="absolute inset-0 bg-dark/80 bg-gradient-to-t from-dark to-primary/20"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-6xl font-bold mb-8 text-white tracking-tight">Trust is our <span class="text-primary font-bold">greatest asset.</span></h2>
        <p class="text-white/70 text-lg lg:text-xl mb-12 max-w-2xl mx-auto">
            Experience a secure, scam-free ecosystem designed specifically for modern students and young professionals.
        </p>
        <a href="/register" class="btn-primary !py-4 text-sm shadow-2xl shadow-primary/30 border border-white/10 hover:border-white/30 hover:-translate-y-1 transition-all rounded-[15px] font-bold">
            Get Started Today
        </a>
    </div>
</section>
