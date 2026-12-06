<?php

/** @var $this \core\View */
/** @var $user \app\models\User */
$this->title = 'Change Password';
?>

    <div class="max-w-full">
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
                        <a href="/me/settings/password" class="flex items-center gap-3 px-4 py-3 bg-brand-50 text-brand-600 rounded-[15px] text-sm font-bold transition">
                            Password
                        </a>
                        <a href="/me/settings/preferences" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:text-brand-900 hover:bg-gray-50 rounded-[15px] text-sm font-medium transition">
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
                        <div class="w-12 h-12 bg-red-50 text-red-500 rounded-[15px] flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-brand-900">Security</h2>
                            <p class="text-xs text-gray-500">Update your password.</p>
                        </div>
                    </div>

                    <form action="/me/settings/password" method="POST" class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Current Password</label>
                            <input type="password" name="current_password" placeholder="Enter current password"
                                class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition" required>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">New Password</label>
                                <input type="password" name="new_password" placeholder="Enter new password"
                                    class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition" required minlength="8">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Confirm New Password</label>
                                <input type="password" name="confirm_password" placeholder="Confirm new password"
                                    class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition" required minlength="8">
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-brand-900 text-white py-4 rounded-[15px] font-bold text-sm hover:bg-brand-800 transition">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
