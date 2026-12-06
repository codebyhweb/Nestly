<?php

/** @var \core\Router $this */
/** @var \app\models\Listing $listing */
/** @var \app\models\Agent $agent */
/** @var bool $isSaved */
/** @var bool $hasInterest */
/** @var \app\models\EscrowTransaction|null $escrow */
$this->title = $listing->title;

$vibes = json_decode($listing->lifestyle_prefs ?? '[]', true) ?: [];
?>

<div class="max-w-7xl mx-auto">

    <!-- Payment Warning -->
    <div class="bg-amber-50 border border-amber-100 rounded-[15px] p-4 mb-6 flex gap-3 items-start">
        <div class="w-10 h-10 rounded-[15px] bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
        <div>
            <h4 class="text-sm font-bold text-amber-900 mb-0.5">Stay Safe on Nestly</h4>
            <p class="text-xs text-amber-700 leading-relaxed">Never pay rent or fees directly to an agent outside our platform. Use our **Escrow Protection** to ensure your money is safe until you've verified the apartment.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Left: Details -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Image Gallery & Video -->
            <div class="space-y-4">
                <div class="rounded-[15px] overflow-hidden bg-gray-200 relative group h-72 lg:h-96 shadow-xl shadow-brand-900/5">
                    <?php if ($listing->video_path): ?>
                        <div class="absolute top-4 right-4 z-10">
                            <button onclick="document.getElementById('video-modal').classList.remove('hidden')" class="bg-white/90 backdrop-blur-sm text-brand-900 p-3 rounded-full shadow-lg hover:scale-110 transition active:scale-95 flex items-center gap-2 font-bold text-xs uppercase">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                                Play Tour
                            </button>
                        </div>
                    <?php endif; ?>
                    <img src="<?= $listing->getThumbnailUrl() ?>" alt="<?= htmlspecialchars($listing->title) ?>" class="w-full h-full object-cover" onerror="this.src='/assets/img/placeholder-house.jpg'">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-900/60 to-transparent flex items-end p-6">
                        <div>
                            <span class="inline-block bg-white/20 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full mb-2"><?= \app\models\Listing::getPropertyTypes()[$listing->property_type] ?? ucfirst($listing->property_type ?? 'Apartment') ?></span>
                            <h1 class="text-2xl font-bold text-white leading-tight"><?= htmlspecialchars($listing->title) ?></h1>
                            <p class="text-white/70 text-sm flex items-center gap-1 mt-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                </svg>
                                <?= htmlspecialchars(($listing->axis_name ?? 'Unknown Axis') . ', ' . ($listing->city_name ?? 'Unknown City')) ?>
                            </p>
                        </div>
                    </div>
                </div>

                <?php $gallery = $listing->getImages(); ?>
                <?php if (!empty($gallery)): ?>
                    <div class="grid grid-cols-4 sm:grid-cols-7 gap-3">
                        <?php foreach ($gallery as $img): ?>
                            <button onclick="openGallery('<?= $img->image_path ?>')" class="aspect-square rounded-[15px] overflow-hidden border border-gray-100 hover:border-brand-500 transition shadow-sm">
                                <img src="<?= $img->thumbnail_url ?: $img->image_path ?>" class="w-full h-full object-cover" onerror="this.src='/assets/img/placeholder-house.jpg'">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Video Modal -->
            <?php if ($listing->video_path): ?>
                <div id="video-modal" class="hidden fixed inset-0 z-[100] bg-black/95 backdrop-blur-xl flex items-center justify-center p-4 lg:p-6">
                    <button onclick="document.getElementById('video-modal').classList.add('hidden')" class="absolute top-6 right-6 text-white/60 hover:text-white transition">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <div class="w-full max-w-5xl aspect-video rounded-[15px] overflow-hidden shadow-2xl bg-black">
                        <video src="<?= $listing->video_path ?>" controls class="w-full h-full"></video>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Key Details -->
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold text-brand-900">Apartment Details</h2>
                    <p class="text-2xl font-bold text-brand-500">₦<?= number_format((float)($listing->recurring_payment ?? 0), 0) ?><span class="text-sm text-gray-400 font-normal">/<?= $listing->billing_cycle === 'monthly' ? 'mo' : 'yr' ?></span></p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
                    <div class="bg-gray-50 rounded-[15px] p-4 text-center">
                        <svg class="w-5 h-5 text-brand-500 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <p class="text-xs text-gray-400 font-medium">Bedrooms</p>
                        <p class="font-bold text-brand-900"><?= $listing->number_of_rooms ?></p>
                    </div>
                    <div class="bg-gray-50 rounded-[15px] p-4 text-center">
                        <svg class="w-5 h-5 text-brand-500 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0" />
                        </svg>
                        <p class="text-xs text-gray-400 font-medium">Roommates</p>
                        <p class="font-bold text-brand-900"><?= $listing->roommate_slots > 0 ? 'Yes' : 'No' ?></p>
                    </div>
                    <div class="bg-gray-50 rounded-[15px] p-4 text-center">
                        <svg class="w-5 h-5 text-brand-500 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-xs text-gray-400 font-medium">Furnished</p>
                        <p class="font-bold text-brand-900"><?= $listing->is_furnished ? 'Yes' : 'No' ?></p>
                    </div>
                    <div class="bg-gray-50 rounded-[15px] p-4 text-center">
                        <svg class="w-5 h-5 text-brand-500 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="text-xs text-gray-400 font-medium">Available</p>
                        <p class="font-bold text-brand-900"><?= $listing->available_from ? date('M d', strtotime($listing->available_from)) : 'Now' ?></p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-2 gap-3 text-sm mb-6">
                    <div class="flex items-center gap-2 text-gray-600"><span class="w-2 h-2 bg-brand-500 rounded-full shrink-0"></span>Bathroom: <?= ucfirst($listing->bathroom_type ?? 'private') ?></div>
                    <div class="flex items-center gap-2 text-gray-600"><span class="w-2 h-2 bg-brand-500 rounded-full shrink-0"></span>Kitchen: <?= ucfirst($listing->kitchen_type ?? 'private') ?></div>
                    <div class="flex items-center gap-2 text-gray-600"><span class="w-2 h-2 bg-brand-500 rounded-full shrink-0"></span>Lease: <?= $listing->lease_length ?? '12 Months' ?></div>
                    <div class="flex items-center gap-2 text-gray-600"><span class="w-2 h-2 bg-brand-500 rounded-full shrink-0"></span>Cleanliness: <?= ucfirst($listing->cleanliness ?? 'Standard') ?></div>
                    <div class="flex items-center gap-2 text-gray-600"><span class="w-2 h-2 bg-brand-500 rounded-full shrink-0"></span>Utilities: <?= $listing->utilities_included ? 'Included' : 'Not included' ?></div>
                    <div class="flex items-center gap-2 text-gray-600"><span class="w-2 h-2 bg-brand-500 rounded-full shrink-0"></span>First Payment: ₦<?= number_format((float)($listing->first_payment ?? 0), 0) ?></div>
                </div>

                <?php if ($listing->description): ?>
                    <div class="border-t border-gray-50 pt-5">
                        <h3 class="text-sm font-bold text-brand-900 mb-2">Description</h3>
                        <p class="text-sm text-gray-600 leading-relaxed"><?= nl2br(htmlspecialchars($listing->description)) ?></p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($vibes)): ?>
                    <div class="border-t border-gray-50 pt-5 mt-5">
                        <h3 class="text-sm font-bold text-brand-900 mb-3">House Vibes</h3>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($vibes as $vibe): ?>
                                <span class="bg-brand-50 text-brand-600 text-xs font-bold px-3 py-1.5 rounded-full border border-brand-100"><?= htmlspecialchars($vibe) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right: Agent + Actions -->
        <div class="space-y-6">

            <!-- Quick Info -->
            <div class="bg-brand-900 rounded-[15px] p-6 text-white">
                <h3 class="text-sm font-bold text-white/60 uppercase tracking-wider mb-4">Quick Info</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex justify-between"><span class="text-white/60">Recurring Payment</span><span class="font-bold">₦<?= number_format((float)($listing->recurring_payment ?? 0), 0) ?></span></li>
                    <li class="flex justify-between"><span class="text-white/60">First Payment</span><span class="font-bold">₦<?= number_format((float)($listing->first_payment ?? 0), 0) ?></span></li>
                    <li class="flex justify-between"><span class="text-white/60">Lease Length</span><span class="font-bold"><?= $listing->lease_length ?? '12 Months' ?></span></li>
                    <li class="flex justify-between"><span class="text-white/60">Roommates Allowed</span><span class="font-bold"><?= $listing->roommate_slots > 0 ? 'Yes' : 'No' ?></span></li>
                </ul>
            </div>

            <!-- CTA Actions -->
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 space-y-3">
                <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Take Action</h2>

                <!-- I'm Interested -->
                <?php if ($hasInterest): ?>
                    <div class="w-full flex items-center justify-center gap-2 bg-green-50 border border-green-100 text-green-600 font-bold py-3 rounded-[15px] text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Interest Sent!
                    </div>
                <?php else: ?>
                    <form method="POST" action="/me/listings/interest">
                        <input type="hidden" name="uuid" value="<?= $listing->uuid ?>">
                        <button type="submit" class="w-full flex items-center justify-center gap-2 bg-brand-600 text-white font-bold py-3 rounded-[15px] hover:bg-brand-700 transition text-sm shadow-lg shadow-brand-600/20">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            I'm Interested
                        </button>
                    </form>
                <?php endif; ?>

                <!-- Escrow Inspection Fee -->
                <?php if ($escrow): ?>
                    <a href="/me/escrow" class="w-full flex items-center justify-center gap-2 bg-blue-50 border border-blue-100 text-blue-600 font-bold py-3 rounded-[15px] text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        Escrow: <?= ucfirst($escrow->status) ?>
                    </a>
                <?php else: ?>
                    <button type="button" onclick="openEscrowModal()" class="w-full flex items-center justify-center gap-2 bg-brand-50 border border-brand-100 text-brand-600 font-bold py-3 rounded-[15px] hover:bg-brand-900 hover:text-white transition text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Pay Inspection Fee
                    </button>
                <?php endif; ?>

                <!-- Save -->
                <form method="POST" action="/me/listings/save">
                    <input type="hidden" name="uuid" value="<?= $listing->uuid ?>">
                    <button type="submit" class="w-full flex items-center justify-center gap-2 <?= $isSaved ? 'bg-red-50 border border-red-100 text-red-500' : 'bg-gray-50 border border-gray-100 text-gray-600 hover:border-brand-500' ?> font-bold py-3 rounded-[15px] transition text-sm">
                        <svg class="w-4 h-4" fill="<?= $isSaved ? 'currentColor' : 'none' ?>" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        <?= $isSaved ? 'Remove from Saved' : 'Save Listing' ?>
                    </button>
                </form>

                <!-- Report Button -->
                <button type="button" onclick="openReportModal(<?= $listing->id ?>, 'listing')" class="bg-danger-50 w-full flex items-center justify-center gap-2 text-gray-400 hover:text-red-500 transition text-xs font-bold pt-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    Report this listing
                </button>
            </div>

            <!-- Agent Card -->
            <?php if ($agent): ?>
                <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
                    <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Listed By</h2>
                    <div class="flex items-center gap-4 mb-4">
                        <?php if ($agent->profile_image): ?>
                            <img src="<?= $agent->getAvatar() ?>" alt="<?= $agent->getDisplayName() ?>" class="w-14 h-14 rounded-full object-cover border-2 border-brand-100">
                        <?php else: ?>
                            <div class="w-14 h-14 rounded-full border-2 border-brand-100 bg-brand-500 flex items-center justify-center text-white font-bold text-lg">
                                <?= $agent->getInitials() ?>
                            </div>
                        <?php endif; ?>
                        <div>
                            <p class="font-bold text-brand-900 flex items-center gap-1.5">
                                <?= $agent->first_name . ' ' . $agent->last_name ?>
                                <?php if ($agent->is_verified): ?>
                                    <svg class="w-4 h-4 text-brand-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                <?php endif; ?>
                            </p>
                            <p class="text-xs text-brand-500 font-bold"><?= $agent->business_name ?: $agent->company_name ?></p>
                        </div>
                    </div>
                    <?php if ($agent->bio): ?>
                        <p class="text-xs text-gray-500 leading-relaxed mb-4"><?= htmlspecialchars($agent->bio) ?></p>
                    <?php endif; ?>
                    <!-- Chat Agent -->
                    <form method="POST" action="/me/listings/chat">
                        <input type="hidden" name="uuid" value="<?= $listing->uuid ?>">
                        <button type="submit" class="w-full flex items-center justify-center gap-2 bg-brand-50 border border-brand-100 text-brand-600 font-bold py-3 rounded-[15px] hover:bg-brand-600 hover:text-white transition text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            Chat with Agent
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- Escrow Pay Modal -->
<div id="escrow-pay-modal" class="fixed inset-0 bg-brand-900/60 backdrop-blur-sm z-[100] hidden items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] w-full max-w-md overflow-hidden shadow-2xl transform transition-all duration-300 scale-95 opacity-0" id="escrow-modal-content">
        <div class="p-6 lg:p-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-xl font-bold text-brand-900">Escrow Protection</h3>
                    <p class="text-xs text-gray-400 font-medium">Safe & Secure Inspection</p>
                </div>
                <button onclick="closeEscrowModal()" class="text-gray-400 hover:text-brand-900 p-2 hover:bg-gray-50 rounded-[15px] transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="mb-8">
                <div class="flex items-center justify-between p-5 bg-brand-50 rounded-[15px] mb-6">
                    <div>
                        <p class="text-[10px] font-bold text-brand-400 uppercase tracking-widest mb-1">Inspection Fee</p>
                        <p class="text-2xl font-black text-brand-600">₦3,000.00</p>
                    </div>
                    <div class="w-12 h-12 bg-white rounded-[15px] flex items-center justify-center shadow-sm">
                        <svg class="w-6 h-6 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex gap-4">
                        <div class="w-6 h-6 bg-green-50 text-green-500 rounded-full flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-700">100% Secure</p>
                            <p class="text-[10px] text-gray-400 leading-relaxed">Money is held by Nestly and only released after your confirmation.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-6 h-6 bg-green-50 text-green-500 rounded-full flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-700">Refundable</p>
                            <p class="text-[10px] text-gray-400 leading-relaxed">Full refund if the agent fails to show up or the listing is fake.</p>
                        </div>
                    </div>
                </div>
            </div>

            <form action="/me/escrow/pay" method="POST" class="space-y-3">
                <input type="hidden" name="listing_uuid" value="<?= $listing->uuid ?>">
                <button type="submit" class="w-full py-4 bg-brand-900 text-white rounded-[15px] font-bold hover:bg-brand-500 transition shadow-xl shadow-brand-500/20">
                    Pay ₦3,000 & Secure Visit
                </button>
                <button type="button" onclick="closeEscrowModal()" class="w-full py-4 bg-gray-50 text-gray-400 rounded-[15px] font-bold hover:bg-gray-100 transition text-sm">
                    Maybe Later
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function openEscrowModal() {
        const modal = document.getElementById('escrow-pay-modal');
        const content = document.getElementById('escrow-modal-content');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeEscrowModal() {
        const modal = document.getElementById('escrow-pay-modal');
        const content = document.getElementById('escrow-modal-content');
        content.classList.replace('scale-100', 'scale-95');
        content.classList.replace('opacity-100', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }

    function openGallery(path) {
        window.open(path, '_blank');
    }
</script>