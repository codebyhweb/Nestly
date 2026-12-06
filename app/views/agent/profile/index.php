<?php
/** @var \app\models\Agent $user */
?>

<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Agent Profile</h1>
        <p class="text-gray-500 text-sm">Manage your professional presence and public details.</p>
    </div>
    <a href="/agent/profile/edit" class="px-6 py-3 bg-brand-600 text-white rounded-[15px] text-sm font-bold flex items-center justify-center gap-2 hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
        Edit Profile
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Column: Basic Info -->
    <div class="lg:col-span-1 space-y-8">
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8 text-center">
            <div class="relative w-32 h-32 mx-auto mb-6">
                <div class="w-full h-full rounded-[15px] bg-brand-50 text-brand-600 flex items-center justify-center text-4xl font-bold overflow-hidden shadow-inner">
                    <?php if ($user->profile_image): ?>
                        <img src="<?= $user->getAvatar() ?>" alt="" class="w-full h-full object-cover">
                    <?php else: ?>
                        <?= $user->getInitials() ?>
                    <?php endif; ?>
                </div>
                <?php if ($user->is_verified): ?>
                    <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-brand-600 rounded-[15px] border-4 border-white flex items-center justify-center text-white shadow-lg" title="Verified Agent">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                <?php endif; ?>
            </div>
            
            <h2 class="text-xl font-bold text-brand-900 mb-1"><?= $user->getDisplayName() ?></h2>
            <p class="text-gray-400 text-sm mb-6"><?= $user->company_name ?></p>
            
            <div class="flex items-center justify-center gap-2 mb-8">
                <?php if ($user->is_verified): ?>
                    <span class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-sm font-bold border border-green-100">Verified</span>
                <?php else: ?>
                    <span class="px-3 py-1 bg-amber-50 text-amber-600 rounded-full text-sm font-bold border border-amber-100"><?= ucfirst($user->verification_status) ?></span>
                <?php endif; ?>
                <span class="px-3 py-1 bg-brand-50 text-brand-600 rounded-full text-sm font-bold border border-brand-100">Agent</span>
            </div>

            <div class="grid grid-cols-2 gap-4 border-t border-gray-50 pt-8">
                <div class="text-center">
                    <p class="text-2xl font-bold text-brand-900"><?= count(\app\models\Listing::getAll(['agent_id' => $user->id])) ?></p>
                    <p class="text-sm text-gray-400 font-bold">Listings</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-brand-900"><?= $user->getAverageRating() ?></p>
                    <p class="text-sm text-gray-400 font-bold">Rating (<?= $user->getReviewCount() ?>)</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
            <h3 class="text-sm font-bold text-brand-900 mb-6">Contact Info</h3>
            <div class="space-y-4">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-[15px] bg-gray-50 flex items-center justify-center text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 font-bold">Email</p>
                        <p class="text-sm font-medium text-brand-900"><?= $user->email ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-[15px] bg-gray-50 flex items-center justify-center text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 font-bold">Phone</p>
                        <p class="text-sm font-medium text-brand-900"><?= $user->phone ?: 'Not provided' ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Bio & Verifications -->
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-8 lg:p-6">
            <h3 class="text-xl font-bold text-brand-900 mb-6">About Me</h3>
            <div class="prose prose-brand max-w-none">
                <p class="text-gray-500 leading-relaxed">
                    <?= $user->bio ?: 'No biography provided yet. Tell potential tenants about yourself and your agency.' ?>
                </p>
            </div>
        </div>

        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-8 lg:p-6">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-xl font-bold text-brand-900">Verification Status</h3>
                <a href="/agent/verification" class="text-brand-600 text-sm font-bold hover:underline">Manage Documents</a>
            </div>
            
            <div class="p-6 bg-gray-50 rounded-[15px] border border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-[15px] <?= $user->is_verified ? 'bg-green-100 text-green-600' : 'bg-amber-100 text-amber-600' ?> flex items-center justify-center">
                        <?php if ($user->is_verified): ?>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <?php else: ?>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.268 14c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h4 class="text-brand-900 font-bold"><?= $user->is_verified ? 'Identity Verified' : 'Action Required' ?></h4>
                        <p class="text-gray-500 text-xs mt-0.5">
                            <?= $user->is_verified ? 'Your identity and business have been fully verified.' : 'Complete your verification to build trust with tenants.' ?>
                        </p>
                    </div>
                </div>
                
                <?php if (!$user->is_verified): ?>
                    <a href="/agent/verification" class="px-6 py-2 bg-brand-600 text-white rounded-[15px] text-xs font-bold hover:bg-brand-700 transition">
                        Verify Now
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
