<?php

/** @var $this \core\View */
/** @var $wallet \app\models\Wallet */
$this->title = 'Fund Wallet';

// Fallback to avoid lint errors if $wallet is not passed
if (!isset($wallet)) {
    $wallet = \app\models\Wallet::getForOwner('user', \core\Auth::user()->id);
}
?>

<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-xl font-bold text-brand-900 mb-1">Fund Wallet</h1>
        <p class="text-gray-500 text-sm">Add funds to your account securely.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Current Balance (Mobile: Top, Desktop: Top Right) -->
        <div class="lg:col-span-4 lg:col-start-9 lg:row-start-1 order-1">
            <div class="bg-brand-50 rounded-[15px] p-6 border border-brand-100">
                <p class="text-[10px] font-bold text-brand-400 uppercase tracking-widest mb-1">Current Balance</p>
                <h3 class="text-2xl font-black text-brand-900">₦<?= number_format($wallet->balance, 2) ?></h3>
            </div>
        </div>

        <!-- Main Content: col-8 -->
        <div class="lg:col-span-8 lg:col-start-1 lg:row-start-1 lg:row-span-2 order-2">
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
                <form id="fund-form" onsubmit="event.preventDefault(); openConfirmModal();">
                    <div class="mb-8">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">How much would you like to add?</label>
                        <div class="relative">
                            <span class="absolute left-6 top-1/2 -translate-y-1/2 text-xl text-gray-300">₦</span>
                            <input type="number" name="amount" id="amount-input" step="0.01" min="100" placeholder="0.00"
                                class="w-full px-10 lg:px-10 py-3.5 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition text-brand-900 placeholder-gray-400 bg-white" required autofocus>
                        </div>
                        <p class="mt-3 text-[11px] text-gray-400 font-medium">Minimum funding amount is <span class="text-brand-500">₦100.00</span></p>
                    </div>

                    <div class="mb-10">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Quick Presets</label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <?php foreach ([1000, 2000, 5000, 10000] as $preset): ?>
                                <button type="button" onclick="document.getElementById('amount-input').value = '<?= $preset ?>'"
                                    class="py-4 px-4 bg-gray-50 border border-gray-100 rounded-[15px] text-sm font-bold text-brand-900 hover:border-brand-500 hover:bg-brand-50/50 transition">
                                    ₦<?= number_format($preset) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-brand-900 text-white py-4 text-sm hover:bg-brand-600 transition shadow-xl shadow-brand-900/20 flex items-center justify-center gap-3 rounded-[15px] font-bold">
                        <span>Continue to Payment</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7M5 12h16"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- Payment Info (Mobile: Bottom, Desktop: Bottom Right) -->
        <div class="lg:col-span-4 lg:col-start-9 lg:row-start-2 order-3">
            <!-- Payment Info -->
            <div class="bg-white rounded-[15px] border border-gray-100 p-6 shadow-sm">
                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Secure Payment</h4>
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 bg-blue-50 rounded-[15px] flex items-center justify-center text-blue-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A9 9 0 1120.3 19.3a9 9 0 01-11.7-12.285"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-brand-900">Encrypted Gateway</p>
                        <p class="text-[10px] text-gray-400">Card, Bank Transfer, USSD</p>
                    </div>
                </div>

                <div class="space-y-4 pt-4 border-t border-gray-50">
                    <div class="flex gap-3">
                        <div class="w-5 h-5 bg-green-50 text-green-500 rounded-full flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <p class="text-[10px] text-gray-500 leading-relaxed font-medium">Instant wallet funding after successful payment</p>
                    </div>
                    <div class="flex gap-3">
                        <div class="w-5 h-5 bg-green-50 text-green-500 rounded-full flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <p class="text-[10px] text-gray-500 leading-relaxed font-medium">PCI DSS Compliant Security</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirm Modal -->
<div id="confirm-modal" class="fixed inset-0 z-[100] hidden items-center justify-center">
    <div class="absolute inset-0 bg-brand-900/40 backdrop-blur-sm" onclick="closeConfirmModal()"></div>
    <div class="bg-white rounded-[15px] border border-gray-100 shadow-2xl p-6 lg:p-10 text-center relative z-10 max-w-md w-full mx-4 transform transition-all scale-95 opacity-0" id="confirm-modal-content">
        <div class="w-20 h-20 bg-green-50 text-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A9 9 0 1120.3 19.3a9 9 0 01-11.7-12.285"></path>
            </svg>
        </div>

        <h2 class="text-xl font-bold text-brand-900 mb-1">Confirm Funding</h2>
        <p class="text-sm text-gray-500 mb-8">You're about to add funds to your wallet.</p>

        <div class="bg-gray-50 rounded-[15px] p-6 mb-8">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Total Amount</p>
            <p class="text-4xl font-bold text-brand-900" id="modal-display-amount">₦0.00</p>
        </div>

        <form action="/me/wallet/initialize" method="POST">
            <input type="hidden" name="amount" id="modal-input-amount" value="0">
            <button type="submit" class="w-full bg-brand-900 text-white py-4 text-sm hover:bg-brand-800 transition shadow-xl mb-4 flex items-center justify-center gap-2 rounded-[15px] font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A9 9 0 1120.3 19.3a9 9 0 01-11.7-12.285"></path>
                </svg>
                Pay Securely
            </button>
        </form>

        <button type="button" onclick="closeConfirmModal()" class="text-sm font-bold text-gray-400 hover:text-brand-500 transition">Cancel and Change Amount</button>
    </div>
</div>

<script>
    function openConfirmModal() {
        const amountInput = document.getElementById('amount-input').value;
        if (!amountInput || isNaN(amountInput) || Number(amountInput) < 100) {
            alert('Please enter a valid amount of at least ₦100');
            return;
        }

        const numAmount = Number(amountInput);
        document.getElementById('modal-input-amount').value = numAmount;
        document.getElementById('modal-display-amount').innerText = '₦' + numAmount.toLocaleString('en-NG', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        const modal = document.getElementById('confirm-modal');
        const modalContent = document.getElementById('confirm-modal-content');

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        // Trigger animation
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeConfirmModal() {
        const modal = document.getElementById('confirm-modal');
        const modalContent = document.getElementById('confirm-modal-content');

        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }, 200);
    }
</script>