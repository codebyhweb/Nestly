<?php
/** @var $this \core\View */
/** @var $model \app\models\User|\app\models\Agent */
/** @var string $type */
$this->title = 'Sign Up';
?>

    <div class="w-full lg:w-1/2 flex flex-col justify-center px-6 py-12 lg:px-24 relative">
        
        <div class="absolute top-8 left-6 lg:left-24">
            <a href="/" class="flex items-center hover:opacity-80 transition">
                <img src="/assets/logo.png" alt="Nestly" class="h-8 w-auto">
            </a>
        </div>

        <div class="max-w-md w-full mx-auto mt-12">
            <h1 class="text-3xl md:text-4xl font-bold text-brand-900 mb-2">Create an account</h1>
            <p class="text-gray-500 mb-8">Join thousands of users and agents today.</p>

            <?php if ($model->hasErrors()): ?>
                <div class="mb-6 p-4 rounded-[15px] bg-red-50 border border-red-200 text-red-700 text-sm">
                    <strong>Please fix the following errors:</strong>
                    <ul class="list-disc ml-5 mt-2 space-y-1">
                        <?php foreach ($model->getErrors() as $field => $errors): ?>
                            <li><?= htmlspecialchars($field, ENT_QUOTES, 'UTF-8') ?>: <?= htmlspecialchars(is_array($errors) ? implode(', ', $errors) : (string)$errors, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="/auth/signup" method="POST" class="space-y-4">
                
                <div class="flex gap-4 mb-4">
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="type" value="user" <?php echo $type === 'user' ? 'checked' : '' ?> onchange="toggleAgentFields(false)" class="hidden peer">
                        <div class="text-center p-3 border rounded-[15px] peer-checked:bg-brand-50 peer-checked:border-brand-500 transition font-medium text-sm">Regular User</div>
                    </label>
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="type" value="agent" <?php echo $type === 'agent' ? 'checked' : '' ?> onchange="toggleAgentFields(true)" class="hidden peer">
                        <div class="text-center p-3 border rounded-[15px] peer-checked:bg-brand-50 peer-checked:border-brand-500 transition font-medium text-sm">Agent</div>
                    </label>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="first_name" class="block text-sm font-semibold text-brand-900 mb-1.5">First name</label>
                        <input type="text" name="first_name" id="first_name" value="<?php echo $model->first_name ?? '' ?>" placeholder="e.g. John" class="w-full px-4 py-3 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition text-brand-900 placeholder-gray-400 bg-white" required>
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-semibold text-brand-900 mb-1.5">Last name</label>
                        <input type="text" name="last_name" id="last_name" value="<?php echo $model->last_name ?? '' ?>" placeholder="e.g. Doe" class="w-full px-4 py-3 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition text-brand-900 placeholder-gray-400 bg-white" required>
                    </div>
                </div>

                <div id="company_field" class="<?php echo $type === 'agent' ? '' : 'hidden' ?>">
                    <label for="company_name" class="block text-sm font-semibold text-brand-900 mb-1.5">Company Name</label>
                    <input type="text" name="company_name" id="company_name" value="<?php echo $model->company_name ?? '' ?>" placeholder="e.g. Nestly Properties Ltd" class="w-full px-4 py-3 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition text-brand-900 placeholder-gray-400 bg-white">
                </div>

                <div>
                    <label for="username" class="block text-sm font-semibold text-brand-900 mb-1.5">Username</label>
                    <input type="text" name="username" id="username" value="<?php echo $model->username ?? '' ?>" placeholder="johndoe123" class="w-full px-4 py-3 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition text-brand-900 placeholder-gray-400 bg-white" required>
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-brand-900 mb-1.5">Email address</label>
                    <input type="email" name="email" id="email" value="<?php echo $model->email ?? '' ?>" placeholder="you@example.com" class="w-full px-4 py-3 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition text-brand-900 placeholder-gray-400 bg-white" required>
                </div>

                <div class="relative">
                    <label for="password" class="block text-sm font-semibold text-brand-900 mb-1.5">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" placeholder="••••••••" class="w-full px-4 py-3 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition text-brand-900 placeholder-gray-400 bg-white" required>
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
                    <label for="confirmPassword" class="block text-sm font-semibold text-brand-900 mb-1.5">Confirm Password</label>
                    <div class="relative">
                        <input type="password" name="confirmPassword" id="confirmPassword" placeholder="••••••••" class="w-full px-4 py-3 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition text-brand-900 placeholder-gray-400 bg-white" required>
                        <button type="button" onclick="togglePassword('confirmPassword', this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-brand-500 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                <path class="eye-closed hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-start mt-4">
                    <input id="terms" name="terms" type="checkbox" required class="mt-1 h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 cursor-pointer">
                    <label for="terms" class="ml-2 block text-sm text-gray-500">
                        I agree to the <a href="/terms-of-service" class="font-semibold text-brand-500 hover:underline">Terms of Service</a> and <a href="/privacy-policy" class="font-semibold text-brand-500 hover:underline">Privacy Policy</a>.
                    </label>
                </div>

                <button type="submit" class="w-full bg-primary hover:opacity-90 text-white font-bold py-4 rounded-[15px] transition shadow-lg shadow-primary/20 mt-6">
                    Sign Up
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-8">
                Already have an account? <a href="/auth/signin" class="font-bold text-brand-500 hover:text-brand-900 transition">Sign in</a>
            </p>
        </div>
    </div>

    <div class="hidden lg:block lg:w-1/2 relative bg-dark overflow-hidden">
        <img src="/assets/images/lifestyle/signup-bg.png" alt="Team working" class="absolute inset-0 w-full h-full object-cover opacity-60">
        <div class="absolute inset-0 bg-gradient-to-t from-dark/95 via-dark/40 to-transparent"></div>
        <div class="absolute bottom-16 left-16 right-16 text-white">
            <h3 class="text-3xl font-bold mb-4 leading-tight">"Join the most trusted community for shared living. Finding a home has never been this social."</h3>
            <p class="text-brand-50/80">Every listing on Nestly is verified for your safety.</p>
        </div>
    </div>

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

        function toggleAgentFields(show) {
            const companyField = document.getElementById('company_field');
            const companyInput = document.getElementById('company_name');
            if (show) {
                companyField.classList.remove('hidden');
                companyInput.setAttribute('required', 'required');
            } else {
                companyField.classList.add('hidden');
                companyInput.removeAttribute('required');
            }
        }
    </script>
