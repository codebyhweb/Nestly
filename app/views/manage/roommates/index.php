<?php
/** @var $this \core\View */
/** @var $requests \app\models\RoommateRequest[] */
/** @var $status string */
$this->title = 'Roommate Request Moderation';
?>


        <header class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="flex items-center gap-4 mb-2">
                    <span class="px-3 py-1 bg-brand-900 text-white text-[10px] font-bold rounded-full uppercase tracking-widest">Roommate Discovery</span>
                </div>
                <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Request Oversight</h1>
                <p class="text-dark-muted font-medium">Moderate roommate matching requests for platform safety.</p>
            </div>
            
            <div class="flex gap-2">
                <a href="/manage/roommates" class="px-5 py-3 <?= !$status ? 'bg-dark text-white' : 'bg-white text-gray-500' ?> rounded-[15px] text-xs font-bold transition shadow-sm border border-transparent">All</a>
                <a href="/manage/roommates?status=active" class="px-5 py-3 <?= $status === 'active' ? 'bg-green-600 text-white' : 'bg-white text-gray-500' ?> rounded-[15px] text-xs font-bold transition shadow-sm border border-transparent">Active</a>
                <a href="/manage/roommates?status=filled" class="px-5 py-3 <?= $status === 'filled' ? 'bg-blue-600 text-white' : 'bg-white text-gray-500' ?> rounded-[15px] text-xs font-bold transition shadow-sm border border-transparent">Matched</a>
                <a href="/manage/roommates?status=hidden" class="px-5 py-3 <?= $status === 'hidden' ? 'bg-red-600 text-white' : 'bg-white text-gray-500' ?> rounded-[15px] text-xs font-bold transition shadow-sm border border-transparent">Hidden</a>
            </div>
        </header>

        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Request Details</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Budget Range</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Status</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Premium</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php if (empty($requests)): ?>
                            <tr>
                                <td colspan="5" class="px-6 lg:px-8 py-16 text-center text-gray-400 italic font-medium">No requests found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($requests as $request): ?>
                                <tr class="hover:bg-gray-50/50 transition-colors <?= $request->is_flagged ? 'bg-red-50/30' : '' ?>">
                                    <td class="p-6">
                                        <div>
                                            <p class="text-sm font-bold text-brand-900"><?= htmlspecialchars($request->title) ?></p>
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter"><?= htmlspecialchars($request->preferred_location) ?></p>
                                        </div>
                                    </td>
                                    <td class="p-6">
                                        <p class="text-sm font-bold text-brand-900">₦<?= number_format($request->budget_min, 0) ?> - ₦<?= number_format($request->budget_max, 0) ?></p>
                                    </td>
                                    <td class="p-6">
                                        <?php 
                                            $statusClass = 'bg-gray-50 text-gray-400';
                                            if ($request->status === 'active') $statusClass = 'bg-green-50 text-green-600 border-green-100';
                                            if ($request->status === 'filled') $statusClass = 'bg-blue-50 text-blue-600 border-blue-100';
                                            if ($request->status === 'hidden') $statusClass = 'bg-red-50 text-red-600 border-red-100';
                                        ?>
                                        <span class="inline-flex items-center gap-1.5 <?= $statusClass ?> text-[10px] font-bold px-2.5 py-1 rounded-full border uppercase tracking-wider">
                                            <?= $request->status ?>
                                        </span>
                                    </td>
                                    <td class="p-6">
                                        <?php if ($request->is_featured): ?>
                                            <span class="px-2.5 py-1 bg-yellow-50 text-yellow-700 text-[9px] font-black rounded-full border border-yellow-100 uppercase tracking-widest">Featured</span>
                                        <?php else: ?>
                                            <span class="text-gray-300 font-bold text-[9px] uppercase tracking-widest italic">Standard</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-6 text-right">
                                        <a href="/manage/roommates/<?= $request->uuid ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-50 text-gray-600 text-xs font-bold rounded-[15px] hover:bg-brand-900 hover:text-white transition group">
                                            Details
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
    