<?php
$this->title = 'About Us';
?>

<section class="relative pt-16 pb-16 lg:pt-32 lg:pb-32 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/heroes/about-hero.png" alt="Nestly Office Background" class="w-full h-full object-cover">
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
                        <span class="ml-1 text-sm font-bold text-white md:ml-2 tracking-wide uppercase">About Us</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-5xl lg:text-7xl font-bold mb-6 text-white tracking-tight">About Nestly</h1>
        <p class="text-white/60 text-xl lg:text-2xl max-w-2xl mx-auto leading-relaxed">
            Making renting safer and smarter.
        </p>
    </div>
</section>

<!-- OUR STORY -->
<section class="py-12 lg:py-24 bg-light-surface border-y border-gray-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="relative order-2 lg:order-1">
                <div class="absolute inset-0 bg-primary/10 blur-[60px] rounded-full"></div>
                <img src="/assets/images/heroes/modern-student-apartment.png"
                    alt="Students working together"
                    class="relative rounded-nestly shadow-2xl border border-white">
            </div>
            <div class="order-1 lg:order-2">
                <h2 class="text-4xl font-bold mb-6 text-dark tracking-tight">Our Story</h2>
                <div class="space-y-6 text-lg text-dark/70 leading-relaxed">
                    <p>
                        Nestly wasn't born in a boardroom. It was <strong>built from real student housing struggles.</strong>
                    </p>
                    <p>
                        After thousands of students lost their savings or fell victim to aggressive, unverified agents, we realized the landscape was a minefield. The system was fundamentally flawed, practically <strong>inspired by scam experiences</strong> that everyone just accepted as "normal."
                    </p>
                    <p class="font-medium text-dark">
                        We refused to accept it. We created Nestly to <strong>fix a broken system.</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MISSION & VISION -->
<section class="py-12 lg:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="space-y-12 lg:space-y-32">

            <!-- Mission -->
            <div class="grid lg:grid-cols-12 gap-6 lg:gap-16 items-start border-t border-gray-100 pt-8 lg:pt-16">
                <div class="lg:col-span-4">
                    <div class="flex items-center gap-4 mb-4 lg:mb-0">
                        <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-dark tracking-widest uppercase">The Mission</h3>
                    </div>
                </div>
                <div class="lg:col-span-8">
                    <p class="text-3xl lg:text-5xl lg:leading-[1.1] font-bold text-dark tracking-tight">
                        To make renting safe, transparent, and accessible <span class="text-primary">for everyone.</span>
                    </p>
                </div>
            </div>

            <!-- Vision -->
            <div class="grid lg:grid-cols-12 gap-6 lg:gap-16 items-start border-t border-gray-100 pt-8 lg:pt-16">
                <div class="lg:col-span-4">
                    <div class="flex items-center gap-4 mb-4 lg:mb-0">
                        <div class="w-12 h-12 bg-dark/5 rounded-full flex items-center justify-center text-dark">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-dark tracking-widest uppercase">The Vision</h3>
                    </div>
                </div>
                <div class="lg:col-span-8">
                    <p class="text-3xl lg:text-5xl lg:leading-[1.1] font-bold text-dark tracking-tight">
                        To become the leading trusted housing platform <span class="text-primary">across Africa.</span>
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- COMPANY SECTION -->
<section class="py-16 lg:py-24 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <!-- Company Info -->
            <div class="flex flex-col justify-center">
                <span class="inline-block px-4 py-1.5 bg-primary/10 text-primary font-bold text-sm tracking-widest uppercase mb-6 rounded-full w-max">The Company</span>
                <h3 class="text-4xl lg:text-5xl font-bold mb-6 text-dark tracking-tight">H-Web Technologies Limited</h3>
                <p class="text-dark/70 text-lg lg:text-xl leading-relaxed mb-10">
                    Nestly is proudly built and maintained by H-Web Technologies Limited — a Nigerian tech powerhouse focused on building impactful digital platforms that solve real-world infrastructural problems.
                </p>
                <div class="flex items-center gap-4 text-sm font-bold text-primary flex-wrap">
                    <span class="bg-primary/5 px-4 py-2 rounded-nestly border border-primary/10">Registered in Nigeria</span>
                    <span class="hidden sm:block w-1.5 h-1.5 bg-primary/40 rounded-full"></span>
                    <span class="bg-primary/5 px-4 py-2 rounded-nestly border border-primary/10">RC 7338573</span>
                </div>
            </div>

            <!-- Image -->
            <div class="relative">
                <div class="absolute inset-0 bg-primary/10 blur-[60px] rounded-full"></div>
                <img src="/assets/images/concepts/company-building.png"
                    alt="Modern office space"
                    class="relative rounded-nestly shadow-2xl border border-white w-full object-cover aspect-[4/3]">
            </div>

        </div>
    </div>
</section>

<!-- WHAT MAKES US DIFFERENT -->
<section class="py-16 lg:py-24 bg-dark text-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-white text-4xl lg:text-5xl font-bold mb-6 tracking-tight">What makes us <span class="text-primary">different</span></h2>
            <p class="text-white/60 text-lg max-w-2xl mx-auto">We aren't just another listing site. We are a secure infrastructure for housing.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white/5 border border-white/10 p-6 lg:p-8 rounded-nestly backdrop-blur-sm">
                <div class="w-12 h-12 bg-primary/20 rounded-full flex items-center justify-center text-primary mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h4 class="text-white font-bold text-xl mb-3">Safety-First Approach</h4>
                <p class="text-white/50 text-sm leading-relaxed">Every property and agent must pass strict verification protocols before being pushed live.</p>
            </div>

            <div class="bg-white/5 border border-white/10 p-6 lg:p-8 rounded-nestly backdrop-blur-sm">
                <div class="w-12 h-12 bg-primary/20 rounded-full flex items-center justify-center text-primary mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <h4 class="text-white font-bold text-xl mb-3">Escrow Payments</h4>
                <p class="text-white/50 text-sm leading-relaxed">Your money is securely held and only released upon successful inspection of the property.</p>
            </div>

            <div class="bg-white/5 border border-white/10 p-6 lg:p-8 rounded-nestly backdrop-blur-sm">
                <div class="w-12 h-12 bg-primary/20 rounded-full flex items-center justify-center text-primary mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h4 class="text-white font-bold text-xl mb-3">Roommate Ecosystem</h4>
                <p class="text-white/50 text-sm leading-relaxed">A dedicated portal to find, vet, and match with the perfect roommates to securely split rent.</p>
            </div>

            <div class="bg-white/5 border border-white/10 p-6 lg:p-8 rounded-nestly backdrop-blur-sm">
                <div class="w-12 h-12 bg-primary/20 rounded-full flex items-center justify-center text-primary mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 14l9-5-9-5-9 5 9 5z"></path>
                        <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path>
                    </svg>
                </div>
                <h4 class="text-white font-bold text-xl mb-3">Student-Focused</h4>
                <p class="text-white/50 text-sm leading-relaxed">Built from the ground up prioritizing the safety and budget of students and young pros.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="relative py-16 lg:py-32 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/lifestyle/join-nestly-cta.png" alt="Join Nestly" class="w-full h-full object-cover">
        <!-- Dark gradient overlay -->
        <div class="absolute inset-0 bg-dark/80 bg-gradient-to-t from-dark to-primary/20"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-6xl font-bold mb-8 text-white tracking-tight">Join us in changing how <span class="text-primary font-bold">renting works.</span></h2>
        <p class="text-white/70 text-lg lg:text-xl mb-12 max-w-2xl mx-auto">
            Experience a secure, scam-free ecosystem designed specifically for modern students and young professionals.
        </p>
        <a href="/register" class="btn-primary !py-4 text-sm shadow-2xl shadow-primary/30 border border-white/10 hover:border-white/30 hover:-translate-y-1 transition-all rounded-[15px] font-bold">
            Get Started Today
        </a>
    </div>
</section>
