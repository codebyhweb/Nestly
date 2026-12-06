<?php

/** @var $this \core\View */
/** @var $transactions \app\models\WalletTransaction[] */
$this->title = 'Transaction History';
?>

<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-xl font-bold text-brand-900 mb-1">Transaction History</h1>
        <p class="text-gray-500 text-sm">View all your credits and debits.</p>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-4 mb-6 flex flex-wrap gap-4 items-end">
    <div class="flex-1 min-w-[200px]">
        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Search Reference</label>
        <input type="text" placeholder="ST-..." class="w-full px-4 py-2 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:border-brand-500 transition">
    </div>
    <div>
        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Type</label>
        <select class="w-full px-4 py-2 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:border-brand-500 transition appearance-none pr-8 relative">
            <option value="">All Types</option>
            <option value="credit">Credits</option>
            <option value="debit">Debits</option>
        </select>
    </div>
    <div>
        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Date Range</label>
        <select class="w-full px-4 py-2 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:border-brand-500 transition appearance-none pr-8 relative">
            <option value="">All Time</option>
            <option value="today">Today</option>
            <option value="week">This Week</option>
            <option value="month">This Month</option>
        </select>
    </div>
    <button class="px-6 py-2 bg-brand-900 text-white text-sm font-bold rounded-[15px] hover:bg-brand-800 transition">Filter</button>
</div>

<?php if (empty($transactions)): ?>
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-12 text-center text-gray-400 italic text-sm">
            No transactions found
        </div>
    <?php else: ?>

        <!-- Mobile: Card List -->
        <div class="flex flex-col gap-3 lg:hidden">
            <?php foreach ($transactions as $tx): ?>
                <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-4 flex items-center justify-between cursor-pointer active:bg-gray-50 transition"
                     onclick='showReceipt(<?= json_encode([
                         'ref'      => $tx->reference,
                         'date'     => date('M d, Y h:i A', strtotime($tx->created_at)),
                         'amount'   => '₦' . number_format($tx->amount, 2),
                         'type'     => $tx->type,
                         'category' => $tx->category ?: 'General',
                         'desc'     => $tx->description ?: 'No description',
                         'status'   => strtoupper($tx->status)
                     ]) ?>)'>
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-[15px] flex items-center justify-center shrink-0 <?= $tx->type === 'credit' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' ?>">
                            <?php if ($tx->type === 'credit'): ?>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m0-16l-4 4m4-4l4 4"/></svg>
                            <?php else: ?>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20V4m0 16l-4-4m4 4l4-4"/></svg>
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
        <div class="hidden lg:block bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50 bg-gray-50/50">
                        <th class="px-6 py-4">Transaction</th>
                        <th class="px-6 py-4">Amount</th>
                        <th class="px-6 py-4">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach ($transactions as $tx): ?>
                        <tr class="hover:bg-gray-50 transition cursor-pointer" onclick='showReceipt(<?= json_encode([
                            'ref'      => $tx->reference,
                            'date'     => date('M d, Y h:i A', strtotime($tx->created_at)),
                            'amount'   => '₦' . number_format($tx->amount, 2),
                            'type'     => $tx->type,
                            'category' => $tx->category ?: 'General',
                            'desc'     => $tx->description ?: 'No description',
                            'status'   => strtoupper($tx->status)
                        ]) ?>)'>
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-brand-900"><?= htmlspecialchars($tx->category ?: 'General') ?></p>
                                <p class="text-[10px] text-gray-400"><?= $tx->reference ?></p>
                            </td>
                            <td class="px-6 py-4 font-bold text-sm <?= $tx->type === 'credit' ? 'text-green-600' : 'text-red-600' ?>">
                                <?= $tx->type === 'credit' ? '+' : '-' ?>₦<?= number_format($tx->amount, 2) ?>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-[10px] text-gray-900 font-bold"><?= date('M d, Y', strtotime($tx->created_at)) ?></p>
                                <p class="text-[10px] text-gray-400"><?= date('h:i A', strtotime($tx->created_at)) ?></p>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

<?php endif; ?>

<!-- Receipt Modal -->
<div id="receiptModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-[15px] max-w-md w-full p-6 shadow-2xl transform transition-all border border-gray-100">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-brand-900">Transaction Receipt</h2>
            <button onclick="closeReceipt()" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="space-y-4 text-sm" id="receiptContent">
            <!-- Content will be injected here -->
        </div>

        <div class="mt-6 flex gap-3">
            <button onclick="window.print()" class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-700 text-sm font-bold rounded-[15px] hover:bg-gray-200 transition flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2z"></path>
                </svg>
                Print
            </button>
            <button onclick="closeReceipt()" class="flex-1 px-4 py-2.5 bg-brand-900 text-white text-sm font-bold rounded-[15px] hover:bg-brand-800 transition">Close</button>
        </div>
    </div>
</div>

<script>
    function showReceipt(data) {
        const content = `
        <div class="flex justify-between border-b border-gray-50 pb-2">
            <span class="text-gray-400">Reference:</span>
            <span class="font-bold text-brand-900">${data.ref}</span>
        </div>
        <div class="flex justify-between border-b border-gray-50 pb-2">
            <span class="text-gray-400">Date:</span>
            <span class="font-bold text-brand-900">${data.date}</span>
        </div>
        <div class="flex justify-between border-b border-gray-50 pb-2">
            <span class="text-gray-400">Type:</span>
            <span class="font-bold ${data.type === 'credit' ? 'text-green-600' : 'text-red-600'} uppercase">${data.type}</span>
        </div>
        <div class="flex justify-between border-b border-gray-50 pb-2">
            <span class="text-gray-400">Category:</span>
            <span class="font-bold text-brand-900">${data.category}</span>
        </div>
        <div class="flex justify-between border-b border-gray-50 pb-2">
            <span class="text-gray-400">Amount:</span>
            <span class="font-bold ${data.type === 'credit' ? 'text-green-600' : 'text-red-600'}">${data.amount}</span>
        </div>
        <div class="flex justify-between border-b border-gray-50 pb-2">
            <span class="text-gray-400">Status:</span>
            <span class="font-bold text-gray-900">${data.status}</span>
        </div>
        <div class="pt-2">
            <span class="text-gray-400 block mb-1">Description:</span>
            <p class="text-brand-900 font-medium">${data.desc}</p>
        </div>
    `;
        document.getElementById('receiptContent').innerHTML = content;
        document.getElementById('receiptModal').classList.remove('hidden');
    }

    function closeReceipt() {
        document.getElementById('receiptModal').classList.add('hidden');
    }
</script>