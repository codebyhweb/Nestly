<?php
/** @var \app\models\User $user */
?>

<div class="mb-8 flex items-center gap-4">
    <a href="javascript:history.back()" class="w-10 h-10 rounded-[15px] bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-brand-900 hover:shadow-sm transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
    </a>
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">User Profile</h1>
        <p class="text-gray-500 text-sm">Detailed information about the applicant.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Profile Card -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8 text-center">
            <div class="w-24 h-24 rounded-[15px] bg-brand-50 text-brand-600 flex items-center justify-center font-bold text-3xl mx-auto mb-6 shadow-inner">
                <?php if ($user->profile_image): ?>
                    <img src="<?= $user->profile_image ?>" alt="" class="w-full h-full object-cover rounded-[15px]">
                <?php else: ?>
                    <?= substr($user->first_name, 0, 1) ?>
                <?php endif; ?>
            </div>
            <h2 class="text-xl font-bold text-brand-900 mb-1"><?= $user->getDisplayName() ?></h2>
            <p class="text-gray-400 text-sm mb-6">@<?= $user->username ?></p>
            
            <div class="flex items-center justify-center gap-2 mb-8">
                <?php if ($user->email_verified_at): ?>
                    <span class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-sm font-bold uppercase tracking-widest border border-green-100">Verified</span>
                <?php else: ?>
                    <span class="px-3 py-1 bg-yellow-50 text-yellow-600 rounded-full text-sm font-bold uppercase tracking-widest border border-yellow-100">Unverified</span>
                <?php endif; ?>
            </div>

            <div class="space-y-4 pt-8 border-t border-gray-50">
                <div class="flex items-center justify-between text-left">
                    <span class="text-sm text-gray-400 font-bold uppercase tracking-widest">Email</span>
                    <span class="text-sm font-medium text-brand-900"><?= $user->email ?></span>
                </div>
                <div class="flex items-center justify-between text-left">
                    <span class="text-sm text-gray-400 font-bold uppercase tracking-widest">Phone</span>
                    <span class="text-sm font-medium text-brand-900"><?= $user->phone ?: 'Not provided' ?></span>
                </div>
                <div class="flex items-center justify-between text-left">
                    <span class="text-sm text-gray-400 font-bold uppercase tracking-widest">Joined</span>
                    <span class="text-sm font-medium text-brand-900"><?= date('M Y', strtotime($user->created_at)) ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Details -->
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
            <h3 class="text-lg font-bold text-brand-900 mb-6">About the Applicant</h3>
            <div class="prose prose-sm text-gray-500">
                <p>User has shown interest in your listings and is looking for a place to stay. You can use the chat system to discuss terms, schedule viewings, and finalize the agreement.</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-brand-900 rounded-[15px] p-6 lg:p-8 text-white relative overflow-hidden">
            <div class="relative z-10">
                <h4 class="text-xl font-bold mb-2">Ready to move forward?</h4>
                <p class="text-brand-200 text-sm mb-6">Send an offer or schedule a physical viewing of the property.</p>
                <div class="flex gap-4">
                    <button class="bg-white text-brand-900 px-6 py-2 rounded-[15px] text-sm font-bold hover:bg-brand-50 transition">Schedule Viewing</button>
                    <button class="bg-brand-500 text-white px-6 py-2 rounded-[15px] text-sm font-bold hover:bg-brand-600 transition">Send Offer</button>
                </div>
            </div>
            <!-- Abstract background shape -->
            <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-brand-500 rounded-full opacity-20 blur-2xl"></div>
        </div>
    </div>
</div>
