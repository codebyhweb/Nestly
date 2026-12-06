<?php
/** @var array $listingsWithLeads */
?>

<div class="mb-8">
    <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Leads & Interests</h1>
    <p class="text-gray-500 text-sm">See who's interested in your properties and start conversations.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php if (empty($listingsWithLeads)): ?>
        <div class="col-span-full bg-white rounded-[15px] border border-gray-100 shadow-sm p-20 text-center">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <h4 class="text-brand-900 font-bold mb-1">No leads yet</h4>
            <p class="text-gray-400 text-sm max-w-xs mx-auto">When users express interest in your listings, they will appear here grouped by property.</p>
        </div>
    <?php else: ?>
        <?php foreach ($listingsWithLeads as $item): 
            $listing = $item['listing'];
            $count = $item['leads_count'];
        ?>
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden hover:shadow-md transition group">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-3 py-1 bg-brand-50 text-brand-600 rounded-full text-sm font-bold border border-brand-100">
                            <?= $count ?> Lead<?= $count > 1 ? 's' : '' ?>
                        </span>
                        <span class="text-sm text-gray-400 font-medium">Updated <?= date('M d', strtotime($item['recent_lead']->created_at)) ?></span>
                    </div>
                    
                    <h3 class="text-brand-900 font-bold mb-2 line-clamp-1"><?= $listing->title ?></h3>
                    <p class="text-gray-400 text-xs flex items-center gap-1 mb-6">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.828a2 2 0 01-2.828 0L6.343 16.657a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <?= $listing->location ?>
                    </p>

                    <a href="/agent/listings/<?= $listing->uuid ?>/leads" class="w-full py-3 bg-gray-50 text-brand-900 rounded-[15px] text-xs font-bold flex items-center justify-center gap-2 hover:bg-brand-600 hover:text-white transition group-hover:bg-brand-600 group-hover:text-white">
                        View Interests
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
