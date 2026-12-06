<?php
/** @var $this \core\View */
/** @var $transactions \app\models\EscrowTransaction[] */
$this->title = 'Escrow Management';
?>

    <div class="max-w-5xl mx-auto">
        <div class="mb-8">
            <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Escrow Management</h1>
            <p class="text-gray-500 text-sm">Track and manage inspection fees held in escrow.</p>
        </div>

        <!-- Escrow Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-[15px] border border-gray-100 shadow-sm">
                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-2">Funds Pending Release</p>
                <?php 
                    $heldAmount = array_reduce($transactions, fn($sum, $t) => $sum + ($t->status === 'held' ? $t->net_amount : 0), 0);
                ?>
                <p class="text-2xl font-bold text-brand-900">₦<?= number_format($heldAmount, 2) ?></p>
                <p class="text-[10px] text-gray-400 mt-1">After 3% Nestly Pay commission</p>
            </div>
            <div class="bg-white p-6 rounded-[15px] border border-gray-100 shadow-sm">
                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-2">Total Earned (Released)</p>
                <?php 
                    $releasedAmount = array_reduce($transactions, fn($sum, $t) => $sum + ($t->status === 'released' ? $t->net_amount : 0), 0);
                ?>
                <p class="text-2xl font-bold text-green-600">₦<?= number_format($releasedAmount, 2) ?></p>
                <p class="text-[10px] text-gray-400 mt-1">Credited to your wallet</p>
            </div>
            <div class="bg-white p-6 rounded-[15px] border border-gray-100 shadow-sm">
                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-2">Disputed Fees</p>
                <?php 
                    $disputeCount = count(array_filter($transactions, fn($t) => $t->status === 'disputed'));
                ?>
                <p class="text-2xl font-bold text-red-500"><?= $disputeCount ?></p>
                <p class="text-[10px] text-gray-400 mt-1">Held until resolution</p>
            </div>
        </div>

        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Apartment / Student</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Your Payout</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Inspection Schedule</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php if (empty($transactions)): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">No escrow transactions found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($transactions as $tx): 
                                $listing = $tx->getListing();
                                $student = $tx->getUser();
                            ?>
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-[15px] bg-brand-50 flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-brand-900"><?= $listing ? htmlspecialchars($listing->title) : 'Unknown Property' ?></p>
                                                <p class="text-[11px] text-gray-400 font-medium"><?= $student ? htmlspecialchars($student->getDisplayName()) : 'Unknown Student' ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <p class="text-sm font-bold text-brand-900">₦<?= number_format($tx->net_amount, 2) ?></p>
                                        <p class="text-[9px] text-gray-400">Total: ₦<?= number_format($tx->amount, 0) ?></p>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <?php if ($tx->inspection_date): ?>
                                            <div class="inline-flex flex-col items-center bg-brand-50 px-3 py-1.5 rounded-[15px] border border-brand-100">
                                                <span class="text-[10px] font-bold text-brand-600"><?= date('M j, Y', strtotime($tx->inspection_date)) ?></span>
                                                <span class="text-[9px] text-brand-400 font-medium"><?= date('H:i A', strtotime($tx->inspection_time)) ?></span>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-[10px] text-gray-400 italic">Not yet scheduled</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php 
                                            $badgeClass = 'bg-gray-100 text-gray-600';
                                            if ($tx->status === 'held') $badgeClass = 'bg-blue-100 text-blue-600';
                                            if ($tx->status === 'released') $badgeClass = 'bg-green-100 text-green-600';
                                            if ($tx->status === 'disputed') $badgeClass = 'bg-red-100 text-red-600';
                                        ?>
                                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider <?= $badgeClass ?>">
                                            <?= $tx->status ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <p class="text-[11px] text-gray-400 font-medium"><?= date('M j, Y', strtotime($tx->created_at)) ?></p>
                                        <p class="text-[9px] text-gray-300"><?= date('H:i A', strtotime($tx->created_at)) ?></p>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Info Box -->
        <div class="mt-8 bg-blue-50 border border-blue-100 rounded-[15px] p-6 flex gap-4">
            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center shrink-0 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-blue-900 mb-1">Nestly Pay Commission Model</h4>
                <p class="text-sm text-blue-700 leading-relaxed">
                    Nestly takes a 3% commission on all transactions processed through Nestly Pay to cover payment processing, escrow security, and platform maintenance. Your "Payout" column shows the net amount you will receive.
                </p>
            </div>
        </div>
    </div>

