<?php
/** @var $this \core\View */
/** @var $user \app\models\User */
$this->title = 'Notification Preferences';
?>

    <div class="max-w-5xl mx-auto">
        <div class="mb-8">
            <h1 class="text-xl font-bold text-brand-900 mb-1">Account Settings</h1>
            <p class="text-gray-500 text-sm">Manage your security and preferences.</p>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <!-- Sidebar (col 4) -->
            <div class="hidden lg:block lg:col-span-4">
                <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 sticky top-5">
                    <nav class="space-y-2">
                        <a href="/me/settings" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:text-brand-900 hover:bg-gray-50 rounded-[15px] text-sm font-medium transition">
                            Settings
                        </a>
                        <a href="/me/settings/password" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:text-brand-900 hover:bg-gray-50 rounded-[15px] text-sm font-medium transition">
                            Password
                        </a>
                        <a href="/me/settings/preferences" class="flex items-center gap-3 px-4 py-3 bg-brand-50 text-brand-600 rounded-[15px] text-sm font-bold transition">
                            Preferences
                        </a>
                        <a href="/me/settings/privacy" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:text-brand-900 hover:bg-gray-50 rounded-[15px] text-sm font-medium transition">
                            Privacy & Account
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content (col 8) -->
            <div class="col-span-12 lg:col-span-8">
                <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 bg-brand-50 text-brand-500 rounded-[15px] flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-brand-900">Notifications</h2>
                            <p class="text-xs text-gray-500">Control how we contact you.</p>
                        </div>
                    </div>

                    <form action="/me/settings/preferences" method="POST" class="space-y-4">
                        <input type="hidden" name="action" value="notifications">
                        <?php 
                        $prefs = $user ? json_decode($user->notification_preferences ?? '[]', true) : [];
                        $notifs = [
                            ['chat', 'Chat Messages', 'Get notified when you receive a message and are offline.', $prefs['chat'] ?? true],
                            ['payment', 'Payments & Escrow', 'Confirmations of deposits, withdrawals, and escrow updates.', $prefs['payment'] ?? true],
                            ['listing', 'Property Alerts', 'Get property matches and updates on saved listings.', $prefs['listing'] ?? true],
                            ['roommate', 'Roommate Matches', 'Alerts when someone is interested in your roommate request.', $prefs['roommate'] ?? true],
                            ['support', 'Support Tickets', 'Updates on your support tickets.', $prefs['support'] ?? true]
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
                        <button type="submit" class="w-full bg-brand-900 text-white py-4 rounded-[15px] font-bold text-sm hover:bg-brand-800 transition">Update Preferences</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

