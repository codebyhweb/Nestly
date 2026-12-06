<?php
/** @var \app\models\AgentPayment[] $payments */
/** @var string $current_status */
?>

<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Transaction History</h1>
        <p class="text-gray-500 text-sm">Review all your financial activities on Nestly.</p>
    </div>
    <a href="/agent/payments" class="w-10 h-10 rounded-[15px] bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-brand-900 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
    </a>
</div>

<div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden mb-8">
    <div class="p-6 border-b border-gray-50 flex items-center gap-4 overflow-x-auto">
        <a href="/agent/payments/history" class="px-4 py-2 <?= !$current_status ? 'bg-brand-600 text-white shadow-lg shadow-brand-600/20' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' ?> rounded-[15px] text-xs font-bold transition whitespace-nowrap">
            All Transactions
        </a>
        <a href="/agent/payments/history?status=success" class="px-4 py-2 <?= $current_status === 'success' ? 'bg-green-600 text-white shadow-lg shadow-green-600/20' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' ?> rounded-[15px] text-xs font-bold transition whitespace-nowrap">
            Paid
        </a>
        <a href="/agent/payments/history?status=pending" class="px-4 py-2 <?= $current_status === 'pending' ? 'bg-amber-600 text-white shadow-lg shadow-amber-600/20' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' ?> rounded-[15px] text-xs font-bold transition whitespace-nowrap">
            Pending
        </a>
        <a href="/agent/payments/history?status=failed" class="px-4 py-2 <?= $current_status === 'failed' ? 'bg-red-600 text-white shadow-lg shadow-red-600/20' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' ?> rounded-[15px] text-xs font-bold transition whitespace-nowrap">
            Failed
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50/50">
                    <th class="px-6 py-4 text-sm font-bold text-gray-400 uppercase tracking-widest">Transaction Details</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-400 uppercase tracking-widest">Listing Reference</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-400 uppercase tracking-widest">Reference ID</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-400 uppercase tracking-widest">Amount</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-400 uppercase tracking-widest">Status</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-400 uppercase tracking-widest">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php if (empty($payments)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 mb-4">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <p class="text-gray-400 font-medium italic">No transactions found for the selected filter.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($payments as $payment): 
                        $listing = $payment->getListing();
                    ?>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-brand-900"><?= date('M d, Y', strtotime($payment->created_at)) ?></p>
                                <p class="text-sm text-gray-400 uppercase font-bold tracking-widest"><?= $payment->payment_method ?></p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-500 truncate max-w-[200px]"><?= $listing ? $listing->title : 'Account Topup' ?></p>
                            </td>
                            <td class="px-6 py-4">
                                <code class="text-sm font-mono bg-gray-50 px-2 py-1 rounded border border-gray-100"><?= $payment->reference ?></code>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-brand-900">₦<?= number_format($payment->amount, 2) ?></p>
                            </td>
                            <td class="px-6 py-4">
                                <?php if ($payment->status === 'success'): ?>
                                    <div class="flex items-center gap-1.5 text-green-600">
                                        <div class="w-1.5 h-1.5 rounded-full bg-green-600"></div>
                                        <span class="text-sm font-bold uppercase tracking-widest">Paid</span>
                                    </div>
                                <?php elseif ($payment->status === 'pending'): ?>
                                    <div class="flex items-center gap-1.5 text-amber-600">
                                        <div class="w-1.5 h-1.5 rounded-full bg-amber-600 animate-pulse"></div>
                                        <span class="text-sm font-bold uppercase tracking-widest">Pending</span>
                                    </div>
                                <?php else: ?>
                                    <div class="flex items-center gap-1.5 text-red-600">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span class="text-sm font-bold uppercase tracking-widest">Failed</span>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <button onclick='showReceipt(<?= json_encode([
                                    'ref' => $payment->reference,
                                    'date' => date('M d, Y h:i A', strtotime($payment->created_at)),
                                    'amount' => '₦' . number_format($payment->amount, 2),
                                    'type' => 'debit',
                                    'category' => 'Listing Payment',
                                    'desc' => $listing ? $listing->title : 'Account Topup',
                                    'status' => strtoupper($payment->status)
                                ]) ?>)' class="p-2 hover:bg-gray-100 rounded-[15px] text-brand-500 transition" title="View Receipt">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Receipt Modal -->
<div id="receiptModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-[15px] max-w-md w-full p-6 shadow-2xl transform transition-all border border-gray-100">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-brand-900">Transaction Receipt</h2>
            <button onclick="closeReceipt()" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <div class="space-y-4 text-sm" id="receiptContent">
            <!-- Content will be injected here -->
        </div>
        
        <div class="mt-6 flex gap-3">
            <button onclick="window.print()" class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-700 text-sm font-bold rounded-[15px] hover:bg-gray-200 transition flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2z"></path></svg>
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
            <span class="font-bold text-brand-900">${data.amount}</span>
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
