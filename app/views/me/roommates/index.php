<?php

/** @var $this \core\View */
/** @var $requests object[] */
/** @var $myInterests array */
/** @var $filters array */
/** @var $states array */
/** @var $cities array */
/** @var $axes array */
$this->title = 'Find a Roommate';
?>


    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-brand-900 mb-1">Find a Roommate</h1>
            <p class="text-gray-500 text-sm">Browse students looking to share apartments near you.</p>
        </div>
        <a href="/me/roommates/create" class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-600 text-white text-sm font-bold rounded-[15px] hover:bg-brand-700 transition shadow-sm shadow-brand-600/20 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Post a Request
        </a>
    </div>

    <!-- Filters -->
    <form method="GET" action="/me/roommates" class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-5 mb-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- State -->
            <div>
                <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase tracking-wider">State</label>
                <select name="state_id" id="state_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition appearance-none">
                    <option value="">All States</option>
                    <?php foreach ($states as $state): ?>
                        <option value="<?= $state->id ?>" <?= ($filters['stateId'] ?? '') == $state->id ? 'selected' : '' ?>><?= $state->name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- City -->
            <div>
                <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase tracking-wider">City</label>
                <select name="city_id" id="city_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition appearance-none">
                    <option value="">All Cities</option>
                    <?php foreach ($cities as $city): ?>
                        <option value="<?= $city->id ?>" <?= ($filters['cityId'] ?? '') == $city->id ? 'selected' : '' ?>><?= $city->name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Axis -->
            <div>
                <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase tracking-wider">Axis / Area</label>
                <select name="axis_id" id="axis_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition appearance-none">
                    <option value="">All Axes</option>
                    <?php foreach ($axes as $axis): ?>
                        <option value="<?= $axis->id ?>" <?= ($filters['axisId'] ?? '') == $axis->id ? 'selected' : '' ?>><?= $axis->name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Budget -->
            <div>
                <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase tracking-wider">Budget Range</label>
                <select name="budget" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition appearance-none">
                    <option value="">Any Budget</option>
                    <option value="0-50000" <?= ($filters['budget'] ?? '') === '0-50000' ? 'selected' : '' ?>>₦0 – ₦50,000</option>
                    <option value="50000-150000" <?= ($filters['budget'] ?? '') === '50000-150000' ? 'selected' : '' ?>>₦50k – ₦150k</option>
                    <option value="150000-300000" <?= ($filters['budget'] ?? '') === '150000-300000' ? 'selected' : '' ?>>₦150k – ₦300k</option>
                    <option value="300000-" <?= ($filters['budget'] ?? '') === '300000-' ? 'selected' : '' ?>>₦300k+</option>
                </select>
            </div>

            <!-- Gender -->
            <div>
                <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase tracking-wider">Gender Preference</label>
                <select name="gender" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition appearance-none">
                    <option value="">Any</option>
                    <option value="male" <?= ($filters['gender'] ?? '') === 'male'   ? 'selected' : '' ?>>Male Only</option>
                    <option value="female" <?= ($filters['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Female Only</option>
                    <option value="any" <?= ($filters['gender'] ?? '') === 'any'    ? 'selected' : '' ?>>Mixed / Any</option>
                </select>
            </div>
        </div>

        <div class="mt-4 flex items-center justify-between">
            <p class="text-sm text-gray-400"><?= count($requests) ?> request<?= count($requests) !== 1 ? 's' : '' ?> found</p>
            <div class="flex gap-3">
                <?php if (array_filter($filters)): ?>
                    <a href="/me/roommates" class="px-5 py-2.5 text-sm font-bold text-gray-500 bg-gray-50 border border-gray-100 rounded-[15px] hover:bg-gray-100 transition">Clear</a>
                <?php endif; ?>
                <button type="submit" class="px-6 py-2.5 bg-brand-600 text-white text-sm font-bold rounded-[15px] hover:bg-brand-700 transition">Search</button>
            </div>
        </div>
    </form>

    <!-- Cards Grid -->
    <?php if (empty($requests)): ?>
        <div class="text-center py-20">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <p class="text-gray-500 font-bold text-lg mb-1">No roommate requests found</p>
            <p class="text-gray-400 text-sm mb-5">Adjust your filters or be the first to post!</p>
            <a href="/me/roommates/create" class="inline-flex items-center gap-2 px-6 py-3 bg-brand-600 text-white font-bold rounded-[15px] hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">Post a Request</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            <?php foreach ($requests as $req): ?>
                <?php
                $avatarSrc = $req->profile_image
                    ? '/uploads/' . $req->profile_image
                    : '/assets/images/avatars/male-student.png';
                $alreadyInterested = isset($myInterests[$req->id]);
                $isFeatured = (bool)$req->is_featured;
                ?>
                <div class="bg-white rounded-[15px] border <?= $isFeatured ? 'border-amber-200 bg-amber-50/10' : 'border-gray-100' ?> shadow-sm hover:shadow-xl hover:border-brand-500/30 transition flex flex-col overflow-hidden group relative">
                    <?php if ($isFeatured): ?>
                        <div class="absolute top-0 right-0">
                            <div class="bg-amber-400 text-white text-[10px] font-bold px-4 py-1 rotate-45 translate-x-3 translate-y-1 shadow-sm uppercase">Featured</div>
                        </div>
                    <?php endif; ?>

                    <div class="p-6 flex-1">
                        <!-- Poster -->
                        <div class="flex items-center gap-3 mb-4">
                            <img src="<?= $avatarSrc ?>" alt="<?= htmlspecialchars($req->first_name) ?>" class="w-12 h-12 rounded-full object-cover border-2 border-brand-100">
                            <div>
                                <p class="font-bold text-brand-900 text-sm flex items-center gap-1">
                                    <?= htmlspecialchars($req->first_name . ' ' . $req->last_name) ?>
                                    <?php if ($isFeatured): ?>
                                        <svg class="w-3 h-3 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    <?php endif; ?>
                                </p>
                                <span class="inline-block bg-<?= $req->gender_preference === 'female' ? 'pink' : ($req->gender_preference === 'male' ? 'blue' : 'gray') ?>-50 text-<?= $req->gender_preference === 'female' ? 'pink' : ($req->gender_preference === 'male' ? 'blue' : 'gray') ?>-600 text-xs font-bold px-2.5 py-0.5 rounded-full border border-<?= $req->gender_preference === 'female' ? 'pink' : ($req->gender_preference === 'male' ? 'blue' : 'gray') ?>-100">
                                    <?= ucfirst($req->gender_preference) ?> preferred
                                </span>
                            </div>
                        </div>

                        <h3 class="font-bold text-brand-900 mb-1 group-hover:text-brand-500 transition"><?= htmlspecialchars($req->title) ?></h3>
                        <p class="text-xs text-gray-500 line-clamp-2 mb-4"><?= htmlspecialchars($req->description) ?></p>

                        <div class="grid grid-cols-2 gap-3 text-xs">
                            <div class="bg-gray-50 rounded-[15px] px-3 py-2.5 border border-gray-100">
                                <p class="text-gray-400 font-medium mb-0.5">Budget</p>
                                <p class="font-bold text-brand-900">₦<?= number_format($req->budget_min, 0) ?> – ₦<?= number_format($req->budget_max, 0) ?></p>
                            </div>
                            <div class="bg-gray-50 rounded-[15px] px-3 py-2.5 border border-gray-100">
                                <p class="text-gray-400 font-medium mb-0.5">Location</p>
                                <p class="font-bold text-brand-900 truncate"><?= htmlspecialchars(($req->axis_name ?? 'N/A') . ', ' . ($req->city_name ?? 'N/A')) ?></p>
                            </div>
                            <div class="bg-gray-50 rounded-[15px] px-3 py-2.5 border border-gray-100">
                                <p class="text-gray-400 font-medium mb-0.5">Move-in</p>
                                <p class="font-bold text-brand-900"><?= $req->move_in_date ? date('M d, Y', strtotime($req->move_in_date)) : 'Flexible' ?></p>
                            </div>
                            <div class="bg-gray-50 rounded-[15px] px-3 py-2.5 border border-gray-100">
                                <p class="text-gray-400 font-medium mb-0.5">Lifestyle</p>
                                <p class="font-bold text-brand-900"><?= ucfirst($req->lifestyle) ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 pb-5 pt-0 flex gap-3">
                        <a href="/me/roommates/view/<?= $req->uuid ?>" class="flex-1 text-center py-2.5 text-sm font-bold text-brand-600 border border-brand-100 rounded-[15px] hover:bg-brand-50 transition">View Details</a>
                        <?php if ($alreadyInterested): ?>
                            <span class="flex-1 text-center py-2.5 text-sm font-bold text-green-600 bg-green-50 border border-green-100 rounded-[15px]">Interested ✓</span>
                        <?php else: ?>
                            <form method="POST" action="/me/roommates/interest" class="flex-1">
                                <input type="hidden" name="uuid" value="<?= $req->uuid ?>">
                                <button type="submit" class="w-full py-2.5 text-sm font-bold text-white bg-brand-600 rounded-[15px] hover:bg-brand-700 transition">I'm Interested</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const stateSelect = document.getElementById('state_id');
        const citySelect = document.getElementById('city_id');
        const axisSelect = document.getElementById('axis_id');

        stateSelect.addEventListener('change', async function() {
            const stateId = this.value;
            citySelect.innerHTML = '<option value="">All Cities</option>';
            axisSelect.innerHTML = '<option value="">All Axes</option>';

            if (!stateId) return;

            try {
                const response = await fetch(`/api/locations/cities?state_id=${stateId}`);
                const cities = await response.json();
                cities.forEach(city => {
                    const opt = document.createElement('option');
                    opt.value = city.id;
                    opt.textContent = city.name;
                    citySelect.appendChild(opt);
                });
            } catch (e) {
                console.error(e);
            }
        });

        citySelect.addEventListener('change', async function() {
            const cityId = this.value;
            axisSelect.innerHTML = '<option value="">All Axes</option>';

            if (!cityId) return;

            try {
                const response = await fetch(`/api/locations/axes?city_id=${cityId}`);
                const axes = await response.json();
                axes.forEach(axis => {
                    const opt = document.createElement('option');
                    opt.value = axis.id;
                    opt.textContent = axis.name;
                    axisSelect.appendChild(opt);
                });
            } catch (e) {
                console.error(e);
            }
        });
    });
</script>