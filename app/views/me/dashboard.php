<?php

/** @var \core\Router $this */
/** @var \app\models\Wallet $wallet */
/** @var int $activePostsCount */
/** @var int $unreadMessages */
/** @var \app\models\Chat[] $recentChats */
/** @var \app\models\Listing[] $recentListings */

$this->title = 'Dashboard';
?>


<div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
        <h1 class="text-xl font-bold text-brand-900 mb-1">Hello, <?= \core\Auth::user()->first_name ?>! 👋</h1>
        <p class="text-gray-500 text-sm">Here is what's happening with your housing search today.</p>
    </div>

</div>

<!-- 📊 Overview Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <!-- Wallet Balance -->
    <div class="bg-white p-6 rounded-[15px] border border-gray-100 shadow-sm hover:border-brand-500 transition group cursor-pointer">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 rounded-[15px] bg-brand-50 text-brand-500 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Wallet Balance</p>
                <p class="text-2xl font-bold text-brand-900 leading-none mt-1">₦<?= number_format($wallet->balance, 2) ?></p>
            </div>
        </div>
        <a href="/me/wallet" class="text-sm font-bold text-brand-500 hover:text-brand-900 transition flex items-center gap-1">Manage Wallet <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg></a>
    </div>

    <!-- Active Roommate Posts -->
    <div class="bg-white p-6 rounded-[15px] border border-gray-100 shadow-sm hover:border-brand-500 transition group cursor-pointer">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 rounded-[15px] bg-blue-50 text-blue-500 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Active Posts</p>
                <p class="text-2xl font-bold text-brand-900 leading-none mt-1"><?= $activePostsCount ?></p>
            </div>
        </div>
        <a href="/me/roommates/my-posts" class="text-sm font-bold text-brand-500 hover:text-brand-900 transition flex items-center gap-1">View My Posts <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg></a>
    </div>

    <!-- Messages -->
    <div class="bg-white p-6 rounded-[15px] border border-gray-100 shadow-sm hover:border-brand-500 transition group cursor-pointer">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 rounded-[15px] bg-orange-50 text-orange-500 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">New Messages</p>
                <p class="text-2xl font-bold text-brand-900 leading-none mt-1"><?= $unreadMessages ?></p>
            </div>
        </div>
        <a href="/me/messages" class="text-sm font-bold text-brand-500 hover:text-brand-900 transition flex items-center gap-1">Open Inbox <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg></a>
    </div>
</div>

<!-- 📌 Quick Actions -->
<div class="mb-10">
    <h2 class="text-lg font-bold text-brand-900 mb-6 flex items-center gap-2">
        Quick Actions
        <span class="w-2 h-2 bg-brand-500 rounded-full"></span>
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="/me/listings" class="bg-brand-600 p-6 rounded-[15px] text-white hover:bg-brand-700 transition shadow-lg shadow-brand-600/20 group">
            <div class="w-10 h-10 rounded-[15px] bg-white/20 flex items-center justify-center mb-4 group-hover:scale-110 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m3-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <h3 class="font-bold text-lg mb-1">Find Apartment</h3>
            <p class="text-white/60 text-sm">Browse verified whole apartments.</p>
        </a>

        <a href="/me/roommates" class="bg-white p-6 rounded-[15px] border border-gray-100 hover:border-brand-500 transition shadow-sm group">
            <div class="w-10 h-10 rounded-[15px] bg-blue-50 text-blue-500 flex items-center justify-center mb-4 group-hover:scale-110 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <h3 class="font-bold text-lg text-brand-900 mb-1">Find Roommate</h3>
            <p class="text-gray-500 text-sm">Find compatible students to share with.</p>
        </a>

        <a href="/me/wallet/fund" class="bg-white p-6 rounded-[15px] border border-gray-100 hover:border-brand-500 transition shadow-sm group">
            <div class="w-10 h-10 rounded-[15px] bg-green-50 text-green-500 flex items-center justify-center mb-4 group-hover:scale-110 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
            </div>
            <h3 class="font-bold text-lg text-brand-900 mb-1">Fund Wallet</h3>
            <p class="text-gray-500 text-sm">Add money to your wallet for payments.</p>
        </a>
    </div>
</div>

<!-- 📈 Activity Grid -->
<div class="grid grid-cols-1 xl:grid-cols-2 gap-8">

    <!-- Recent Chats -->
    <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-brand-900">Recent Chats</h2>
            <a href="/me/messages" class="text-sm font-bold text-brand-500 hover:text-brand-900 transition">View All</a>
        </div>

        <?php if (empty($recentChats)): ?>
            <div class="text-center py-10">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                    </svg>
                </div>
                <p class="text-gray-400 text-sm italic">No recent conversations.</p>
            </div>
        <?php else: ?>
            <div class="divide-y divide-gray-50">
                <?php foreach ($recentChats as $chat): ?>
                    <?php
                    $otherUser = $chat->user_one_id === \core\Auth::user()->id ? $chat->getUserTwo() : $chat->getUserOne();
                    $agent = $chat->getAgent();
                    $name = $agent ? $agent->getDisplayName() : ($otherUser ? $otherUser->getDisplayName() : 'Support');
                    $lastMsg = $chat->getLastMessage();
                    ?>
                    <a href="/me/messages/<?= $chat->uuid ?>" class="flex items-center gap-4 py-4 group first:pt-0 last:pb-0">
                        <?php $targetObj = $agent ?: $otherUser; ?>
                        <?php if ($targetObj && $targetObj->profile_image): ?>
                            <img src="<?= $targetObj->getAvatar() ?>" alt="<?= $name ?>" class="w-12 h-12 rounded-full object-cover">
                        <?php elseif ($targetObj): ?>
                            <div class="w-12 h-12 rounded-full bg-brand-500 flex items-center justify-center text-white font-bold text-sm shrink-0">
                                <?= $targetObj->getInitials() ?>
                            </div>
                        <?php else: ?>
                            <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-400 font-bold text-sm shrink-0">
                                ST
                            </div>
                        <?php endif; ?>
                        <div class="min-w-0 flex-1">
                            <div class="flex justify-between items-start mb-0.5">
                                <p class="text-sm font-bold text-brand-900 group-hover:text-brand-500 transition" title="<?= htmlspecialchars($name) ?>"><?= strlen($name) > 20 ? substr($name, 0, 20) . '...' : $name ?></p>
                                <span class="text-xs text-gray-400"><?= $lastMsg ? date('h:i A', strtotime($lastMsg->created_at)) : '' ?></span>
                            </div>
                            <p class="text-xs text-gray-500 truncate"><?= $lastMsg ? $lastMsg->message : 'Start a conversation...' ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Recent Listings (Generic for now) -->
    <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-brand-900">For You</h2>
            <a href="/me/listings" class="text-sm font-bold text-brand-500 hover:text-brand-900 transition">Browse More</a>
        </div>

        <div class="space-y-4">
            <?php foreach ($recentListings as $listing): ?>
                <a href="/me/listings/view/<?= $listing->uuid ?>" class="flex items-center gap-4">
                    <div class="w-20 h-16 rounded-[15px] bg-gray-200 overflow-hidden shrink-0">
                        <img src="<?= $listing->getThumbnailUrl() ?>" alt="<?= $listing->title ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" onerror="this.src='/assets/img/placeholder-house.jpg'">
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-bold text-brand-900 text-sm truncate"><?= $listing->title ?></h3>
                        <p class="text-xs text-gray-500 truncate"><?= $listing->address ?></p>
                        <p class="text-sm font-bold text-brand-500 mt-1">₦<?= number_format($listing->recurring_payment, 0) ?><span class="text-[10px] text-gray-400 font-normal">/<?= $listing->billing_cycle === 'monthly' ? 'mo' : 'yr' ?></span></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Footer -->
<div class="mt-12 pt-8 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-gray-400 font-medium">
    <p>&copy; 2026 Nestly. All rights reserved.</p>
    <div class="flex gap-8">
        <a href="/help-center" class="hover:text-brand-900 transition">Help Center</a>
        <a href="/privacy-policy" class="hover:text-brand-900 transition">Privacy Policy</a>
        <a href="/terms-of-service" class="hover:text-brand-900 transition">Terms</a>
    </div>
</div>