<?php
/** @var \core\Router $this */
/** @var \app\models\User $user */
$this->title = 'Edit Profile';
?>

    <div class="max-w-2xl mx-auto">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-brand-900 mb-1">Edit Profile</h1>
                <p class="text-gray-500 text-sm">Update your personal information.</p>
            </div>
            <a href="/me/profile" class="text-sm font-bold text-gray-400 hover:text-brand-900 transition">Cancel</a>
        </div>

        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
            <form action="/me/profile/edit" method="POST" enctype="multipart/form-data" class="space-y-8">
                <!-- Avatar Upload -->
                <div class="flex flex-col items-center gap-4">
                    <div class="relative group">
                        <?php if ($user->profile_image): ?>
                            <img src="<?= $user->getAvatar() ?>" alt="Avatar" class="w-32 h-32 rounded-full object-cover border-4 border-gray-50 group-hover:opacity-75 transition">
                        <?php else: ?>
                            <div class="w-32 h-32 rounded-full bg-brand-500 flex items-center justify-center text-white text-4xl font-bold border-4 border-gray-50 group-hover:opacity-75 transition">
                                <?= $user->getInitials() ?>
                            </div>
                        <?php endif; ?>
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <input type="file" name="profile_image" class="absolute inset-0 opacity-0 cursor-pointer" accept="image/*">
                    </div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Click to change profile picture</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">First Name</label>
                        <input type="text" name="first_name" value="<?= htmlspecialchars($user->first_name) ?>" 
                               class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Last Name</label>
                        <input type="text" name="last_name" value="<?= htmlspecialchars($user->last_name) ?>" 
                               class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Email Address (Read-only)</label>
                    <input type="email" value="<?= htmlspecialchars($user->email) ?>" disabled
                           class="w-full px-5 py-3.5 bg-gray-100 border border-gray-100 rounded-[15px] text-sm text-gray-500 cursor-not-allowed">
                    <p class="mt-2 text-[10px] text-gray-400">Contact support to change your verified email.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Phone Number</label>
                    <input type="tel" name="phone" value="<?= htmlspecialchars($user->phone ?? '') ?>" placeholder="+234 ..."
                           class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition">
                </div>

                <button type="submit" class="w-full bg-brand-600 text-white py-4 text-sm hover:bg-brand-700 transition shadow-xl shadow-brand-600/20 rounded-[15px] font-bold">
                    Save Changes
                </button>
            </form>
        </div>
    </div>

