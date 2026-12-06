<?php
/** @var \app\models\Wallet $wallet */
/** @var \app\models\WalletTransaction[] $transactions */
?>

<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">My Wallet</h1>
        <p class="text-gray-500 text-sm">Manage your internal balance for listing payments and promotions.</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="/agent/wallet/history" class="px-6 py-3 bg-white border border-gray-100 text-brand-900 rounded-[15px] text-sm font-bold hover:bg-gray-50 transition shadow-sm">
            History
        </a>
        <a href="/agent/wallet/fund" class="px-6 py-3 bg-brand-600 text-white rounded-[15px] text-sm font-bold hover:bg-brand-700 transition shadow-lg shadow-brand-600/20 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Fund Wallet
        </a>
    </div>
</div>

<!-- Wallet Card -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
    <div class="lg:col-span-1">
        <div class="bg-brand-900 rounded-[2rem] p-6 lg:p-8 text-white relative overflow-hidden shadow-2xl shadow-brand-900/30">
            <!-- Decorative Circles -->
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-brand-500/20 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-brand-600/10 rounded-full blur-2xl"></div>
            
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-12">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-[15px] bg-white/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                        <span class="text-sm font-bold text-white/60">Digital Wallet</span>
                    </div>
                    <span class="text-xs font-bold px-2 py-1 bg-green-500/20 text-green-400 rounded-[15px]"><?= $wallet->status ?></span>
                </div>
                
                <p class="text-xs text-white/40 font-bold mb-1">Available Balance</p>
                <div class="flex items-baseline gap-2 mb-10">
                    <span class="text-2xl font-medium text-white/60">₦</span>
                    <span class="text-4xl font-bold tracking-tight"><?= number_format($wallet->balance, 2) ?></span>
                </div>

                <div class="flex items-center justify-between border-t border-white/5 pt-6">
                    <div>
                        <p class="text-sm text-white/30 font-bold">Owner</p>
                        <p class="text-sm font-medium"><?= \core\Auth::user()->getDisplayName() ?></p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-white/30 font-bold">Currency</p>
                        <p class="text-sm font-medium"><?= $wallet->currency ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-[15px] p-6 lg:p-8 border border-gray-100 shadow-sm flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-[15px] bg-green-50 text-green-600 flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path></svg>
                </div>
                <h3 class="text-sm font-bold text-brand-900 mb-1">Total Credits</h3>
                <p class="text-gray-400 text-xs">Total money added to wallet</p>
            </div>
            <p class="text-2xl font-bold text-brand-900 mt-6">
                ₦<?php 
                    $credits = 0;
                    foreach ($transactions as $t) if ($t->type === 'credit') $credits += $t->amount;
                    echo number_format($credits, 2);
                ?>
            </p>
        </div>
        <div class="bg-white rounded-[15px] p-6 lg:p-8 border border-gray-100 shadow-sm flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-[15px] bg-red-50 text-red-600 flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path></svg>
                </div>
                <h3 class="text-sm font-bold text-brand-900 mb-1">Total Debits</h3>
                <p class="text-gray-400 text-xs">Total listing payments made</p>
            </div>
            <p class="text-2xl font-bold text-brand-900 mt-6">
                ₦<?php 
                    $debits = 0;
                    foreach ($transactions as $t) if ($t->type === 'debit') $debits += $t->amount;
                    echo number_format($debits, 2);
                ?>
            </p>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex items-center justify-between">
        <h3 class="text-lg font-bold text-brand-900">Recent Activity</h3>
        <a href="/agent/wallet/history" class="text-xs font-bold text-brand-600 hover:underline">View All</a>
    </div>

    <?php if (empty($transactions)): ?>
        <div class="px-6 py-10 text-center text-gray-400 text-sm italic">No wallet transactions found.</div>
    <?php else: ?>

        <!-- Mobile: Card List -->
        <div class="flex flex-col divide-y divide-gray-50 lg:hidden">
            <?php foreach (array_slice($transactions, 0, 5) as $tx): ?>
                <div class="p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-[15px] <?= $tx->type === 'credit' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' ?> flex items-center justify-center shrink-0">
                            <?php if ($tx->type === 'credit'): ?>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path></svg>
                            <?php else: ?>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path></svg>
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
                    <tr class="bg-gray-50/50">
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Transaction</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Amount</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach (array_slice($transactions, 0, 5) as $tx): ?>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-brand-900"><?= htmlspecialchars($tx->category ?: 'General') ?></p>
                                <p class="text-[10px] text-gray-400"><?= $tx->reference ?></p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold <?= $tx->type === 'credit' ? 'text-green-600' : 'text-red-600' ?>">
                                    <?= $tx->type === 'credit' ? '+' : '-' ?>₦<?= number_format($tx->amount, 2) ?>
                                </p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 bg-green-50 text-green-600 rounded text-sm font-bold"><?= $tx->status ?></span>
                            </td>
                            <td class="px-6 py-4 text-[10px] text-gray-400 font-medium whitespace-nowrap">
                                <?= date('M d, Y • h:i A', strtotime($tx->created_at)) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>
</div>
