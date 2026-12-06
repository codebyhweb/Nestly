<?php
/** @var $this \core\View */
/** @var $user \app\models\User */
/** @var $wallet \app\models\Wallet */
$this->title = 'User Profile - ' . $user->getDisplayName();
?>

<div class="py-12 bg-light-surface min-h-[70vh]">
    <div class="max-w-5xl mx-auto px-6">
        
        <div class="mb-8">
            <a href="/manage/users" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-brand-900 transition mb-6 group">
                <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Back to User List
            </a>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center gap-6">
                    <div class="w-20 h-20 rounded-[15px] bg-brand-900 text-white flex items-center justify-center text-3xl font-bold border-4 border-white shadow-xl">
                        <?= strtoupper(substr($user->first_name, 0, 1)) ?>
                    </div>
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1 mb-1"><?= htmlspecialchars($user->getDisplayName()) ?></h1>
                        <p class="text-gray-400 font-bold text-sm uppercase tracking-widest flex items-center gap-2">
                            Student Account
                            <?php if ($user->is_verified): ?>
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                <span class="text-green-500">Verified</span>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
                
                <div class="flex items-center gap-3">
                    <?php if (!$user->is_verified): ?>
                        <form action="/manage/users/<?= $user->id ?>/verify" method="POST" onsubmit="return confirm('Mark this user as verified?')">
                            <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-[15px] font-bold text-sm hover:bg-green-700 transition shadow-lg shadow-green-600/10">Verify Account</button>
                        </form>
                    <?php endif; ?>
                    
                    <?php if ($user->status == 1): ?>
                        <form action="/manage/users/<?= $user->id ?>/status" method="POST" onsubmit="return confirm('Suspend this account?')">
                            <input type="hidden" name="status" value="0">
                            <button type="submit" class="bg-red-50 text-red-600 px-6 py-3 rounded-[15px] font-bold text-sm hover:bg-red-600 hover:text-white transition">Suspend Account</button>
                        </form>
                    <?php else: ?>
                        <form action="/manage/users/<?= $user->id ?>/status" method="POST" onsubmit="return confirm('Activate this account?')">
                            <input type="hidden" name="status" value="1">
                            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-[15px] font-bold text-sm hover:bg-blue-700 transition shadow-lg shadow-blue-600/10">Activate Account</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Details -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-[2.5rem] p-6 lg:p-10 border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-bold text-brand-900 mb-8 flex items-center gap-3">
                        <span class="w-1.5 h-6 bg-brand-500 rounded-full"></span>
                        Account Information
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">First Name</p>
                            <p class="text-sm font-bold text-brand-900"><?= htmlspecialchars($user->first_name) ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Last Name</p>
                            <p class="text-sm font-bold text-brand-900"><?= htmlspecialchars($user->last_name) ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Email Address</p>
                            <p class="text-sm font-bold text-brand-900"><?= htmlspecialchars($user->email) ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Phone Number</p>
                            <p class="text-sm font-bold text-brand-900"><?= htmlspecialchars($user->phone ?? 'Not provided') ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Account Created</p>
                            <p class="text-sm font-bold text-brand-900"><?= date('F j, Y, H:i A', strtotime($user->created_at)) ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Last Updated</p>
                            <p class="text-sm font-bold text-brand-900"><?= date('F j, Y, H:i A', strtotime($user->updated_at)) ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2.5rem] p-6 lg:p-10 border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-bold text-brand-900 mb-8 flex items-center gap-3">
                        <span class="w-1.5 h-6 bg-accent rounded-full"></span>
                        Activity Summary
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="p-6 bg-gray-50 rounded-[15px]">
                            <p class="text-xs font-bold text-gray-400 uppercase mb-2">Listing Interests</p>
                            <p class="text-2xl font-bold text-brand-900">0</p>
                        </div>
                        <div class="p-6 bg-gray-50 rounded-[15px]">
                            <p class="text-xs font-bold text-gray-400 uppercase mb-2">Escrow Transactions</p>
                            <p class="text-2xl font-bold text-brand-900">0</p>
                        </div>
                        <div class="p-6 bg-gray-50 rounded-[15px]">
                            <p class="text-xs font-bold text-gray-400 uppercase mb-2">Roommate Posts</p>
                            <p class="text-2xl font-bold text-brand-900">0</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Wallet & Status -->
            <div class="space-y-8">
                <div class="bg-brand-900 rounded-[2.5rem] p-6 lg:p-10 text-white shadow-xl shadow-brand-900/20">
                    <h3 class="text-sm font-bold text-brand-200 uppercase tracking-widest mb-8">User Wallet</h3>
                    <div class="mb-8">
                        <p class="text-[10px] text-brand-300 font-bold uppercase tracking-widest mb-1.5">Current Balance</p>
                        <p class="text-4xl font-bold">₦<?= number_format($wallet->balance ?? 0, 2) ?></p>
                    </div>
                    <div class="pt-8 border-t border-white/10">
                        <p class="text-xs text-brand-200 font-medium leading-relaxed">
                            Students use their wallet for inspection fees (escrow) and roommate listing fees.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-[2.5rem] p-6 lg:p-8 border border-gray-100 shadow-sm">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-6">Security & Risk</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-green-50 rounded-[15px] border border-green-100">
                            <span class="text-xs font-bold text-green-700 uppercase">Verification</span>
                            <span class="text-xs font-bold text-green-700"><?= $user->is_verified ? 'VERIFIED' : 'PENDING' ?></span>
                        </div>
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-[15px] border border-gray-100">
                            <span class="text-xs font-bold text-gray-400 uppercase">Account Status</span>
                            <span class="text-xs font-bold text-brand-900 uppercase"><?= $user->status == 1 ? 'Active' : 'Suspended' ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
