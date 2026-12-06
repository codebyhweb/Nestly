<!-- Hero Section -->
<section class="relative lg:min-h-[700px] lg:h-screen flex items-center lg:items-start overflow-hidden pt-32 pb-20 lg:py-0">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/heroes/home-hero.png"
            alt="Modern Home"
            class="w-full h-full object-cover">
        <!-- Dark Overlay Gradient -->
        <div class="absolute inset-0 bg-gradient-to-r from-dark via-dark/60 to-transparent"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 w-full pt-10 lg:pt-52">
        <div class="max-w-3xl">
            <h1 class="text-5xl lg:text-7xl font-bold leading-[1.1] text-white mb-6 lg:mb-8 tracking-tight">
                Rent safely. <br>
                <span class="gradient-text">Live better.</span>
            </h1>

            <p class="text-white/90 text-lg lg:text-xl mb-10 lg:mb-12 max-w-xl leading-relaxed">
                Nestly helps you find verified apartments, connect securely, and match with the right roommates — all in one trusted platform.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 lg:gap-5">
                <a href="/auth/signup" class="btn-primary !py-3.5 !px-6 lg:px-8 text-base shadow-xl shadow-primary/30">
                    Get Started
                </a>
                <a href="/find-room" class="px-6 lg:px-8 py-3.5 rounded-nestly font-bold text-base text-white border border-white/20 bg-white/10 backdrop-blur-md hover:bg-white/20 transition-all text-center">
                    Browse Apartments
                </a>
            </div>
        </div>
    </div>
</section>

<!-- PROBLEM SECTION -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-5xl font-bold mb-6 text-dark leading-[1.4]">Renting shouldn't be <br class="sm:hidden"><span class="text-primary bg-primary/10 px-3 py-1.5 rounded-nestly inline-block mt-2 sm:mt-0">this risky</span></h2>
        <p class="text-dark/60 max-w-2xl mx-auto text-lg mb-16">The current housing landscape is broken for students and young professionals.</p>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="p-6 border border-gray-100 rounded-nestly bg-gray-50 text-left hover:border-dark/30 transition-colors">
                <div class="w-10 h-10 bg-dark/5 flex items-center justify-center rounded-full mb-4">
                    <svg class="w-5 h-5 text-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-dark mb-2">Random Agents</h4>
                <p class="text-dark/60 text-sm">Students are forced to rely on unverified, sometimes predatory agents off WhatsApp.</p>
            </div>
            <div class="p-6 border border-gray-100 rounded-nestly bg-gray-50 text-left hover:border-dark/30 transition-colors">
                <div class="w-10 h-10 bg-dark/5 flex items-center justify-center rounded-full mb-4">
                    <svg class="w-5 h-5 text-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-dark mb-2">Fake Listings</h4>
                <p class="text-dark/60 text-sm">Listings are duplicated, bait-and-switch tactics are common, and photos lie.</p>
            </div>
            <div class="p-6 border border-gray-100 rounded-nestly bg-gray-50 text-left hover:border-dark/30 transition-colors">
                <div class="w-10 h-10 bg-dark/5 flex items-center justify-center rounded-full mb-4">
                    <svg class="w-5 h-5 text-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-dark mb-2">Zero Protection</h4>
                <p class="text-dark/60 text-sm">Once you transfer money to an unknown account, there's no guarantee you'll get the keys.</p>
            </div>
            <div class="p-6 border border-gray-100 rounded-nestly bg-gray-50 text-left hover:border-dark/30 transition-colors">
                <div class="w-10 h-10 bg-dark/5 flex items-center justify-center rounded-full mb-4">
                    <svg class="w-5 h-5 text-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-dark mb-2">Stressful Matching</h4>
                <p class="text-dark/60 text-sm">Finding compatible roommates organically is stressful, leading to terrible living situations.</p>
            </div>
        </div>

        <div class="inline-flex text-left sm:items-center gap-3 bg-alert/10 border border-alert/20 rounded-nestly px-6 py-4">
            <svg class="w-8 h-8 sm:w-6 sm:h-6 text-alert shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            <p class="font-bold text-alert sm:text-lg">Thousands lose money every year to housing scams.</p>
        </div>
    </div>
</section>

<!-- SOLUTION SECTION -->
<section class="py-24 bg-light-surface border-y border-gray-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="order-2 lg:order-1 relative">
                <div class="absolute inset-0 bg-primary/10 blur-[60px] rounded-full"></div>
                <img src="/assets/images/lifestyle/safe-living.png" alt="Safe Living" class="relative rounded-nestly shadow-2xl border border-white">

                <div class="absolute -bottom-6 right-0 lg:-bottom-8 lg:-right-8 glass-card bg-white p-4 lg:p-6 rounded-nestly shadow-xl border border-gray-100 flex items-center gap-3 lg:gap-4 scale-90 lg:scale-100 origin-bottom-right">
                    <div class="w-10 h-10 lg:w-12 lg:h-12 bg-[#E8F5E9] rounded-full flex items-center justify-center text-[#2E7D32]">
                        <svg class="w-5 h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-dark text-sm lg:text-base">No Scams.</p>
                        <p class="text-xs lg:text-sm text-dark/60">No guesswork.</p>
                    </div>
                </div>
            </div>

            <div class="order-1 lg:order-2">
                <h2 class="text-4xl lg:text-5xl font-bold mb-8 text-dark"><span class="text-primary">Nestly fixes</span> renting.</h2>

                <ul class="space-y-6">
                    <li class="flex items-start gap-4">
                        <div class="mt-1 w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0 text-primary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-dark mb-1">Verified listings only</h4>
                            <p class="text-dark/60">Every property and agent is vetted before going live. What you see is what you get.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="mt-1 w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0 text-primary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-dark mb-1">Secure in-app communication</h4>
                            <p class="text-dark/60">Keep your personal number private. Chat directly with agents and roommates on Nestly.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="mt-1 w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0 text-primary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-dark mb-1">Escrow payment protection</h4>
                            <p class="text-dark/60">Your money is held safely until you inspect the property and sign the papers.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="mt-1 w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0 text-primary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-dark mb-1">Built-in roommate matching</h4>
                            <p class="text-dark/60">Filter and connect with compatible students to share rent easily.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section id="how-it-works" class="py-24 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-20">
            <h2 class="text-4xl lg:text-5xl font-bold mb-6 text-dark">How it <span class="text-primary">works</span></h2>
            <p class="text-dark/50 max-w-2xl mx-auto text-lg">We've simplified the rental process into four safe steps.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 relative">
            <!-- Connecting Line -->
            <div class="hidden lg:block absolute top-1/2 left-0 w-full h-0.5 bg-gray-100 -translate-y-1/2 z-0"></div>

            <!-- Step 1 -->
            <div class="relative z-10 flex flex-col items-center text-center p-6 lg:p-8 bg-white border border-gray-100 rounded-nestly hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="w-16 h-16 bg-primary text-white font-bold text-xl rounded-full flex items-center justify-center mb-6 shadow-lg shadow-primary/30">1</div>
                <h3 class="text-xl font-bold mb-3 text-dark">Browse</h3>
                <p class="text-dark/60 text-sm">Discover verified apartments that fit your budget and location needs.</p>
            </div>

            <!-- Step 2 -->
            <div class="relative z-10 flex flex-col items-center text-center p-6 lg:p-8 bg-white border border-gray-100 rounded-nestly hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="w-16 h-16 bg-primary text-white font-bold text-xl rounded-full flex items-center justify-center mb-6 shadow-lg shadow-primary/30">2</div>
                <h3 class="text-xl font-bold mb-3 text-dark">Chat</h3>
                <p class="text-dark/60 text-sm">Message verified agents or potential roommates securely in-app.</p>
            </div>

            <!-- Step 3 -->
            <div class="relative z-10 flex flex-col items-center text-center p-6 lg:p-8 bg-white border border-gray-100 rounded-nestly hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="w-16 h-16 bg-primary text-white font-bold text-xl rounded-full flex items-center justify-center mb-6 shadow-lg shadow-primary/30">3</div>
                <h3 class="text-xl font-bold mb-3 text-dark">Pay Securely</h3>
                <p class="text-dark/60 text-sm">Lock down your choice. Funds are held safely in escrow.</p>
            </div>

            <!-- Step 4 -->
            <div class="relative z-10 flex flex-col items-center text-center p-6 lg:p-8 bg-white border border-gray-100 rounded-nestly hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="w-16 h-16 bg-primary text-white font-bold text-xl rounded-full flex items-center justify-center mb-6 shadow-lg shadow-primary/30">4</div>
                <h3 class="text-xl font-bold mb-3 text-dark">Inspect & Move</h3>
                <p class="text-dark/60 text-sm">Inspect physical property. Confirm everything is perfect, then move in.</p>
            </div>
        </div>
    </div>
</section>

<!-- ROOMMATE FEATURE HIGHLIGHT -->
<section class="py-24 bg-primary text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-4xl lg:text-5xl font-bold mb-6 text-white">Find the <span class="text-dark">right roommate</span>, not just a room.</h2>
            <p class="text-white/80 text-lg">Your living environment defines your academic experience. Don't leave it to chance.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white/10 backdrop-blur-md rounded-nestly p-6 lg:p-8 border border-white/10 hover:bg-white/20 transition-all">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3 text-white">Post Requests</h3>
                <p class="text-white/70 text-sm">Detail your budget, preferred locations, and exact living requirements.</p>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-nestly p-6 lg:p-8 border border-white/10 hover:bg-white/20 transition-all">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3 text-white">Match Preferences</h3>
                <p class="text-white/70 text-sm">Our algorithm suggests roommates based on lifestyle, study habits, and budget alignment.</p>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-nestly p-6 lg:p-8 border border-white/10 hover:bg-white/20 transition-all">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3 text-white">Chat Before Deciding</h3>
                <p class="text-white/70 text-sm">Get to know your potential roommate through our secure platform before making commitments.</p>
            </div>
        </div>
    </div>
</section>

<!-- TRUST SECTION & FEATURES -->
<section class="py-24 bg-light-surface">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-5xl font-bold mb-6 text-dark">Built for <span class="text-primary">safety</span></h2>
        <p class="text-dark/60 max-w-2xl mx-auto text-lg mb-16">Every feature we build is designed to protect your money and your peace of mind.</p>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            <div class="flex flex-col items-center justify-center p-6 bg-white rounded-nestly border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                </div>
                <span class="font-bold text-dark text-sm">Verified Listings</span>
            </div>
            <div class="flex flex-col items-center justify-center p-6 bg-white rounded-nestly border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <span class="font-bold text-dark text-sm">In-App Chat</span>
            </div>
            <div class="flex flex-col items-center justify-center p-6 bg-white rounded-nestly border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <span class="font-bold text-dark text-sm">Secure Escrow</span>
            </div>
            <div class="flex flex-col items-center justify-center p-6 bg-white rounded-nestly border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <span class="font-bold text-dark text-sm">Roommate Match</span>
            </div>
            <div class="flex flex-col items-center justify-center p-6 bg-white rounded-nestly border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <span class="font-bold text-dark text-sm">Verified Agents</span>
            </div>
            <div class="flex flex-col items-center justify-center p-6 bg-[#FEF2F2] border border-[#FECACA] rounded-nestly shadow-sm">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center text-[#991B1B] mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <span class="font-bold text-[#991B1B] text-sm">Scam Protection</span>
            </div>
        </div>
    </div>
</section>

<!-- FAQ SECTION -->
<section class="py-24 bg-white">
    <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4 text-dark">Common <span class="text-primary">Questions</span></h2>
            <p class="text-dark/60">Everything you need to know about renting with Nestly.</p>
        </div>

        <div class="space-y-4">
            <div class="border border-gray-100 rounded-[15px] overflow-hidden">
                <button class="w-full flex items-center justify-between p-6 text-left font-bold text-dark hover:bg-gray-50 transition-colors accordion-trigger">
                    What is Nestly?
                    <svg class="w-5 h-5 text-primary transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="accordion-content px-6">
                    <p class="text-dark/60 pb-6">Nestly is a trusted platform designed for students and young professionals to find verified apartments and compatible roommates safely. We solve the problem of housing scams and stressful roommate matching.</p>
                </div>
            </div>

            <div class="border border-gray-100 rounded-[15px] overflow-hidden">
                <button class="w-full flex items-center justify-between p-6 text-left font-bold text-dark hover:bg-gray-50 transition-colors accordion-trigger">
                    How does Nestly prevent scams?
                    <svg class="w-5 h-5 text-primary transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="accordion-content px-6">
                    <p class="text-dark/60 pb-6">We vet every property and agent on our platform. Additionally, we provide an escrow payment system where your money is held safely until you physically inspect the property and confirm it matches the listing.</p>
                </div>
            </div>

            <div class="border border-gray-100 rounded-[15px] overflow-hidden">
                <button class="w-full flex items-center justify-between p-6 text-left font-bold text-dark hover:bg-gray-50 transition-colors accordion-trigger">
                    How do I find a roommate?
                    <svg class="w-5 h-5 text-primary transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="accordion-content px-6">
                    <p class="text-dark/60 pb-6">You can either browse roommate requests or post your own. Our system allows you to filter potential roommates by their lifestyle preferences, budget, and study habits, making it easy to find a perfect match.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="relative py-16 lg:py-32 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/heroes/cta-bg.png" alt="Join Nestly" class="w-full h-full object-cover">
        <!-- Dark gradient overlay -->
        <div class="absolute inset-0 bg-dark/80 bg-gradient-to-t from-dark to-primary/20"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-6xl font-bold mb-8 text-white tracking-tight">Join us in changing how <span class="text-primary font-bold">renting works.</span></h2>
        <p class="text-white/70 text-lg lg:text-xl mb-12 max-w-2xl mx-auto">
            Experience a secure, scam-free ecosystem designed specifically for modern students and young professionals.
        </p>
        <a href="/auth/signup" class="btn-primary !py-4 text-sm shadow-2xl shadow-primary/30 border border-white/10 hover:border-white/30 hover:-translate-y-1 transition-all rounded-[15px] font-bold">
            Get Started Today
        </a>
    </div>
</section>

<style>
    @keyframes fade-in {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes slide-up {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes bounce-slow {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-15px);
        }
    }

    @keyframes bounce-slower {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    .animate-fade-in {
        animation: fade-in 1s ease-out forwards;
    }

    .animate-slide-up {
        animation: slide-up 1s cubic-bezier(0.23, 1, 0.32, 1) forwards;
    }

    .animate-bounce-slow {
        animation: bounce-slow 4s ease-in-out infinite;
    }

    .animate-bounce-slower {
        animation: bounce-slower 6s ease-in-out infinite;
    }

    .delay-100 {
        animation-delay: 0.1s;
    }

    .delay-200 {
        animation-delay: 0.2s;
    }
</style>