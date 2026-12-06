<?php
/** @var \core\Router $this */
/** @var \app\models\Listing $listing */
/** @var array $leads */
?>

<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <a href="/agent/listings" class="text-sm font-bold text-gray-500 hover:text-brand-900 transition flex items-center gap-1 mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Listings
            </a>
            <h1 class="text-3xl font-bold text-brand-900 mb-2"><?= $listing->title ?></h1>
            <div class="flex items-center gap-4 text-sm">
                <span class="flex items-center gap-1 text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <?= $listing->location ?: $listing->address ?>
                </span>
                <span class="text-brand-500 font-bold uppercase tracking-wider text-sm">
                    <?= $listing->roommate_slots > 0 ? 'Roommates Allowed' : 'No Roommates' ?>
                </span>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="/agent/listings/edit/<?= $listing->uuid ?>" class="bg-gray-100 text-gray-700 px-6 py-3 rounded-[15px] text-sm font-bold hover:bg-brand-900 hover:text-white transition">Edit Details</a>
            <?php if ($listing->status === 'draft'): ?>
                <a href="/agent/listings/pay/<?= $listing->uuid ?>" class="bg-brand-500 text-white px-6 py-3 rounded-[15px] text-sm font-bold hover:bg-brand-900 transition shadow-lg shadow-brand-500/20">Promote Now</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Image Gallery -->
            <div class="space-y-4">
                <div class="bg-gray-100 rounded-[2rem] aspect-video flex items-center justify-center text-gray-300 relative overflow-hidden border border-gray-200 shadow-xl shadow-brand-900/5">
                    <img src="<?= $listing->getThumbnailUrl() ?>" alt="<?= htmlspecialchars($listing->title) ?>" class="w-full h-full object-cover" onerror="this.src='/assets/img/placeholder-house.jpg'">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent flex items-end p-6 lg:p-8">
                        <div>
                            <span class="inline-block bg-white/20 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full mb-2"><?= \app\models\Listing::getPropertyTypes()[$listing->property_type] ?? ucfirst($listing->property_type ?? 'Apartment') ?></span>
                            <h2 class="text-2xl font-bold text-white"><?= htmlspecialchars($listing->title) ?></h2>
                        </div>
                    </div>
                </div>

                <?php $gallery = $listing->getImages(); ?>
                <?php if (!empty($gallery)): ?>
                    <div class="grid grid-cols-4 sm:grid-cols-6 gap-3">
                        <?php foreach ($gallery as $img): ?>
                            <div class="aspect-square rounded-[15px] overflow-hidden border border-gray-100 shadow-sm">
                                <img src="<?= $img->thumbnail_url ?: $img->image_path ?>" class="w-full h-full object-cover" onerror="this.src='/assets/img/placeholder-house.jpg'">
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Details -->
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
                <h3 class="text-xl font-bold text-brand-900 mb-6">Property Description</h3>
                <p class="text-gray-600 leading-relaxed whitespace-pre-line">
                    <?= $listing->description ?: 'No description provided.' ?>
                </p>

                <div class="grid grid-cols-2 md:grid-cols-6 gap-6 mt-10 pt-8 border-t border-gray-50">
                    <div>
                        <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-1">Recurring Payment</p>
                        <p class="text-lg font-bold text-brand-900"><?= \app\models\SystemSetting::get('currency_symbol', '₦') ?><?= number_format($listing->recurring_payment, 2) ?></p>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-1">First Payment</p>
                        <p class="text-lg font-bold text-brand-900"><?= \app\models\SystemSetting::get('currency_symbol', '₦') ?><?= number_format($listing->first_payment, 2) ?></p>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-400 uppercase mb-1">Rooms</p>
                        <p class="text-lg font-bold text-brand-900"><?= $listing->number_of_rooms ?></p>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-400 uppercase mb-1">Kitchen</p>
                        <p class="text-lg font-bold text-brand-900"><?= ucfirst($listing->kitchen_type ?? 'private') ?></p>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-400 uppercase mb-1">Roommates?</p>
                        <p class="text-lg font-bold text-brand-900"><?= $listing->roommate_slots > 0 ? 'Allowed' : 'No' ?></p>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-400 uppercase mb-1">Status</p>
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-bold bg-orange-50 text-orange-600 border border-orange-100 uppercase"><?= $listing->status ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leads Sidebar -->
        <div class="space-y-8">
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-brand-900">Active Leads</h3>
                    <span class="bg-brand-50 text-brand-600 text-sm font-bold px-2 py-1 rounded-full"><?= count($leads) ?> Total</span>
                </div>
                <div class="divide-y divide-gray-50">
                    <?php if (empty($leads)): ?>
                        <div class="p-6 lg:p-12 text-center">
                            <p class="text-gray-400 text-sm italic">No inquiries yet.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($leads as $lead): ?>
                            <div class="p-6 hover:bg-gray-50 transition group">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="w-10 h-10 rounded-full bg-brand-900 flex items-center justify-center text-white font-bold text-sm">
                                        <?= substr($lead->first_name, 0, 1) ?>
                                    </div>
                                    <div>
                                        <p class="font-bold text-brand-900 text-sm"><?= $lead->first_name ?> <?= $lead->last_name ?></p>
                                        <p class="text-sm text-gray-400"><?= date('M d, H:i', strtotime($lead->created_at)) ?></p>
                                    </div>
                                </div>
                                <div class="space-y-2 mb-4">
                                    <p class="text-xs text-gray-600 flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                        <?= $lead->email ?>
                                    </p>
                                    <p class="text-xs text-gray-600 flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                        <?= $lead->phone ?: 'No phone' ?>
                                    </p>
                                </div>
                                <a href="/agent/messages?chat_with=<?= $lead->user_id ?>" class="block w-full py-2 bg-brand-50 text-brand-600 text-center rounded-[15px] text-sm font-bold group-hover:bg-brand-900 group-hover:text-white transition">Send Message</a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Promotion Card -->
            <div class="bg-gradient-to-br from-brand-900 to-brand-500 rounded-[15px] p-6 lg:p-8 text-white">
                <h4 class="text-lg font-bold mb-2">Get More Leads</h4>
                <p class="text-brand-100 text-xs mb-6">Boost your listing to the top of search results and reach 5x more potential tenants.</p>
                <a href="/agent/listings/pay/<?= $listing->uuid ?>" class="inline-block bg-white text-brand-900 px-6 py-2.5 rounded-[15px] text-xs font-bold hover:bg-brand-50 transition">Boost Listing</a>
            </div>
        </div>
    </div>
</div>
