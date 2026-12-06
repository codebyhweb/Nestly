<?php
$this->title = 'Contact Us';
/** @var $this \core\View */
?>

<!-- HERO SECTION -->
<section class="relative pt-32 pb-48 lg:pt-48 lg:pb-56 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/lifestyle/security-bg.png" alt="Nestly Contact Background" class="w-full h-full object-cover">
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
                        <span class="ml-1 text-sm font-bold text-white md:ml-2 tracking-wide uppercase">Contact</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-5xl lg:text-7xl font-bold mb-6 text-white tracking-tight">Get in touch</h1>
        <p class="text-white/60 text-xl lg:text-2xl max-w-2xl mx-auto leading-relaxed">
            Need help, have a question, or want to report an issue? We're here for you.
        </p>
    </div>
</section>

<!-- MAIN CONTACT MODULE -->
<section class="relative z-20 lg:-mt-40 max-w-6xl mx-auto px-6 mb-24">
    <div class="bg-white rounded-nestly shadow-2xl overflow-hidden grid lg:grid-cols-5 border border-gray-100">
        
        <!-- Contact Form (Left) -->
        <div class="lg:col-span-3 p-10 lg:p-16 relative">
            <div class="absolute top-0 left-0 w-32 h-32 bg-primary/5 blur-[40px] rounded-br-full pointer-events-none"></div>
            
            <h3 class="text-3xl font-bold text-dark mb-2">Send us a message</h3>
            <p class="text-dark/60 mb-10">Our support team will get back to you as soon as possible.</p>

            <form action="#" method="POST" class="space-y-6 relative z-10">
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-bold text-dark">Full Name</label>
                    <input type="text" id="name" name="name" 
                        class="w-full px-5 py-4 rounded-nestly border border-gray-200 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all bg-light-surface text-dark placeholder:text-gray-400" 
                        placeholder="John Doe" required>
                </div>
                
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-bold text-dark">Email Address</label>
                    <input type="email" id="email" name="email" 
                        class="w-full px-5 py-4 rounded-nestly border border-gray-200 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all bg-light-surface text-dark placeholder:text-gray-400" 
                        placeholder="john@example.com" required>
                </div>
                
                <div class="space-y-2">
                    <label for="message" class="block text-sm font-bold text-dark">Message</label>
                    <textarea id="message" name="message" rows="5" 
                        class="w-full px-5 py-4 rounded-nestly border border-gray-200 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all bg-light-surface text-dark placeholder:text-gray-400 resize-none" 
                        placeholder="How can we help you today?" required></textarea>
                </div>
                
                <button type="submit" class="btn-primary w-full !py-4 text-sm font-bold mt-4 rounded-[15px] font-bold">
                    Send Message
                </button>
            </form>
        </div>

        <!-- Info Sidebar (Right) -->
        <div class="lg:col-span-2 bg-dark p-10 lg:p-16 text-white relative overflow-hidden flex flex-col justify-between">
            <div class="absolute bottom-0 right-0 w-64 h-64 bg-primary/20 blur-[80px] rounded-tl-full pointer-events-none"></div>
            
            <div class="space-y-12 relative z-10">
                <!-- Support Info -->
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-widest text-primary mb-6">Support Platform</h4>
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center flex-shrink-0 text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <p class="font-bold text-white mb-1">Email us</p>
                                <a href="mailto:support@nestly.com" class="text-white/70 hover:text-white transition-colors">support@nestly.com</a>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center flex-shrink-0 text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <p class="font-bold text-white mb-1">Call us (Optional)</p>
                                <a href="tel:+2348000000000" class="text-white/70 hover:text-white transition-colors">+234 800 000 0000</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Business Info -->
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-widest text-primary mb-6">Headquarters</h4>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center flex-shrink-0 text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <p class="font-bold text-white mb-1">H-Web Technologies Limited</p>
                            <p class="text-white/70 leading-relaxed">Nigeria</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Social Links -->
            <div class="mt-16 pt-8 border-t border-white/10 relative z-10">
                <p class="text-sm font-bold text-white/50 uppercase tracking-widest mb-4">Connect</p>
                <div class="flex items-center gap-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-white/5 hover:bg-primary flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white/5 hover:bg-primary flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white/5 hover:bg-primary flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- FAQ QUICK HELP -->
<section class="py-24 bg-white border-y border-gray-100">
    <div class="max-w-4xl mx-auto px-6">
        <h2 class="text-3xl lg:text-4xl font-bold text-dark tracking-tight mb-12 text-center">Quick Help</h2>
        
        <div class="space-y-6">
            <div class="border border-gray-100 rounded-nestly p-6 bg-light-surface hover:border-primary/30 transition-colors">
                <h4 class="text-xl font-bold text-dark mb-2">My account was banned. Why?</h4>
                <p class="text-dark/60 leading-relaxed">Nestly takes platform safety very seriously. If your account was banned for attempting a scam or violating our terms of service, you will likely not be unbanned. If you believe this is an error, please reach out via the email above.</p>
            </div>
            
            <div class="border border-gray-100 rounded-nestly p-6 bg-light-surface hover:border-primary/30 transition-colors">
                <h4 class="text-xl font-bold text-dark mb-2">How fast do you respond to support requests?</h4>
                <p class="text-dark/60 leading-relaxed">Our support team operates 24/7. Standard requests are typically resolved within 2-4 hours. Flagged activity or disputes regarding escrow payments are handled securely within 12 hours max.</p>
            </div>

            <div class="border border-gray-100 rounded-nestly p-6 bg-light-surface hover:border-primary/30 transition-colors">
                <h4 class="text-xl font-bold text-dark mb-2">How do I verify my agent account?</h4>
                <p class="text-dark/60 leading-relaxed">Agent accounts must provide a valid government-issued ID and go through a facial match to gain the "Agent Verified" badge on their profile.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="relative py-24 lg:py-32 overflow-hidden bg-dark">
    <!-- Image Background -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/lifestyle/join-nestly-cta.png" alt="Join Nestly" class="w-full h-full object-cover">
        <!-- Dark gradient overlay -->
        <div class="absolute inset-0 bg-dark/80 bg-gradient-to-t from-dark to-primary/20"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-6xl font-bold mb-8 text-white tracking-tight">We're here to help you <span class="text-primary font-bold">rent safely.</span></h2>
        <p class="text-white/70 text-lg lg:text-xl mb-12 max-w-2xl mx-auto">
            Experience a secure, scam-free ecosystem designed specifically for modern students and young professionals.
        </p>
        <a href="/register" class="btn-primary !py-4 text-sm shadow-2xl shadow-primary/30 border border-white/10 hover:border-white/30 hover:-translate-y-1 transition-all rounded-[15px] font-bold">
            Get Support Today
        </a>
    </div>
</section>


