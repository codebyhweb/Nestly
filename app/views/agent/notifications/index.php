<?php

/** @var $this \core\View */
/** @var $notifications \app\models\Notification[] */
$this->title = 'Notifications';
?>

<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Notifications</h1>
        <p class="text-gray-500 text-sm">Real-time updates on your properties and leads.</p>
    </div>
    <?php if (!empty($notifications)): ?>
        <form action="/agent/notifications/mark-all-read" method="POST">
            <button type="submit" class="text-sm font-bold text-brand-600 hover:text-brand-900 transition">Mark all as read</button>
        </form>
    <?php endif; ?>
</div>

<div class="space-y-4">
    <?php if (empty($notifications)): ?>
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-12 text-center">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-300">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-brand-900 mb-2">No notifications yet</h3>
            <p class="text-gray-500 max-w-xs mx-auto">You'll receive alerts for new leads, messages, and listing approvals here.</p>
        </div>
    <?php else: ?>
        <?php foreach ($notifications as $notification): ?>
            <a href="/agent/notifications/read/<?= $notification->uuid ?>"
                class="block bg-white rounded-[15px] border <?= $notification->is_read ? 'border-gray-50' : 'border-brand-100 bg-brand-50/10' ?> shadow-sm p-6 hover:shadow-md transition relative group">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-[15px] flex items-center justify-center shrink-0 
                        <?php
                        switch ($notification->type) {
                            case 'chat':
                                echo 'bg-blue-50 text-blue-500';
                                break;
                            case 'payment':
                            case 'wallet':
                                echo 'bg-green-50 text-green-500';
                                break;
                            case 'listing':
                                echo 'bg-brand-50 text-brand-500';
                                break;
                            case 'support':
                                echo 'bg-orange-50 text-orange-500';
                                break;
                            default:
                                echo 'bg-gray-50 text-gray-500';
                        }
                        ?>">
                        <?php
                        switch ($notification->type) {
                            case 'chat':
                                echo '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>';
                                break;
                            case 'payment':
                            case 'wallet':
                                echo '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
                                break;
                            case 'listing':
                                echo '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m3-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>';
                                break;
                            case 'support':
                                echo '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>';
                                break;
                            default:
                                echo '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
                        }
                        ?>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <h4 class="font-bold text-brand-900"><?= htmlspecialchars($notification->title) ?></h4>
                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider"><?= date('M j, g:i a', strtotime($notification->created_at)) ?></span>
                        </div>
                        <p class="text-sm text-gray-500 line-clamp-2"><?= htmlspecialchars($notification->message) ?></p>
                    </div>
                    <?php if (!$notification->is_read): ?>
                        <div class="w-2 h-2 bg-brand-500 rounded-full shrink-0 mt-2"></div>
                    <?php endif; ?>
                </div>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
