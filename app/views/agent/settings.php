<?php
/** @var $user \app\models\Agent */
?>

<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Account Settings</h1>
        <p class="text-gray-500 text-sm">Control your account preferences and security settings.</p>
    </div>

    <div class="space-y-8">
        <!-- Edit Profile Section -->
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
            <h2 class="text-lg font-bold text-brand-900 mb-6">Profile Information</h2>
            <form action="/agent/settings/update-profile" method="POST" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">First Name</label>
                        <input type="text" name="first_name" value="<?= $user->first_name ?>" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-[15px] focus:bg-white focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Last Name</label>
                        <input type="text" name="last_name" value="<?= $user->last_name ?>" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-[15px] focus:bg-white focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 outline-none transition">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Company Name</label>
                    <input type="text" name="company_name" value="<?= $user->company_name ?>" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-[15px] focus:bg-white focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 outline-none transition">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Phone Number</label>
                    <input type="text" name="phone" value="<?= $user->phone ?>" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-[15px] focus:bg-white focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 outline-none transition">
                </div>
                <div class="pt-4">
                    <button type="submit" class="bg-brand-900 text-white px-6 lg:px-8 py-3 rounded-[15px] font-bold hover:bg-brand-500 transition shadow-lg shadow-brand-500/10">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Security Section -->
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
            <h2 class="text-lg font-bold text-brand-900 mb-6">Security</h2>
            <div class="space-y-8">
                <!-- Password Change -->
                <div>
                    <h3 class="text-sm font-bold text-gray-900 mb-4">Update Password</h3>
                    <form action="/agent/settings/update-password" method="POST" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="password" name="current_password" placeholder="Current Password" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-[15px] focus:bg-white focus:border-brand-500 outline-none transition">
                            <input type="password" name="new_password" placeholder="New Password" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-[15px] focus:bg-white focus:border-brand-500 outline-none transition">
                        </div>
                        <button type="submit" class="text-sm font-bold text-brand-500 hover:text-brand-900 transition">Change Password</button>
                    </form>
                </div>

                <!-- 2FA Placeholder -->
                <div class="pt-6 border-t border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Two-Factor Authentication</h3>
                        <p class="text-xs text-gray-500 mt-1">Add an extra layer of security to your account.</p>
                    </div>
                    <button class="px-4 py-2 bg-gray-100 text-gray-400 rounded-[15px] text-xs font-bold cursor-not-allowed">Coming Soon</button>
                </div>
            </div>
        </div>

        <!-- Danger Zone -->
        <div class="bg-white rounded-[15px] border border-red-100 shadow-sm p-6 lg:p-8">
            <h2 class="text-lg font-bold text-red-600 mb-4">Danger Zone</h2>
            <p class="text-sm text-gray-500 mb-6">Once you delete your account, there is no going back. Please be certain.</p>
            <button class="bg-red-50 text-red-600 px-6 py-2.5 rounded-[15px] text-sm font-bold hover:bg-red-600 hover:text-white transition">Delete My Account</button>
        </div>
    </div>
</div>
