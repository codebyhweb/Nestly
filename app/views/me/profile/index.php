<?php
/** @var \core\Router $this */
/** @var \app\models\User $user */
$this->title = 'My Profile';
?>

    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <h1 class="text-xl font-bold text-brand-900 mb-1">My Profile</h1>
            <p class="text-gray-500 text-sm">Manage your public information and verification status.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Profile Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8 text-center">
                    <div class="relative inline-block mb-4">
                        <?php if ($user->profile_image): ?>
                            <img src="<?= $user->getAvatar() ?>" alt="<?= htmlspecialchars($user->first_name) ?>" class="w-32 h-32 rounded-full object-cover border-4 border-gray-50">
                        <?php else: ?>
                            <div class="w-32 h-32 rounded-full bg-brand-500 flex items-center justify-center text-white text-4xl font-bold border-4 border-gray-50">
                                <?= $user->getInitials() ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($user->is_verified): ?>
                            <div class="absolute bottom-1 right-1 bg-blue-500 text-white p-1.5 rounded-full border-4 border-white shadow-sm" title="Verified Student">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            </div>
                        <?php endif; ?>
                    </div>
                    <h2 class="text-xl font-bold text-brand-900 mb-1"><?= htmlspecialchars($user->first_name . ' ' . $user->last_name) ?></h2>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-6">Verified Student</p>
                    
                    <a href="/me/profile/edit" class="block w-full py-3 bg-gray-50 text-brand-900 font-bold rounded-[15px] hover:bg-brand-50 transition border border-gray-100">
                        Edit Profile
                    </a>
                </div>
                
                <div class="mt-6 bg-blue-50 rounded-[15px] p-6 border border-blue-100">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-8 h-8 bg-blue-500 text-white rounded-[15px] flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A9 9 0 1120.3 19.3a9 9 0 01-11.7-12.285"></path></svg>
                        </div>
                        <h3 class="font-bold text-blue-900 text-sm">Verification</h3>
                    </div>
                    <p class="text-[10px] text-blue-700 leading-relaxed mb-4">Verification helps build trust with agents and potential roommates. Verified accounts get 3x more responses.</p>
                    <?php if (!$user->is_verified): ?>
                        <button class="w-full py-2 bg-blue-500 text-white text-[10px] font-bold rounded-[15px] hover:bg-blue-600 transition">Start Verification</button>
                    <?php else: ?>
                        <div class="flex items-center gap-2 text-green-600">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span class="text-[10px] font-bold">Profile Verified</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Details -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-50">
                        <h3 class="font-bold text-brand-900">Personal Information</h3>
                    </div>
                    <div class="p-6 lg:p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">First Name</p>
                            <p class="text-sm font-bold text-brand-900"><?= htmlspecialchars($user->first_name) ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Last Name</p>
                            <p class="text-sm font-bold text-brand-900"><?= htmlspecialchars($user->last_name) ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Email Address</p>
                            <p class="text-sm font-bold text-brand-900"><?= htmlspecialchars($user->email) ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Phone Number</p>
                            <p class="text-sm font-bold text-brand-900"><?= htmlspecialchars($user->phone ?? 'Not provided') ?></p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Member Since</p>
                            <p class="text-sm font-bold text-brand-900"><?= date('F d, Y', strtotime($user->created_at)) ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-50">
                        <h3 class="font-bold text-brand-900">Account Security</h3>
                    </div>
                    <div class="p-6 lg:p-8 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-bold text-brand-900">Password</p>
                            <p class="text-xs text-gray-500">Last changed 3 months ago</p>
                        </div>
                        <a href="/me/settings" class="px-4 py-2 bg-gray-50 text-gray-600 text-xs font-bold rounded-[15px] hover:bg-gray-100 transition border border-gray-100">Update Password</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

