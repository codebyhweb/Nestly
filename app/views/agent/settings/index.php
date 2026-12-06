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
                <a href="/agent/settings" class="flex items-center gap-3 px-4 py-3 bg-brand-50 text-brand-600 rounded-[15px] text-sm font-bold transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Security & Password
                </a>
                <a href="/agent/settings/preferences" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:text-brand-900 hover:bg-gray-50 rounded-[15px] text-sm font-medium transition">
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
        <!-- Password Section -->
        <section id="security" class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-8 lg:p-6">
            <h3 class="text-xl font-bold text-brand-900 mb-2">Security & Password</h3>
            <p class="text-gray-400 text-sm mb-10 border-b border-gray-50 pb-6">Update your password to keep your account secure.</p>
            
            <form action="/agent/settings" method="POST">
                <div class="space-y-6 mb-10">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-2">Current Password</label>
                        <input type="password" name="current_password" class="w-full px-5 py-3 bg-gray-50 border-none rounded-[15px] text-sm focus:ring-2 focus:ring-brand-500/20 outline-none transition" required>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-2">New Password</label>
                            <input type="password" name="new_password" class="w-full px-5 py-3 bg-gray-50 border-none rounded-[15px] text-sm focus:ring-2 focus:ring-brand-500/20 outline-none transition" required minlength="8">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-2">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="w-full px-5 py-3 bg-gray-50 border-none rounded-[15px] text-sm focus:ring-2 focus:ring-brand-500/20 outline-none transition" required minlength="8">
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <button type="submit" class="px-6 lg:px-10 py-3 bg-brand-900 text-white rounded-[15px] text-sm font-bold hover:bg-black transition shadow-xl shadow-brand-900/10">
                        Update Password
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>
