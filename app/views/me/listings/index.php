<?php

/** @var \core\Router $this */
/** @var \app\models\Listing[] $listings */
/** @var array $savedIds */
/** @var array $filters */
/** @var \app\models\LocationState[] $states */
/** @var \app\models\LocationCity[] $cities */
/** @var \app\models\LocationAxis[] $axes */
$this->title = 'Browse Apartments';
?>


    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-xl font-bold text-brand-900 mb-1">Browse Apartments</h1>
        <p class="text-gray-500 text-sm">Explore verified listings and find your perfect place.</p>
    </div>

    <!-- Filters -->
    <form method="GET" action="/me/listings" class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-5 mb-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Location -->
            <!-- State -->
            <div>
                <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase tracking-wider">State</label>
                <select name="state_id" id="state_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition appearance-none">
                    <option value="">All States</option>
                    <?php foreach ($states as $state): ?>
                        <option value="<?= $state->id ?>" <?= ($filters['stateId'] ?? '') == $state->id ? 'selected' : '' ?>><?= htmlspecialchars($state->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- City -->
            <div>
                <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase tracking-wider">City</label>
                <select name="city_id" id="city_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition appearance-none" <?= empty($cities) ? 'disabled' : '' ?>>
                    <option value="">All Cities</option>
                    <?php foreach ($cities as $city): ?>
                        <option value="<?= $city->id ?>" <?= ($filters['cityId'] ?? '') == $city->id ? 'selected' : '' ?>><?= htmlspecialchars($city->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Axis -->
            <div>
                <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase tracking-wider">Axis / Area</label>
                <select name="axis_id" id="axis_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition appearance-none" <?= empty($axes) ? 'disabled' : '' ?>>
                    <option value="">All Areas</option>
                    <?php foreach ($axes as $axis): ?>
                        <option value="<?= $axis->id ?>" <?= ($filters['axisId'] ?? '') == $axis->id ? 'selected' : '' ?>><?= htmlspecialchars($axis->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Property Type -->
            <div>
                <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase tracking-wider">Property Type</label>
                <select name="property_type" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition appearance-none">
                    <option value="">All Types</option>
                    <?php foreach (\app\models\Listing::getPropertyTypes() as $value => $label): ?>
                        <option value="<?= $value ?>" <?= ($filters['propertyType'] ?? '') === $value ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Price Range -->
            <div>
                <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase tracking-wider">Price Range</label>
                <select name="price" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition appearance-none">
                    <option value="">Any Price</option>
                    <option value="0-50000" <?= ($filters['price'] ?? '') === '0-50000'  ? 'selected' : '' ?>>₦0 – ₦50,000</option>
                    <option value="50000-150000" <?= ($filters['price'] ?? '') === '50000-150000' ? 'selected' : '' ?>>₦50,000 – ₦150,000</option>
                    <option value="150000-300000" <?= ($filters['price'] ?? '') === '150000-300000' ? 'selected' : '' ?>>₦150,000 – ₦300,000</option>
                    <option value="300000-" <?= ($filters['price'] ?? '') === '300000-' ? 'selected' : '' ?>>₦300,000+</option>
                </select>
            </div>
        </div>

        <div class="mt-4 flex items-center justify-between">
            <p class="text-sm text-gray-400"><?= count($listings) ?> listing<?= count($listings) !== 1 ? 's' : '' ?> found</p>
            <div class="flex gap-3">
                <?php if (array_filter($filters)): ?>
                    <a href="/me/listings" class="px-5 py-2.5 text-sm font-bold text-gray-500 bg-gray-50 border border-gray-100 rounded-[15px] hover:bg-gray-100 transition">Clear</a>
                <?php endif; ?>
                <button type="submit" class="px-6 py-2.5 bg-brand-600 text-white text-sm font-bold rounded-[15px] hover:bg-brand-700 transition shadow-sm shadow-brand-600/20">
                    Search
                </button>
            </div>
        </div>
    </form>

    <!-- Listings Grid -->
    <?php if (empty($listings)): ?>
        <div class="text-center py-20">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m3-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <p class="text-gray-500 font-bold text-lg mb-1">No listings found</p>
            <p class="text-gray-400 text-sm">Try adjusting your filters or check back soon.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
            <?php foreach ($listings as $listing): ?>
                <?php $isSaved = isset($savedIds[$listing->id]); ?>
                <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm hover:shadow-xl transition group flex flex-col overflow-hidden">
                    <!-- Image -->
                    <div class="relative h-48 overflow-hidden bg-gray-100 shrink-0">
                        <img src="<?= $listing->getThumbnailUrl() ?>" alt="<?= htmlspecialchars($listing->title) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.src='/assets/img/placeholder-house.jpg'">
                        <div class="absolute top-3 left-3 flex flex-col gap-2">
                            <span class="bg-white/90 backdrop-blur-sm text-brand-900 text-[10px] font-bold px-2.5 py-1 rounded-full w-fit">
                                <?= \app\models\Listing::getPropertyTypes()[$listing->property_type] ?? ucfirst($listing->property_type ?? 'Apartment') ?>
                            </span>
                            <?php if ($listing->roommate_slots > 0): ?>
                                <span class="bg-brand-900 text-white text-[10px] font-bold px-2.5 py-1 rounded-full w-fit">
                                    Roommates Allowed
                                </span>
                            <?php endif; ?>
                        </div>
                        <!-- Save button -->
                        <form method="POST" action="/me/listings/save" class="absolute top-3 right-3">
                            <input type="hidden" name="uuid" value="<?= $listing->uuid ?>">
                            <button type="submit" title="<?= $isSaved ? 'Remove from saved' : 'Save listing' ?>" class="w-9 h-9 rounded-full <?= $isSaved ? 'bg-red-500 text-white' : 'bg-white/90 text-gray-400 hover:text-red-500' ?> backdrop-blur-sm flex items-center justify-center shadow-sm transition">
                                <svg class="w-5 h-5" fill="<?= $isSaved ? 'currentColor' : 'none' ?>" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </button>
                        </form>
                    </div>

                    <!-- Body -->
                    <div class="p-5 flex flex-col flex-1">
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="font-bold text-brand-900 text-base leading-tight truncate pr-2"><?= htmlspecialchars($listing->title) ?></h3>
                            <p class="text-brand-500 font-bold text-sm shrink-0">₦<?= number_format((float)($listing->recurring_payment ?? 0), 0) ?><span class="text-gray-400 text-xs font-normal">/<?= $listing->billing_cycle === 'monthly' ? 'mo' : 'yr' ?></span></p>
                        </div>
                        <p class="text-xs text-gray-500 mb-3 flex items-center gap-1 truncate">
                            <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            </svg>
                            <?= htmlspecialchars(($listing->axis_name ?? 'Unknown Axis') . ', ' . ($listing->city_name ?? 'Unknown City')) ?>
                        </p>
                        <div class="flex items-center gap-3 text-xs text-gray-500 border-t border-gray-50 pt-3 mt-auto">
                            <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg> <?= $listing->number_of_rooms ?> bed<?= $listing->number_of_rooms > 1 ? 's' : '' ?></span>
                            <span class="flex items-center gap-1"><?= $listing->is_furnished ? '✓ Furnished' : 'Unfurnished' ?></span>
                            <a href="/me/listings/view/<?= $listing->uuid ?>" class="ml-auto inline-flex items-center gap-1 text-brand-500 font-bold hover:text-brand-900 transition">
                                View <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<script>
    const stateSelect = document.getElementById('state_id');
    const citySelect = document.getElementById('city_id');
    const axisSelect = document.getElementById('axis_id');

    stateSelect.addEventListener('change', function() {
        const stateId = this.value;
        citySelect.innerHTML = '<option value="">All Cities</option>';
        axisSelect.innerHTML = '<option value="">All Areas</option>';
        citySelect.disabled = true;
        axisSelect.disabled = true;

        if (stateId) {
            fetch(`/api/locations/cities?state_id=${stateId}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(city => {
                        const option = document.createElement('option');
                        option.value = city.id;
                        option.textContent = city.name;
                        citySelect.appendChild(option);
                    });
                    citySelect.disabled = false;
                });
        }
    });

    citySelect.addEventListener('change', function() {
        const cityId = this.value;
        axisSelect.innerHTML = '<option value="">All Areas</option>';
        axisSelect.disabled = true;

        if (cityId) {
            fetch(`/api/locations/axes?city_id=${cityId}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(axis => {
                        const option = document.createElement('option');
                        option.value = axis.id;
                        option.textContent = axis.name;
                        axisSelect.appendChild(option);
                    });
                    axisSelect.disabled = false;
                });
        }
    });
</script>
