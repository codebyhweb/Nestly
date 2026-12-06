<?php
/** @var $this \core\View */
/** @var $interests object[] */
$this->title = 'People Interested in Me';
?>


    <div class="mb-8">
        <h1 class="text-xl font-bold text-brand-900 mb-1">Incoming Interests</h1>
        <p class="text-gray-500 text-sm">People who are interested in your roommate requests.</p>
    </div>

    <?php if (empty($interests)): ?>
        <div class="text-center py-24">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </div>
            <p class="text-gray-500 font-bold text-lg mb-1">No interests yet</p>
            <p class="text-gray-400 text-sm mb-5">When someone is interested in your post, they'll appear here.</p>
            <a href="/me/roommates/my-posts" class="inline-flex items-center gap-2 px-6 py-3 bg-brand-600 text-white font-bold rounded-[15px] hover:bg-brand-700 transition">View My Posts</a>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($interests as $interest): ?>
                <?php
                    $avatarSrc = $interest->profile_image
                        ? '/uploads/' . $interest->profile_image
                        : '/assets/images/avatars/male-student.png';
                    $statusMap = [
                        'pending'  => ['label' => 'Pending',  'color' => 'yellow'],
                        'accepted' => ['label' => 'Accepted', 'color' => 'green'],
                        'rejected' => ['label' => 'Rejected', 'color' => 'red'],
                    ];
                    $s = $statusMap[$interest->status] ?? ['label' => ucfirst($interest->status), 'color' => 'gray'];
                ?>
                <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 hover:border-brand-500/30 transition">
                    <div class="flex flex-col sm:flex-row sm:items-start gap-4">
                        <!-- Avatar + Info -->
                        <img src="<?= $avatarSrc ?>" alt="<?= $interest->first_name ?>" class="w-14 h-14 rounded-full object-cover border-2 border-brand-100 shrink-0">
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <p class="font-bold text-brand-900"><?= htmlspecialchars($interest->first_name . ' ' . $interest->last_name) ?></p>
                                <span class="inline-flex items-center gap-1.5 bg-<?= $s['color'] ?>-50 text-<?= $s['color'] ?>-600 text-xs font-bold px-2.5 py-1 rounded-full border border-<?= $s['color'] ?>-100">
                                    <?= $s['label'] ?>
                                </span>
                            </div>
                            <p class="text-xs text-gray-400 mb-2">
                                On post: <a href="/me/roommates/view/<?= $interest->request_uuid ?>" class="text-brand-500 font-bold hover:underline"><?= htmlspecialchars($interest->request_title) ?></a>
                                &middot; <?= date('M d, Y', strtotime($interest->created_at)) ?>
                            </p>
                            <?php if ($interest->message): ?>
                                <div class="bg-gray-50 rounded-[15px] px-4 py-3 border border-gray-100 text-sm text-gray-600 italic">
                                    "<?= htmlspecialchars($interest->message) ?>"
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Actions -->
                        <?php if ($interest->status === 'pending'): ?>
                            <div class="flex gap-2 shrink-0">
                                <form method="POST" action="/me/roommates/interest/respond">
                                    <input type="hidden" name="uuid"   value="<?= $interest->uuid ?>">
                                    <input type="hidden" name="action" value="accepted">
                                    <button type="submit" class="px-4 py-2 text-sm font-bold text-white bg-green-500 rounded-[15px] hover:bg-green-600 transition">Accept</button>
                                </form>
                                <form method="POST" action="/me/roommates/interest/respond">
                                    <input type="hidden" name="uuid"   value="<?= $interest->uuid ?>">
                                    <input type="hidden" name="action" value="rejected">
                                    <button type="submit" class="px-4 py-2 text-sm font-bold text-red-500 bg-red-50 border border-red-100 rounded-[15px] hover:bg-red-500 hover:text-white transition">Reject</button>
                                </form>
                            </div>
                        <?php elseif ($interest->status === 'accepted'): ?>
                            <div class="shrink-0">
                                <a href="/me/roommates/chat-with/<?= $interest->uuid ?>" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-bold bg-brand-50 border border-brand-100 text-brand-600 rounded-[15px] hover:bg-brand-600 hover:text-white transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                    Chat
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>


