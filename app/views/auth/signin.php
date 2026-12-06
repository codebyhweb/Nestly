<?php

/** @var $this \core\View */
$this->title = 'Sign In';
?>

<div class="w-full lg:w-1/2 flex flex-col justify-center px-6 py-12 lg:px-24 relative">

    <div class="absolute top-8 left-6 lg:left-24">
        <a href="/" class="flex items-center hover:opacity-80 transition">
            <img src="/assets/logo.png" alt="Nestly" class="h-8 w-auto">
        </a>
    </div>

    <div class="max-w-md w-full mx-auto mt-12">
        <h1 class="text-3xl md:text-4xl font-bold text-brand-900 mb-2">Welcome back</h1>
        <p class="text-gray-500 mb-8">Please enter your details to sign in.</p>



        <div class="relative flex items-center justify-center mb-8">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-200"></div>
            </div>
            <div class="relative bg-white px-4 text-sm text-gray-400">Or sign in with email</div>
        </div>

        <form action="/auth/signin" method="POST" class="space-y-5">

            <div class="flex gap-4 mb-4">
                <label class="flex-1 cursor-pointer">
                    <input type="radio" name="type" value="user" checked class="hidden peer">
                    <div class="text-center p-3 border rounded-[15px] peer-checked:bg-brand-50 peer-checked:border-brand-500 transition font-medium text-sm">Regular User</div>
                </label>
                <label class="flex-1 cursor-pointer">
                    <input type="radio" name="type" value="agent" class="hidden peer">
                    <div class="text-center p-3 border rounded-[15px] peer-checked:bg-brand-50 peer-checked:border-brand-500 transition font-medium text-sm">Agent</div>
                </label>
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-brand-900 mb-1.5">Email address</label>
                <input type="email" name="email" id="email" placeholder="you@example.com" class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition text-brand-900 placeholder-gray-400 bg-white" required>
            </div>

            <div class="relative">
                <label for="password" class="block text-sm font-semibold text-brand-900 mb-1.5">Password</label>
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

            <div class="flex items-center justify-between mt-4">
                <div class="flex items-center">
                    <input id="remember-me" name="remember" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 cursor-pointer">
                    <label for="remember-me" class="ml-2 block text-sm text-gray-500 cursor-pointer">Remember me</label>
                </div>
                <a href="/auth/forgot-password" class="text-sm font-semibold text-brand-500 hover:text-brand-900 transition">Forgot password?</a>
            </div>

            <button type="submit" class="w-full bg-primary hover:opacity-90 text-white font-bold py-4 rounded-[15px] transition shadow-lg shadow-primary/20 mt-6">
                Sign In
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

        <p class="text-center text-sm text-gray-500 mt-8">
            Don't have an account? <a href="/auth/signup" class="font-bold text-brand-500 hover:text-brand-900 transition">Sign up</a>
        </p>
    </div>
</div>

    <div class="hidden lg:block lg:w-1/2 relative bg-dark overflow-hidden">
        <img src="/assets/images/lifestyle/signin-bg.png" alt="Student studying" class="absolute inset-0 w-full h-full object-cover opacity-60">
    
        <div class="absolute inset-0 bg-gradient-to-t from-dark/95 via-dark/40 to-transparent"></div>

    <div class="absolute bottom-16 left-16 right-16 text-white">
        <div class="flex gap-1 text-yellow-400 mb-4">
            <?php for ($i = 0; $i < 5; $i++): ?>
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                </svg>
            <?php endfor; ?>
        </div>
        <h3 class="text-3xl font-bold mb-4 leading-tight">"Nestly made finding my new apartment and an awesome roommate completely effortless."</h3>
        <div class="flex items-center gap-4 mt-6">
            <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-white/20">
                <img src="/assets/images/avatars/precious-o.png" alt="Precious O." class="w-full h-full object-cover">
            </div>
            <div>
                <p class="font-bold">Precious Olabisi</p>
                <p class="text-sm text-gray-300">University Student</p>
            </div>
        </div>
    </div>
</div>
