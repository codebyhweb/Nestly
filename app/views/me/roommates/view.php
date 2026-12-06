<?php
/** @var \core\Router $this */
/** @var \app\models\RoommateRequest $post */
/** @var \app\models\User $poster */
/** @var \app\models\RoommateInterest|null $myInterest */
$this->title = $post->title;
$avatarSrc = $poster && $poster->profile_image
    ? '/uploads/' . $poster->profile_image
    : '/assets/images/avatars/male-student.png';
$isOwner = \core\Auth::user()->id === $post->user_id;
?>


    <a href="/me/roommates" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-brand-900 transition mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Roommates
    </a>

    <!-- Payment Warning -->
    <div class="bg-amber-50 border border-amber-100 rounded-[15px] p-4 mb-6 flex gap-3 items-start">
        <div class="w-10 h-10 rounded-[15px] bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <div>
            <h4 class="text-sm font-bold text-amber-900 mb-0.5">Roommate Safety Notice</h4>
            <p class="text-xs text-amber-700 leading-relaxed">Always meet potential roommates in public places first. Nestly never asks for rent payments upfront through unofficial channels. Report any suspicious behavior immediately.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

        <!-- Details -->
        <div class="xl:col-span-2 space-y-6">
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
                <div class="flex items-start gap-5 mb-6">
                    <img src="<?= $avatarSrc ?>" alt="<?= $poster ? $poster->first_name : '' ?>" class="w-16 h-16 rounded-full object-cover border-2 border-brand-100 shrink-0">
                    <div>
                        <h1 class="text-xl font-bold text-brand-900 mb-1"><?= htmlspecialchars($post->title) ?></h1>
                        <p class="text-sm text-gray-500">Posted by 
                            <span class="font-bold text-brand-600 flex items-center gap-1.5 inline-flex">
                                <?= $poster ? $poster->first_name . ' ' . $poster->last_name : 'Unknown' ?>
                                <?php if ($poster && $poster->is_verified): ?>
                                    <svg class="w-4 h-4 text-brand-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                <?php endif; ?>
                            </span> &middot; <?= date('M d, Y', strtotime($post->created_at)) ?>
                        </p>
                    </div>
                </div>

                <?php if ($post->description): ?>
                    <p class="text-sm text-gray-600 leading-relaxed mb-6 pb-6 border-b border-gray-50">
                        <?= nl2br(htmlspecialchars($post->description)) ?>
                    </p>
                <?php endif; ?>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    <?php $details = [
                        ['Budget', '₦'.number_format((float)($post->budget_min ?? 0), 0).' – ₦'.number_format((float)($post->budget_max ?? 0), 0)],
                        ['Location', ($post->axis_name ?? 'N/A') . ', ' . ($post->city_name ?? 'N/A')],
                        ['Gender Pref', ucfirst($post->gender_preference)],
                        ['Lifestyle', ucfirst($post->lifestyle)],
                        ['Move-in', $post->move_in_date ? date('M d, Y', strtotime($post->move_in_date)) : 'Flexible'],
                        ['Status', ucfirst($post->status)],
                    ]; ?>
                    <?php foreach ($details as [$label, $value]): ?>
                        <div class="bg-gray-50 rounded-[15px] p-4">
                            <p class="text-xs text-gray-400 font-medium mb-1"><?= $label ?></p>
                            <p class="font-bold text-brand-900 text-sm"><?= htmlspecialchars($value) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Actions sidebar -->
        <div class="space-y-5">
            <?php if ($isOwner): ?>
                <!-- Owner view -->
                <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Manage Your Post</h3>
                    <a href="/me/roommates/my-posts" class="block w-full text-center py-3 border border-brand-100 text-brand-600 font-bold rounded-[15px] hover:bg-brand-50 transition text-sm mb-3">
                        View My Posts
                    </a>
                    <a href="/me/roommates/interests" class="block w-full text-center py-3 border border-gray-100 text-gray-600 font-bold rounded-[15px] hover:bg-gray-50 transition text-sm">
                        See Interested Users
                    </a>
                </div>
            <?php else: ?>
                <!-- Visitor actions -->
                <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 space-y-3">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Take Action</h3>

                    <?php if ($myInterest): ?>
                        <div class="w-full text-center py-3 bg-green-50 border border-green-100 text-green-600 font-bold rounded-[15px] text-sm flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/></svg>
                            Interest Sent (<?= ucfirst($myInterest->status) ?>)
                        </div>
                    <?php else: ?>
                        <!-- Express Interest modal trigger -->
                        <button onclick="document.getElementById('interest-modal').classList.remove('hidden')"
                                class="w-full py-3 bg-brand-600 text-white font-bold rounded-[15px] hover:bg-brand-700 transition text-sm shadow-lg shadow-brand-600/20 flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            I'm Interested
                        </button>
                    <?php endif; ?>

                    <?php if ($post->status === 'active'): ?>
                        <form method="POST" action="/me/roommates/chat">
                            <input type="hidden" name="uuid" value="<?= $post->uuid ?>">
                            <button type="submit" class="w-full py-3 bg-gray-50 border border-gray-100 text-gray-700 font-bold rounded-[15px] hover:border-brand-500 transition text-sm flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                Chat with <?= $poster ? $poster->first_name : 'Poster' ?>
                            </button>
                        </form>
                    <?php endif; ?>
                    
                    <!-- Report Button -->
                    <button type="button" onclick="openReportModal(<?= $post->id ?>, 'roommate_request')" class="w-full flex items-center justify-center gap-2 text-gray-400 hover:text-red-500 transition text-xs font-bold pt-2">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        Report this post
                    </button>
                </div>
            <?php endif; ?>

            <!-- Quick Info panel -->
            <div class="bg-brand-900 rounded-[15px] p-6 text-white">
                <h3 class="text-sm font-bold text-white/60 uppercase tracking-wider mb-4">Quick Summary</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex justify-between"><span class="text-white/60">Budget Range</span><span class="font-bold">₦<?= number_format((float)($post->budget_max ?? 0), 0) ?> max</span></li>
                    <li class="flex justify-between"><span class="text-white/60">Location</span><span class="font-bold"><?= htmlspecialchars(($post->axis_name ?? 'N/A') . ', ' . ($post->city_name ?? 'N/A')) ?></span></li>
                    <li class="flex justify-between"><span class="text-white/60">Lifestyle</span><span class="font-bold"><?= ucfirst($post->lifestyle) ?></span></li>
                    <li class="flex justify-between"><span class="text-white/60">Gender</span><span class="font-bold"><?= ucfirst($post->gender_preference) ?></span></li>
                </ul>
            </div>
        </div>
    </div>

</div>

<!-- Interest Modal -->
<div id="interest-modal" class="hidden fixed inset-0 bg-brand-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-[15px] shadow-2xl w-full max-w-md p-6 lg:p-8">
        <h2 class="text-lg font-bold text-brand-900 mb-1">Express Your Interest</h2>
        <p class="text-sm text-gray-500 mb-6">Optionally add a message to introduce yourself.</p>
        <form method="POST" action="/me/roommates/interest">
            <input type="hidden" name="uuid" value="<?= $post->uuid ?>">
            <textarea name="message" rows="4" placeholder="Hi! I'm interested in being your roommate because..." class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 resize-none mb-5"></textarea>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('interest-modal').classList.add('hidden')" class="flex-1 py-3 text-sm font-bold text-gray-600 bg-gray-50 border border-gray-100 rounded-[15px] hover:bg-gray-100 transition">Cancel</button>
                <button type="submit" class="flex-1 py-3 text-sm font-bold text-white bg-brand-600 rounded-[15px] hover:bg-brand-700 transition">Send Interest</button>
            </div>
        </form>
    </div>

