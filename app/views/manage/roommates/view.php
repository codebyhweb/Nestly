<?php
/** @var $this \core\View */
/** @var $request \app\models\RoommateRequest */
/** @var $user \app\models\User */
$this->title = 'Moderate Roommate Request: ' . $request->title;
?>

<div class="py-12 bg-light-surface min-h-screen">
    <div class="max-w-5xl mx-auto px-6">
        <header class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <a href="/manage/roommates" class="inline-flex items-center gap-2 text-dark-subtle hover:text-dark font-bold text-xs uppercase tracking-widest mb-4 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Requests
                </a>
                <h1 class="text-3xl font-extrabold text-dark tracking-tight italic"><?= htmlspecialchars($request->title) ?></h1>
                <p class="text-dark-muted font-medium">Verify content and resolve potential complaints.</p>
            </div>
            
            <div class="flex items-center gap-3">
                <form action="/manage/roommates/<?= $request->uuid ?>/flag" method="POST">
                    <button type="submit" class="px-5 py-3 <?= $request->is_flagged ? 'bg-red-500 text-white' : 'bg-white text-gray-500' ?> rounded-[15px] text-xs font-bold transition shadow-sm border border-transparent">
                        <?= $request->is_flagged ? 'Unflag Request' : 'Flag for Review' ?>
                    </button>
                </form>
                <form action="/manage/roommates/<?= $request->uuid ?>/delete" method="POST" onsubmit="return confirm('Remove this request permanently?')">
                    <button type="submit" class="px-5 py-3 bg-red-50 text-red-600 rounded-[15px] text-xs font-bold transition hover:bg-red-600 hover:text-white border border-red-100 shadow-sm">
                        Remove Post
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
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <h2 class="text-xl font-bold text-dark">Request Profile</h2>
                        </div>
                        <span class="px-4 py-1.5 bg-gray-100 text-gray-400 text-[10px] font-bold rounded-full uppercase tracking-widest">
                            <?= $request->status ?>
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-8 mb-8">
                        <div>
                            <p class="text-[10px] font-bold text-dark-subtle uppercase tracking-widest mb-1">Budget Range</p>
                            <p class="text-xl font-black text-brand-900">₦<?= number_format($request->budget_min, 0) ?> - ₦<?= number_format($request->budget_max, 0) ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-dark-subtle uppercase tracking-widest mb-1">Preferred Location</p>
                            <p class="text-lg font-bold text-dark leading-tight"><?= htmlspecialchars($request->preferred_location) ?></p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <p class="text-[10px] font-bold text-dark-subtle uppercase tracking-widest">Description & Lifestyle</p>
                        <div class="text-sm text-gray-600 leading-relaxed font-medium bg-gray-50/50 p-6 rounded-[15px] border border-gray-50">
                            <?= nl2br(htmlspecialchars($request->description)) ?>
                            <div class="mt-4 pt-4 border-t border-gray-100 flex gap-4">
                                <div>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase block">Lifestyle</span>
                                    <span class="text-xs font-bold text-dark"><?= ucfirst($request->lifestyle) ?></span>
                                </div>
                                <div>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase block">Gender Pref</span>
                                    <span class="text-xs font-bold text-dark"><?= ucfirst($request->gender_preference) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <!-- Poster Info Card -->
                <div class="glass-card p-6 lg:p-8 rounded-[15px] shadow-sm border border-white/40">
                    <h3 class="text-sm font-bold text-dark uppercase tracking-widest mb-6">Requested By</h3>
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-full bg-brand-900 text-white flex items-center justify-center font-bold">
                            <?= strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1)) ?>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-dark"><?= htmlspecialchars($user->first_name . ' ' . $user->last_name) ?></p>
                            <p class="text-[10px] text-gray-400 font-bold">Student User</p>
                        </div>
                    </div>
                    <a href="/manage/users/<?= $user->id ?>" class="block w-full py-3 bg-gray-100 text-dark text-center rounded-[15px] text-xs font-bold hover:bg-dark hover:text-white transition">View User Profile</a>
                </div>

                <!-- Moderation Controls -->
                <div class="glass-card p-6 lg:p-8 rounded-[15px] shadow-sm border border-gray-100 bg-white">
                    <h3 class="text-sm font-bold text-dark uppercase tracking-widest mb-6">Management</h3>
                    
                    <form action="/manage/roommates/<?= $request->uuid ?>/status" method="POST" class="space-y-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Change Status</label>
                            <select name="status" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-[15px] text-xs font-bold outline-none focus:border-brand-900 transition">
                                <option value="active" <?= $request->status === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="filled" <?= $request->status === 'filled' ? 'selected' : '' ?>>Matched (Closed)</option>
                                <option value="hidden" <?= $request->status === 'hidden' ? 'selected' : '' ?>>Hidden (Banned)</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full py-4 bg-dark text-white rounded-[15px] font-bold text-xs shadow-lg shadow-dark/20 transition hover:bg-brand-900">
                            Update Request
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
