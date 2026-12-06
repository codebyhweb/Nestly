<?php
/** @var $this \core\View */
/** @var \app\models\Agent $agent */
/** @var \app\models\Wallet $wallet */
/** @var \app\models\Listing[] $listings */
$this->title = 'Agent Profile - ' . $agent->first_name;
?>


        
        <div class="mb-8">
            <a href="/manage/agents" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-brand-900 transition mb-6 group">
                <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Back to Agent List
            </a>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center gap-6">
                    <div class="w-20 h-20 rounded-[15px] bg-brand-50 text-brand-900 flex items-center justify-center text-3xl font-bold border-4 border-white shadow-xl overflow-hidden">
                        <?php if ($agent->profile_image): ?>
                            <img src="/uploads/<?= $agent->profile_image ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <?= strtoupper(substr($agent->first_name, 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1 mb-1"><?= htmlspecialchars($agent->first_name . ' ' . $agent->last_name) ?></h1>
                        <p class="text-gray-400 font-bold text-sm uppercase tracking-widest flex items-center gap-2">
                            <?= htmlspecialchars($agent->business_name ?: $agent->company_name) ?>
                            <span class="w-1.5 h-1.5 bg-brand-500 rounded-full"></span>
                            Agent ID: #<?= $agent->id ?>
                        </p>
                    </div>
                </div>
                
                <div class="flex items-center gap-3">
                    <div class="flex flex-col items-end mr-4">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Verification Status</p>
                        <form action="/manage/agents/<?= $agent->id ?>/verification-status" method="POST" id="v-status-form">
                            <select name="verification_status" onchange="this.form.submit()" class="bg-white border border-gray-200 rounded-[15px] px-4 py-2 text-xs font-bold text-brand-900 outline-none focus:ring-2 focus:ring-brand-500/20">
                                <option value="pending" <?= $agent->verification_status === 'pending' ? 'selected' : '' ?>>Pending Review</option>
                                <option value="verified" <?= $agent->verification_status === 'verified' ? 'selected' : '' ?>>Verify Account</option>
                                <option value="rejected" <?= $agent->verification_status === 'rejected' ? 'selected' : '' ?>>Reject / Flag</option>
                            </select>
                        </form>
                    </div>

                    <?php if ($agent->status == 1): ?>
                        <form action="/manage/agents/<?= $agent->id ?>/status" method="POST" onsubmit="return confirm('Suspend this agent?')">
                            <input type="hidden" name="status" value="0">
                            <button type="submit" class="bg-red-50 text-red-600 px-6 py-3 rounded-[15px] font-bold text-sm hover:bg-red-600 hover:text-white transition">Suspend</button>
                        </form>
                    <?php else: ?>
                        <form action="/manage/agents/<?= $agent->id ?>/status" method="POST" onsubmit="return confirm('Activate this agent?')">
                            <input type="hidden" name="status" value="1">
                            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-[15px] font-bold text-sm hover:bg-blue-700 transition shadow-lg shadow-blue-600/10">Activate</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar -->
            <div class="space-y-8">
                <div class="bg-brand-900 rounded-[2.5rem] p-6 lg:p-10 text-white shadow-xl shadow-brand-900/20">
                    <h3 class="text-sm font-bold text-brand-200 uppercase tracking-widest mb-8">Agent Wallet</h3>
                    <div class="mb-8">
                        <p class="text-[10px] text-brand-300 font-bold uppercase tracking-widest mb-1.5">Withdrawable Balance</p>
                        <p class="text-4xl font-bold">₦<?= number_format($wallet->balance ?? 0, 2) ?></p>
                    </div>
                    <div class="pt-8 border-t border-white/10 flex flex-col gap-4">
                        <div class="flex items-center justify-between text-xs font-bold">
                            <span class="text-brand-300 uppercase">Total Earned</span>
                            <span>₦0.00</span>
                        </div>
                        <div class="flex items-center justify-between text-xs font-bold">
                            <span class="text-brand-300 uppercase">Held in Escrow</span>
                            <span>₦0.00</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2.5rem] p-6 lg:p-8 border border-gray-100 shadow-sm">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-6">Contact Info</h3>
                    <div class="space-y-6">
                        <div>
                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Email Address</p>
                            <p class="text-xs font-bold text-brand-900"><?= htmlspecialchars($agent->email) ?></p>
                        </div>
                        <div>
                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Phone Number</p>
                            <p class="text-xs font-bold text-brand-900"><?= htmlspecialchars($agent->phone ?: 'None') ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="lg:col-span-3 space-y-8">
                <!-- Profile Data -->
                <div class="bg-white rounded-[2.5rem] p-6 lg:p-10 border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-bold text-brand-900 mb-8 flex items-center gap-3">
                        <span class="w-1.5 h-6 bg-brand-500 rounded-full"></span>
                        Professional Profile
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="space-y-6">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Business Bio</p>
                                <p class="text-sm text-gray-600 leading-relaxed italic">
                                    <?= $agent->bio ?: 'No biography provided yet.' ?>
                                </p>
                            </div>
                        </div>
                        <div class="space-y-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="p-4 bg-gray-50 rounded-[15px]">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Rating</p>
                                    <p class="text-lg font-bold text-brand-900"><?= $agent->getAverageRating() ?> ⭐</p>
                                </div>
                                <div class="p-4 bg-gray-50 rounded-[15px]">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Reviews</p>
                                    <p class="text-lg font-bold text-brand-900"><?= $agent->getReviewCount() ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Listings -->
                <div class="bg-white rounded-[2.5rem] p-6 lg:p-10 border border-gray-100 shadow-sm">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-lg font-bold text-brand-900 flex items-center gap-3">
                            <span class="w-1.5 h-6 bg-accent rounded-full"></span>
                            Active Listings (<?= count($listings) ?>)
                        </h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php if (empty($listings)): ?>
                            <div class="col-span-2 py-12 text-center bg-gray-50 rounded-[15px] border border-dashed border-gray-200">
                                <p class="text-gray-400 font-medium italic">This agent has no active property listings.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($listings as $listing): ?>
                                <div class="p-4 bg-gray-50 rounded-[15px] flex gap-4 items-center">
                                    <div class="w-16 h-16 rounded-[15px] bg-white border border-gray-100 overflow-hidden shrink-0">
                                        <img src="/uploads/<?= $listing->main_image ?: 'listing-placeholder.jpg' ?>" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-bold text-brand-900 truncate"><?= htmlspecialchars($listing->title) ?></p>
                                        <p class="text-[10px] font-bold text-brand-500">₦<?= number_format($listing->recurring_payment, 2) ?> / <?= $listing->billing_cycle === 'monthly' ? 'mo' : 'yr' ?></p>
                                    </div>
                                    <a href="/listings/<?= $listing->uuid ?>" target="_blank" class="w-10 h-10 bg-white rounded-[15px] flex items-center justify-center text-gray-400 hover:text-brand-900 transition border border-gray-100 shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    