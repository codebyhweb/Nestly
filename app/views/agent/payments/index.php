<?php
/** @var \app\models\AgentPayment[] $payments */
?>

<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Payments & Financials</h1>
        <p class="text-gray-500 text-sm">Track your listing promotions and transaction history.</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="/agent/payments/history" class="px-6 py-3 bg-white border border-gray-100 text-brand-900 rounded-[15px] text-sm font-bold hover:bg-gray-50 transition shadow-sm">
            Full History
        </a>
        <a href="/agent/listings" class="px-6 py-3 bg-brand-600 text-white rounded-[15px] text-sm font-bold hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">
            Promote Listing
        </a>
    </div>
</div>

<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 lg:p-8 rounded-[15px] border border-gray-100 shadow-sm">
        <p class="text-sm text-gray-400 font-bold mb-2">Total Spent</p>
        <div class="flex items-baseline gap-1">
            <span class="text-3xl font-bold text-brand-900">₦</span>
            <span class="text-3xl font-bold text-brand-900">
                <?php 
                    $total = 0;
                    foreach ($payments as $p) if ($p->status === 'success') $total += $p->amount;
                    echo number_format($total, 2);
                ?>
            </span>
        </div>
    </div>
    <div class="bg-white p-6 lg:p-8 rounded-[15px] border border-gray-100 shadow-sm">
        <p class="text-sm text-gray-400 font-bold mb-2">Active Promotions</p>
        <p class="text-3xl font-bold text-brand-900">
            <?php 
                $active = 0;
                foreach ($payments as $p) if ($p->status === 'success') $active++;
                echo $active;
            ?>
        </p>
    </div>
    <div class="bg-white p-6 lg:p-8 rounded-[15px] border border-gray-100 shadow-sm">
        <p class="text-sm text-gray-400 font-bold mb-2">Pending Invoices</p>
        <p class="text-3xl font-bold text-brand-900">
            <?php 
                $pending = 0;
                foreach ($payments as $p) if ($p->status === 'pending') $pending++;
                echo $pending;
            ?>
        </p>
    </div>
</div>

<!-- Recent Transactions -->
<div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex items-center justify-between">
        <h3 class="text-lg font-bold text-brand-900">Recent Transactions</h3>
        <a href="/agent/payments/history" class="text-xs font-bold text-brand-600 hover:underline">See all</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50/50">
                    <th class="px-6 py-4 text-sm font-bold text-gray-400">Date</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-400">Listing</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-400">Reference</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-400">Amount</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-400">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php if (empty($payments)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-400 text-sm italic">No transactions found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach (array_slice($payments, 0, 5) as $payment): 
                        $listing = $payment->getListing();
                    ?>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm font-medium text-brand-900"><?= date('M d, Y', strtotime($payment->created_at)) ?></p>
                                <p class="text-sm text-gray-400"><?= date('h:i A', strtotime($payment->created_at)) ?></p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-brand-900 truncate max-w-[200px]"><?= $listing ? $listing->title : 'General Promotion' ?></p>
                            </td>
                            <td class="px-6 py-4">
                                <code class="text-sm bg-gray-100 px-2 py-1 rounded text-gray-600"><?= $payment->reference ?></code>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-brand-900">₦<?= number_format($payment->amount, 2) ?></p>
                            </td>
                            <td class="px-6 py-4">
                                <?php if ($payment->status === 'success'): ?>
                                    <span class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-sm font-bold border border-green-100">Paid</span>
                                <?php elseif ($payment->status === 'pending'): ?>
                                    <span class="px-3 py-1 bg-amber-50 text-amber-600 rounded-full text-sm font-bold border border-amber-100">Pending</span>
                                <?php else: ?>
                                    <span class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-sm font-bold border border-red-100">Failed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
