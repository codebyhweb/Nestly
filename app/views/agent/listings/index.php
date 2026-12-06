<?php
/** @var \core\Router $this */
/** @var \app\models\Listing[] $listings */
?>

<div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">My Listings</h1>
        <p class="text-gray-500 text-sm">Manage your properties from one place.</p>
    </div>
    <a href="/agent/listings/create" class="bg-brand-900 text-white px-6 py-3 rounded-[15px] text-sm font-bold hover:bg-brand-500 transition shadow-lg shadow-brand-500/10 flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        New Listing
    </a>
</div>

<div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-sm uppercase tracking-widest">
                    <th class="p-6 font-bold">Listing Details</th>
                    <th class="p-6 font-bold">Price</th>
                    <th class="p-6 font-bold">Status</th>
                    <th class="p-6 font-bold">Engagement</th>
                    <th class="p-6 font-bold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($listings)): ?>
                    <tr>
                        <td colspan="5" class="p-20 text-center">
                            <div class="flex flex-col items-center justify-center space-y-4">
                                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center text-gray-200">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m3-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                                <h3 class="text-lg font-bold text-brand-900">No listings found</h3>
                                <p class="text-gray-500 text-sm max-w-xs mx-auto">Start by adding your first property to reach thousands of potential tenants.</p>
                                <a href="/agent/listings/create" class="inline-block bg-brand-50 text-brand-600 px-6 py-2 rounded-[15px] text-sm font-bold hover:bg-brand-900 hover:text-white transition">Create First Listing</a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($listings as $listing): ?>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="p-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 rounded-[15px] bg-gray-100 flex items-center justify-center text-gray-400 overflow-hidden">
                                        <img src="<?= $listing->getThumbnailUrl() ?>" class="w-full h-full object-cover" onerror="this.src='/assets/img/placeholder-house.jpg'">
                                    </div>
                                    <div>
                                        <p class="font-bold text-brand-900 mb-0.5"><?= $listing->title ?></p>
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm text-gray-400 font-medium flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                <?= htmlspecialchars(($listing->axis_name ?? 'N/A') . ', ' . ($listing->city_name ?? 'N/A')) ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-6">
                                <p class="text-sm font-bold text-brand-900"><?= \app\models\SystemSetting::get('currency_symbol', '₦') ?><?= number_format($listing->recurring_payment, 2) ?></p>
                                <p class="text-sm text-gray-400">per year</p>
                            </td>
                            <td class="p-6">
                                <?php
                                $statusClasses = [
                                    'draft' => 'bg-gray-50 text-gray-500 border-gray-100',
                                    'pending' => 'bg-orange-50 text-orange-600 border-orange-100',
                                    'approved' => 'bg-green-50 text-green-700 border-green-100',
                                    'active' => 'bg-green-50 text-green-700 border-green-100',
                                    'rejected' => 'bg-red-50 text-red-700 border-red-100',
                                    'occupied' => 'bg-blue-50 text-blue-700 border-blue-100'
                                ];
                                $class = $statusClasses[$listing->status] ?? $statusClasses['draft'];
                                ?>
                                <?php if ($listing->status === 'draft'): ?>
                                    <a href="/agent/listings/pay/<?= $listing->uuid ?>" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-bold bg-orange-50 text-orange-600 border border-orange-100 hover:bg-orange-600 hover:text-white transition uppercase tracking-wider">
                                        Pay to Publish
                                    </a>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-bold border <?= $class ?> uppercase tracking-wider">
                                        <?= $listing->status ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="p-6">
                                <div class="flex items-center gap-4">
                                    <div class="text-center">
                                        <p class="text-xs font-bold text-brand-900">0</p>
                                        <p class="text-[9px] text-gray-400 uppercase font-bold">Views</p>
                                    </div>
                                    <div class="text-center">
                                        <p class="text-xs font-bold text-brand-900">0</p>
                                        <p class="text-[9px] text-gray-400 uppercase font-bold">Leads</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-6 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <?php if ($listing->status === 'approved' || $listing->status === 'active'): ?>
                                        <form action="/agent/listings/mark-occupied" method="POST" class="inline">
                                            <input type="hidden" name="id" value="<?= $listing->id ?>">
                                            <button type="submit" title="Mark as Occupied" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-[15px] transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <a href="/agent/listings/view/<?= $listing->uuid ?>" title="View Leads" class="p-2 text-gray-400 hover:text-brand-900 hover:bg-gray-100 rounded-[15px] transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>

                                    <a href="/agent/listings/edit/<?= $listing->uuid ?>" title="Edit" class="p-2 text-gray-400 hover:text-brand-900 hover:bg-gray-100 rounded-[15px] transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </a>
                                    
                                    <form action="/agent/listings/delete" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this listing?');">
                                        <input type="hidden" name="id" value="<?= $listing->id ?>">
                                        <button type="submit" title="Delete" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-[15px] transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
