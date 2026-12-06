<?php
/** @var $this \core\View */
/** @var $totalWallets int */
/** @var $totalBalance float */
/** @var $recentTransactions \app\models\WalletTransaction[] */
$this->title = 'Financial Oversight';
?>


        <header class="mb-10">
            <div class="flex items-center gap-4 mb-2">
                <span class="px-3 py-1 bg-green-600 text-white text-[10px] font-bold rounded-full uppercase tracking-widest">Financial Oversight</span>
            </div>
            <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Platform Economy</h1>
            <p class="text-dark-muted font-medium">Monitor payments, track revenue, and manage wallet stability.</p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <!-- Stats -->
            <div class="bg-white p-6 lg:p-8 rounded-[15px] border border-gray-100 shadow-sm">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Total System Wallets</p>
                <p class="text-4xl font-black text-brand-900 italic"><?= number_format($totalWallets) ?></p>
                <div class="mt-4 flex items-center gap-2 text-[10px] font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full w-fit uppercase">
                    Active Accounts
                </div>
            </div>

            <div class="bg-white p-6 lg:p-8 rounded-[15px] border border-gray-100 shadow-sm">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Circulating Balance</p>
                <p class="text-4xl font-black text-dark italic">₦<?= number_format($totalBalance, 2) ?></p>
                <div class="mt-4 flex items-center gap-2 text-[10px] font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full w-fit uppercase">
                    User Funds Held
                </div>
            </div>

            <div class="bg-dark p-6 lg:p-8 rounded-[15px] shadow-2xl shadow-dark/20 text-white relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest mb-2">System Controls</p>
                    <div class="grid grid-cols-2 gap-3 mt-6">
                        <a href="/manage/finance/wallets" class="p-4 bg-white/10 rounded-[15px] text-center hover:bg-white/20 transition">
                            <p class="text-[9px] font-bold uppercase mb-1">Manage</p>
                            <p class="text-xs font-bold">Wallets</p>
                        </a>
                        <a href="/manage/finance/transactions" class="p-4 bg-white/10 rounded-[15px] text-center hover:bg-white/20 transition">
                            <p class="text-[9px] font-bold uppercase mb-1">View All</p>
                            <p class="text-xs font-bold">Ledger</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 lg:px-10 py-8 border-b border-gray-50 flex items-center justify-between">
                <h3 class="text-lg font-bold text-dark italic">Recent Financial Activity</h3>
                <a href="/manage/finance/transactions" class="text-xs font-bold text-brand-900 hover:underline uppercase tracking-widest">Full Ledger</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-6 lg:px-10 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Transaction Ref</th>
                            <th class="px-6 lg:px-10 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Type</th>
                            <th class="px-6 lg:px-10 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Amount</th>
                            <th class="px-6 lg:px-10 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Category</th>
                            <th class="px-6 lg:px-10 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php foreach ($recentTransactions as $tx): ?>
                            <tr class="hover:bg-gray-50/30 transition-colors">
                                <td class="px-6 lg:px-10 py-6">
                                    <p class="text-xs font-bold text-dark"><?= htmlspecialchars($tx->reference) ?></p>
                                    <p class="text-[10px] text-gray-400 font-medium"><?= date('M j, Y H:i', strtotime($tx->created_at)) ?></p>
                                </td>
                                <td class="px-6 lg:px-10 py-6">
                                    <span class="px-2 py-1 <?= $tx->type === 'credit' ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50' ?> text-[9px] font-black rounded-md uppercase">
                                        <?= $tx->type ?>
                                    </span>
                                </td>
                                <td class="px-6 lg:px-10 py-6">
                                    <p class="text-sm font-black text-brand-900 italic">₦<?= number_format($tx->amount, 2) ?></p>
                                </td>
                                <td class="px-6 lg:px-10 py-6">
                                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest"><?= str_replace('_', ' ', $tx->category) ?></p>
                                </td>
                                <td class="px-6 lg:px-10 py-6">
                                    <span class="text-[10px] font-bold text-dark uppercase"><?= $tx->status ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    