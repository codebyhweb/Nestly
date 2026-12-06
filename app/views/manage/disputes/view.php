<?php
/** @var $dispute \app\models\Dispute */
/** @var $transaction \app\models\WalletTransaction */
?>

    <div class="mb-8">
        <a href="/manage/disputes" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-brand-900 transition mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Back to Disputes
        </a>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <h1 class="text-2xl lg:text-3xl font-bold text-brand-900">Dispute Details</h1>
                    <?= $dispute->getStatusBadge() ?>
                </div>
                <p class="text-gray-500 text-sm">Dispute ID: #<?= strtoupper(substr($dispute->uuid, 0, 8)) ?> • Transaction Ref: <?= $transaction->reference ?></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <!-- Dispute Details -->
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
                <h3 class="text-lg font-bold text-brand-900 mb-6">Complaint Information</h3>
                <div class="space-y-6">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Reason for Dispute</p>
                        <div class="bg-gray-50 rounded-[15px] p-6 text-gray-700 text-sm leading-relaxed border border-gray-100 italic">
                            "<?= $dispute->reason ?>"
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Raised By</p>
                            <p class="text-sm font-bold text-brand-900 capitalize"><?= $dispute->raised_by_type ?> (ID: <?= $dispute->raised_by_id ?>)</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Date Raised</p>
                            <p class="text-sm font-bold text-brand-900"><?= date('M d, Y • h:i A', strtotime($dispute->created_at)) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resolution Section -->
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
                <h3 class="text-lg font-bold text-brand-900 mb-6">Resolution Action</h3>
                
                <?php if ($dispute->status === 'resolved' || $dispute->status === 'rejected'): ?>
                    <div class="bg-green-50 border border-green-100 rounded-[15px] p-6 mb-6">
                        <div class="flex items-center gap-3 mb-2 text-green-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="font-bold">Dispute <?= ucfirst($dispute->status) ?></p>
                        </div>
                        <p class="text-green-600 text-sm mb-4"><?= $dispute->resolution ?></p>
                        <p class="text-[10px] text-green-500 font-bold uppercase">Resolved at <?= date('M d, Y', strtotime($dispute->resolved_at)) ?></p>
                    </div>
                <?php else: ?>
                    <form action="/manage/disputes/<?= $dispute->uuid ?>/resolve" method="POST" class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-brand-900 mb-2">Internal Resolution Note</label>
                            <textarea name="resolution" required rows="4" placeholder="Explain the outcome of this dispute..." class="w-full bg-gray-50 border border-gray-100 rounded-[15px] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 transition"></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <button name="status" value="rejected" class="bg-red-50 text-red-600 py-3 rounded-[15px] font-bold hover:bg-red-100 transition">
                                Reject Dispute
                            </button>
                            <button name="status" value="resolved" class="bg-brand-500 text-white py-3 rounded-[15px] font-bold hover:bg-brand-600 transition shadow-lg shadow-brand-500/20">
                                Mark as Resolved
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="space-y-6">
            <!-- Transaction Card -->
            <div class="bg-brand-900 rounded-[15px] p-6 text-white shadow-xl shadow-brand-900/20">
                <p class="text-white/60 text-[10px] font-bold uppercase tracking-widest mb-1">Related Transaction</p>
                <h3 class="text-2xl font-bold mb-4">₦<?= number_format($transaction->amount, 2) ?></h3>
                
                <div class="space-y-4 text-xs">
                    <div class="flex justify-between border-b border-white/10 pb-2">
                        <span class="text-white/60">Reference</span>
                        <span class="font-bold"><?= $transaction->reference ?></span>
                    </div>
                    <div class="flex justify-between border-b border-white/10 pb-2">
                        <span class="text-white/60">Type</span>
                        <span class="font-bold capitalize"><?= $transaction->type ?></span>
                    </div>
                    <div class="flex justify-between border-b border-white/10 pb-2">
                        <span class="text-white/60">Date</span>
                        <span class="font-bold"><?= date('M d, Y', strtotime($transaction->created_at)) ?></span>
                    </div>
                </div>
                
                <a href="/manage/transactions/<?= $transaction->id ?>" class="block w-full text-center py-3 bg-white/10 text-white rounded-[15px] font-bold text-xs hover:bg-white/20 transition mt-6">View Transaction Log</a>
            </div>

            <!-- Help & Guidance -->
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
                <h3 class="text-sm font-bold text-brand-900 mb-2">Resolution Guide</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Before resolving, ensure you've checked:</p>
                <ul class="text-[11px] text-gray-400 mt-3 space-y-2">
                    <li class="flex items-start gap-2"><svg class="w-3 h-3 text-brand-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Proof of payment uploaded by user</li>
                    <li class="flex items-start gap-2"><svg class="w-3 h-3 text-brand-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Agent's verification status</li>
                    <li class="flex items-start gap-2"><svg class="w-3 h-3 text-brand-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Past dispute history for both parties</li>
                </ul>
            </div>
        </div>
    </div>

