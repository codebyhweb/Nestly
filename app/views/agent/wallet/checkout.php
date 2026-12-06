<?php
/** @var float $amount */
?>

<div class="max-w-xl mx-auto">
    <div class="mb-8 flex items-center gap-4 text-center justify-center">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Confirm Funding</h1>
            <p class="text-gray-500 text-sm">Securely fund your agent wallet.</p>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-2xl p-6 lg:p-12 text-center relative overflow-hidden">
        <div class="w-24 h-24 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center mx-auto mb-8">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
        </div>

        <h2 class="text-2xl font-bold text-brand-900 mb-2">Checkout</h2>
        <p class="text-gray-400 text-sm mb-10">You are about to be redirected to our secure payment gateway.</p>

        <div class="p-6 bg-gray-50 rounded-[15px] border border-gray-100 mb-10">
            <div class="flex justify-between items-center mb-2">
                <span class="text-xs font-bold text-gray-400">Total Amount</span>
                <span class="text-2xl font-bold text-brand-900">₦<?= number_format($amount, 2) ?></span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs font-bold text-gray-400">Fee</span>
                <span class="text-xs font-bold text-green-600 uppercase tracking-tighter">Inclusive</span>
            </div>
        </div>

        <form action="/agent/wallet/initialize" method="POST">
            <input type="hidden" name="amount" value="<?= $amount ?>">
            <button type="submit" class="w-full py-4 text-sm hover:bg-black transition shadow-2xl shadow-brand-900/20 flex items-center justify-center gap-3 rounded-[15px] font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Pay ₦<?= number_format($amount, 2) ?>
            </button>
        </form>
        
        <div class="mt-8 flex items-center justify-center gap-4 grayscale opacity-50">
             <img src="https://api.hwebpay.com/assets/img/logo-dark.png" alt="HwebPay" class="h-4">
        </div>
    </div>
</div>
