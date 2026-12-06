<?php
/** @var $this \core\View */
$this->title = 'Forgot Password';
?>

    <div class="w-full lg:w-1/2 flex flex-col justify-center px-6 py-12 lg:px-24 relative">
        
        <div class="absolute top-8 left-6 lg:left-24">
            <a href="/" class="flex items-center hover:opacity-80 transition">
                <img src="/assets/logo.png" alt="Nestly" class="h-8 w-auto">
            </a>
        </div>

        <div class="max-w-md w-full mx-auto mt-12">
            <h1 class="text-3xl md:text-4xl font-bold text-brand-900 mb-2">Forgot password?</h1>
            <p class="text-gray-500 mb-8">Enter your email and we'll send you reset instructions.</p>

            <form action="/auth/forgot-password" method="POST" class="space-y-5">
                
                <div>
                    <label for="email" class="block text-sm font-semibold text-brand-900 mb-1.5">Email address</label>
                    <input type="email" name="email" id="email" placeholder="you@example.com" class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition text-brand-900 placeholder-gray-400 bg-white" required>
                </div>

                <button type="submit" class="w-full bg-primary hover:opacity-90 text-white font-bold py-4 rounded-[15px] transition shadow-lg shadow-primary/20 mt-6">
                    Send reset link
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-8">
                Remember your password? <a href="/auth/signin" class="font-bold text-brand-500 hover:text-brand-900 transition">Back to sign in</a>
            </p>
        </div>
    </div>

    <div class="hidden lg:block lg:w-1/2 relative bg-dark overflow-hidden">
        <img src="/assets/images/lifestyle/security-bg.png" alt="Writing" class="absolute inset-0 w-full h-full object-cover opacity-60">
        <div class="absolute inset-0 bg-gradient-to-t from-dark/95 via-dark/40 to-transparent"></div>
    </div>
