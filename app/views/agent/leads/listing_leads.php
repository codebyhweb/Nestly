<?php
/** @var \app\models\Listing $listing */
/** @var \app\models\ListingInterest[] $interests */
?>

<div class="mb-8 flex items-center gap-4">
    <a href="/agent/leads" class="w-10 h-10 rounded-[15px] bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-brand-900 hover:shadow-sm transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
    </a>
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Interests for <?= $listing->title ?></h1>
        <p class="text-gray-500 text-sm">Review interested users and initiate conversations.</p>
    </div>
</div>

<div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex items-center justify-between bg-gray-50/30">
        <h3 class="text-lg font-bold text-brand-900">Interested Users</h3>
        <span class="px-3 py-1 bg-brand-50 text-brand-600 rounded-full text-sm font-bold">
            <?= count($interests) ?> Total
        </span>
    </div>

    <div class="divide-y divide-gray-50">
        <?php foreach ($interests as $interest): 
            $user = $interest->getUser();
            if (!$user) continue;
        ?>
            <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-6 hover:bg-gray-50/50 transition">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-[15px] bg-brand-50 text-brand-600 flex items-center justify-center font-bold text-xl overflow-hidden shadow-sm">
                        <?php if ($user->profile_image): ?>
                            <img src="<?= $user->profile_image ?>" alt="" class="w-full h-full object-cover">
                        <?php else: ?>
                            <?= substr($user->first_name, 0, 1) ?>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h4 class="text-brand-900 font-bold"><?= $user->getDisplayName() ?></h4>
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-400 font-medium italic">Expressed interest on <?= date('M d, Y', strtotime($interest->created_at)) ?></span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="/agent/users/<?= $user->uuid ?>" class="px-4 py-2 bg-white border border-gray-100 rounded-[15px] text-xs font-bold text-gray-600 hover:bg-gray-50 transition">
                        View Profile
                    </a>
                    <form action="/agent/leads/start-chat" method="POST">
                        <input type="hidden" name="listing_uuid" value="<?= $listing->uuid ?>">
                        <input type="hidden" name="user_uuid" value="<?= $user->uuid ?>">
                        <button type="submit" class="px-6 py-2 bg-brand-600 text-white rounded-[15px] text-xs font-bold hover:bg-brand-700 hover:scale-105 transition shadow-lg shadow-brand-600/10 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            Start Chat
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
