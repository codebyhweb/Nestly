<?php

/** @var $this \core\View */
/** @var $transactions \app\models\EscrowTransaction[] */
$this->title = 'Escrow Protection';
?>

    <div class="mb-8">
        <h1 class="text-xl font-bold text-brand-900 mb-1">Escrow Protection</h1>
        <p class="text-gray-500 text-sm">Your inspection fees are held securely until you confirm the visit.</p>
    </div>

    <?php
    $transactions = $transactions ?? [];
    $heldAmount = array_reduce($transactions, fn($sum, $t) => $sum + ($t->status === 'held' ? $t->amount : 0), 0);
    $releasedAmount = array_reduce($transactions, fn($sum, $t) => $sum + ($t->status === 'released' ? $t->amount : 0), 0);
    $disputeCount = count(array_filter($transactions, fn($t) => $t->status === 'disputed'));
    ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Escrow Stats Card -->
        <div class="lg:col-span-1 flex flex-col gap-8">
            <div class="bg-brand-900 rounded-[15px] p-6 lg:p-8 text-white relative overflow-hidden shadow-2xl shadow-brand-900/30 shrink-0">
                <div class="relative z-10">
                    <p class="text-white/60 text-sm font-medium mb-2">Total Securely Held</p>
                    <h2 class="text-4xl font-bold mb-8">₦<?= number_format($heldAmount, 2) ?></h2>

                    <div class="flex gap-4">
                        <a href="/me/support" class="flex-1 bg-white text-brand-900 py-3 rounded-[15px] font-bold text-center hover:bg-gray-100 transition shadow-lg">
                            Get Help
                        </a>
                    </div>
                </div>

                <!-- Abstract patterns -->
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-brand-800 rounded-full blur-3xl opacity-50"></div>
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-brand-500 rounded-full blur-3xl opacity-20"></div>
            </div>

            <div class="bg-white rounded-[15px] border border-gray-100 p-6 shadow-sm shrink-0">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Escrow Overview</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 rounded-[15px] bg-green-50">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-100 text-green-500 rounded-[15px] flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="font-bold text-green-700 text-sm">Released</span>
                        </div>
                        <span class="font-bold text-green-700">₦<?= number_format($releasedAmount, 2) ?></span>
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-[15px] bg-red-50">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-red-100 text-red-500 rounded-[15px] flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="font-bold text-red-700 text-sm">Disputes</span>
                        </div>
                        <span class="font-bold text-red-700"><?= $disputeCount ?></span>
                    </div>
                </div>
            </div>

            <!-- Protection Banner -->
            <div class="bg-brand-900 rounded-[15px] p-6 text-white relative overflow-hidden shrink-0 hidden lg:block">
                <div class="relative z-10">
                    <h3 class="text-lg font-bold mb-2">Nestly Guarantee</h3>
                    <p class="text-brand-200 text-xs leading-relaxed mb-4">
                        Never pay full rent before seeing the apartment. We only release funds to agents when you give the green light.
                    </p>
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center gap-2 text-[10px] font-bold">
                            <svg class="w-4 h-4 text-brand-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            100% Refund on No-Show
                        </div>
                    </div>
                </div>
                <svg class="absolute right-0 bottom-0 text-white/5 w-48 h-48 -mr-12 -mb-12" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden h-full flex flex-col">
                <div class="p-6 border-b border-gray-50 flex items-center justify-between shrink-0">
                    <h3 class="font-bold text-brand-900">Escrow Transactions</h3>
                </div>

                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50 bg-gray-50/50">
                                <th class="px-6 py-4">Apartment / Agent</th>
                                <th class="px-6 py-4">Amount</th>
                                <th class="px-6 py-4">Inspection</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php if (empty($transactions)): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic text-sm">No escrow transactions found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($transactions as $tx):
                                    $listing = $tx->getListing();
                                    $agent = $tx->getAgent();
                                ?>
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4">
                                            <p class="text-sm font-bold text-brand-900 truncate max-w-[200px]"><?= $listing ? htmlspecialchars($listing->title) : 'Unknown Property' ?></p>
                                            <p class="text-[10px] text-gray-400 font-medium"><?= $agent ? htmlspecialchars($agent->getDisplayName()) : 'Unknown Agent' ?></p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-sm text-brand-900">₦<?= number_format($tx->amount, 2) ?></p>
                                            <p class="text-[10px] text-gray-400 font-medium"><?= date('M d, Y', strtotime($tx->created_at)) ?></p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <?php if ($tx->inspection_date): ?>
                                                <div class="text-[11px] font-bold text-brand-900">
                                                    <?= date('M j, Y', strtotime($tx->inspection_date)) ?>
                                                </div>
                                                <div class="text-[10px] text-gray-400 font-medium">
                                                    <?= date('H:i A', strtotime($tx->inspection_time)) ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-[10px] text-orange-500 font-bold uppercase tracking-wider italic">Not Scheduled</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <?php
                                            $badgeClass = 'bg-gray-50 text-gray-600';
                                            if ($tx->status === 'held') $badgeClass = 'bg-blue-50 text-blue-600';
                                            if ($tx->status === 'released') $badgeClass = 'bg-green-50 text-green-600';
                                            if ($tx->status === 'disputed') $badgeClass = 'bg-red-50 text-red-600';
                                            ?>
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider <?= $badgeClass ?>">
                                                <?= $tx->status ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <?php if ($tx->status === 'held'): ?>
                                                <div class="flex flex-col items-end gap-2">
                                                    <?php if (!$tx->inspection_date): ?>
                                                        <button onclick="openScheduleModal('<?= $tx->uuid ?>')" class="bg-orange-500 hover:bg-orange-600 text-white text-[10px] font-bold px-3 py-1.5 rounded-[15px] transition w-full text-center">Schedule Visit</button>
                                                    <?php endif; ?>
                                                    <div class="flex items-center justify-end gap-2">
                                                        <form action="/me/escrow/release" method="POST" onsubmit="return confirm('Release funds to agent? This means you have visited and are satisfied.')">
                                                            <input type="hidden" name="uuid" value="<?= $tx->uuid ?>">
                                                            <button type="submit" class="bg-brand-500 hover:bg-brand-600 text-white text-[10px] font-bold px-3 py-1.5 rounded-[15px] transition">Confirm</button>
                                                        </form>
                                                        <form action="/me/escrow/dispute" method="POST" onsubmit="return confirm('Raise a dispute? Our team will look into this.')">
                                                            <input type="hidden" name="uuid" value="<?= $tx->uuid ?>">
                                                            <button type="submit" class="bg-red-50 text-red-500 hover:bg-red-500 hover:text-white text-[10px] font-bold px-3 py-1.5 rounded-[15px] transition">Report</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-[11px] text-gray-300 italic">No actions available</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Mobile Protection Banner -->
        <div class="lg:col-span-3 bg-brand-900 rounded-[15px] p-6 text-white relative overflow-hidden lg:hidden block">
            <div class="relative z-10">
                <h3 class="text-lg font-bold mb-2">Nestly Guarantee</h3>
                <p class="text-brand-200 text-xs leading-relaxed mb-4">
                    Never pay full rent before seeing the apartment. We only release funds to agents when you give the green light.
                </p>
                <div class="flex flex-col gap-2">
                    <div class="flex items-center gap-2 text-[10px] font-bold">
                        <svg class="w-4 h-4 text-brand-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        100% Refund on No-Show
                    </div>
                </div>
            </div>
            <svg class="absolute right-0 bottom-0 text-white/5 w-48 h-48 -mr-12 -mb-12" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
        </div>

    </div>
</div>

<!-- Schedule Modal -->
<div id="schedule-modal" class="fixed inset-0 bg-brand-900/60 backdrop-blur-sm z-[100] hidden items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] w-full max-w-md overflow-hidden shadow-2xl transform transition-all duration-300 scale-95 opacity-0" id="schedule-modal-content">
        <div class="p-6 lg:p-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-brand-900">Schedule Inspection</h3>
                <button onclick="closeScheduleModal()" class="text-gray-400 hover:text-brand-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form action="/me/escrow/schedule" method="POST" class="space-y-6">
                <input type="hidden" name="uuid" id="schedule-uuid">

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Select Date</label>
                    <input type="date" name="inspection_date" required class="w-full px-5 py-4 bg-gray-50 border-none rounded-[15px] text-sm focus:ring-2 focus:ring-brand-500/20 outline-none transition font-medium">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Select Time</label>
                    <input type="time" name="inspection_time" required class="w-full px-5 py-4 bg-gray-50 border-none rounded-[15px] text-sm focus:ring-2 focus:ring-brand-500/20 outline-none transition font-medium">
                </div>

                <div class="bg-blue-50 p-4 rounded-[15px] flex gap-3">
                    <svg class="w-5 h-5 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-[11px] text-blue-700 leading-relaxed font-medium">
                        The agent will be notified of your proposed time. Please ensure you arrive promptly at the location.
                    </p>
                </div>

                <button type="submit" class="w-full py-4 bg-brand-900 text-white rounded-[15px] font-bold hover:bg-brand-500 transition shadow-xl shadow-brand-500/20">
                    Confirm Schedule
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function openScheduleModal(uuid) {
        document.getElementById('schedule-uuid').value = uuid;
        const modal = document.getElementById('schedule-modal');
        const content = document.getElementById('schedule-modal-content');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeScheduleModal() {
        const modal = document.getElementById('schedule-modal');
        const content = document.getElementById('schedule-modal-content');
        content.classList.replace('scale-100', 'scale-95');
        content.classList.replace('opacity-100', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }
</script>
