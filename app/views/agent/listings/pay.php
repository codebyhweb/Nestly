<?php
/** @var $listing \app\models\Listing */
/** @var $wallet \app\models\Wallet */
?>

<div class="max-w-3xl mx-auto py-12 px-6">
    <div class="text-center mb-12">
        <div class="w-20 h-20 bg-brand-50 text-brand-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-xl shadow-brand-500/10">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        </div>
        <h1 class="text-3xl font-bold text-brand-900 mb-2">Publish Your Listing</h1>
        <p class="text-gray-500">You're one step away from reaching thousands of students.</p>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-2xl overflow-hidden">
        <div class="p-8 lg:p-6">
            <div class="flex flex-col md:flex-row gap-10">
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-brand-900 mb-6">Listing Summary</h3>
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between items-center py-3 border-b border-gray-50">
                            <span class="text-gray-500 text-sm">Property</span>
                            <span class="font-bold text-brand-900 text-sm"><?= htmlspecialchars($listing->title) ?></span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-gray-50">
                            <span class="text-gray-500 text-sm">Publication Fee</span>
                            <span class="font-bold text-brand-900 text-sm">₦2,000.00</span>
                        </div>
                        <div class="flex justify-between items-center py-3">
                            <span class="text-gray-500 text-sm">Duration</span>
                            <span class="font-bold text-green-600 text-sm">Unlimited (Until Sold)</span>
                        </div>
                    </div>

                    <div class="bg-brand-50 rounded-[15px] p-6 mb-8">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-brand-900 text-xs font-bold uppercase tracking-wider">Your Wallet Balance</span>
                            <a href="/agent/wallet" class="text-[10px] font-bold text-brand-600 hover:underline">Top Up</a>
                        </div>
                        <p class="text-2xl font-bold text-brand-900">₦<?= number_format($wallet->balance, 2) ?></p>
                    </div>
                </div>

                <div class="w-full md:w-80 shrink-0">
                    <div class="bg-brand-900 rounded-[15px] p-6 lg:p-8 text-white h-full flex flex-col justify-between">
                        <div>
                            <h4 class="text-lg font-bold mb-2">Ready to Go Live?</h4>
                            <p class="text-brand-300 text-sm mb-8 leading-relaxed">Publishing your listing allows students to see it in search results and contact you directly.</p>
                            
                            <ul class="space-y-4 mb-10">
                                <li class="flex items-center gap-3 text-xs text-brand-100">
                                    <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    High-visibility search listing
                                </li>
                                <li class="flex items-center gap-3 text-xs text-brand-100">
                                    <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Instant student notifications
                                </li>
                                <li class="flex items-center gap-3 text-xs text-brand-100">
                                    <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Direct chat with prospects
                                </li>
                            </ul>
                        </div>

                        <form action="/agent/listings/activate" method="POST">
                            <input type="hidden" name="uuid" value="<?= $listing->uuid ?>">
                            <?php if ($wallet->balance >= 2000): ?>
                                <button type="submit" class="w-full py-4 bg-brand-500 text-white rounded-[15px] font-bold hover:bg-white hover:text-brand-900 transition shadow-xl shadow-brand-500/20">
                                    Pay ₦2,000 & Publish
                                </button>
                            <?php else: ?>
                                <a href="/agent/wallet/fund" class="block w-full py-4 bg-red-500 text-white text-center rounded-[15px] font-bold hover:bg-red-600 transition shadow-xl shadow-red-500/20">
                                    Insufficient Balance
                                </a>
                                <p class="text-[10px] text-center mt-3 text-brand-400 italic">Please fund your wallet to continue.</p>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <p class="text-center text-gray-400 text-xs mt-8">
        By publishing, you agree to Nestly's <a href="#" class="underline">Terms of Service</a> and <a href="#" class="underline">Listing Policies</a>.
    </p>
</div>
