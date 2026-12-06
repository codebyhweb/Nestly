<?php

/** @var \core\Router $this */
/** @var \app\models\Listing $listing */
/** @var \app\models\LocationState[] $states */
?>

<div class="max-w-full">
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-brand-900 mb-2">Edit Listing</h1>
        <p class="text-gray-500 text-sm">Update your property details and adjust availability.</p>
    </div>

    <form action="/agent/listings/edit/<?= $listing->uuid ?>" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Main Form Content (Col 8) -->
        <div class="lg:col-span-8 space-y-8">

            <!-- The Space -->
            <div class="bg-white p-6 md:p-6 rounded-[15px] border border-gray-100 shadow-sm">
                <h2 class="text-xl font-bold text-brand-900 mb-6 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-[15px] bg-brand-50 text-brand-600 flex items-center justify-center text-xs font-bold">01</span>
                    The Space
                </h2>

                <div class="space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-brand-900 mb-1.5">Property Type</label>
                            <select name="property_type" class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 outline-none transition text-brand-900 bg-white cursor-pointer appearance-none">
                                <?php foreach (\app\models\Listing::getPropertyTypes() as $value => $label): ?>
                                    <option value="<?= $value ?>" <?= $listing->property_type === $value ? 'selected' : '' ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-brand-900 mb-1.5">Bathroom</label>
                            <select name="bathroom_type" class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 outline-none transition text-brand-900 bg-white cursor-pointer appearance-none">
                                <option value="private" <?= $listing->bathroom_type === 'private' ? 'selected' : '' ?>>Private</option>
                                <option value="shared" <?= $listing->bathroom_type === 'shared' ? 'selected' : '' ?>>Shared</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-brand-900 mb-3">Is the room furnished?</label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="relative flex cursor-pointer rounded-[15px] border bg-white p-4 shadow-sm focus:outline-none border-gray-200 hover:border-brand-500 transition group text-center justify-center">
                                <input type="radio" name="is_furnished" value="1" class="peer sr-only" <?= $listing->is_furnished ? 'checked' : '' ?>>
                                <span class="font-bold text-brand-900">Yes, Furnished</span>
                                <div class="absolute inset-0 rounded-[15px] border-2 border-transparent peer-checked:border-brand-500 peer-checked:bg-brand-50/50 pointer-events-none transition"></div>
                            </label>
                            <label class="relative flex cursor-pointer rounded-[15px] border bg-white p-4 shadow-sm focus:outline-none border-gray-200 hover:border-brand-500 transition group text-center justify-center">
                                <input type="radio" name="is_furnished" value="0" class="peer sr-only" <?= !$listing->is_furnished ? 'checked' : '' ?>>
                                <span class="font-bold text-brand-900">No, Unfurnished</span>
                                <div class="absolute inset-0 rounded-[15px] border-2 border-transparent peer-checked:border-brand-500 peer-checked:bg-brand-50/50 pointer-events-none transition"></div>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-brand-900 mb-1.5">Kitchen</label>
                            <select name="kitchen_type" class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 outline-none transition text-brand-900 bg-white cursor-pointer appearance-none">
                                <option value="private" <?= ($listing->kitchen_type ?? 'private') === 'private' ? 'selected' : '' ?>>Private</option>
                                <option value="shared" <?= ($listing->kitchen_type ?? '') === 'shared' ? 'selected' : '' ?>>Shared</option>
                                <option value="none" <?= ($listing->kitchen_type ?? '') === 'none' ? 'selected' : '' ?>>No Kitchen</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-brand-900 mb-1.5">Roommates Allowed?</label>
                            <select name="roommate_slots" class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 outline-none transition text-brand-900 bg-white cursor-pointer appearance-none">
                                <option value="0" <?= $listing->roommate_slots == 0 ? 'selected' : '' ?>>No, Roommates Not Allowed</option>
                                <option value="1" <?= $listing->roommate_slots > 0 ? 'selected' : '' ?>>Yes, Roommates Allowed</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-brand-900 mb-1.5">Total Bedrooms</label>
                            <input type="number" name="number_of_rooms" value="<?= $listing->number_of_rooms ?>" class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 outline-none transition text-brand-900 bg-white">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cost & Dates -->
            <div class="bg-white p-6 md:p-6 rounded-[15px] border border-gray-100 shadow-sm">
                <h2 class="text-xl font-bold text-brand-900 mb-6 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-[15px] bg-brand-50 text-brand-600 flex items-center justify-center text-xs font-bold">02</span>
                    Pricing & Terms
                </h2>

                <div class="space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-brand-900 mb-1.5">Recurring Payment (₦)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 font-bold">₦</span>
                                <input type="number" name="recurring_payment" value="<?= $listing->recurring_payment ?>" class="w-full pl-8 pr-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 outline-none transition text-brand-900 bg-white font-bold">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-brand-900 mb-1.5">Billing Cycle</label>
                            <select name="billing_cycle" class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 outline-none transition text-brand-900 bg-white cursor-pointer appearance-none">
                                <option value="yearly" <?= $listing->billing_cycle === 'yearly' ? 'selected' : '' ?>>Yearly</option>
                                <option value="monthly" <?= $listing->billing_cycle === 'monthly' ? 'selected' : '' ?>>Monthly</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-brand-900 mb-1.5">First Payment (₦)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 font-bold">₦</span>
                                <input type="number" name="first_payment" value="<?= $listing->first_payment ?>" class="w-full pl-8 pr-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 outline-none transition text-brand-900 bg-white font-bold">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-brand-900 mb-1.5">Available From</label>
                            <input type="date" name="available_from" value="<?= $listing->available_from ?>" class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 outline-none transition text-brand-900 bg-white cursor-pointer font-medium">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-brand-900 mb-1.5">Lease Length</label>
                            <select name="lease_length" class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 outline-none transition text-brand-900 bg-white cursor-pointer appearance-none">
                                <option value="Month-to-month" <?= $listing->lease_length === 'Month-to-month' ? 'selected' : '' ?>>Month-to-month</option>
                                <option value="6 Months" <?= $listing->lease_length === '6 Months' ? 'selected' : '' ?>>6 Months</option>
                                <option value="12 Months" <?= $listing->lease_length === '12 Months' ? 'selected' : '' ?>>12 Months</option>
                                <option value="Sublet" <?= $listing->lease_length === 'Sublet' ? 'selected' : '' ?>>Sublet (Temporary)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white p-6 md:p-6 rounded-[15px] border border-gray-100 shadow-sm">
                <h2 class="text-xl font-bold text-brand-900 mb-6 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-[15px] bg-brand-50 text-brand-600 flex items-center justify-center text-xs font-bold">03</span>
                    Property Details
                </h2>

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-brand-900 mb-1.5">Listing Title</label>
                        <input type="text" name="title" value="<?= $listing->title ?>" class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 outline-none transition text-brand-900 bg-white">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-brand-900 mb-1.5">State</label>
                            <select name="state_id" id="state_id" required class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 outline-none transition text-brand-900 bg-white">
                                <option value="">Select State</option>
                                <?php foreach ($states as $state): ?>
                                    <option value="<?= $state->id ?>" <?= $listing->state_id == $state->id ? 'selected' : '' ?>><?= htmlspecialchars($state->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-brand-900 mb-1.5">City</label>
                            <select name="city_id" id="city_id" required class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 outline-none transition text-brand-900 bg-white" <?= !$listing->city_id ? 'disabled' : '' ?>>
                                <option value="">Select City</option>
                                <?php if ($listing->city_id):
                                    $city = $listing->getCity();
                                ?>
                                    <option value="<?= $city->id ?>" selected><?= htmlspecialchars($city->name) ?></option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-brand-900 mb-1.5">Axis / Neighborhood</label>
                            <select name="axis_id" id="axis_id" required class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 outline-none transition text-brand-900 bg-white" <?= !$listing->axis_id ? 'disabled' : '' ?>>
                                <option value="">Select Axis</option>
                                <?php if ($listing->axis_id):
                                    $axis = $listing->getAxis();
                                ?>
                                    <option value="<?= $axis->id ?>" selected><?= htmlspecialchars($axis->name) ?></option>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-brand-900 mb-1.5">Full Address</label>
                        <input type="text" name="address" value="<?= $listing->address ?>" class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 outline-none transition text-brand-900 bg-white">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-brand-900 mb-1.5">Public Description</label>
                        <textarea name="description" rows="5" class="w-full px-5 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 outline-none transition text-brand-900 bg-white resize-none"><?= $listing->description ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Content (Col 4) -->
        <div class="lg:col-span-4 space-y-8">

            <!-- Roommate Preferences -->
            <div class="bg-brand-900 p-6 md:p-6 rounded-[15px] shadow-lg text-white">
                <div class="flex items-center gap-3 mb-4">
                    <svg class="w-6 h-6 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <h2 class="text-lg font-bold">Preferences</h2>
                </div>

                <div class="space-y-8">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-brand-200 mb-3">Cleanliness</label>
                        <div class="grid grid-cols-1 gap-2">
                            <label class="relative flex cursor-pointer rounded-[15px] border border-white/10 bg-white/5 p-3 hover:bg-white/10 transition group">
                                <input type="radio" name="cleanliness" value="relaxed" class="peer sr-only" <?= $listing->cleanliness === 'relaxed' ? 'checked' : '' ?>>
                                <span class="font-semibold text-sm">Relaxed / Chill</span>
                                <div class="absolute inset-0 rounded-[15px] border-2 border-transparent peer-checked:border-brand-500 peer-checked:bg-brand-500/20 pointer-events-none transition"></div>
                            </label>
                            <label class="relative flex cursor-pointer rounded-[15px] border border-white/10 bg-white/5 p-3 hover:bg-white/10 transition group">
                                <input type="radio" name="cleanliness" value="standard" class="peer sr-only" <?= $listing->cleanliness === 'standard' ? 'checked' : '' ?>>
                                <span class="font-semibold text-sm">Standard Clean</span>
                                <div class="absolute inset-0 rounded-[15px] border-2 border-transparent peer-checked:border-brand-500 peer-checked:bg-brand-500/20 pointer-events-none transition"></div>
                            </label>
                            <label class="relative flex cursor-pointer rounded-[15px] border border-white/10 bg-white/5 p-3 hover:bg-white/10 transition group">
                                <input type="radio" name="cleanliness" value="spotless" class="peer sr-only" <?= $listing->cleanliness === 'spotless' ? 'checked' : '' ?>>
                                <span class="font-semibold text-sm">Spotless</span>
                                <div class="absolute inset-0 rounded-[15px] border-2 border-transparent peer-checked:border-brand-500 peer-checked:bg-brand-500/20 pointer-events-none transition"></div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-brand-200 mb-3">House Vibe</label>
                        <?php $vibes = json_decode($listing->lifestyle_prefs ?: '[]', true); ?>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="flex flex-col items-center text-center p-3 border border-white/10 rounded-[15px] cursor-pointer hover:bg-white/5 transition group has-[:checked]:border-brand-500 has-[:checked]:bg-brand-500/20">
                                <input type="checkbox" name="vibe[]" value="quiet" class="sr-only" <?= in_array('quiet', $vibes) ? 'checked' : '' ?>>
                                <svg class="w-6 h-6 mb-2 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path>
                                </svg>
                                <span class="text-sm font-bold uppercase tracking-tighter">Quiet</span>
                            </label>
                            <label class="flex flex-col items-center text-center p-3 border border-white/10 rounded-[15px] cursor-pointer hover:bg-white/5 transition group has-[:checked]:border-brand-500 has-[:checked]:bg-brand-500/20">
                                <input type="checkbox" name="vibe[]" value="social" class="sr-only" <?= in_array('social', $vibes) ? 'checked' : '' ?>>
                                <svg class="w-6 h-6 mb-2 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-sm font-bold uppercase tracking-tighter">Social</span>
                            </label>
                            <label class="flex flex-col items-center text-center p-3 border border-white/10 rounded-[15px] cursor-pointer hover:bg-white/5 transition group has-[:checked]:border-brand-500 has-[:checked]:bg-brand-500/20">
                                <input type="checkbox" name="vibe[]" value="wfh" class="sr-only" <?= in_array('wfh', $vibes) ? 'checked' : '' ?>>
                                <svg class="w-6 h-6 mb-2 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-sm font-bold uppercase tracking-tighter">WFH</span>
                            </label>
                            <label class="flex flex-col items-center text-center p-3 border border-white/10 rounded-[15px] cursor-pointer hover:bg-white/5 transition group has-[:checked]:border-brand-500 has-[:checked]:bg-brand-500/20">
                                <input type="checkbox" name="vibe[]" value="pets" class="sr-only" <?= in_array('pets', $vibes) ? 'checked' : '' ?>>
                                <svg class="w-6 h-6 mb-2 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                <span class="text-sm font-bold uppercase tracking-tighter">Pets</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Media Upload Section -->
            <div class="bg-white p-6 md:p-6 rounded-[15px] border border-gray-100 shadow-sm">
                <h2 class="text-xl font-bold text-brand-900 mb-6 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-[15px] bg-brand-50 text-brand-600 flex items-center justify-center text-xs font-bold">04</span>
                    Media & Gallery
                </h2>

                <div class="space-y-8">
                    <!-- Featured Image -->
                    <div>
                        <label class="block text-sm font-semibold text-brand-900 mb-3">Featured Image (Main Thumbnail)</label>
                        <div id="featured-preview" class="<?= $listing->featured_image ? '' : 'hidden' ?> mb-4 relative aspect-video rounded-[15px] overflow-hidden border border-gray-200">
                            <img src="<?= $listing->featured_image ?>" class="w-full h-full object-cover">
                            <button type="button" onclick="removeFeatured()" class="absolute top-2 right-2 p-2 bg-red-500 text-white rounded-full hover:bg-red-600 transition shadow-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        <div id="featured-dropzone" class="<?= $listing->featured_image ? 'hidden' : '' ?> w-full border-2 border-dashed border-gray-200 rounded-[15px] bg-gray-50 p-6 lg:p-8 text-center hover:border-brand-500 transition cursor-pointer relative">
                            <input type="file" id="featured-input" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer">
                            <div class="space-y-2">
                                <div class="w-12 h-12 bg-brand-50 text-brand-600 rounded-full flex items-center justify-center mx-auto">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <p class="text-sm font-bold text-brand-900">Click to upload featured image</p>
                                <p class="text-xs text-gray-400">PNG, JPG or WEBP (Max 5MB)</p>
                            </div>
                            <div id="featured-progress" class="hidden absolute inset-0 bg-white/80 backdrop-blur-sm flex flex-col items-center justify-center p-6 rounded-[15px]">
                                <div class="w-full bg-gray-100 h-2 rounded-full mb-2 overflow-hidden">
                                    <div id="featured-bar" class="bg-brand-500 h-full w-0 transition-all duration-300"></div>
                                </div>
                                <p class="text-xs font-bold text-brand-900">Uploading... <span id="featured-percent">0%</span></p>
                            </div>
                        </div>
                        <input type="hidden" name="featured_image" id="featured_image_url" value="<?= htmlspecialchars(json_encode(['url' => $listing->featured_image, 'thumbnail' => $listing->featured_thumbnail])) ?>">
                    </div>

                    <!-- Gallery Images -->
                    <?php $gallery = $listing->getImages(); ?>
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <label class="block text-sm font-semibold text-brand-900">Property Gallery (Max 7 photos)</label>
                            <span id="gallery-count" class="text-xs font-bold text-gray-400"><?= count($gallery) ?> / 7</span>
                        </div>
                        <div id="gallery-previews" class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                            <?php foreach ($gallery as $img): ?>
                                <?php $id = 'gallery-item-' . $img->id; ?>
                                <div id="<?= $id ?>" class="relative aspect-square rounded-[15px] overflow-hidden border border-gray-100 bg-gray-50 group">
                                    <img src="<?= $img->image_path ?>" class="w-full h-full object-cover">
                                    <button type="button" onclick="removeGalleryItem('<?= $id ?>')" class="absolute top-1 right-1 p-1 bg-red-500 text-white rounded-full opacity-0 group-hover:opacity-100 transition z-20">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div id="gallery-dropzone" class="<?= count($gallery) >= 7 ? 'hidden' : '' ?> w-full border-2 border-dashed border-gray-200 rounded-[15px] bg-gray-50 p-6 text-center hover:border-brand-500 transition cursor-pointer relative">
                            <input type="file" id="gallery-input" accept="image/*" multiple class="absolute inset-0 opacity-0 cursor-pointer">
                            <div class="flex items-center justify-center gap-3">
                                <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                <p class="text-sm font-bold text-brand-900">Add Gallery Images</p>
                            </div>
                        </div>
                        <div id="gallery-hidden-inputs">
                            <?php foreach ($gallery as $img): ?>
                                <input type="hidden" name="gallery[]" value="<?= htmlspecialchars(json_encode(['url' => $img->image_path, 'thumbnail' => $img->thumbnail_url])) ?>" id="input-gallery-item-<?= $img->id ?>">
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Video Upload -->
                    <div>
                        <label class="block text-sm font-semibold text-brand-900 mb-3">Property Video (Optional)</label>
                        <div id="video-preview" class="<?= $listing->video_path ? '' : 'hidden' ?> mb-4 relative aspect-video rounded-[15px] overflow-hidden border border-gray-200 bg-black">
                            <video src="<?= $listing->video_path ?>" controls class="w-full h-full"></video>
                            <button type="button" onclick="removeVideo()" class="absolute top-2 right-2 p-2 bg-red-500 text-white rounded-full hover:bg-red-600 transition shadow-lg z-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        <div id="video-dropzone" class="<?= $listing->video_path ? 'hidden' : '' ?> w-full border-2 border-dashed border-gray-200 rounded-[15px] bg-gray-50 p-6 lg:p-8 text-center hover:border-brand-500 transition cursor-pointer relative">
                            <input type="file" id="video-input" accept="video/*" class="absolute inset-0 opacity-0 cursor-pointer">
                            <div class="space-y-2">
                                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <p class="text-sm font-bold text-brand-900">Upload property tour video</p>
                                <p class="text-xs text-gray-400">MP4, MOV (Max 50MB)</p>
                            </div>
                            <div id="video-progress" class="hidden absolute inset-0 bg-white/80 backdrop-blur-sm flex flex-col items-center justify-center p-6 rounded-[15px]">
                                <div class="w-full bg-gray-100 h-2 rounded-full mb-2 overflow-hidden">
                                    <div id="video-bar" class="bg-blue-500 h-full w-0 transition-all duration-300"></div>
                                </div>
                                <p class="text-xs font-bold text-brand-900">Uploading video... <span id="video-percent">0%</span></p>
                            </div>
                        </div>
                        <input type="hidden" name="video_path" id="video_url" value="<?= $listing->video_path ?>">
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-4 bg-brand-900 text-white rounded-[15px] font-bold hover:bg-brand-500 transition shadow-xl shadow-brand-500/20">
                Save Changes
            </button>
        </div>
    </form>
</div>

<script>
    const stateSelect = document.getElementById('state_id');
    const citySelect = document.getElementById('city_id');
    const axisSelect = document.getElementById('axis_id');

    // Initial load for edit page
    window.addEventListener('load', () => {
        if (stateSelect.value && !citySelect.options.length > 1) {
            loadCities(stateSelect.value, <?= $listing->city_id ?: 'null' ?>);
        }
        if (citySelect.value && !axisSelect.options.length > 1) {
            loadAxes(citySelect.value, <?= $listing->axis_id ?: 'null' ?>);
        }
    });

    stateSelect.addEventListener('change', function() {
        loadCities(this.value);
    });

    citySelect.addEventListener('change', function() {
        loadAxes(this.value);
    });

    function loadCities(stateId, selectedId = null) {
        citySelect.innerHTML = '<option value="">Select City</option>';
        axisSelect.innerHTML = '<option value="">Select Axis</option>';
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
                        if (selectedId && city.id == selectedId) option.selected = true;
                        citySelect.appendChild(option);
                    });
                    citySelect.disabled = false;
                    if (selectedId) loadAxes(selectedId, <?= $listing->axis_id ?: 'null' ?>);
                });
        }
    }

    function loadAxes(cityId, selectedId = null) {
        axisSelect.innerHTML = '<option value="">Select Axis</option>';
        axisSelect.disabled = true;

        if (cityId) {
            fetch(`/api/locations/axes?city_id=${cityId}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(axis => {
                        const option = document.createElement('option');
                        option.value = axis.id;
                        option.textContent = axis.name;
                        if (selectedId && axis.id == selectedId) option.selected = true;
                        axisSelect.appendChild(option);
                    });
                    axisSelect.disabled = false;
                });
        }
    }
</script>

<script>
    // Media Upload Logic
    const featuredInput = document.getElementById('featured-input');
    const galleryInput = document.getElementById('gallery-input');
    const videoInput = document.getElementById('video-input');

    function uploadFile(file, type, onProgress, onSuccess, onError) {
        const formData = new FormData();
        formData.append('file', file);

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '/agent/listings/upload', true);

        xhr.upload.onprogress = (e) => {
            if (e.lengthComputable) {
                const percent = Math.round((e.loaded / e.total) * 100);
                onProgress(percent);
            }
        };

        xhr.onload = () => {
            if (xhr.status === 200) {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    onSuccess(response.files[0]);
                } else {
                    onError(response.error);
                }
            } else {
                onError('Upload failed');
            }
        };

        xhr.send(formData);
    }

    // Featured Image
    featuredInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;

        const progressDiv = document.getElementById('featured-progress');
        const progressBar = document.getElementById('featured-bar');
        const percentText = document.getElementById('featured-percent');

        progressDiv.classList.remove('hidden');

        uploadFile(file, 'featured',
            (percent) => {
                progressBar.style.width = percent + '%';
                percentText.textContent = percent + '%';
            },
            (uploadedFile) => {
                progressDiv.classList.add('hidden');
                document.getElementById('featured-dropzone').classList.add('hidden');
                const preview = document.getElementById('featured-preview');
                preview.classList.remove('hidden');
                preview.querySelector('img').src = uploadedFile.thumbnailLink || uploadedFile.webViewLink;
                document.getElementById('featured_image_url').value = JSON.stringify({
                    url: uploadedFile.webViewLink,
                    thumbnail: uploadedFile.thumbnailLink
                });
            },
            (error) => {
                showError(error);
                progressDiv.classList.add('hidden');
            }
        );
    });

    function removeFeatured() {
        document.getElementById('featured-preview').classList.add('hidden');
        document.getElementById('featured-dropzone').classList.remove('hidden');
        document.getElementById('featured_image_url').value = '';
        featuredInput.value = '';
    }

    // Gallery
    let galleryCount = <?= count($gallery) ?>;
    galleryInput.addEventListener('change', (e) => {
        const files = Array.from(e.target.files);
        files.forEach(file => {
            if (galleryCount >= 7) return;

            const previewId = 'gallery-item-' + Date.now() + Math.random();
            const previewHtml = `
                <div id="${previewId}" class="relative aspect-square rounded-[15px] overflow-hidden border border-gray-100 bg-gray-50 group">
                    <div class="absolute inset-0 flex flex-col items-center justify-center p-4 bg-white/80 backdrop-blur-sm z-10 transition-opacity">
                        <div class="w-full bg-gray-100 h-1 rounded-full mb-1 overflow-hidden">
                            <div class="progress-bar bg-brand-500 h-full w-0 transition-all duration-300"></div>
                        </div>
                        <p class="text-[10px] font-bold text-brand-900">Uploading...</p>
                    </div>
                    <img src="" class="w-full h-full object-cover hidden">
                    <button type="button" onclick="removeGalleryItem('${previewId}')" class="absolute top-1 right-1 p-1 bg-red-500 text-white rounded-full opacity-0 group-hover:opacity-100 transition z-20">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            `;
            document.getElementById('gallery-previews').insertAdjacentHTML('beforeend', previewHtml);
            const item = document.getElementById(previewId);

            uploadFile(file, 'gallery',
                (percent) => {
                    item.querySelector('.progress-bar').style.width = percent + '%';
                },
                (uploadedFile) => {
                    item.querySelector('div').classList.add('hidden');
                    const img = item.querySelector('img');
                    img.src = uploadedFile.thumbnailLink || uploadedFile.webViewLink;
                    img.classList.remove('hidden');

                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'gallery[]';
                    hiddenInput.value = JSON.stringify({
                        url: uploadedFile.webViewLink,
                        thumbnail: uploadedFile.thumbnailLink
                    });
                    hiddenInput.id = 'input-' + previewId;
                    document.getElementById('gallery-hidden-inputs').appendChild(hiddenInput);

                    galleryCount++;
                    document.getElementById('gallery-count').textContent = galleryCount + ' / 7';
                    if (galleryCount >= 7) document.getElementById('gallery-dropzone').classList.add('hidden');
                },
                (error) => {
                    showError(error);
                    item.remove();
                }
            );
        });
    });

    function removeGalleryItem(id) {
        document.getElementById(id).remove();
        document.getElementById('input-' + id).remove();
        galleryCount--;
        document.getElementById('gallery-count').textContent = galleryCount + ' / 7';
        document.getElementById('gallery-dropzone').classList.remove('hidden');
    }

    // Video
    videoInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;

        const progressDiv = document.getElementById('video-progress');
        const progressBar = document.getElementById('video-bar');
        const percentText = document.getElementById('video-percent');

        progressDiv.classList.remove('hidden');

        uploadFile(file, 'video',
            (percent) => {
                progressBar.style.width = percent + '%';
                percentText.textContent = percent + '%';
            },
            (uploadedFile) => {
                progressDiv.classList.add('hidden');
                document.getElementById('video-dropzone').classList.add('hidden');
                const preview = document.getElementById('video-preview');
                preview.classList.remove('hidden');
                preview.querySelector('video').src = uploadedFile.webViewLink;
                document.getElementById('video_url').value = uploadedFile.webViewLink;
            },
            (error) => {
                showError(error);
                progressDiv.classList.add('hidden');
            }
        );
    });

    function removeVideo() {
        document.getElementById('video-preview').classList.add('hidden');
        document.getElementById('video-dropzone').classList.remove('hidden');
        document.getElementById('video_url').value = '';
        videoInput.value = '';
    }
</script>