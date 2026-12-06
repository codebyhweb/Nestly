<?php
/** @var $chats \app\models\Chat[] */
/** @var $agentId int */
$this->title = 'Blocked Inquiries';

if (!function_exists('formatHumanDate')) {
    function formatHumanDate(?string $date) {
        if (!$date) return '';
        $time = strtotime($date);
        $today = strtotime('today');
        $yesterday = strtotime('yesterday');
        $lastWeek = strtotime('-7 days');

        if ($time >= $today) return 'Today';
        if ($time >= $yesterday) return 'Yesterday';
        if ($time >= $lastWeek) return date('l', $time);
        return date('M j, Y', $time);
    }
}
?>

<div class="flex-1 overflow-hidden flex flex-col">
    <!-- Page Header -->
    <div class="p-6 border-b border-gray-100 bg-white shrink-0 shadow-sm z-10">
        <div class="flex items-center justify-between max-w-7xl mx-auto w-full">
            <div class="flex items-center gap-4">
                <a href="/agent/chat" class="p-2 hover:bg-gray-50 rounded-[15px] text-gray-400 transition-all active:scale-95">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <div>
                    <h1 class="text-xl font-bold text-brand-900">Blocked Inquiries</h1>
                    <p class="text-xs text-gray-500 font-medium">Manage potential tenants you have restricted from contacting you.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-y-auto custom-scrollbar bg-gray-50/50 p-4 lg:p-6">
        <div class="max-w-4xl mx-auto">
            <?php if (empty($chats)): ?>
                <div class="bg-white rounded-[2.5rem] p-20 text-center border border-gray-100 shadow-xl shadow-brand-900/5">
                    <div class="w-24 h-24 bg-brand-50 text-brand-500 rounded-[2rem] flex items-center justify-center mx-auto mb-8 border-4 border-white shadow-lg">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L5.636 5.636"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-brand-900 mb-3">No blocked inquiries</h3>
                    <p class="text-gray-500 text-sm max-w-xs mx-auto mb-10 leading-relaxed">Your block list is currently empty. All potential tenants can reach out to you about your listings.</p>
                    <a href="/agent/chat" class="inline-flex items-center gap-2 px-6 lg:px-10 py-4 bg-brand-600 text-white font-bold rounded-[15px] hover:bg-brand-700 transition shadow-xl shadow-brand-600/20 active:scale-95">
                        Back to Inbox
                    </a>
                </div>
            <?php else: ?>
                <div class="grid gap-4">
                    <?php foreach ($chats as $chat): 
                        $otherObj = $chat->getUserOne(); // In agent-led chats, user_one is typically the student
                        if (!$otherObj) $otherObj = $chat->getUserTwo();
                        
                        $otherName = $otherObj ? $otherObj->getDisplayName() : 'Unknown Student';
                        $otherImg = $otherObj ? $otherObj->profile_image : null;
                        $otherInitials = $otherObj ? $otherObj->getInitials() : 'U';
                        
                        $listing = $chat->getListing();
                    ?>
                        <div class="bg-white rounded-[15px] border border-gray-100 p-6 flex items-center justify-between shadow-sm group hover:shadow-md transition-all">
                            <div class="flex items-center gap-5">
                                <div class="relative">
                                    <?php if ($otherImg): ?>
                                        <img src="/uploads/<?= $otherImg ?>" class="w-14 h-14 rounded-[15px] object-cover border-2 border-white shadow-sm" alt="">
                                    <?php else: ?>
                                        <div class="w-14 h-14 rounded-[15px] bg-brand-50 border border-brand-100 flex items-center justify-center text-brand-600 font-bold shadow-sm">
                                            <?= $otherInitials ?>
                                        </div>
                                    <?php endif; ?>
                                    <span class="absolute -bottom-1 -right-1 w-6 h-6 bg-red-50 text-red-500 rounded-full flex items-center justify-center border-2 border-white shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                    </span>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-bold text-brand-900 mb-0.5 truncate"><?= htmlspecialchars($otherName) ?></h4>
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 bg-gray-50 text-gray-400 text-[9px] font-bold rounded-[15px] uppercase tracking-widest shrink-0">Potential Tenant</span>
                                        <?php if ($listing): ?>
                                            <span class="text-[10px] text-gray-300 font-medium shrink-0">•</span>
                                            <span class="text-[10px] text-gray-400 font-medium truncate">Listing: <?= htmlspecialchars($listing->title) ?></span>
                                        <?php endif; ?>
                                        <span class="text-[10px] text-gray-300 font-medium shrink-0">•</span>
                                        <span class="text-[10px] text-gray-400 font-medium truncate">Blocked <?= formatHumanDate($chat->created_at) ?></span>
                                    </div>
                                </div>
                            </div>
                            <button onclick="unblockChat('<?= $chat->uuid ?>', this)" class="px-6 py-3 bg-brand-50 hover:bg-brand-600 text-brand-600 hover:text-white font-bold rounded-[15px] text-xs transition-all active:scale-95 border border-brand-100 hover:border-brand-600">
                                Restore Access
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
async function unblockChat(uuid, btn) {
    if (!confirm('Are you sure you want to restore access for this user?')) return;
    
    const originalText = btn.innerText;
    btn.disabled = true;
    btn.innerHTML = '<span class="w-4 h-4 border-2 border-brand-600/30 border-t-brand-600 rounded-full animate-spin inline-block"></span>';
    
    try {
        const response = await fetch('/agent/chat/unblock', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ uuid })
        });
        const result = await response.json();
        if (result.success) {
            btn.closest('.bg-white').style.opacity = '0';
            btn.closest('.bg-white').style.transform = 'translateY(10px)';
            setTimeout(() => {
                window.location.reload();
            }, 300);
        } else {
            showError(result.message || 'Restoration failed');
            btn.disabled = false;
            btn.innerText = originalText;
        }
    } catch (error) {
        console.error('Error unblocking chat:', error);
        btn.disabled = false;
        btn.innerText = originalText;
    }
}
</script>
