<?php
/** @var $this \core\View */
/** @var $amount float */
$this->title = 'Checkout';
?>

<div class="flex-1 overflow-y-auto p-3 lg:p-5 custom-scrollbar flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-[15px] border border-gray-100 shadow-2xl p-6 lg:p-10 text-center">
        <div class="w-20 h-20 bg-green-50 text-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A9 9 0 1120.3 19.3a9 9 0 01-11.7-12.285"></path></svg>
        </div>
        
        <h2 class="text-xl font-bold text-brand-900 mb-1">Confirm Funding</h2>
        <p class="text-sm text-gray-500 mb-8">You're about to add funds to your wallet.</p>
        
        <div class="bg-gray-50 rounded-[15px] p-6 mb-8">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Total Amount</p>
            <p class="text-4xl font-bold text-brand-900">₦<?= number_format($amount, 2) ?></p>
        </div>
        
        <form action="/me/wallet/initialize" method="POST">
            <input type="hidden" name="amount" value="<?= $amount ?>">
            <button type="submit" class="w-full bg-brand-900 text-white py-4 text-sm hover:bg-brand-800 transition shadow-xl mb-4 flex items-center justify-center gap-2 rounded-[15px] font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A9 9 0 1120.3 19.3a9 9 0 01-11.7-12.285"></path></svg>
                Pay Securely
            </button>
        </form>
        
        <a href="/me/wallet/fund" class="text-sm font-bold text-gray-400 hover:text-brand-500 transition">Cancel and Change Amount</a>
    </div>
</div>
