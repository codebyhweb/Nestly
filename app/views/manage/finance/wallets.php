<?php
/** @var $this \core\View */
/** @var $wallets \app\models\Wallet[] */
$this->title = 'Wallet Management';
?>


        <header class="mb-10 flex items-end justify-between">
            <div>
                <a href="/manage/finance" class="text-[10px] font-bold text-brand-900 uppercase tracking-widest hover:underline mb-2 block">← Back to Finance</a>
                <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1 italic">Wallet Directory</h1>
                <p class="text-dark-muted font-medium">Manage and adjust system wallet balances.</p>
            </div>
        </header>

        <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-6 lg:px-10 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Owner</th>
                            <th class="px-6 lg:px-10 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Type</th>
                            <th class="px-6 lg:px-10 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Current Balance</th>
                            <th class="px-6 lg:px-10 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Last Updated</th>
                            <th class="px-6 lg:px-10 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php foreach ($wallets as $wallet): ?>
                            <?php $owner = $wallet->getOwner(); ?>
                            <tr class="hover:bg-gray-50/30 transition-colors">
                                <td class="px-6 lg:px-10 py-6">
                                    <p class="text-sm font-bold text-dark"><?= htmlspecialchars($owner ? ($owner->first_name . ' ' . $owner->last_name) : 'Unknown') ?></p>
                                    <p class="text-[10px] text-gray-400 font-medium"><?= htmlspecialchars($owner->email ?? 'N/A') ?></p>
                                </td>
                                <td class="px-6 lg:px-10 py-6">
                                    <span class="px-2.5 py-1 bg-gray-100 text-gray-500 text-[9px] font-bold rounded-full uppercase tracking-wider">
                                        <?= $wallet->owner_type ?>
                                    </span>
                                </td>
                                <td class="px-6 lg:px-10 py-6">
                                    <p class="text-base font-black text-brand-900 italic">₦<?= number_format($wallet->balance, 2) ?></p>
                                </td>
                                <td class="px-6 lg:px-10 py-6">
                                    <p class="text-xs text-gray-500 font-medium"><?= date('M j, Y', strtotime($wallet->updated_at)) ?></p>
                                </td>
                                <td class="px-6 lg:px-10 py-6 text-right">
                                    <a href="/manage/finance/wallets/<?= $wallet->uuid ?>" class="inline-flex items-center gap-2 px-5 py-2 bg-dark text-white text-[10px] font-bold rounded-[15px] hover:bg-brand-900 transition">
                                        Manage Funds
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    