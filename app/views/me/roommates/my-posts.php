<?php
/** @var $this \core\View */
/** @var $posts \app\models\RoommateRequest[] */
/** @var $interestCounts array */
$this->title = 'My Roommate Posts';
?>


    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-brand-900 mb-1">My Roommate Posts</h1>
            <p class="text-gray-500 text-sm">Manage your active and closed roommate requests.</p>
        </div>
        <a href="/me/roommates/create" class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-600 text-white text-sm font-bold rounded-[15px] hover:bg-brand-700 transition shadow-sm shadow-brand-600/20 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Post
        </a>
    </div>

    <?php if (empty($posts)): ?>
        <div class="text-center py-24">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <p class="text-gray-500 font-bold text-lg mb-1">No posts yet</p>
            <p class="text-gray-400 text-sm mb-5">Create your first roommate request to get matched.</p>
            <a href="/me/roommates/create" class="inline-flex items-center gap-2 px-6 py-3 bg-brand-600 text-white font-bold rounded-[15px] hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">Post a Request</a>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($posts as $post): ?>
                <?php
                    $count = $interestCounts[$post->id] ?? 0;
                    $statusColor = [
                        'active' => 'green',
                        'closed' => 'gray',
                        'paused' => 'yellow',
                    ][$post->status] ?? 'gray';
                ?>
                <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 hover:border-brand-500/30 transition relative overflow-hidden">
                    <?php if ($post->is_featured): ?>
                        <div class="absolute top-0 right-0">
                            <div class="bg-brand-500 text-white text-[10px] font-bold px-4 py-1 rotate-45 translate-x-3 translate-y-1 shadow-sm">FEATURED</div>
                        </div>
                    <?php endif; ?>

                    <div class="flex flex-col sm:flex-row sm:items-start gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-3 flex-wrap mb-2">
                                <h2 class="font-bold text-brand-900"><?= htmlspecialchars($post->title) ?></h2>
                                <span class="inline-flex items-center gap-1.5 bg-<?= $statusColor ?>-50 text-<?= $statusColor ?>-600 text-xs font-bold px-2.5 py-1 rounded-full border border-<?= $statusColor ?>-100">
                                    <span class="w-1.5 h-1.5 bg-<?= $statusColor ?>-500 rounded-full"></span>
                                    <?= ucfirst($post->status) ?>
                                </span>
                                <?php if ($post->is_featured): ?>
                                    <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-600 text-[10px] font-bold px-2 py-0.5 rounded-full border border-amber-100 uppercase">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        Boosted
                                    </span>
                                <?php endif; ?>
                            </div>

                            <p class="text-sm text-gray-500 mb-3 line-clamp-1"><?= htmlspecialchars($post->description ?: 'No description') ?></p>

                            <div class="flex flex-wrap gap-x-5 gap-y-1 text-xs text-gray-500">
                                <span>📍 <?= htmlspecialchars(($post->axis_name ?? 'N/A') . ', ' . ($post->city_name ?? 'N/A')) ?></span>
                                <span>💰 ₦<?= number_format($post->budget_min, 0) ?> – ₦<?= number_format($post->budget_max, 0) ?></span>
                                <span>👤 <?= ucfirst($post->gender_preference) ?></span>
                                <span>📅 <?= $post->move_in_date ? date('M d, Y', strtotime($post->move_in_date)) : 'Flexible' ?></span>
                            </div>
                        </div>

                        <div class="flex flex-col sm:items-end gap-3 shrink-0">
                            <!-- Interest count badge -->
                            <a href="/me/roommates/interests" class="inline-flex items-center gap-2 bg-brand-50 border border-brand-100 text-brand-600 text-sm font-bold px-4 py-2 rounded-[15px] hover:bg-brand-100 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <?= $count ?> Interest<?= $count !== 1 ? 's' : '' ?>
                            </a>

                            <div class="flex items-center gap-2">
                                <a href="/me/roommates/view/<?= $post->uuid ?>" class="px-4 py-2 text-xs font-bold text-gray-600 bg-gray-50 border border-gray-100 rounded-[15px] hover:border-brand-500 transition">View</a>

                                <?php if ($post->status === 'active'): ?>
                                    <?php if (!$post->is_featured): ?>
                                        <form method="POST" action="/me/roommates/boost" onsubmit="return confirm('Boost this post for ₦500?')">
                                            <input type="hidden" name="uuid" value="<?= $post->uuid ?>">
                                            <button type="submit" class="px-4 py-2 text-xs font-bold text-amber-600 bg-amber-50 border border-amber-100 rounded-[15px] hover:bg-amber-100 transition flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                                Boost
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <form method="POST" action="/me/roommates/close" onsubmit="return confirm('Close this post?')">
                                        <input type="hidden" name="uuid" value="<?= $post->uuid ?>">
                                        <button type="submit" class="px-4 py-2 text-xs font-bold text-red-500 bg-red-50 border border-red-100 rounded-[15px] hover:bg-red-500 hover:text-white transition">Close</button>
                                    </form>
                                <?php else: ?>
                                    <span class="px-4 py-2 text-xs font-bold text-gray-400 bg-gray-50 rounded-[15px] border border-gray-100">Closed</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>


