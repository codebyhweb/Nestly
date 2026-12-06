<?php
/** @var $this \core\View */
/** @var $agents \app\models\Agent[] */
/** @var $search string */
$this->title = 'Agent Management';
?>


        <header class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="flex items-center gap-4 mb-2">
                    <span class="px-3 py-1 bg-dark text-white text-[10px] font-bold rounded-full uppercase tracking-widest">Platform Control</span>
                </div>
                <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Agent Management</h1>
                <p class="text-dark-muted font-medium">Approve and manage real estate agents on Nestly.</p>
            </div>
            
            <form method="GET" action="/manage/agents" class="flex gap-2 w-full md:w-auto">
                <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search agents or companies..." class="px-5 py-3 bg-white border border-gray-100 rounded-[15px] text-sm focus:ring-2 focus:ring-brand-500/20 outline-none transition w-full md:w-80 font-medium">
                <button type="submit" class="bg-brand-900 text-white px-6 py-3 rounded-[15px] font-bold text-sm hover:bg-brand-500 transition shadow-lg shadow-brand-500/10">Search</button>
            </form>
        </header>

        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Agent / Business</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Identity</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Status</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Listings</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php if (empty($agents)): ?>
                            <tr>
                                <td colspan="5" class="px-6 lg:px-8 py-16 text-center text-gray-400 italic font-medium">No agents found matching your criteria.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($agents as $agent): ?>
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="p-6">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-[15px] bg-brand-50 flex items-center justify-center shrink-0 border border-brand-100">
                                                <span class="text-brand-900 font-bold text-lg"><?= strtoupper(substr($agent->first_name, 0, 1)) ?></span>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-brand-900"><?= htmlspecialchars($agent->first_name . ' ' . $agent->last_name) ?></p>
                                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter"><?= htmlspecialchars($agent->business_name ?: $agent->company_name) ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-6">
                                        <?php 
                                            $vStatusClass = 'bg-gray-50 text-gray-400 border-gray-100';
                                            if ($agent->verification_status === 'verified') $vStatusClass = 'bg-green-50 text-green-600 border-green-100';
                                            if ($agent->verification_status === 'pending') $vStatusClass = 'bg-orange-50 text-orange-500 border-orange-100';
                                            if ($agent->verification_status === 'rejected') $vStatusClass = 'bg-red-50 text-red-600 border-red-100';
                                        ?>
                                        <span class="inline-flex items-center gap-1.5 <?= $vStatusClass ?> text-[10px] font-bold px-2.5 py-1 rounded-full border uppercase tracking-wider">
                                            <?= $agent->verification_status ?>
                                        </span>
                                    </td>
                                    <td class="p-6">
                                        <?php 
                                            $statusClass = $agent->status == 1 ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-red-50 text-red-600 border-red-100';
                                            $statusText = $agent->status == 1 ? 'Active' : 'Suspended';
                                        ?>
                                        <span class="inline-flex items-center gap-1.5 <?= $statusClass ?> text-[10px] font-bold px-2.5 py-1 rounded-full border uppercase tracking-wider">
                                            <?= $statusText ?>
                                        </span>
                                    <td class="p-6">
                                        <?php 
                                            $listingCount = count(\app\models\Listing::getAll(['agent_id' => $agent->id]));
                                        ?>
                                        <p class="text-sm font-bold text-brand-900"><?= $listingCount ?></p>
                                        <p class="text-[10px] text-gray-400 font-medium">Live Properties</p>
                                    </td>
                                    <td class="p-6 text-right">
                                        <a href="/manage/agents/<?= $agent->id ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-50 text-gray-600 text-xs font-bold rounded-[15px] hover:bg-brand-900 hover:text-white transition group">
                                            Manage Agent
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
    