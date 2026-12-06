<?php
/** @var $this \core\View */
$this->title = 'Escrow Terms & Conditions';
?>

<!-- Hero Section -->
<section class="relative bg-dark pt-32 pb-20 overflow-hidden">
    <div class="absolute inset-0 bg-[url('/assets/images/grid.svg')] bg-center [mask-image:linear-gradient(180deg,white,rgba(255,255,255,0))]"></div>
    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <span class="text-primary text-sm font-bold uppercase tracking-wider mb-3 block">Legal Framework</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 tracking-tight">Escrow Terms</h1>
            <p class="text-lg text-gray-400 max-w-2xl mx-auto leading-relaxed">How Nestly protects your inspection fees and ensures fair transactions.</p>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-12">
            
            <!-- Sidebar Navigation -->
            <div class="lg:w-1/4">
                <div class="sticky top-32 bg-light-surface rounded-nestly p-6 border border-gray-100">
                    <h3 class="text-sm font-bold text-dark uppercase tracking-wider mb-4">On this page</h3>
                    <nav class="space-y-3 flex flex-col text-sm">
                        <a href="#how-it-works" class="text-dark hover:text-primary font-medium transition-colors">1. How It Works</a>
                        <a href="#deposits" class="text-gray-500 hover:text-dark transition-colors">2. Deposits & Fees</a>
                        <a href="#release" class="text-gray-500 hover:text-dark transition-colors">3. Release of Funds</a>
                        <a href="#refunds" class="text-gray-500 hover:text-dark transition-colors">4. Refunds & Disputes</a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:w-3/4">
                <div class="prose prose-lg prose-headings:font-bold prose-headings:text-dark prose-headings:tracking-tight prose-a:text-primary hover:prose-a:underline max-w-none text-dark/70 leading-relaxed">
                    
                    <div id="introduction" class="mb-12">
                        <p class="lead text-2xl text-dark font-medium mb-8">Nestly operates an Escrow system to protect students and seekers from fraud. When you pay an inspection fee or deposit, the funds are held securely by Nestly (H-Web Technologies Limited) and are only released to the agent or landlord when specific conditions are met.</p>
                        <div class="flex items-center gap-4 p-4 bg-primary/5 rounded-nestly border border-primary/10 mb-10 w-fit">
                            <span class="text-xs font-bold text-primary uppercase tracking-wider">Last Updated: May 2026</span>
                        </div>
                    </div>

                    <hr class="my-12 border-gray-100">

                    <section id="how-it-works" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">1</span>
                            How the Escrow Works
                        </h2>
                        <p>The Escrow process follows these steps:</p>
                        <ol class="space-y-4 list-decimal pl-6">
                            <li><strong>Seeker Deposits Funds:</strong> The seeker pays the inspection fee or booking deposit through the platform.</li>
                            <li><strong>Funds are Locked:</strong> Nestly holds the funds in a secure account.</li>
                            <li><strong>Inspection/Verification:</strong> The seeker inspects the property or verifies the roommate.</li>
                            <li><strong>Release or Refund:</strong> Based on the outcome, funds are either released to the agent or refunded to the seeker.</li>
                        </ol>
                    </section>

                    <section id="deposits" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">2</span>
                            Deposits & Fees
                        </h2>
                        <p>All deposits must be made through the approved payment channels on the platform. Nestly charges a small processing fee for escrow transactions, which will be disclosed at the time of payment.</p>
                    </section>

                    <section id="release" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">3</span>
                            Release of Funds
                        </h2>
                        <p>Funds held in escrow will be released under the following conditions:</p>
                        <ul class="space-y-2 list-disc pl-6">
                            <li>The seeker confirms that the inspection was successful or the roommate match is accepted.</li>
                            <li>The seeker fails to raise a dispute within the allowed timeframe (e.g., 24 hours after the scheduled inspection).</li>
                        </ul>
                    </section>

                    <section id="refunds" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">4</span>
                            Refunds & Disputes
                        </h2>
                        <p>If the inspection fails (e.g., the property does not exist or is significantly different from the listing), the seeker can raise a dispute. Nestly will investigate the dispute and, if verified, refund the funds to the seeker. Processing fees may be non-refundable.</p>
                    </section>

                </div>
            </div>
        </div>
    </div>
</section>
