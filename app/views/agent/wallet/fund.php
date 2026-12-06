<div class="max-w-xl mx-auto">
    <div class="mb-8 flex items-center gap-4">
        <a href="/agent/wallet" class="w-10 h-10 rounded-[15px] bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-brand-900 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Fund Wallet</h1>
            <p class="text-gray-500 text-sm">Add money to your internal balance.</p>
        </div>
    </div>

    <div class="bg-white rounded-[15px] border border-gray-100 shadow-xl p-8 lg:p-6">
        <form id="fund-form" onsubmit="event.preventDefault(); openConfirmModal();">
            <div class="mb-8">
                <label class="block text-xs font-bold text-gray-400 mb-4 text-center">Select Amount (₦)</label>
                <div class="grid grid-cols-3 gap-4 mb-8">
                    <button type="button" onclick="setAmount(5000)" class="amount-btn p-4 rounded-[15px] border border-gray-100 text-sm font-bold text-brand-900 hover:bg-brand-50 hover:border-brand-200 transition">5,000</button>
                    <button type="button" onclick="setAmount(10000)" class="amount-btn p-4 rounded-[15px] border border-gray-100 text-sm font-bold text-brand-900 hover:bg-brand-50 hover:border-brand-200 transition">10,000</button>
                    <button type="button" onclick="setAmount(20000)" class="amount-btn p-4 rounded-[15px] border border-gray-100 text-sm font-bold text-brand-900 hover:bg-brand-50 hover:border-brand-200 transition">20,000</button>
                    <button type="button" onclick="setAmount(50000)" class="amount-btn p-4 rounded-[15px] border border-gray-100 text-sm font-bold text-brand-900 hover:bg-brand-50 hover:border-brand-200 transition">50,000</button>
                    <button type="button" onclick="setAmount(100000)" class="amount-btn p-4 rounded-[15px] border border-gray-100 text-sm font-bold text-brand-900 hover:bg-brand-50 hover:border-brand-200 transition">100,000</button>
                    <button type="button" onclick="document.getElementById('amount').focus()" class="p-4 rounded-[15px] border border-gray-100 text-sm font-bold text-gray-400 hover:bg-gray-50 transition italic">Custom</button>
                </div>

                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                        <span class="text-2xl font-bold text-gray-300">₦</span>
                    </div>
                    <input type="number" name="amount" id="amount" class="w-full pl-14 pr-6 py-4 bg-gray-50 border-none rounded-[15px] text-2xl font-bold text-brand-900 focus:ring-4 focus:ring-brand-500/10 outline-none transition text-center" placeholder="0.00" required>
                </div>
            </div>

            <div class="space-y-4 mb-8">
                <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-[15px] border border-gray-100">
                    <div class="w-10 h-10 rounded-[15px] bg-white border border-gray-100 flex items-center justify-center text-blue-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A9 9 0 1120.3 19.3a9 9 0 01-11.7-12.285"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-brand-900">Secure Payment Gateway</p>
                        <p class="text-sm text-gray-400 font-bold">Cards, USSD, Bank Transfer</p>
                    </div>
                    <div class="ml-auto w-5 h-5 rounded-full border-4 border-brand-600"></div>
                </div>
            </div>

            <button type="submit" class="w-full py-4 text-sm hover:bg-brand-700 transition shadow-2xl shadow-brand-600/30 rounded-[15px] font-bold">
                Continue to Payment
            </button>
        </form>
    </div>
</div>

<script>
function setAmount(val) {
    document.getElementById('amount').value = val;
    // Highlight button
    document.querySelectorAll('.amount-btn').forEach(btn => {
        if (btn.innerText.replace(',', '') == val) {
            btn.classList.add('bg-brand-50', 'border-brand-200', 'ring-2', 'ring-brand-500/20');
        } else {
            btn.classList.remove('bg-brand-50', 'border-brand-200', 'ring-2', 'ring-brand-500/20');
        }
    });
}

function openConfirmModal() {
    const amountInput = document.getElementById('amount').value;
    if (!amountInput || isNaN(amountInput) || Number(amountInput) < 100) {
        alert('Please enter a valid amount of at least ₦100');
        return;
    }
    
    const numAmount = Number(amountInput);
    document.getElementById('modal-input-amount').value = numAmount;
    document.getElementById('modal-display-amount').innerText = '₦' + numAmount.toLocaleString('en-NG', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    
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

<!-- Confirm Modal -->
<div id="confirm-modal" class="fixed inset-0 z-[100] hidden items-center justify-center">
    <div class="absolute inset-0 bg-brand-900/40 backdrop-blur-sm" onclick="closeConfirmModal()"></div>
    <div class="bg-white rounded-[15px] border border-gray-100 shadow-2xl p-6 lg:p-10 text-center relative z-10 max-w-md w-full mx-4 transform transition-all scale-95 opacity-0" id="confirm-modal-content">
        <div class="w-20 h-20 bg-green-50 text-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A9 9 0 1120.3 19.3a9 9 0 01-11.7-12.285"></path></svg>
        </div>
        
        <h2 class="text-xl font-bold text-brand-900 mb-1">Confirm Funding</h2>
        <p class="text-sm text-gray-500 mb-8">You're about to add funds to your wallet.</p>
        
        <div class="bg-gray-50 rounded-[15px] p-6 mb-8">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Total Amount</p>
            <p class="text-4xl font-bold text-brand-900" id="modal-display-amount">₦0.00</p>
        </div>
        
        <form action="/agent/wallet/initialize" method="POST">
            <input type="hidden" name="amount" id="modal-input-amount" value="0">
            <button type="submit" class="w-full bg-brand-600 text-white py-4 text-sm hover:bg-brand-700 transition shadow-xl mb-4 flex items-center justify-center gap-2 rounded-[15px] font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A9 9 0 1120.3 19.3a9 9 0 01-11.7-12.285"></path></svg>
                Pay Securely
            </button>
        </form>
        
        <button type="button" onclick="closeConfirmModal()" class="text-sm font-bold text-gray-400 hover:text-brand-500 transition">Cancel and Change Amount</button>
    </div>
</div>
