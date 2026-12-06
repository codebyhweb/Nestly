<?php
/** @var \app\models\Listing $listing */
/** @var float $amount */
/** @var float $walletBalance */

if (!isset($walletBalance)) {
    $wallet = \app\models\Wallet::getForOwner('agent', \core\Auth::user()->id);
    $walletBalance = $wallet->balance;
}
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8 flex items-center gap-4">
        <a href="/agent/listings" class="w-10 h-10 rounded-[15px] bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-brand-900 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Secure Checkout</h1>
            <p class="text-gray-500 text-sm">Promote your listing for better visibility.</p>
        </div>
    </div>

    <div class="bg-white rounded-[15px] border border-gray-100 shadow-xl overflow-hidden">
        <div class="p-8 lg:p-6 border-b border-gray-50">
            <h3 class="text-sm font-bold text-brand-900 uppercase tracking-widest mb-6">Order Summary</h3>
            
            <div class="flex items-start gap-6 p-6 bg-gray-50 rounded-[15px] border border-gray-100 mb-8">
                <div class="w-20 h-20 rounded-[15px] bg-brand-100 text-brand-600 flex items-center justify-center shrink-0">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div>
                    <h4 class="font-bold text-brand-900 text-lg mb-1"><?= $listing->title ?></h4>
                    <p class="text-sm text-gray-500 line-clamp-1"><?= $listing->location ?></p>
                    <div class="mt-2 flex items-center gap-2">
                        <span class="px-2 py-0.5 bg-brand-600 text-white text-sm font-bold rounded-full uppercase tracking-tighter">Premium Listing</span>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500 font-medium">Standard Promotion Fee</span>
                    <span class="text-brand-900 font-bold">₦<?= number_format($amount, 2) ?></span>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500 font-medium">Taxes & Charges</span>
                    <span class="text-brand-900 font-bold">₦0.00</span>
                </div>
                <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-lg font-bold text-brand-900">Total</span>
                    <span class="text-2xl font-bold text-brand-600">₦<?= number_format($amount, 2) ?></span>
                </div>
            </div>
        </div>

        <div class="p-8 lg:p-6 bg-gray-50/50">
            <h3 class="text-sm font-bold text-brand-900 uppercase tracking-widest mb-6">Payment Method</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-10">
                <div class="payment-method p-4 bg-white border-2 border-brand-600 rounded-[15px] flex items-center gap-4 cursor-pointer transition" data-method="paystack">
                    <div class="radio-indicator w-4 h-4 rounded-full border-4 border-brand-600"></div>
                    <div>
                        <p class="text-sm font-bold text-brand-900">Secure Payment</p>
                        <p class="text-sm text-gray-400 uppercase tracking-widest font-bold">Cards, Bank, Transfer</p>
                    </div>
                </div>
                <div class="payment-method p-4 bg-white border border-gray-100 rounded-[15px] flex items-center gap-4 cursor-pointer transition <?= $walletBalance < $amount ? 'opacity-50 grayscale' : '' ?>" data-method="wallet">
                    <div class="radio-indicator w-4 h-4 rounded-full border border-gray-200"></div>
                    <div>
                        <p class="text-sm font-bold text-brand-900">Digital Wallet</p>
                        <p class="text-sm text-gray-400 uppercase tracking-widest font-bold">Balance: ₦<?= number_format($walletBalance, 2) ?></p>
                    </div>
                    <?php if ($walletBalance < $amount): ?>
                        <div class="ml-auto">
                            <a href="/agent/wallet/fund" class="text-sm font-bold text-brand-600 uppercase tracking-widest hover:underline">Fund</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <button id="pay-btn" class="w-full py-4 text-sm hover:bg-black transition shadow-2xl shadow-brand-900/20 flex items-center justify-center gap-3 rounded-[15px] font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Pay ₦<?= number_format($amount, 2) ?>
            </button>
            
            <p class="text-center text-sm text-gray-400 mt-6 uppercase tracking-widest font-bold">Secure SSL Encrypted Payment</p>
        </div>
    </div>
</div>

<script>
let selectedMethod = 'paystack';

document.querySelectorAll('.payment-method').forEach(method => {
    method.addEventListener('click', function() {
        if (this.classList.contains('grayscale')) return;
        
        selectedMethod = this.getAttribute('data-method');
        
        // Update UI
        document.querySelectorAll('.payment-method').forEach(m => {
            m.classList.remove('border-brand-600', 'border-2');
            m.classList.add('border-gray-100', 'border');
            m.querySelector('.radio-indicator').classList.remove('border-4', 'border-brand-600');
            m.querySelector('.radio-indicator').classList.add('border');
        });
        
        this.classList.add('border-brand-600', 'border-2');
        this.classList.remove('border-gray-100', 'border');
        this.querySelector('.radio-indicator').classList.add('border-4', 'border-brand-600');
    });
});

document.getElementById('pay-btn').addEventListener('click', function() {
    const btn = this;
    btn.disabled = true;
    const originalContent = btn.innerHTML;
    
    btn.innerHTML = `
        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        Processing...
    `;

            if (selectedMethod === 'paystack') {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/agent/payments/initialize';
                
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'listing_uuid';
                input.value = '<?= $listing->uuid ?>';
                form.appendChild(input);
                
                document.body.appendChild(form);
                form.submit();
            } else {
                // Pay via Wallet
                verifyPayment('/agent/payments/wallet', { listing_uuid: '<?= $listing->uuid ?>' });
            }

    function verifyPayment(url, body) {
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(body)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = '/agent/payments?success=true';
            } else {
                showError(data.message || 'Payment failed.');
                btn.disabled = false;
                btn.innerHTML = originalContent;
            }
        })
        .catch(err => {
            showError('An error occurred. Please try again.');
            btn.disabled = false;
            btn.innerHTML = originalContent;
        });
    }
});
</script>
