<?php
/** @var \app\models\Agent $model */
?>

<div class="mb-8 flex items-center gap-4">
    <a href="/agent/profile" class="w-10 h-10 rounded-[15px] bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-brand-900 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
    </a>
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Edit Profile</h1>
        <p class="text-gray-500 text-sm">Update your personal and business information.</p>
    </div>
</div>

<form action="/agent/profile/edit" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Profile Image Upload -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8 text-center sticky top-8">
            <h3 class="text-sm font-bold text-brand-900 mb-6">Profile Picture</h3>
            
            <div class="relative w-32 h-32 mx-auto mb-6 group">
                <div id="image-preview" class="w-full h-full rounded-[15px] bg-brand-50 text-brand-600 flex items-center justify-center text-4xl font-bold overflow-hidden shadow-inner border-2 border-dashed border-brand-200">
                    <?php if ($model->profile_image): ?>
                        <img src="<?= $model->getAvatar() ?>" alt="" class="w-full h-full object-cover">
                    <?php else: ?>
                        <?= $model->getInitials() ?>
                    <?php endif; ?>
                </div>
                <label for="profile_image" class="absolute inset-0 flex items-center justify-center bg-brand-900/40 rounded-[15px] opacity-0 group-hover:opacity-100 transition cursor-pointer">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </label>
                <input type="file" name="profile_image" id="profile_image" class="hidden" accept="image/*" onchange="previewImage(this)">
            </div>
            
            <p class="text-xs text-gray-400 mb-4">JPG, PNG or WEBP. Max 2MB.</p>
            <button type="button" onclick="document.getElementById('profile_image').click()" class="text-brand-600 text-xs font-bold hover:underline">Change Photo</button>
        </div>
    </div>

    <!-- Details Form -->
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-8 lg:p-6">
            <h3 class="text-xl font-bold text-brand-900 mb-8 pb-4 border-b border-gray-50">General Information</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 mb-2">First Name</label>
                    <input type="text" name="first_name" value="<?= $model->first_name ?>" class="w-full px-5 py-3 bg-gray-50 border-none rounded-[15px] text-sm focus:ring-2 focus:ring-brand-500/20 outline-none transition" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 mb-2">Last Name</label>
                    <input type="text" name="last_name" value="<?= $model->last_name ?>" class="w-full px-5 py-3 bg-gray-50 border-none rounded-[15px] text-sm focus:ring-2 focus:ring-brand-500/20 outline-none transition" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 mb-2">Phone Number</label>
                    <input type="text" name="phone" value="<?= $model->phone ?>" class="w-full px-5 py-3 bg-gray-50 border-none rounded-[15px] text-sm focus:ring-2 focus:ring-brand-500/20 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 mb-2">Business/Brand Name</label>
                    <input type="text" name="business_name" value="<?= $model->business_name ?>" class="w-full px-5 py-3 bg-gray-50 border-none rounded-[15px] text-sm focus:ring-2 focus:ring-brand-500/20 outline-none transition" placeholder="e.g. Skyline Realty">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-xs font-bold text-gray-400 mb-2">Professional Biography</label>
                <textarea name="bio" rows="6" class="w-full px-5 py-3 bg-gray-50 border-none rounded-[15px] text-sm focus:ring-2 focus:ring-brand-500/20 outline-none transition" placeholder="Tell potential tenants about your experience and the services you provide..."><?= $model->bio ?></textarea>
            </div>

            <div class="flex items-center justify-end gap-4 mt-10">
                <a href="/agent/profile" class="px-6 py-3 bg-gray-50 text-gray-600 rounded-[15px] text-sm font-bold hover:bg-gray-100 transition">Cancel</a>
                <button type="submit" class="px-6 lg:px-10 py-3 bg-brand-600 text-white rounded-[15px] text-sm font-bold hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">Save Changes</button>
            </div>
        </div>
    </div>
</form>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('image-preview');
            preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
