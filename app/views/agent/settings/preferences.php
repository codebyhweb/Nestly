<?php
/** @var \app\models\Agent $user */
?>

<div class="mb-8">
    <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Account Settings</h1>
    <p class="text-gray-500 text-sm">Manage your security, notifications, and application preferences.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Sidebar Navigation -->
    <div class="hidden lg:block lg:col-span-1">
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden sticky top-8">
            <div class="p-6 border-b border-gray-50 flex items-center gap-4">
                <div class="w-12 h-12 rounded-[15px] bg-brand-50 text-brand-600 flex items-center justify-center font-bold text-xl">
                    <?= substr($user->first_name, 0, 1) ?>
                </div>
                <div>
                    <h3 class="text-brand-900 font-bold"><?= $user->getDisplayName() ?></h3>
                    <p class="text-xs text-gray-400">Personal Account</p>
                </div>
            </div>
            <nav class="p-4 space-y-1">
                <a href="/agent/settings" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:text-brand-900 hover:bg-gray-50 rounded-[15px] text-sm font-medium transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Security & Password
                </a>
                <a href="/agent/settings/preferences" class="flex items-center gap-3 px-4 py-3 bg-brand-50 text-brand-600 rounded-[15px] text-sm font-bold transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    Notifications
                </a>
                <a href="/agent/settings/privacy" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:text-brand-900 hover:bg-gray-50 rounded-[15px] text-sm font-medium transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Privacy & Account
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="lg:col-span-2">
        <!-- Notifications Section -->
        <section id="notifications" class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-8 lg:p-6">
            <h3 class="text-xl font-bold text-brand-900 mb-2">Notification Preferences</h3>
            <p class="text-gray-400 text-sm mb-10 border-b border-gray-50 pb-6">Decide how you want to be notified about activity.</p>
            
            <form action="/agent/settings/preferences" method="POST" class="space-y-4">
                <input type="hidden" name="action" value="notifications">
                <?php 
                $prefs = $user ? json_decode($user->notification_preferences ?? '[]', true) : [];
                $notifs = [
                    ['chat', 'Chat Messages', 'Get notified when you receive a message from a student.', $prefs['chat'] ?? true],
                    ['payment', 'Payments & Payouts', 'Confirmations of commission deductions and wallet payouts.', $prefs['payment'] ?? true],
                    ['listing', 'Listing Status', 'Get notified when your listings are approved or need review.', $prefs['listing'] ?? true],
                    ['support', 'Support Tickets', 'Updates on your support tickets.', $prefs['support'] ?? true],
                    ['escrow', 'Escrow Alerts', 'Alerts when funds are held for your listings or disputed.', $prefs['escrow'] ?? true]
                ];
                foreach ($notifs as $n):
                ?>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-[15px] border border-gray-100">
                    <div>
                        <p class="text-sm font-bold text-brand-900"><?= $n[1] ?></p>
                        <p class="text-[10px] text-gray-500"><?= $n[2] ?></p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="notify_<?= $n[0] ?>" value="1" class="sr-only peer" <?= $n[3] ? 'checked' : '' ?>>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-brand-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-600"></div>
                    </label>
                </div>
                <?php endforeach; ?>
                
                <div class="flex justify-end mt-6">
                    <button type="submit" class="px-6 lg:px-10 py-3 bg-brand-900 text-white rounded-[15px] text-sm font-bold hover:bg-black transition shadow-xl shadow-brand-900/10">
                        Save Preferences
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>
