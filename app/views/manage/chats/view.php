<?php
/** @var $this \core\View */
/** @var $chat \app\models\Chat */
/** @var $messages \app\models\Message[] */
/** @var $userOne \app\models\User */
/** @var $userTwo mixed */
/** @var $listing \app\models\Listing */
$this->title = 'Chat Investigation: ' . ($userOne->first_name ?? 'User') . ' & ' . ($userTwo->first_name ?? ($userTwo->company_name ?? 'Agent'));
?>

<div class="py-12 bg-light-surface min-h-screen">
    <div class="max-w-5xl mx-auto px-6">
        <header class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-gray-100 pb-10">
            <div>
                <a href="/manage/chats" class="inline-flex items-center gap-2 text-dark-subtle hover:text-dark font-bold text-xs uppercase tracking-widest mb-4 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Monitoring
                </a>
                <h1 class="text-3xl font-extrabold text-dark tracking-tight">Dispute Investigation</h1>
                <p class="text-dark-muted font-medium">Reviewing logs between <?= htmlspecialchars($userOne->first_name ?? 'User') ?> and <?= htmlspecialchars($userTwo->first_name ?? ($userTwo->company_name ?? 'Agent')) ?>.</p>
            </div>
            
            <?php if ($listing): ?>
                <div class="bg-white p-4 rounded-[15px] border border-gray-100 shadow-sm flex items-center gap-4">
                    <div class="w-10 h-10 bg-brand-50 rounded-[15px] flex items-center justify-center text-brand-900">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </div>
                    <div>
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Inquiry Context</p>
                        <p class="text-xs font-bold text-dark"><?= htmlspecialchars($listing->title) ?></p>
                    </div>
                    <a href="/manage/listings/<?= $listing->uuid ?>" class="ml-4 text-[10px] font-bold text-brand-900 hover:underline">View Property</a>
                </div>
            <?php endif; ?>
        </header>

        <div class="space-y-6 max-w-3xl mx-auto">
            <div class="bg-orange-50 border border-orange-100 p-4 rounded-[15px] mb-10 flex items-start gap-4">
                <div class="w-8 h-8 shrink-0 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-orange-800 uppercase tracking-tight">Privacy Notice for Administrators</p>
                    <p class="text-xs text-orange-700/80 mt-1 leading-relaxed">This view provides restricted access to communication logs for the sole purpose of resolving disputes or investigating reports. Unauthorized sharing of these logs is strictly prohibited.</p>
                </div>
            </div>

            <?php if (empty($messages)): ?>
                <div class="text-center py-20 bg-gray-50 rounded-[15px] border border-dashed border-gray-200">
                    <p class="text-gray-400 font-medium italic">No messages exchanged in this session.</p>
                </div>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($messages as $message): ?>
                        <?php 
                            $isFromU1 = ($message->sender_type === 'user' && $message->sender_id === $userOne->id);
                            $sender = $message->getSender();
                        ?>
                        <div class="flex <?= $isFromU1 ? 'justify-start' : 'justify-end' ?>">
                            <div class="max-w-[80%] space-y-1">
                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest <?= $isFromU1 ? 'text-left' : 'text-right' ?>">
                                    <?= htmlspecialchars($sender->first_name ?? ($sender->company_name ?? 'Unknown')) ?> • <?= date('M j, H:i', strtotime($message->created_at)) ?>
                                </p>
                                <div class="p-4 rounded-[15px] text-sm font-medium shadow-sm border <?= $isFromU1 ? 'bg-white text-dark border-gray-100 rounded-tl-none' : 'bg-dark text-white border-dark rounded-tr-none' ?>">
                                    <?= nl2br(htmlspecialchars($message->message)) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
