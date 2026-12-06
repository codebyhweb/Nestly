<?php

/** @var \app\models\Chat[] $chats */
/** @var \app\models\Chat $chat */
/** @var \app\models\User $user */
/** @var \app\models\Listing $listing */
/** @var \app\models\Message $lastMsg */
?>

    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Messages <span class="px-3 py-1 bg-brand-50 text-brand-600 rounded-full text-sm font-bold uppercase tracking-widest"> <?= count($chats) ?></span></h1>
            <p class="text-gray-500 text-sm">Manage your conversations with potential tenants and inquiries.</p>
        </div>
        <a href="/agent/chat/blocked" class="flex items-center gap-2 px-4 py-2 bg-gray-50 hover:bg-gray-100 text-gray-500 hover:text-brand-600 rounded-[15px] transition-all active:scale-95 border border-gray-100">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
            <span class="text-[10px] font-bold uppercase tracking-wider">Blocked</span>
        </a>
    </div>

<div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
    <div class="divide-y divide-gray-50">
        <?php if (empty($chats)): ?>
            <div class="p-20 text-center">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <h4 class="text-brand-900 font-bold mb-1">No messages yet</h4>
                <p class="text-gray-400 text-sm max-w-xs mx-auto">When applicants or interested users message you, they'll appear here.</p>
            </div>
        <?php else: ?>
            <?php foreach ($chats as $chat): ?>
                <?php
                $lastMsg = $chat->getLastMessage();
                $user = $chat->getUserOne(); // In this context, user_one is usually the person who initiated
                $listing = $chat->getListing();
                $unreadCount = $chat->getUnreadCount('agent', \core\Auth::user()->id);

                if (!function_exists('formatHumanDate')) {
                    function formatHumanDate(?string $date) {
                        if (!$date) return '';
                        $time = strtotime($date);
                        $today = strtotime('today');
                        $yesterday = strtotime('yesterday');
                        $lastWeek = strtotime('-7 days');

                        if ($time >= $today) return 'Today';
                        if ($time >= $yesterday) return 'Yesterday';
                        if ($time >= $lastWeek) return date('l', $time);
                        return date('M j, Y', $time);
                    }
                }
                
                $formattedDate = $lastMsg ? formatHumanDate($lastMsg->created_at) : '';
                $formattedTime = $lastMsg ? date('h:i A', strtotime($lastMsg->created_at)) : '';
                ?>
                <a href="/agent/chat/<?= $chat->uuid ?>" class="flex items-center gap-4 p-6 hover:bg-gray-50/80 transition group relative">
                    <?php if ($unreadCount > 0): ?>
                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-brand-500"></div>
                    <?php endif; ?>

                    <div class="relative">
                        <div class="w-14 h-14 rounded-[15px] bg-brand-50 text-brand-600 flex items-center justify-center font-bold text-xl overflow-hidden shadow-sm">
                            <?php if ($user && $user->profile_image): ?>
                                <img src="/uploads/<?= $user->profile_image ?>" alt="" class="w-full h-full object-cover">
                            <?php else: ?>
                                <?= $user ? $user->getInitials() : '?' ?>
                            <?php endif; ?>
                        </div>
                        <?php if ($unreadCount > 0): ?>
                            <span class="absolute -top-1 -right-1 w-5 h-5 bg-brand-500 text-white text-sm font-bold flex items-center justify-center rounded-full border-2 border-white">
                                <?= $unreadCount ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1 gap-8">
                            <h4 class="text-brand-900 font-bold truncate group-hover:text-brand-600 transition min-w-0">
                                <?= $user ? $user->getDisplayName() : 'Unknown User' ?>
                            </h4>
                            <span class="text-[9px] text-gray-400 font-bold tracking-widest shrink-0"><?= $formattedDate ?></span>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <p class="text-sm text-gray-500 truncate <?= $unreadCount > 0 ? 'font-bold text-gray-900' : '' ?>">
                                <?= $lastMsg ? htmlspecialchars($lastMsg->message) : 'Start a conversation' ?>
                            </p>
                            <span class="text-[10px] text-brand-600 font-bold uppercase tracking-tighter shrink-0"><?= $formattedTime ?></span>
                        </div>
                    </div>

                    <div class="hidden md:flex items-center">
                        <svg class="w-5 h-5 text-gray-300 group-hover:text-brand-400 transition transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
