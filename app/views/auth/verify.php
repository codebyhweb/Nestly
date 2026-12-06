<?php
/** @var $this \core\View */
$this->title = 'Verify Email';
?>

    <div class="w-full lg:w-1/2 flex flex-col justify-center px-6 py-12 lg:px-24 relative">
        
        <div class="absolute top-8 left-6 lg:left-24">
            <a href="/" class="flex items-center hover:opacity-80 transition">
                <img src="/assets/logo.png" alt="Nestly" class="h-8 w-auto">
            </a>
        </div>

        <div class="max-w-md w-full mx-auto mt-12">
            <div class="w-16 h-16 bg-secondary text-primary rounded-[15px] flex items-center justify-center mb-8">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-brand-900 mb-2">Check your email</h1>
            <p class="text-gray-500 mb-8">We've sent a 7-character verification code to <span class="font-bold text-brand-900"><?php echo $email; ?></span>. It expires in 5 minutes.</p>



            <form action="/auth/verify" method="POST" class="space-y-6">
                
                <div>
                    <label for="otp" class="block text-sm font-semibold text-brand-900 mb-1.5 text-center">Enter 7-character code</label>
                    <input type="text" name="otp" id="otp" maxlength="7" placeholder="ABC1234" class="w-full text-center text-3xl tracking-[0.2em] font-bold px-5 py-4 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition text-brand-900 placeholder-gray-200 bg-white" required autofocus>
                </div>

                <button type="submit" class="w-full bg-primary hover:opacity-90 text-white font-bold py-4 rounded-[15px] transition shadow-lg shadow-primary/20 mt-6">
                    Verify Account
                </button>
            </form>

            <div class="text-center mt-8">
                <p class="text-sm text-gray-500">Didn't receive the email?</p>
                <form action="/auth/resend-otp" method="POST" class="mt-2">
                    <button type="submit" class="font-bold text-brand-500 hover:text-brand-900 transition">Resend code</button>
                </form>
            </div>
        </div>
    </div>

    <div class="hidden lg:block lg:w-1/2 relative bg-dark overflow-hidden">
        <img src="/assets/images/lifestyle/security-bg.png" alt="Notification" class="absolute inset-0 w-full h-full object-cover opacity-60">
        <div class="absolute inset-0 bg-gradient-to-t from-dark/95 via-dark/40 to-transparent"></div>
    </div>
