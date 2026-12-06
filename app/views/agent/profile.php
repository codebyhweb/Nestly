<?php

/** @var \app\models\Agent $user */
?>

<div class="max-w-full">
    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">My Profile</h1>
        <p class="text-gray-500 text-sm">Manage your personal information and company profile visibility.</p>
    </div>

    <!-- Profile Header Card -->
    <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden mb-8">
        <div class="h-32 bg-gradient-to-r from-brand-900 to-brand-500"></div>
        <div class="px-6 lg:px-8 pb-8">
            <div class="relative flex justify-between items-end -mt-12 mb-6">
                <div class="flex items-end gap-6">
                    <div class="w-24 h-24 rounded-[15px] bg-white p-1 shadow-xl">
                        <?php if ($user->profile_image): ?>
                            <img src="<?= $user->getAvatar() ?>" alt="User" class="w-full h-full rounded-[15px] object-cover">
                        <?php else: ?>
                            <div class="w-full h-full rounded-[15px] bg-brand-900 flex items-center justify-center text-white text-3xl font-bold">
                                <?= $user->getInitials() ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="pb-1">
                        <h2 class="text-2xl font-bold text-brand-900"><?= $user->getDisplayName() ?></h2>
                        <p class="text-brand-500 font-bold text-sm flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Verified Nestly Partner
                        </p>
                    </div>
                </div>
                <button class="bg-brand-50 text-brand-900 px-6 py-2.5 rounded-[15px] text-sm font-bold hover:bg-brand-900 hover:text-white transition">Edit Profile</button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-6 border-t border-gray-50">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Company</p>
                    <p class="text-sm font-bold text-brand-900"><?= $user->company_name ?></p>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Email Address</p>
                    <p class="text-sm font-bold text-brand-900"><?= $user->email ?></p>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Phone Number</p>
                    <p class="text-sm font-bold text-brand-900"><?= $user->phone ?: 'Not provided' ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Personal Details -->
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
            <h3 class="text-lg font-bold text-brand-900 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Personal Details
            </h3>
            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">First Name</label>
                    <p class="text-brand-900 font-medium"><?= $user->first_name ?></p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Last Name</label>
                    <p class="text-brand-900 font-medium"><?= $user->last_name ?></p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Username</label>
                    <p class="text-brand-900 font-medium">@<?= $user->username ?></p>
                </div>
            </div>
        </div>

        <!-- Company Details -->
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
            <h3 class="text-lg font-bold text-brand-900 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m3-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                Agency Information
            </h3>
            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Agency Name</label>
                    <p class="text-brand-900 font-medium"><?= $user->company_name ?></p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Member Since</label>
                    <p class="text-brand-900 font-medium"><?= date('F Y', strtotime($user->created_at)) ?></p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Account Status</label>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-50 text-green-700">
                        Active
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
