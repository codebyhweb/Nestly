<?php
/** @var $disputes \app\models\Dispute[] */
?>

    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Dispute Management</h1>
        <p class="text-gray-500 text-sm">Resolve payment and escrow disputes between users and agents.</p>
    </div>

    <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50/50 text-xs text-gray-400 uppercase tracking-widest">
                        <th class="px-6 py-4 font-bold">Dispute ID</th>
                        <th class="px-6 py-4 font-bold">Transaction</th>
                        <th class="px-6 py-4 font-bold">Raised By</th>
                        <th class="px-6 py-4 font-bold">Reason</th>
                        <th class="px-6 py-4 font-bold">Status</th>
                        <th class="px-6 py-4 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (empty($disputes)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">No active disputes found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($disputes as $dispute): ?>
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4">
                                    <span class="text-xs font-bold text-brand-900 uppercase">#<?= substr($dispute->uuid, 0, 8) ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span class="text-xs font-bold text-brand-900">₦<?= number_format($dispute->getTransaction()->amount, 2) ?></span>
                                        <span class="text-[10px] text-gray-400"><?= $dispute->getTransaction()->reference ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs font-bold text-gray-700 capitalize"><?= $dispute->raised_by_type ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-xs text-gray-600 line-clamp-1 max-w-xs"><?= $dispute->reason ?></p>
                                </td>
                                <td class="px-6 py-4">
                                    <?= $dispute->getStatusBadge() ?>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="/manage/disputes/<?= $dispute->uuid ?>" class="text-xs font-bold text-brand-500 hover:text-brand-900 transition">View Details</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

