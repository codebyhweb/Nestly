<?php
/** @var $this \core\View */
/** @var $wallet \app\models\Wallet */
/** @var $owner mixed */
/** @var $transactions \app\models\WalletTransaction[] */
$this->title = 'Wallet Management: ' . ($owner->first_name ?? 'Account');
?>

<div class="py-12 bg-light-surface min-h-screen">
    <div class="max-w-5xl mx-auto px-6">
        <header class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <a href="/manage/finance/wallets" class="inline-flex items-center gap-2 text-dark-subtle hover:text-dark font-bold text-xs uppercase tracking-widest mb-4 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Wallets
                </a>
                <h1 class="text-3xl font-extrabold text-dark tracking-tight italic"><?= htmlspecialchars($owner->first_name . ' ' . $owner->last_name) ?></h1>
                <p class="text-dark-muted font-medium">Administrative wallet control and adjustment portal.</p>
            </div>
            
            <div class="bg-white p-6 rounded-[15px] border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Current Balance</p>
                <p class="text-3xl font-black text-brand-900 italic">₦<?= number_format($wallet->balance, 2) ?></p>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <!-- Transaction History -->
                <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-50">
                        <h3 class="text-sm font-bold text-dark uppercase tracking-widest">Transaction History</h3>
                    </div>
                    <div class="divide-y divide-gray-50">
                        <?php if (empty($transactions)): ?>
                            <div class="p-6 lg:p-10 text-center text-gray-400 italic">No transactions found for this wallet.</div>
                        <?php else: ?>
                            <?php foreach ($transactions as $tx): ?>
                                <div class="p-6 flex items-center justify-between hover:bg-gray-50/50 transition">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center <?= $tx->type === 'credit' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' ?>">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $tx->type === 'credit' ? 'M7 11l5-5m0 0l5 5m-5-5v12' : 'M17 13l-5 5m0 0l-5-5m5 5V6' ?>"></path></svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-dark"><?= htmlspecialchars($tx->description ?: 'System Transaction') ?></p>
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest"><?= htmlspecialchars($tx->reference) ?> • <?= date('M j, Y', strtotime($tx->created_at)) ?></p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-black <?= $tx->type === 'credit' ? 'text-green-600' : 'text-red-600' ?>">
                                            <?= $tx->type === 'credit' ? '+' : '-' ?> ₦<?= number_format($tx->amount, 2) ?>
                                        </p>
                                        <span class="text-[9px] font-bold text-gray-400 uppercase"><?= $tx->status ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <!-- Balance Adjustment Card -->
                <div class="glass-card p-6 lg:p-8 rounded-[2.5rem] shadow-2xl border border-dark/5 bg-dark text-white">
                    <h3 class="text-sm font-bold uppercase tracking-widest mb-6 opacity-70">Adjust Balance</h3>
                    
                    <form action="/manage/finance/wallets/<?= $wallet->uuid ?>/adjust" method="POST" class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-bold uppercase mb-2 opacity-60 px-1">Adjustment Type</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="credit" checked class="hidden peer">
                                    <div class="py-3 text-center border border-white/10 rounded-[15px] text-xs font-bold peer-checked:bg-white peer-checked:text-dark transition">Credit (+)</div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="debit" class="hidden peer">
                                    <div class="py-3 text-center border border-white/10 rounded-[15px] text-xs font-bold peer-checked:bg-red-600 peer-checked:text-white transition">Debit (-)</div>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold uppercase mb-2 opacity-60 px-1">Amount (₦)</label>
                            <input type="number" name="amount" step="0.01" required placeholder="0.00" class="w-full bg-white/5 border border-white/10 rounded-[15px] px-5 py-4 text-sm outline-none focus:ring-2 focus:ring-white/20 transition">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold uppercase mb-2 opacity-60 px-1">Reason / Note</label>
                            <textarea name="reason" rows="3" required placeholder="Describe the reason for adjustment..." class="w-full bg-white/5 border border-white/10 rounded-[15px] px-5 py-4 text-xs font-medium text-white outline-none focus:ring-2 focus:ring-white/20 transition"></textarea>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full py-4 bg-white text-dark rounded-[15px] font-black text-xs uppercase tracking-widest shadow-xl shadow-white/5 hover:bg-brand-50 transition active:scale-[0.98]" onclick="return confirm('WARNING: You are about to manually adjust a user\'s financial balance. This action will be logged. Continue?')">
                                Confirm Adjustment
                            </button>
                        </div>
                    </form>
                </div>

                <div class="p-6 bg-orange-50 border border-orange-100 rounded-[15px]">
                    <p class="text-[10px] font-black text-orange-800 uppercase tracking-widest mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                        Security Alert
                    </p>
                    <p class="text-xs text-orange-700/80 font-medium leading-relaxed italic">
                        All administrative balance adjustments are recorded in the system audit logs. Ensure you have proper authorization before performing this action.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
