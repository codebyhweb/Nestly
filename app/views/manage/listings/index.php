<?php
/** @var $this \core\View */
/** @var $listings \app\models\Listing[] */
/** @var $status string */
$this->title = 'Listing Moderation';
?>


        <header class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="flex items-center gap-4 mb-2">
                    <span class="px-3 py-1 bg-dark text-white text-[10px] font-bold rounded-full uppercase tracking-widest">Listing Moderation</span>
                </div>
                <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Property Oversight</h1>
                <p class="text-dark-muted font-medium">Verify and moderate property listings before they go live.</p>
            </div>
            
            <div class="flex gap-2">
                <a href="/manage/listings" class="px-5 py-3 <?= !$status ? 'bg-brand-900 text-white' : 'bg-white text-gray-500' ?> rounded-[15px] text-xs font-bold transition shadow-sm border border-transparent">All</a>
                <a href="/manage/listings?status=pending" class="px-5 py-3 <?= $status === 'pending' ? 'bg-orange-500 text-white' : 'bg-white text-gray-500' ?> rounded-[15px] text-xs font-bold transition shadow-sm border border-transparent">Pending</a>
                <a href="/manage/listings?status=active" class="px-5 py-3 <?= $status === 'active' ? 'bg-green-600 text-white' : 'bg-white text-gray-500' ?> rounded-[15px] text-xs font-bold transition shadow-sm border border-transparent">Live</a>
                <a href="/manage/listings?status=rejected" class="px-5 py-3 <?= $status === 'rejected' ? 'bg-red-600 text-white' : 'bg-white text-gray-500' ?> rounded-[15px] text-xs font-bold transition shadow-sm border border-transparent">Rejected</a>
            </div>
        </header>

        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Property Details</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Price</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Status</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Flagged</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php if (empty($listings)): ?>
                            <tr>
                                <td colspan="5" class="px-6 lg:px-8 py-16 text-center text-gray-400 italic font-medium">No listings found in this category.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($listings as $listing): ?>
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="p-6">
                                        <div class="flex items-center gap-4">
                                            <div class="w-14 h-14 rounded-[15px] bg-gray-100 overflow-hidden border border-gray-100 shrink-0">
                                                <img src="/uploads/<?= $listing->main_image ?: 'listing-placeholder.jpg' ?>" class="w-full h-full object-cover">
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-brand-900"><?= htmlspecialchars($listing->title) ?></p>
                                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter"><?= htmlspecialchars($listing->location) ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-6">
                                        <p class="text-sm font-bold text-brand-900">₦<?= number_format($listing->recurring_payment, 2) ?></p>
                                        <p class="text-[10px] text-gray-400 font-medium"><?= htmlspecialchars($listing->property_type) ?></p>
                                    </td>
                                    <td class="p-6">
                                        <?php 
                                            $statusClass = 'bg-gray-50 text-gray-400';
                                            if ($listing->status === 'active') $statusClass = 'bg-green-50 text-green-600 border-green-100';
                                            if ($listing->status === 'pending') $statusClass = 'bg-orange-50 text-orange-500 border-orange-100';
                                            if ($listing->status === 'rejected') $statusClass = 'bg-red-50 text-red-600 border-red-100';
                                        ?>
                                        <span class="inline-flex items-center gap-1.5 <?= $statusClass ?> text-[10px] font-bold px-2.5 py-1 rounded-full border uppercase tracking-wider">
                                            <?= $listing->status ?>
                                        </span>
                                    </td>
                                    <td class="p-6">
                                        <?php if ($listing->is_flagged): ?>
                                            <span class="text-red-500 font-bold text-[10px] uppercase tracking-widest flex items-center gap-1.5">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 6a3 3 0 013-3h10a1 1 0 01.8 1.6L14.25 8l2.55 3.4a1 1 0 01-.8 1.6H6a1 1 0 00-1 1v4a1 1 0 11-2 0V6z" clip-rule="evenodd"></path></svg>
                                                Flagged
                                            </span>
                                        <?php else: ?>
                                            <span class="text-gray-300 font-bold text-[10px] uppercase tracking-widest">Clean</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-6 text-right">
                                        <a href="/manage/listings/<?= $listing->uuid ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-50 text-gray-600 text-xs font-bold rounded-[15px] hover:bg-brand-900 hover:text-white transition group">
                                            Review Listing
                                            <svg class="w-3.5 h-3.5 opacity-50 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    