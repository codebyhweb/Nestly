<?php
/** @var $this \core\View */
/** @var $payments \app\models\UserPayment[] */
$this->title = 'My Payments';
?>

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-brand-900 mb-1">Payment Records</h1>
            <p class="text-gray-500 text-sm">View and track all your service payments.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest mr-2">Status Legend:</span>
            <span class="flex items-center gap-1.5 px-2.5 py-1 bg-green-50 text-green-600 text-[10px] font-bold rounded-full border border-green-100">Success</span>
            <span class="flex items-center gap-1.5 px-2.5 py-1 bg-yellow-50 text-yellow-600 text-[10px] font-bold rounded-full border border-yellow-100">Pending</span>
            <span class="flex items-center gap-1.5 px-2.5 py-1 bg-red-50 text-red-600 text-[10px] font-bold rounded-full border border-red-100">Failed</span>
        </div>
    </div>

    <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50 bg-gray-50/50">
                        <th class="px-6 py-4">Service / Payment For</th>
                        <th class="px-6 py-4">Reference</th>
                        <th class="px-6 py-4">Amount</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Paid At</th>
                        <th class="px-6 py-4">Created At</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (empty($payments)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic text-sm">No payment records found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($payments as $payment): ?>
                            <?php 
                                $statusClasses = [
                                    'success' => 'bg-green-50 text-green-600 border-green-100',
                                    'pending' => 'bg-yellow-50 text-yellow-600 border-yellow-100',
                                    'failed' => 'bg-red-50 text-red-600 border-red-100'
                                ];
                                $cls = $statusClasses[$payment->status] ?? 'bg-gray-50 text-gray-600 border-gray-100';
                                
                                $typeLabels = [
                                    'roommate_post' => 'Roommate Listing Fee',
                                    'activation_fee' => 'Account Activation',
                                    'rent_payment' => 'Rent Payment'
                                ];
                                $label = $typeLabels[$payment->type] ?? ucfirst(str_replace('_', ' ', $payment->type));
                            ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-[15px] bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                        </div>
                                        <span class="text-sm font-bold text-brand-900"><?= $label ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs font-mono text-gray-500">
                                    <?= $payment->reference ?>
                                </td>
                                <td class="px-6 py-4 font-bold text-sm text-brand-900">
                                    ₦<?= number_format($payment->amount, 2) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border <?= $cls ?>">
                                        <?= $payment->status ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-[10px] text-gray-900 font-bold">
                                    <?= $payment->paid_at ? date('M d, Y', strtotime($payment->paid_at)) : '---' ?>
                                    <p class="text-gray-400 font-medium"><?= $payment->paid_at ? date('h:i A', strtotime($payment->paid_at)) : '' ?></p>
                                </td>
                                <td class="px-6 py-4 text-[10px] text-gray-400 font-medium">
                                    <?= date('M d, Y', strtotime($payment->created_at)) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

