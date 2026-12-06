<?php
/** @var $this \core\View */
$this->title = 'Listing Policy';
?>

<!-- Hero Section -->
<section class="relative bg-dark pt-32 pb-20 overflow-hidden">
    <div class="absolute inset-0 bg-[url('/assets/images/grid.svg')] bg-center [mask-image:linear-gradient(180deg,white,rgba(255,255,255,0))]"></div>
    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <span class="text-primary text-sm font-bold uppercase tracking-wider mb-3 block">For Agents & Landlords</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 tracking-tight">Listing Policy</h1>
            <p class="text-lg text-gray-400 max-w-2xl mx-auto leading-relaxed">Standards and rules for listing properties on Nestly.</p>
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
                        <a href="#accuracy" class="text-dark hover:text-primary font-medium transition-colors">1. Accuracy & Transparency</a>
                        <a href="#photos" class="text-gray-500 hover:text-dark transition-colors">2. Photos & Media</a>
                        <a href="#pricing" class="text-gray-500 hover:text-dark transition-colors">3. Pricing & Fees</a>
                        <a href="#prohibited" class="text-gray-500 hover:text-dark transition-colors">4. Prohibited Listings</a>
                        <a href="#enforcement" class="text-gray-500 hover:text-dark transition-colors">5. Enforcement</a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:w-3/4">
                <div class="prose prose-lg prose-headings:font-bold prose-headings:text-dark prose-headings:tracking-tight prose-a:text-primary hover:prose-a:underline max-w-none text-dark/70 leading-relaxed">
                    
                    <div id="introduction" class="mb-12">
                        <p class="lead text-2xl text-dark font-medium mb-8">To ensure a safe and reliable experience for students and seekers, Nestly maintains strict standards for all property listings. As an agent or landlord, you agree to comply with this Listing Policy.</p>
                        <div class="flex items-center gap-4 p-4 bg-primary/5 rounded-nestly border border-primary/10 mb-10 w-fit">
                            <span class="text-xs font-bold text-primary uppercase tracking-wider">Last Updated: May 2026</span>
                        </div>
                    </div>

                    <hr class="my-12 border-gray-100">

                    <section id="accuracy" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">1</span>
                            Accuracy & Transparency
                        </h2>
                        <p>All information in a listing must be accurate, current, and complete. You must not:</p>
                        <ul class="space-y-2 list-disc pl-6">
                            <li>Misrepresent the location, size, or condition of the property.</li>
                            <li>List amenities that are not actually available or functioning.</li>
                            <li>Use misleading titles or descriptions.</li>
                            <li>Fail to disclose important terms (e.g., specific rules, restrictions, or additional costs).</li>
                        </ul>
                    </section>

                    <section id="photos" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">2</span>
                            Photos & Media
                        </h2>
                        <p>Photos and videos play a crucial role in a user's decision. You must ensure that:</p>
                        <ul class="space-y-2 list-disc pl-6">
                            <li>Photos are of the actual property being listed, not stock images or images of a similar property.</li>
                            <li>Photos are clear, well-lit, and represent the current state of the property.</li>
                            <li>You have the right to use and publish the images.</li>
                            <li>Images do not contain watermarks of competing platforms or contact information intended to bypass the platform.</li>
                        </ul>
                    </section>

                    <section id="pricing" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">3</span>
                            Pricing & Fees
                        </h2>
                        <p>Honest pricing is essential for trust on the platform. You must:</p>
                        <ul class="space-y-2 list-disc pl-6">
                            <li>State the full and true cost of renting the property.</li>
                            <li>Clearly disclose any additional fees (e.g., caution deposit, legal fees, agency fees).</li>
                            <li>Not change the price after a seeker has initiated interest or booked an inspection without a valid reason disclosed upfront.</li>
                        </ul>
                    </section>

                    <section id="prohibited" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">4</span>
                            Prohibited Listings
                        </h2>
                        <p>The following types of listings are strictly prohibited on Nestly:</p>
                        <ul class="space-y-2 list-disc pl-6">
                            <li>Properties that do not exist or are not available for rent.</li>
                            <li>Properties that violate local zoning or housing laws.</li>
                            <li>Listings that contain discriminatory language or preferences based on race, religion, gender, or tribe.</li>
                            <li>Duplicate listings for the exact same property by the same agent.</li>
                        </ul>
                    </section>

                    <section id="enforcement" class="scroll-mt-32 mb-16">
                        <h2 class="text-3xl text-dark mb-6 flex items-center gap-4">
                            <span class="w-8 h-8 bg-dark text-white text-sm rounded-full flex items-center justify-center">5</span>
                            Enforcement
                        </h2>
                        <p>We review listings to ensure compliance with this policy. Violations may result in:</p>
                        <ul class="space-y-2 list-disc pl-6">
                            <li>Removal or suspension of the listing.</li>
                            <li>Lowering the listing's visibility in search results.</li>
                            <li>Suspension or termination of the agent's account.</li>
                            <li>Forfeiture of escrowed funds if fraud is proven.</li>
                        </ul>
                    </section>

                </div>
            </div>
        </div>
    </div>
</section>
