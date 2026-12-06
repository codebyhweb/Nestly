<?php
/** @var $this \core\View */
/** @var $model \app\models\RoommateRequest */
/** @var $wallet \app\models\Wallet */
$this->title = 'Post a Roommate Request';
$fee = \app\controllers\me\RoommateController::POST_FEE;
$canAfford = $wallet->balance >= $fee;
?>


    <a href="/me/roommates" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-brand-900 transition mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Roommates
    </a>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

        <!-- Form -->
        <div class="xl:col-span-2">
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
                <h1 class="text-xl font-bold text-brand-900 mb-1">Post a Roommate Request</h1>
                <p class="text-sm text-gray-500 mb-8">Tell others what you're looking for in a roommate and living space.</p>

                <?php if ($model->hasErrors()): ?>
                    <div class="bg-red-50 border border-red-100 rounded-[15px] px-5 py-4 mb-6">
                        <?php foreach ($model->getErrors() as $field => $errors): ?>
                            <?php foreach ($errors as $e): ?>
                                <p class="text-sm text-red-600 font-medium">• <?= $e ?></p>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/me/roommates/create" class="space-y-6">

                    <!-- Title -->
                    <div>
                        <label class="block text-sm font-bold text-brand-900 mb-1.5">Post Title <span class="text-red-400">*</span></label>
                        <input type="text" name="title" value="<?= htmlspecialchars($model->title) ?>" placeholder="e.g. Looking for calm female roommate in Yaba" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-bold text-brand-900 mb-1.5">About You & What You're Looking For</label>
                        <textarea name="description" rows="4" placeholder="Describe yourself, your habits, and what you're looking for in a roommate..." class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition resize-none"><?= htmlspecialchars($model->description) ?></textarea>
                    </div>

                    <!-- Budget -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-brand-900 mb-1.5">Min Budget (₦) <span class="text-red-400">*</span></label>
                            <input type="number" name="budget_min" value="<?= $model->budget_min ?: '' ?>" placeholder="e.g. 50000" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-brand-900 mb-1.5">Max Budget (₦) <span class="text-red-400">*</span></label>
                            <input type="number" name="budget_max" value="<?= $model->budget_max ?: '' ?>" placeholder="e.g. 150000" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-brand-900 mb-1.5">State <span class="text-red-400">*</span></label>
                            <select name="state_id" id="state_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition appearance-none">
                                <option value="">Select State</option>
                                <?php foreach ($states as $state): ?>
                                    <option value="<?= $state->id ?>" <?= ($model->state_id == $state->id) ? 'selected' : '' ?>><?= $state->name ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-brand-900 mb-1.5">City <span class="text-red-400">*</span></label>
                            <select name="city_id" id="city_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition appearance-none">
                                <option value="">Select City</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-brand-900 mb-1.5">Axis / Area <span class="text-red-400">*</span></label>
                            <select name="axis_id" id="axis_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition appearance-none">
                                <option value="">Select Axis</option>
                            </select>
                        </div>
                    </div>

                    <!-- Gender + Lifestyle -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-brand-900 mb-1.5">Gender Preference</label>
                            <select name="gender_preference" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition appearance-none">
                                <option value="any"    <?= $model->gender_preference === 'any'    ? 'selected' : '' ?>>Any Gender</option>
                                <option value="male"   <?= $model->gender_preference === 'male'   ? 'selected' : '' ?>>Male Only</option>
                                <option value="female" <?= $model->gender_preference === 'female' ? 'selected' : '' ?>>Female Only</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-brand-900 mb-1.5">Lifestyle</label>
                            <select name="lifestyle" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition appearance-none">
                                <option value="flexible"  <?= $model->lifestyle === 'flexible'  ? 'selected' : '' ?>>Flexible</option>
                                <option value="studious"  <?= $model->lifestyle === 'studious'  ? 'selected' : '' ?>>Studious / Quiet</option>
                                <option value="social"    <?= $model->lifestyle === 'social'    ? 'selected' : '' ?>>Social / Outgoing</option>
                                <option value="religious" <?= $model->lifestyle === 'religious' ? 'selected' : '' ?>>Religious</option>
                                <option value="night_owl" <?= $model->lifestyle === 'night_owl' ? 'selected' : '' ?>>Night Owl</option>
                            </select>
                        </div>
                    </div>

                    <!-- Move-in Date -->
                    <div>
                        <label class="block text-sm font-bold text-brand-900 mb-1.5">Preferred Move-in Date</label>
                        <input type="date" name="move_in_date" value="<?= $model->move_in_date ?>" min="<?= date('Y-m-d') ?>" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                    </div>

                    <!-- Submit -->
                    <?php if ($canAfford): ?>
                        <button type="submit" class="w-full py-4 bg-brand-600 text-white font-bold rounded-[15px] hover:bg-brand-700 transition shadow-lg shadow-brand-600/20 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Pay ₦<?= number_format($fee, 0) ?> & Publish Post
                        </button>
                    <?php else: ?>
                        <div class="w-full py-4 bg-gray-100 text-gray-400 font-bold rounded-[15px] text-center text-sm cursor-not-allowed">
                            Insufficient Balance — <a href="/me/wallet/fund" class="text-brand-500 underline">Fund Wallet</a> to Post
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-5">
            <!-- Wallet Status -->
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Your Wallet</h3>
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-[15px] bg-brand-50 text-brand-500 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Available Balance</p>
                        <p class="text-2xl font-bold <?= $canAfford ? 'text-brand-900' : 'text-red-500' ?>">₦<?= number_format($wallet->balance, 2) ?></p>
                    </div>
                </div>
                <?php if (!$canAfford): ?>
                    <div class="bg-red-50 border border-red-100 rounded-[15px] px-4 py-3 mb-4">
                        <p class="text-xs text-red-600 font-bold">You need ₦<?= number_format($fee - $wallet->balance, 2) ?> more to post.</p>
                    </div>
                    <a href="/me/wallet/fund" class="block w-full text-center py-3 bg-brand-600 text-white font-bold rounded-[15px] hover:bg-brand-700 transition text-sm">Fund Wallet Now</a>
                <?php endif; ?>
            </div>

            <!-- What You Get -->
            <div class="bg-brand-900 rounded-[15px] p-6 text-white">
                <h3 class="font-bold mb-4 text-sm text-white/60 uppercase tracking-wider">Posting Includes</h3>
                <ul class="space-y-3 text-sm">
                    <?php foreach (['30 days visibility', 'Appear in search results', 'Receive interest notifications', 'Direct chat with matches'] as $perk): ?>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span><?= $perk ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="mt-5 pt-5 border-t border-white/10 text-center">
                    <p class="text-3xl font-bold">₦<?= number_format($fee, 0) ?></p>
                    <p class="text-white/50 text-xs mt-0.5">one-time fee</p>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const stateSelect = document.getElementById('state_id');
    const citySelect = document.getElementById('city_id');
    const axisSelect = document.getElementById('axis_id');

    // Pre-populate if editing (not applicable for create but good practice)
    const initialCityId = '<?= $model->city_id ?>';
    const initialAxisId = '<?= $model->axis_id ?>';

    async function updateCities(stateId, selectedId = null) {
        citySelect.innerHTML = '<option value="">Select City</option>';
        axisSelect.innerHTML = '<option value="">Select Axis</option>';
        if (!stateId) return;

        try {
            const response = await fetch(`/api/locations/cities?state_id=${stateId}`);
            const cities = await response.json();
            cities.forEach(city => {
                const opt = document.createElement('option');
                opt.value = city.id;
                opt.textContent = city.name;
                if (selectedId == city.id) opt.selected = true;
                citySelect.appendChild(opt);
            });
            if (selectedId) updateAxes(selectedId, initialAxisId);
        } catch (e) { console.error(e); }
    }

    async function updateAxes(cityId, selectedId = null) {
        axisSelect.innerHTML = '<option value="">Select Axis</option>';
        if (!cityId) return;

        try {
            const response = await fetch(`/api/locations/axes?city_id=${cityId}`);
            const axes = await response.json();
            axes.forEach(axis => {
                const opt = document.createElement('option');
                opt.value = axis.id;
                opt.textContent = axis.name;
                if (selectedId == axis.id) opt.selected = true;
                axisSelect.appendChild(opt);
            });
        } catch (e) { console.error(e); }
    }

    stateSelect.addEventListener('change', (e) => updateCities(e.target.value));
    citySelect.addEventListener('change', (e) => updateAxes(e.target.value));

    // Handle initial load if values exist
    if (stateSelect.value) updateCities(stateSelect.value, initialCityId);
});
</script>
