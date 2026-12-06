<?php
/** @var \core\Router $this */
/** @var \app\models\Listing $listing */
/** @var \app\models\Agent $agent */
$this->title = 'Moderate Listing: ' . $listing->title;
?>

<div class="py-12 bg-light-surface min-h-screen">
    <div class="max-w-5xl mx-auto px-6">
        <header class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <a href="/manage/listings" class="inline-flex items-center gap-2 text-dark-subtle hover:text-dark font-bold text-xs uppercase tracking-widest mb-4 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Listings
                </a>
                <h1 class="text-3xl font-extrabold text-dark tracking-tight italic"><?= htmlspecialchars($listing->title) ?></h1>
                <p class="text-dark-muted font-medium">Review property details and moderate status.</p>
            </div>
            
            <div class="flex items-center gap-3">
                <form action="/manage/listings/<?= $listing->uuid ?>/flag" method="POST">
                    <button type="submit" class="px-5 py-3 <?= $listing->is_flagged ? 'bg-red-500 text-white' : 'bg-white text-gray-500' ?> rounded-[15px] text-xs font-bold transition shadow-sm border border-transparent">
                        <?= $listing->is_flagged ? 'Unflag Listing' : 'Flag as Fake/Suspicious' ?>
                    </button>
                </form>
                <form action="/manage/listings/<?= $listing->uuid ?>/delete" method="POST" onsubmit="return confirm('CRITICAL: Permanent removal. Proceed?')">
                    <button type="submit" class="px-5 py-3 bg-red-50 text-red-600 rounded-[15px] text-xs font-bold transition hover:bg-red-600 hover:text-white border border-red-100 shadow-sm">
                        Remove Fake
                    </button>
                </form>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <!-- Main Info Card -->
                <div class="glass-card p-6 lg:p-8 rounded-[15px] shadow-sm border border-white/40">
                    <div class="flex items-center justify-between mb-8">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-brand-50 rounded-[15px] flex items-center justify-center text-brand-900">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            </div>
                            <h2 class="text-xl font-bold text-dark">Property Details</h2>
                        </div>
                        <?php 
                            $statusClass = 'bg-gray-100 text-gray-400';
                            if ($listing->status === 'active') $statusClass = 'bg-green-100 text-green-600';
                            if ($listing->status === 'pending') $statusClass = 'bg-orange-100 text-orange-500';
                            if ($listing->status === 'rejected') $statusClass = 'bg-red-100 text-red-600';
                        ?>
                        <span class="px-4 py-1.5 <?= $statusClass ?> text-[10px] font-bold rounded-full uppercase tracking-widest">
                            <?= $listing->status ?>
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-8 mb-8">
                        <div>
                            <p class="text-[10px] font-bold text-dark-subtle uppercase tracking-widest mb-1">Yearly Rent</p>
                            <p class="text-2xl font-black text-brand-900 italic">₦<?= number_format($listing->recurring_payment, 2) ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-dark-subtle uppercase tracking-widest mb-1">Location</p>
                            <p class="text-lg font-bold text-dark italic leading-tight"><?= htmlspecialchars($listing->location) ?></p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <p class="text-[10px] font-bold text-dark-subtle uppercase tracking-widest">Description</p>
                        <div class="text-sm text-gray-600 leading-relaxed font-medium bg-gray-50/50 p-6 rounded-[15px] border border-gray-50">
                            <?= nl2br(htmlspecialchars($listing->description)) ?>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
                        <div class="p-4 bg-gray-50 rounded-[15px] border border-gray-100 text-center">
                            <p class="text-[9px] font-bold text-gray-400 uppercase mb-1">Rooms</p>
                            <p class="text-sm font-bold text-dark"><?= $listing->number_of_rooms ?></p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-[15px] border border-gray-100 text-center">
                            <p class="text-[9px] font-bold text-gray-400 uppercase mb-1">Roommates?</p>
                            <p class="text-sm font-bold text-dark"><?= $listing->roommate_slots > 0 ? 'Allowed' : 'No' ?></p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-[15px] border border-gray-100 text-center">
                            <p class="text-[9px] font-bold text-gray-400 uppercase mb-1">Kitchen</p>
                            <p class="text-sm font-bold text-dark"><?= ucfirst($listing->kitchen_type ?? 'private') ?></p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-[15px] border border-gray-100 text-center">
                            <p class="text-[9px] font-bold text-gray-400 uppercase mb-1">Type</p>
                            <p class="text-sm font-bold text-dark"><?= ucfirst($listing->property_type) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <!-- Agent Info Card -->
                <div class="glass-card p-6 lg:p-8 rounded-[15px] shadow-sm border border-white/40">
                    <h3 class="text-sm font-bold text-dark uppercase tracking-widest mb-6">Listing Agent</h3>
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-full bg-dark text-white flex items-center justify-center font-bold">
                            <?= strtoupper(substr($agent->first_name, 0, 1) . substr($agent->last_name, 0, 1)) ?>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-dark"><?= htmlspecialchars($agent->first_name . ' ' . $agent->last_name) ?></p>
                            <p class="text-[10px] text-gray-400 font-bold"><?= htmlspecialchars($agent->company_name) ?></p>
                        </div>
                    </div>
                    <a href="/manage/agents/<?= $agent->uuid ?>" class="block w-full py-3 bg-gray-100 text-dark text-center rounded-[15px] text-xs font-bold hover:bg-dark hover:text-white transition">View Agent Profile</a>
                </div>

                <!-- Moderation Controls -->
                <div class="glass-card p-6 lg:p-8 rounded-[15px] shadow-2xl border border-dark/5 bg-dark text-white">
                    <h3 class="text-sm font-bold uppercase tracking-widest mb-6 opacity-70">Moderation Actions</h3>
                    
                    <?php if ($listing->status !== 'active'): ?>
                        <form action="/manage/listings/<?= $listing->uuid ?>/approve" method="POST" class="mb-4">
                            <button type="submit" class="w-full py-4 bg-white text-dark rounded-[15px] font-bold hover:bg-brand-50 transition shadow-xl shadow-white/5">
                                Approve & Go Live
                            </button>
                        </form>
                    <?php endif; ?>

                    <div x-data="{ showReject: false }">
                        <button @click="showReject = !showReject" class="w-full py-4 bg-red-600/20 text-red-100 border border-red-500/30 rounded-[15px] font-bold hover:bg-red-600 transition mb-4">
                            Reject Listing
                        </button>
                        
                        <div x-show="showReject" x-transition class="bg-dark-subtle p-6 rounded-[15px] border border-white/10 mt-2">
                            <form action="/manage/listings/<?= $listing->uuid ?>/reject" method="POST">
                                <label class="block text-[10px] font-bold uppercase mb-2 opacity-60">Reason for Rejection</label>
                                <textarea name="rejection_reason" rows="3" required class="w-full bg-dark border border-white/10 rounded-[15px] p-3 text-xs focus:ring-1 focus:ring-white/50 outline-none mb-4" placeholder="e.g., Blurred images, suspicious pricing, invalid address..."></textarea>
                                <button type="submit" class="w-full py-3 bg-red-600 text-white rounded-[15px] text-xs font-bold shadow-lg shadow-red-900/40">Confirm Rejection</button>
                            </form>
                        </div>
                    </div>

                    <?php if ($listing->rejection_reason): ?>
                        <div class="mt-6 pt-6 border-t border-white/10">
                            <p class="text-[10px] font-bold uppercase mb-2 text-red-400">Current Rejection Reason</p>
                            <p class="text-xs text-gray-300 italic">"<?= htmlspecialchars($listing->rejection_reason) ?>"</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
