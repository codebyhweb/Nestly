<?php
/** @var $this \core\View */
/** @var string $token */
$this->title = 'Reset Password';
?>

    <div class="w-full lg:w-1/2 flex flex-col justify-center px-6 py-12 lg:px-24 relative">
        
        <div class="absolute top-8 left-6 lg:left-24">
            <a href="/" class="flex items-center hover:opacity-80 transition">
                <img src="/assets/logo.png" alt="Nestly" class="h-8 w-auto">
            </a>
        </div>

        <div class="max-w-md w-full mx-auto mt-12">
            <h1 class="text-3xl md:text-4xl font-bold text-brand-900 mb-2">Set new password</h1>
            <p class="text-gray-500 mb-8">Please enter your new password below.</p>

            <form action="/auth/reset-password" method="POST" class="space-y-5">
                <input type="hidden" name="token" value="<?php echo $token ?>">
                
                <div class="relative">
                    <label for="password" class="block text-sm font-semibold text-brand-900 mb-1.5">New Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" placeholder="••••••••" class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition text-brand-900 placeholder-gray-400 bg-white" required>
                        <button type="button" onclick="togglePassword('password', this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-brand-500 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                <path class="eye-closed hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="relative">
                    <label for="confirmPassword" class="block text-sm font-semibold text-brand-900 mb-1.5">Confirm New Password</label>
                    <div class="relative">
                        <input type="password" name="confirmPassword" id="confirmPassword" placeholder="••••••••" class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition text-brand-900 placeholder-gray-400 bg-white" required>
                        <button type="button" onclick="togglePassword('confirmPassword', this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-brand-500 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                <path class="eye-closed hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full bg-primary hover:opacity-90 text-white font-bold py-4 rounded-[15px] transition shadow-lg shadow-primary/20 mt-6">
                    Reset Password
                </button>
            </form>

            <script>
                function togglePassword(id, btn) {
                    const input = document.getElementById(id);
                    const eyeOpen = btn.querySelectorAll('.eye-open');
                    const eyeClosed = btn.querySelector('.eye-closed');
                    
                    if (input.type === 'password') {
                        input.type = 'text';
                        eyeOpen.forEach(el => el.classList.add('hidden'));
                        eyeClosed.classList.remove('hidden');
                    } else {
                        input.type = 'password';
                        eyeOpen.forEach(el => el.classList.remove('hidden'));
                        eyeClosed.classList.add('hidden');
                    }
                }
            </script>
        </div>
    </div>

    <div class="hidden lg:block lg:w-1/2 relative bg-dark overflow-hidden">
        <img src="/assets/images/lifestyle/security-bg.png" alt="Security" class="absolute inset-0 w-full h-full object-cover opacity-60">
        <div class="absolute inset-0 bg-gradient-to-t from-dark/95 via-dark/40 to-transparent"></div>
    </div>
