<?php
/** @var $this \core\View */
$this->title = 'Acceptable Use Policy';
?>

<!-- Hero Section -->
<section class="relative bg-dark pt-32 pb-20 overflow-hidden">
    <div class="absolute inset-0 bg-[url('/assets/images/grid.svg')] bg-center [mask-image:linear-gradient(180deg,white,rgba(255,255,255,0))]"></div>
    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <span class="text-primary text-sm font-bold uppercase tracking-wider mb-3 block">Platform Rules</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 tracking-tight">Acceptable Use</h1>
            <p class="text-lg text-gray-400 max-w-2xl mx-auto leading-relaxed">The rules of the road for using the Nestly platform.</p>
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
                        <a href="#prohibited" class="text-dark hover:text-primary font-medium transition-colors">1. Prohibited Activities</a>
                        <a href="#content" class="text-gray-500 hover:text-dark transition-colors">2. Content Standards</a>
                        <a href="#enforcement" class="text-gray-500 hover:text-dark transition-colors">3. Enforcement</a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:w-3/4">
                <div class="prose prose-lg prose-headings:font-bold prose-headings:text-dark prose-headings:tracking-tight prose-a:text-primary hover:prose-a:underline max-w-none text-dark/70 leading-relaxed">
                    
                    <div id="introduction" class="mb-12">
                        <p class="lead text-2xl text-dark font-medium mb-8">This Acceptable Use Policy outlines the rules for accessing and using the Nestly platform. By using the platform, you agree to abide by these rules.</p>
                        <div class="flex items-center gap-4 p-4 bg-primary/5 rounded-nestly border border-primary/10 mb-10 w-fit">
                            <span class="text-xs font-bold text-primary uppercase tracking-wider">Last Updated: May 2026</span>
                        </div>
                    </div>

                    <hr class="my-12 border-gray-100">

                    <section id="prohibited" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">1</span>
                            Prohibited Activities
                        </h2>
                        <p>You may not use the platform to:</p>
                        <ul class="space-y-2 list-disc pl-6">
                            <li>Post false, inaccurate, or misleading listings.</li>
                            <li>Engage in any form of fraud or scam.</li>
                            <li>Harass, abuse, or harm another person.</li>
                            <li>Violate any local, state, or national laws.</li>
                            <li>Transmit spam or unsolicited communications.</li>
                            <li>Attempt to circumvent the escrow system or payment channels.</li>
                        </ul>
                    </section>

                    <section id="content" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">2</span>
                            Content Standards
                        </h2>
                        <p>All content posted on the platform (including listing descriptions and messages) must be accurate, respectful, and relevant. You may not post content that is offensive, defamatory, or infringes on any third-party rights.</p>
                    </section>

                    <section id="enforcement" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">3</span>
                            Enforcement
                        </h2>
                        <p>We reserve the right to investigate any violation of this policy. Violations may result in the removal of content, suspension of your account, or permanent ban from the platform. We may also cooperate with legal authorities if required.</p>
                    </section>

                </div>
            </div>
        </div>
    </div>
</section>
