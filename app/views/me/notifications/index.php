<?php
/** @var \core\View $this */
/** @var \app\models\Notification[] $notifications */
$notifications = $notifications ?? [];
$this->title = 'Notifications';
$unreadCount = count(array_filter($notifications, fn($n) => !$n->is_read));
$totalCount = count($notifications);
?>

<div class="flex-1 overflow-y-auto p-3 lg:p-6 custom-scrollbar bg-gray-50/50">
    <div class="max-w-7xl mx-auto">
        <div class="lg:grid lg:grid-cols-12 gap-8">
            <!-- Main Notifications Column -->
            <div class="lg:col-span-8">
                <div class="mb-8 flex items-center justify-between">
                    <div>
                        <h1 class="text-xl font-bold text-brand-900 mb-1">Notifications</h1>
                        <p class="text-gray-500 text-sm">Stay updated with your housing journey.</p>
                    </div>
                    <?php if (!empty($notifications)): ?>
                    <form action="/me/notifications/mark-all-read" method="POST">
                        <button type="submit" class="text-xs font-bold px-4 py-2 bg-white border border-gray-100 rounded-[15px] text-brand-600 hover:text-brand-900 shadow-sm transition active:scale-95">Mark all as read</button>
                    </form>
                    <?php endif; ?>
                </div>

                <div class="space-y-4">
                    <?php if (empty($notifications)): ?>
                        <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm p-6 lg:p-12 text-center">
                            <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-300">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            </div>
                            <h3 class="text-2xl font-bold text-brand-900 mb-2">Clear as a bell!</h3>
                            <p class="text-gray-500 max-w-xs mx-auto text-sm leading-relaxed">No new notifications right now. We'll alert you when there's an update on your requests.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($notifications as $notification): ?>
                            <a href="/me/notifications/read/<?= $notification->uuid ?>" 
                               class="block bg-white rounded-[15px] border <?= $notification->is_read ? 'border-gray-50' : 'border-brand-200 bg-brand-50/10' ?> shadow-sm p-5 hover:shadow-md hover:-translate-y-1 transition-all duration-300 relative group overflow-hidden">
                                <?php if (!$notification->is_read): ?>
                                    <div class="absolute top-0 left-0 w-1 h-full bg-brand-500"></div>
                                <?php endif; ?>
                                <div class="flex items-start gap-4">
                                    <div class="w-14 h-14 rounded-[15px] flex items-center justify-center shrink-0 shadow-sm
                                        <?php 
                                            switch($notification->type) {
                                                case 'chat': echo 'bg-blue-50 text-blue-500 border border-blue-100'; break;
                                                case 'payment': case 'wallet': echo 'bg-green-50 text-green-500 border border-green-100'; break;
                                                case 'roommate': echo 'bg-brand-50 text-brand-500 border border-brand-100'; break;
                                                case 'support': echo 'bg-orange-50 text-orange-500 border border-orange-100'; break;
                                                default: echo 'bg-gray-50 text-gray-500 border border-gray-100';
                                            }
                                        ?>">
                                        <?php 
                                            switch($notification->type) {
                                                case 'chat': echo '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>'; break;
                                                case 'payment': case 'wallet': echo '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'; break;
                                                case 'roommate': echo '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>'; break;
                                                case 'support': echo '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>'; break;
                                                default: echo '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
                                            }
                                        ?>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between mb-1 gap-4">
                                            <h4 class="font-bold text-brand-900 truncate group-hover:text-brand-600 transition-colors"><?= htmlspecialchars($notification->title) ?></h4>
                                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest shrink-0"><?= date('M j, g:i a', strtotime($notification->created_at)) ?></span>
                                        </div>
                                        <p class="text-sm text-gray-500 line-clamp-2 leading-relaxed"><?= htmlspecialchars($notification->message) ?></p>
                                    </div>
                                    <div class="shrink-0 flex flex-col justify-center">
                                        <svg class="w-5 h-5 text-gray-300 group-hover:text-brand-500 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar Column (Col 4) -->
            <div class="lg:col-span-4 hidden lg:block space-y-6">
                <!-- Activity Summary -->
                <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-6 lg:p-8">
                    <h3 class="text-lg font-bold text-brand-900 mb-6">Activity Summary</h3>
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-[15px] bg-brand-50 flex items-center justify-center text-brand-600 shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            </div>
                            <div>
                                <p class="text-2xl font-black text-brand-900 leading-none mb-1"><?= $unreadCount ?></p>
                                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Unread Alerts</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 border-t border-gray-50 pt-6">
                            <div class="w-12 h-12 rounded-[15px] bg-gray-50 flex items-center justify-center text-gray-400 shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-2xl font-black text-brand-900 leading-none mb-1"><?= $totalCount ?></p>
                                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Total History</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Settings Card -->
                <div class="bg-brand-900 rounded-[2rem] p-6 lg:p-8 text-white relative overflow-hidden">
                    <div class="relative z-10">
                        <h4 class="text-lg font-bold mb-2">Notification Settings</h4>
                        <p class="text-brand-200 text-xs font-medium leading-relaxed mb-6">Manage how and when you want to be notified about updates.</p>
                        <a href="/me/profile/settings" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-brand-900 font-bold rounded-[15px] text-xs hover:bg-brand-50 transition active:scale-95">
                            Customize
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        </a>
                    </div>
                    <!-- Abstract Background -->
                    <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-brand-500 rounded-full opacity-20 blur-3xl"></div>
                </div>
            </div>
        </div>
    </div>
</div>
