<?php

/** @var $this \core\View */
/** @var $wallet \app\models\Wallet */
/** @var $transactions \app\models\WalletTransaction[] */
$this->title = 'My Wallet';
?>

<div class="mb-8">
    <h1 class="text-xl font-bold text-brand-900 mb-1">My Wallet</h1>
    <p class="text-gray-500 text-sm">Manage your funds and transaction history.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Wallet Card -->
    <div class="lg:col-span-1">
        <div class="bg-brand-900 rounded-[15px] p-6 lg:p-8 text-white relative overflow-hidden shadow-2xl shadow-brand-900/30">
            <div class="relative z-10">
                <p class="text-white/60 text-sm font-medium mb-2">Available Balance</p>
                <h2 class="text-4xl font-bold mb-8">₦<?= number_format($wallet->balance, 2) ?></h2>

                <div class="flex gap-4">
                    <a href="/me/wallet/fund" class="flex-1 bg-white text-brand-900 py-3 rounded-[15px] font-bold text-center hover:bg-gray-100 transition shadow-lg">
                        Fund Wallet
                    </a>
                </div>
            </div>

            <!-- Abstract patterns -->
            <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-brand-800 rounded-full blur-3xl opacity-50"></div>
            <div class="absolute -top-10 -left-10 w-40 h-40 bg-brand-500 rounded-full blur-3xl opacity-20"></div>
        </div>

        <div class="mt-8 space-y-4">
            <div class="bg-white rounded-[15px] border border-gray-100 p-6 shadow-sm">
                <h3 class="font-bold text-brand-900 mb-4">Quick Links</h3>
                <div class="space-y-3">
                    <a href="/me/wallet/history" class="flex items-center justify-between py-3 transition group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-50 text-blue-500 rounded-[15px] flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="font-bold text-brand-900 text-sm">Full History</span>
                        </div>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-brand-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                    <a href="/me/support" class="flex items-center justify-between py-3 transition group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-purple-50 text-purple-500 rounded-[15px] flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="font-bold text-brand-900 text-sm">Wallet Help</span>
                        </div>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-brand-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                <h3 class="font-bold text-brand-900">Recent Transactions</h3>
                <a href="/me/wallet/history" class="text-xs font-bold text-brand-500 hover:text-brand-700 transition">View All</a>
            </div>

            <!-- Mobile: Card List -->
            <?php if (empty($transactions)): ?>
                <p class="px-6 py-10 text-center text-gray-400 italic text-sm">No transactions found</p>
            <?php else: ?>

                <div class="flex flex-col divide-y divide-gray-50 lg:hidden">
                    <?php foreach (array_slice($transactions, 0, 5) as $tx): ?>
                        <div class="p-4 flex items-center justify-between">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-[15px] flex items-center justify-center shrink-0 <?= $tx->type === 'credit' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' ?>">
                                    <?php if ($tx->type === 'credit'): ?>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m0-16l-4 4m4-4l4 4" />
                                        </svg>
                                    <?php else: ?>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20V4m0 16l-4-4m4 4l4-4" />
                                        </svg>
                                    <?php endif; ?>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-brand-900 truncate"><?= htmlspecialchars($tx->category ?: 'General') ?></p>
                                    <p class="text-[10px] text-gray-400 truncate"><?= $tx->reference ?></p>
                                </div>
                            </div>
                            <div class="text-right shrink-0 ml-3">
                                <p class="text-sm font-bold <?= $tx->type === 'credit' ? 'text-green-600' : 'text-red-600' ?>">
                                    <?= $tx->type === 'credit' ? '+' : '-' ?>₦<?= number_format($tx->amount, 2) ?>
                                </p>
                                <p class="text-[10px] text-gray-400"><?= date('M d, Y', strtotime($tx->created_at)) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Desktop: Table -->
                <div class="hidden lg:block overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50 bg-gray-50/50">
                                <th class="px-6 py-4">Transaction</th>
                                <th class="px-6 py-4">Amount</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php foreach (array_slice($transactions, 0, 5) as $tx): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-bold text-brand-900"><?= htmlspecialchars($tx->category ?: 'General') ?></p>
                                        <p class="text-[10px] text-gray-400 truncate max-w-[150px]"><?= $tx->reference ?></p>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-sm <?= $tx->type === 'credit' ? 'text-green-600' : 'text-red-600' ?>">
                                        <?= $tx->type === 'credit' ? '+' : '-' ?>₦<?= number_format($tx->amount, 2) ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-[10px] font-bold text-gray-400"><?= strtoupper($tx->status) ?></span>
                                    </td>
                                    <td class="px-6 py-4 text-[10px] text-gray-400 font-medium">
                                        <?= date('M d, Y', strtotime($tx->created_at)) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>