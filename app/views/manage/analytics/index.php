<?php
/** @var $this \core\View */
/** @var $userGrowth array */
/** @var $listingGrowth array */
/** @var $revenueStream array */
$this->title = 'Platform Analytics';
?>

<div class="py-12 bg-light-surface min-h-screen">
    <div class="max-w-7xl mx-auto px-6">
        <header class="mb-12">
            <div class="flex items-center gap-4 mb-2">
                <span class="px-3 py-1 bg-brand-900 text-white text-[10px] font-bold rounded-full uppercase tracking-widest">Intelligence Portal</span>
            </div>
            <h1 class="text-4xl font-black text-dark tracking-tighter italic">Platform Analytics</h1>
            <p class="text-dark-muted font-medium">Deep insights into growth, revenue, and platform performance.</p>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
            <!-- Revenue Breakdown -->
            <div class="lg:col-span-1 bg-white p-6 lg:p-10 rounded-[3rem] border border-gray-100 shadow-sm">
                <h3 class="text-sm font-black text-dark uppercase tracking-widest mb-10 italic">Revenue Streams</h3>
                <div class="space-y-10">
                    <?php 
                    $totalRev = array_sum($revenueStream);
                    foreach ($revenueStream as $source => $amount): 
                        $percentage = $totalRev > 0 ? ($amount / $totalRev) * 100 : 0;
                    ?>
                        <div class="space-y-3">
                            <div class="flex justify-between items-end">
                                <div>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1"><?= $source ?></p>
                                    <p class="text-xl font-black text-dark italic">₦<?= number_format($amount, 2) ?></p>
                                </div>
                                <p class="text-xs font-black text-brand-900"><?= round($percentage, 1) ?>%</p>
                            </div>
                            <div class="w-full h-2 bg-gray-50 rounded-full overflow-hidden">
                                <div class="h-full bg-brand-900 rounded-full" style="width: <?= $percentage ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="mt-12 pt-8 border-t border-gray-50">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Cumulative Revenue</p>
                    <p class="text-3xl font-black text-brand-900 italic">₦<?= number_format($totalRev, 2) ?></p>
                </div>
            </div>

            <!-- Growth Metrics -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white p-6 lg:p-10 rounded-[3rem] border border-gray-100 shadow-sm relative overflow-hidden">
                    <h3 class="text-sm font-black text-dark uppercase tracking-widest mb-8 italic">User Acquisition (Last 30 Days)</h3>
                    
                    <div class="flex items-end gap-1 h-48 mb-6">
                        <?php 
                        $maxUsers = !empty($userGrowth) ? max(array_column($userGrowth, 'count')) : 0;
                        foreach ($userGrowth as $day): 
                            $height = $maxUsers > 0 ? ($day['count'] / $maxUsers) * 100 : 0;
                        ?>
                            <div class="flex-1 bg-brand-900/10 rounded-t-lg group relative h-full flex items-end">
                                <div class="w-full bg-brand-900 rounded-t-lg transition-all hover:bg-dark cursor-help" style="height: <?= $height ?>%"></div>
                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 bg-dark text-white text-[9px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-10 font-bold">
                                    <?= $day['date'] ?>: <?= $day['count'] ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="flex justify-between text-[9px] font-bold text-gray-400 uppercase tracking-widest px-2">
                        <span><?= !empty($userGrowth) ? reset($userGrowth)['date'] : '' ?></span>
                        <span><?= !empty($userGrowth) ? end($userGrowth)['date'] : '' ?></span>
                    </div>
                </div>

                <div class="bg-dark p-6 lg:p-10 rounded-[3rem] shadow-2xl shadow-dark/20 text-white relative overflow-hidden">
                    <div class="relative z-10">
                        <h3 class="text-sm font-bold text-white/50 uppercase tracking-widest mb-8 italic">Inventory Growth (Last 30 Days)</h3>
                        
                        <div class="flex items-end gap-1 h-48 mb-6">
                            <?php 
                            $maxListings = !empty($listingGrowth) ? max(array_column($listingGrowth, 'count')) : 0;
                            foreach ($listingGrowth as $day): 
                                $height = $maxListings > 0 ? ($day['count'] / $maxListings) * 100 : 0;
                            ?>
                                <div class="flex-1 bg-white/10 rounded-t-lg group relative h-full flex items-end">
                                    <div class="w-full bg-white rounded-t-lg transition-all hover:bg-brand-900 cursor-help" style="height: <?= $height ?>%"></div>
                                    <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 bg-white text-dark text-[9px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-10 font-bold">
                                        <?= $day['date'] ?>: <?= $day['count'] ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="flex justify-between text-[9px] font-bold text-white/30 uppercase tracking-widest px-2">
                            <span><?= !empty($listingGrowth) ? reset($listingGrowth)['date'] : '' ?></span>
                            <span><?= !empty($listingGrowth) ? end($listingGrowth)['date'] : '' ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="bg-white p-6 lg:p-8 rounded-[15px] border border-gray-100 text-center">
                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Engagement Rate</p>
                <p class="text-2xl font-black text-brand-900 italic"><?= $conversionRate ?>%</p>
            </div>
            <div class="bg-white p-6 lg:p-8 rounded-[15px] border border-gray-100 text-center">
                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Avg. Response</p>
                <p class="text-2xl font-black text-brand-900 italic"><?= $avgResponse ?></p>
            </div>
            <div class="bg-white p-6 lg:p-8 rounded-[15px] border border-gray-100 text-center">
                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Churn Rate</p>
                <p class="text-2xl font-black text-brand-900 italic"><?= $churnRate ?>%</p>
            </div>
            <div class="bg-white p-6 lg:p-8 rounded-[15px] border border-gray-100 text-center">
                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Active Match Ratio</p>
                <p class="text-2xl font-black text-brand-900 italic"><?= $activeMatchRatio ?>%</p>
            </div>
        </div>
    </div>
</div>
