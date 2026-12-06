<?php
/** @var $this \core\View */
/** @var $listings \app\models\Listing[] */
$this->title = 'Saved Listings';
?>


    <!-- Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-brand-900 mb-1">Saved Listings</h1>
            <p class="text-gray-500 text-sm">Your bookmarked apartments, all in one place.</p>
        </div>
        <a href="/me/listings" class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-600 text-white text-sm font-bold rounded-[15px] hover:bg-brand-700 transition shadow-sm shadow-brand-600/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            Browse More
        </a>
    </div>

    <?php if (empty($listings)): ?>
        <div class="text-center py-24">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-5">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </div>
            <p class="text-gray-500 font-bold text-lg mb-1">No saved listings yet</p>
            <p class="text-gray-400 text-sm mb-6">Tap the heart icon on any listing to save it here.</p>
            <a href="/me/listings" class="inline-flex items-center gap-2 px-6 py-3 bg-brand-600 text-white font-bold rounded-[15px] hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">
                Start Browsing
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
            <?php foreach ($listings as $listing): ?>
                <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm hover:shadow-xl transition group flex flex-col overflow-hidden">
                    <!-- Image -->
                    <div class="relative h-48 overflow-hidden bg-gray-100 shrink-0">
                        <img src="/assets/images/properties/apartment-1.png" alt="<?= htmlspecialchars($listing->title) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute top-3 left-3">
                            <span class="bg-white/90 backdrop-blur-sm text-brand-900 text-xs font-bold px-2.5 py-1 rounded-full"><?= ucfirst($listing->property_type ?? 'Apartment') ?></span>
                        </div>
                        <!-- Remove bookmark -->
                        <form method="POST" action="/me/listings/save" class="absolute top-3 right-3">
                            <input type="hidden" name="uuid" value="<?= $listing->uuid ?>">
                            <button type="submit" title="Remove from saved" class="w-9 h-9 rounded-full bg-red-500 text-white flex items-center justify-center shadow-sm transition hover:bg-red-600">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </button>
                        </form>
                    </div>

                    <!-- Body -->
                    <div class="p-5 flex flex-col flex-1">
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="font-bold text-brand-900 text-base leading-tight truncate pr-2"><?= htmlspecialchars($listing->title) ?></h3>
                            <p class="text-brand-500 font-bold text-sm shrink-0">₦<?= number_format($listing->recurring_payment, 0) ?><span class="text-gray-400 text-xs font-normal">/<?= $listing->billing_cycle === 'monthly' ? 'mo' : 'yr' ?></span></p>
                        </div>
                        <p class="text-xs text-gray-500 mb-3 flex items-center gap-1 truncate">
                            <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            <?= htmlspecialchars($listing->address) ?>
                        </p>
                        <div class="flex items-center gap-3 text-xs text-gray-500 border-t border-gray-50 pt-3 mt-auto">
                            <span><?= $listing->number_of_rooms ?> bed<?= $listing->number_of_rooms > 1 ? 's' : '' ?></span>
                            <span>•</span>
                            <span><?= $listing->is_furnished ? 'Furnished' : 'Unfurnished' ?></span>
                            <a href="/me/listings/view/<?= $listing->uuid ?>" class="ml-auto inline-flex items-center gap-1 text-brand-500 font-bold hover:text-brand-900 transition">
                                View <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>


