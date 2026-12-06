<?php

/** @var $this \core\View */
/** @var $chats \app\models\Chat[] */
/** @var $userId int */
$this->title = 'Messages';
?>

<div class="flex-1 overflow-hidden flex flex-col p-3 lg:p-6 bg-gray-50/50">
    <!-- Page Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-brand-900 mb-1">Communication Center</h1>
            <p class="text-gray-500 text-sm">Manage your housing inquiries and roommate discussions.</p>
        </div>
        <a href="/me/messages/blocked" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-100 text-gray-500 hover:text-brand-600 rounded-[15px] transition-all active:scale-95 shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
            <span class="text-[10px] font-bold uppercase tracking-wider">Blocked</span>
        </a>
    </div>

    <!-- Main Content Grid -->
    <div class="flex-1 overflow-y-auto custom-scrollbar">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Column 8: Chat List -->
            <div class="lg:col-span-8 space-y-4">
                <div class="flex items-center justify-between mb-2 px-2">
                    <h2 class="text-sm font-bold text-gray-400 uppercase tracking-widest">Active Conversations</h2>
                    <span class="text-xs font-medium text-gray-400"><?= count($chats ?? []) ?> Total</span>
                </div>

                <?php if (empty($chats)): ?>
                    <div class="bg-white rounded-[15px] p-6 lg:p-16 text-center border border-gray-100 shadow-sm">
                        <div class="w-20 h-20 bg-brand-50 text-brand-500 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-brand-900 mb-3">Your inbox is empty</h3>
                        <p class="text-gray-500 text-sm max-w-sm mx-auto mb-8">When you message agents or potential roommates, your conversations will appear here.</p>
                        <a href="/me/listings" class="inline-flex items-center gap-2 px-6 lg:px-8 py-4 bg-brand-600 text-white font-bold rounded-[15px] hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">
                            Explore Opportunities
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach ($chats as $chat): ?>
                        <?php 
                            $currentUserId = \core\Auth::user()->id;
                            $lastMsg = $chat->getLastMessage();
                            $unreadCount = $chat->getUnreadCount('user', $currentUserId);
                            
                            $otherObj = null;
                            if ($chat->agent_id) {
                                $otherObj = $chat->getAgent();
                            } else {
                                $otherObj = ($chat->user_one_id === $currentUserId) ? $chat->getUserTwo() : $chat->getUserOne();
                            }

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
                            
                            $formattedDate = $lastMsg ? formatHumanDate($lastMsg->created_at) : '';
                            $formattedTime = $lastMsg ? date('h:i A', strtotime($lastMsg->created_at)) : '';
                            $otherName = $otherObj->getDisplayName();
                            $otherImg = $otherObj->profile_image;
                            $otherInitials = $otherObj->getInitials();
                        ?>
                        <a href="/me/messages/<?= $chat->uuid ?>" class="block bg-white rounded-[15px] border border-gray-100 p-5 hover:border-brand-500 transition shadow-sm group relative overflow-hidden">
                            <?php if ($unreadCount > 0): ?>
                                <div class="absolute top-0 left-0 w-1 h-full bg-brand-600"></div>
                            <?php endif; ?>
                            
                            <div class="flex items-center gap-5">
                                <div class="relative shrink-0">
                                    <?php if ($otherImg): ?>
                                        <img src="/uploads/<?= $otherImg ?>" alt="<?= htmlspecialchars($otherName) ?>" class="w-16 h-16 rounded-[15px] object-cover shadow-sm group-hover:scale-105 transition-transform duration-300">
                                    <?php else: ?>
                                        <div class="w-16 h-16 rounded-[15px] bg-brand-50 border border-brand-100 flex items-center justify-center text-brand-600 text-sm font-bold shadow-sm group-hover:scale-105 transition-transform duration-300">
                                            <?= $otherInitials ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($unreadCount > 0): ?>
                                        <span class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center border-4 border-white shadow-sm ring-2 ring-red-500/10"><?= $unreadCount ?></span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-1 gap-8">
                                        <h4 class="font-bold text-brand-900 group-hover:text-brand-600 transition-colors truncate"><?= htmlspecialchars($otherName) ?></h4>
                                        <span class="text-[10px] text-gray-400 font-bold tracking-widest shrink-0"><?= $formattedDate ?></span>
                                    </div>
                                    <div class="flex items-center justify-between gap-4">
                                        <p class="text-sm <?= $unreadCount > 0 ? 'text-brand-900 font-bold' : 'text-gray-500 font-medium' ?> truncate">
                                            <?= $lastMsg ? htmlspecialchars($lastMsg->message) : 'No messages yet' ?>
                                        </p>
                                        <div class="flex items-center gap-2 shrink-0">
                                            <?php if ($lastMsg && $lastMsg->sender_type === 'user' && $lastMsg->sender_id === $currentUserId): ?>
                                                <span class="<?= $lastMsg->is_read ? 'text-blue-400' : 'text-gray-300' ?>">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                </span>
                                            <?php endif; ?>
                                            <span class="text-[10px] text-brand-600 font-bold uppercase tracking-tighter"><?= $formattedTime ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="hidden sm:block text-gray-300 group-hover:text-brand-500 group-hover:translate-x-1 transition-all duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Column 4: Sidebar Info (Desktop Only) -->
            <div class="lg:col-span-4 space-y-6 hidden lg:block">
                <!-- Safety Card -->
                <div class="bg-brand-900 rounded-[15px] p-6 text-white relative overflow-hidden shadow-xl shadow-brand-900/20">
                    <div class="relative z-10">
                        <div class="w-10 h-10 bg-white/10 rounded-[15px] flex items-center justify-center mb-4 border border-white/20">
                            <svg class="w-6 h-6 text-brand-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold mb-2 leading-tight">Secure Communications</h4>
                        <p class="text-brand-200 text-xs font-medium leading-relaxed mb-6">Always keep your chats on Nestly to remain protected by our trust and safety protocols.</p>
                        
                        <div class="space-y-4">
                            <div class="flex gap-3">
                                <div class="w-1.5 h-1.5 bg-green-400 rounded-full mt-1.5 shrink-0"></div>
                                <p class="text-[11px] text-brand-100">Never share personal bank account details in chat.</p>
                            </div>
                            <div class="flex gap-3">
                                <div class="w-1.5 h-1.5 bg-green-400 rounded-full mt-1.5 shrink-0"></div>
                                <p class="text-[11px] text-brand-100">Pay inspection fees only via the official button.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Abstract Background -->
                    <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-brand-500 rounded-full opacity-20 blur-3xl"></div>
                </div>

                <!-- Messaging Tips -->
                <div class="bg-white rounded-[15px] border border-gray-100 p-6 shadow-sm">
                    <h4 class="text-sm font-bold text-brand-900 mb-4 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-1.5 h-6 bg-brand-500 rounded-full"></span>
                        Quick Tips
                    </h4>
                    <div class="space-y-5">
                        <div class="flex items-start gap-3">
                            <span class="text-lg">⚡</span>
                            <div>
                                <p class="text-[13px] font-bold text-gray-700 mb-0.5">Response Time</p>
                                <p class="text-[11px] text-gray-500 leading-tight">Agents are more likely to respond to users with complete profiles.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 border-t border-gray-50 pt-5">
                            <span class="text-lg">🤝</span>
                            <div>
                                <p class="text-[13px] font-bold text-gray-700 mb-0.5">Roommates</p>
                                <p class="text-[11px] text-gray-500 leading-tight">Discuss cleaning habits and lifestyle early in the conversation.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Support Box -->
                <a href="/me/support" class="flex items-center justify-between p-5 bg-blue-50 border border-blue-100 rounded-[15px] group transition-all hover:bg-blue-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white rounded-[15px] flex items-center justify-center text-blue-600 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-blue-900">Need Assistance?</p>
                            <p class="text-[10px] text-blue-600 font-medium">Contact our safety team</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-blue-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

        </div>
    </div>
</div>
