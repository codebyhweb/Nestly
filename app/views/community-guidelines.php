<?php
/** @var $this \core\View */
$this->title = 'Community Guidelines';
?>

<!-- Hero Section -->
<section class="relative bg-dark pt-32 pb-20 overflow-hidden">
    <div class="absolute inset-0 bg-[url('/assets/images/grid.svg')] bg-center [mask-image:linear-gradient(180deg,white,rgba(255,255,255,0))]"></div>
    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <span class="text-primary text-sm font-bold uppercase tracking-wider mb-3 block">For All Users</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 tracking-tight">Community Guidelines</h1>
            <p class="text-lg text-gray-400 max-w-2xl mx-auto leading-relaxed">How we interact, respect, and build a safe community on Nestly.</p>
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
                        <a href="#respect" class="text-dark hover:text-primary font-medium transition-colors">1. Respect & Kindness</a>
                        <a href="#safety" class="text-gray-500 hover:text-dark transition-colors">2. Safety & Privacy</a>
                        <a href="#roommates" class="text-gray-500 hover:text-dark transition-colors">3. Finding Roommates</a>
                        <a href="#honesty" class="text-gray-500 hover:text-dark transition-colors">4. Honesty & Authenticity</a>
                        <a href="#reporting" class="text-gray-500 hover:text-dark transition-colors">5. Reporting Violations</a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:w-3/4">
                <div class="prose prose-lg prose-headings:font-bold prose-headings:text-dark prose-headings:tracking-tight prose-a:text-primary hover:prose-a:underline max-w-none text-dark/70 leading-relaxed">
                    
                    <div id="introduction" class="mb-12">
                        <p class="lead text-2xl text-dark font-medium mb-8">Nestly is more than just a platform; it's a community of students and young professionals looking for a safe place to live. To maintain a positive environment, we expect all members to follow these guidelines.</p>
                        <div class="flex items-center gap-4 p-4 bg-primary/5 rounded-nestly border border-primary/10 mb-10 w-fit">
                            <span class="text-xs font-bold text-primary uppercase tracking-wider">Last Updated: May 2026</span>
                        </div>
                    </div>

                    <hr class="my-12 border-gray-100">

                    <section id="respect" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">1</span>
                            Respect & Kindness
                        </h2>
                        <p>We believe in mutual respect. Treat others as you would like to be treated:</p>
                        <ul class="space-y-2 list-disc pl-6">
                            <li>Be polite and courteous in all communications (chats, calls, and in-person).</li>
                            <li>Do not use offensive, abusive, or discriminatory language.</li>
                            <li>Respect diversity in religion, tribe, gender, and lifestyle choices.</li>
                            <li>Bullying, harassment, or intimidation of any kind will not be tolerated.</li>
                        </ul>
                    </section>

                    <section id="safety" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">2</span>
                            Safety & Privacy
                        </h2>
                        <p>Your safety is our top priority. Protect yourself and others:</p>
                        <ul class="space-y-2 list-disc pl-6">
                            <li>Do not share sensitive personal information (like passwords or bank details) in public posts or chats.</li>
                            <li>Always meet in a public place for the first time when meeting a potential roommate or agent.</li>
                            <li>Do not use the platform to promote or engage in illegal activities.</li>
                            <li>Respect the privacy of others and do not share their information without consent.</li>
                        </ul>
                    </section>

                    <section id="roommates" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">3</span>
                            Finding Roommates
                        </h2>
                        <p>When searching for a roommate, be clear and honest about your lifestyle and expectations:</p>
                        <ul class="space-y-2 list-disc pl-6">
                            <li>Clearly state your habits regarding cleanliness, guests, noise, and shared expenses.</li>
                            <li>Do not misrepresent your living habits or financial ability to contribute to rent.</li>
                            <li>Be open to communication and compromise to find a good match.</li>
                        </ul>
                    </section>

                    <section id="honesty" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">4</span>
                            Honesty & Authenticity
                        </h2>
                        <p>Authenticity builds trust. Ensure that:</p>
                        <ul class="space-y-2 list-disc pl-6">
                            <li>Your profile information is accurate and reflects who you are.</li>
                            <li>You do not create fake accounts or impersonate others.</li>
                            <li>You do not post spam, fake reviews, or irrelevant content.</li>
                        </ul>
                    </section>

                    <section id="reporting" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">5</span>
                            Reporting Violations
                        </h2>
                        <p>If you encounter any behavior that violates these guidelines, please report it immediately using the report buttons on profiles/posts or by contacting support. We take all reports seriously and will take appropriate action.</p>
                    </section>

                </div>
            </div>
        </div>
    </div>
</section>
