<?php

/** @var \app\models\Chat $chat */
/** @var \app\models\Message[] $messages */
/** @var \app\models\Chat[] $chats */
/** @var int $agentId */

if (!function_exists('formatHumanDate')) {
    function formatHumanDate(?string $date)
    {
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

if (!function_exists('linkify')) {
    function linkify(string $text)
    {
        $text = htmlspecialchars($text);
        $urlPattern = '/(https?:\/\/[^\s]+)/';
        return preg_replace($urlPattern, '<a href="$1" target="_blank" class="underline text-current hover:opacity-80 transition-opacity">$1</a>', $text);
    }
}

$user = $chat->getUserOne(); // In Nestly, agent chats are usually user_one = student
$otherParticipant = $user;
$listing = $chat->getListing();

$otherName = $user->getDisplayName();
$otherImg = $user->profile_image;
$otherInitials = $user->getInitials();

$this->title = 'Chat with ' . $otherName;
?>

<div class="flex-1 h-full overflow-hidden lg:grid lg:grid-cols-12 bg-white">

    <!-- Column 3: Conversation List (Desktop Only) -->
    <div class="lg:col-span-3 hidden lg:flex flex-col border-r border-gray-100 bg-white h-full overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-white shrink-0">
            <h1 class="text-xl font-bold text-brand-900">Messages</h1>
            <p class="text-xs text-gray-500 font-medium">Your active leads & chats</p>
        </div>
        <div class="flex-1 overflow-y-auto custom-scrollbar p-3 space-y-2 bg-gray-50/30">
            <?php foreach ($chats as $c):
                $isActive = ($c->uuid === $chat->uuid);
                $lMsg = $c->getLastMessage();
                $uCount = $c->getUnreadCount('agent', $agentId);

                $oPart = $c->getUserOne();
                $oName = $oPart->getDisplayName();
                $oImg = $oPart->profile_image;
                $oInitials = $oPart->getInitials();
            ?>
                <a href="/agent/chat/<?= $c->uuid ?>"
                    class="flex items-center gap-4 p-4 rounded-[15px] transition-all duration-300 group <?= $isActive ? 'bg-white shadow-lg shadow-brand-500/5 border border-brand-100' : 'hover:bg-white hover:shadow-md border border-transparent' ?>">
                    <div class="relative shrink-0">
                        <?php if ($oImg): ?>
                            <img src="<?= $oPart->getAvatar() ?>" alt="" class="w-11 h-11 rounded-[15px] object-cover shadow-sm">
                        <?php else: ?>
                            <div class="w-11 h-11 rounded-[15px] bg-brand-50 border border-brand-100 flex items-center justify-center text-brand-600 text-xs font-bold shadow-sm">
                                <?= $oInitials ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($uCount > 0): ?>
                            <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white animate-pulse">
                                <?= $uCount ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-2 gap-6">
                            <h4 class="text-sm font-bold text-brand-900 truncate <?= $uCount > 0 ? 'pr-2' : '' ?>"><?= $oName ?></h4>
                            <span class="text-[8px] text-gray-400 font-bold tracking-widest shrink-0 uppercase"><?= $lMsg ? formatHumanDate($lMsg->created_at) : '' ?></span>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <p class="text-[11px] <?= $uCount > 0 ? 'text-brand-600 font-bold' : 'text-gray-500' ?> truncate leading-relaxed">
                                <?= $lMsg ? htmlspecialchars($lMsg->message) : 'Start a conversation' ?>
                            </p>
                            <span class="text-[9px] text-brand-600 font-bold uppercase tracking-tighter shrink-0"><?= $lMsg ? date('h:i A', strtotime($lMsg->created_at)) : '' ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Column 9: Chat Interface -->
    <div class="lg:col-span-9 flex flex-col bg-white h-full overflow-hidden relative">
        <!-- Chat Header -->
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-white/80 backdrop-blur-md z-20 sticky top-0 shrink-0">
            <div class="flex items-center gap-4 min-w-0">
                <a href="/agent/chat" class="p-2 hover:bg-gray-50 rounded-full text-gray-400 transition lg:hidden">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div class="relative shrink-0">
                    <?php if ($otherImg): ?>
                        <img src="<?= $otherParticipant->getAvatar() ?>" alt="" class="w-10 h-10 rounded-[15px] object-cover shadow-sm ring-2 ring-white">
                    <?php else: ?>
                        <div class="w-10 h-10 rounded-[15px] bg-brand-50 border border-brand-100 flex items-center justify-center text-brand-600 text-sm font-bold shadow-sm">
                            <?= $otherInitials ?>
                        </div>
                    <?php endif; ?>
                    <span id="online-status-dot" class="absolute -bottom-0.5 -right-0.5 w-3 h-3 <?= $otherParticipant->isOnline() ? 'bg-green-500' : 'bg-gray-400' ?> border-2 border-white rounded-full shadow-sm"></span>
                </div>
                <div class="min-w-0">
                    <h2 class="text-sm font-bold text-brand-900 truncate"><?= $otherName ?></h2>
                    <p class="text-[11px] text-gray-400 font-medium flex items-center gap-1.5">
                        user &bull; <span id="online-status-text" class="<?= $otherParticipant->isOnline() ? 'text-green-500' : 'text-gray-400' ?>"><?= $otherParticipant->isOnline() ? 'online' : 'offline' ?></span>
                    </p>
                </div>
            </div>

            <button id="toggle-info-btn" class="w-10 h-10 flex items-center justify-center rounded-[15px] bg-brand-50 text-brand-600 hover:bg-brand-100 transition-all active:scale-95 shadow-sm shadow-brand-500/5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </button>
        </div>

        <!-- Messages Area -->
        <div id="messages-container" class="flex-1 overflow-y-auto custom-scrollbar p-3 lg:p-5 space-y-8 bg-[#fdfdfd]">
                    <?php if ($listing): ?>
                        <!-- Listing Context Card -->
                        <div class="max-w-md mx-auto mb-10">
                            <div class="bg-white border border-brand-100 rounded-[2rem] p-4 flex items-center gap-4 shadow-xl shadow-brand-500/5">
                                <img src="<?= $listing->getThumbnailUrl() ?>" class="w-16 h-16 rounded-[15px] object-cover" alt="" onerror="this.src='/assets/img/placeholder-house.jpg'">
                                <div class="flex-1 min-w-0">
                                    <p class="text-[10px] font-bold text-brand-500 uppercase tracking-widest mb-0.5">Regarding Listing</p>
                                    <h4 class="text-sm font-bold text-brand-900 truncate"><?= $listing->title ?></h4>
                                    <p class="text-xs text-gray-500 font-medium">₦<?= number_format($listing->recurring_payment) ?></p>
                                </div>
                                <a href="/agent/listings/view/<?= $listing->uuid ?>" class="p-3 bg-brand-50 text-brand-600 rounded-[15px] hover:bg-brand-600 hover:text-white transition-all active:scale-95">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="flex justify-center">
                        <div class="px-6 py-4 bg-brand-50 rounded-[15px] border border-brand-100 max-w-sm text-center shadow-sm">
                            <div class="flex items-center justify-center gap-2 mb-2 text-brand-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-[10px] font-bold uppercase tracking-widest">Stay Professional</span>
                            </div>
                            <p class="text-[11px] text-brand-900 leading-relaxed font-medium">
                                Keep your conversations on Nestly to ensure security and protection for both parties.
                            </p>
                        </div>
                    </div>

                    <?php
                    $lastDate = null;
                    foreach ($messages as $m):
                        $mDate = formatHumanDate($m->created_at);
                        if ($mDate !== $lastDate):
                            $lastDate = $mDate;
                    ?>
                            <div class="flex justify-center">
                                <span class="px-4 py-1 bg-white border border-gray-100 rounded-full text-[9px] font-bold text-gray-400 shadow-sm">
                                    <?= formatHumanDate($m->created_at) ?>
                                </span>
                            </div>
                        <?php endif; ?>

                        <div class="flex <?= $m->sender_id === $agentId ? 'justify-end' : 'justify-start' ?>">
                            <div class="max-w-[85%] sm:max-w-[70%]">
                                <div class="p-4 rounded-[15px] text-sm shadow-sm <?= $m->sender_id === $agentId
                                                                                    ? 'bg-brand-600 text-white rounded-tr-none'
                                                                                    : 'bg-white border border-gray-100 text-brand-900 rounded-tl-none shadow-brand-900/5' ?>">
                                    <?php if ($m->file_path):
                                        $fileUrl = (strpos($m->file_path, 'http') === 0) ? $m->file_path : '/uploads/' . $m->file_path;
                                    ?>
                                        <div class="mb-2">
                                          <?php if ($m->file_type === 'image'): ?>
                                            <div class="relative group cursor-pointer overflow-hidden rounded-[15px] border border-white/20 shadow-sm" onclick="openPreview('<?= $m->getPreviewUrl() ?>', '<?= htmlspecialchars($m->file_name) ?>', '<?= $m->getDownloadUrl() ?>')">
                                                <img src="<?= $m->getThumbnailUrl() ?>" class="max-w-full transition-transform duration-500 group-hover:scale-110" alt="Attachment" onerror="this.src='/assets/img/placeholder-house.jpg'">
                                                <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                    <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542 7z"/></svg>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                                <a href="<?= $m->getDownloadUrl() ?>" target="_blank" class="flex items-center gap-3 p-3 rounded-[15px] bg-black/5 hover:bg-black/10 transition-colors border border-black/5">
                                                    <div class="w-10 h-10 rounded-[15px] bg-white flex items-center justify-center text-brand-600 shrink-0 shadow-sm">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                        </svg>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <p class="text-[11px] font-bold truncate"><?= htmlspecialchars($m->file_name) ?></p>
                                                        <p class="text-[9px] uppercase opacity-60">Document</p>
                                                    </div>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                    <?= linkify($m->message) ?>
                                </div>
                                <div class="flex items-center <?= $m->sender_id === $agentId ? 'justify-end' : 'justify-start' ?> gap-1.5 mt-1.5 px-2">
                                    <p class="text-[9px] font-bold text-gray-400 uppercase"><?= date('H:i', strtotime($m->created_at)) ?></p>
                                    <?php if ($m->sender_id === $agentId): ?>
                                        <span class="<?= $m->is_read ? 'text-blue-400' : ($m->is_delivered ? 'text-gray-400' : 'text-gray-300') ?>">
                                            <div class="relative flex items-center justify-center w-4 h-3.5">
                                                <!-- First Tick -->
                                                <svg class="w-3 h-3 absolute left-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                <?php if ($m->is_delivered || $m->is_read): ?>
                                                    <!-- Second Tick -->
                                                    <svg class="w-3 h-3 absolute left-[4px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                <?php endif; ?>
                                            </div>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Chat Input Bar -->
                <div class="p-4 lg:p-6 bg-white border-t border-gray-100 shrink-0">
                    <div id="attachment-preview" class="hidden max-w-4xl mx-auto mb-4 p-3 bg-gray-50 border border-gray-100 rounded-[15px] flex items-center justify-between relative overflow-hidden">
                        <div id="upload-progress-bar" class="absolute bottom-0 left-0 h-1 bg-brand-600 transition-all duration-300" style="width: 0%"></div>
                        <div class="flex items-center gap-3 overflow-hidden">
                            <div id="preview-icon" class="w-10 h-10 rounded-[15px] bg-white border border-gray-100 flex items-center justify-center text-brand-600 shrink-0 shadow-sm relative">
                                <!-- Progress Overlay -->
                                <div id="circular-progress" class="absolute inset-0 bg-white/80 rounded-[15px] flex items-center justify-center opacity-0 transition-opacity">
                                    <svg class="w-8 h-8 -rotate-90">
                                        <circle cx="16" cy="16" r="14" stroke="currentColor" stroke-width="3" fill="transparent" class="text-gray-100" />
                                        <circle id="progress-circle" cx="16" cy="16" r="14" stroke="currentColor" stroke-width="3" fill="transparent" stroke-dasharray="88" stroke-dashoffset="88" class="text-brand-600 transition-all duration-300" />
                                    </svg>
                                </div>
                            </div>
                            <div class="min-w-0">
                                <p id="preview-filename" class="text-[11px] font-bold text-brand-900 truncate">filename.pdf</p>
                                <p id="preview-size" class="text-[9px] text-gray-500 font-bold uppercase">450 KB</p>
                            </div>
                        </div>
                        <button type="button" id="remove-attachment" class="p-2 hover:bg-red-50 text-gray-400 hover:text-red-500 transition-colors rounded-[15px]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <form id="chat-form" class="max-w-4xl mx-auto flex items-center gap-3 relative" enctype="multipart/form-data">
                        <input type="hidden" name="chat_uuid" value="<?= $chat->uuid ?>">

                        <!-- Attachment Menu -->
                        <div class="relative">
                            <button type="button" id="attachment-btn" class="w-12 h-12 flex items-center justify-center rounded-[15px] bg-gray-50 text-gray-400 hover:bg-brand-50 hover:text-brand-600 transition-all border border-gray-100 active:scale-95">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                            </button>

                            <div id="attachment-menu" class="absolute bottom-full left-0 mb-4 w-48 bg-white rounded-[15px] shadow-2xl border border-gray-100 p-2 invisible opacity-0 translate-y-4 transition-all duration-300 z-[60]">
                                <button type="button" id="attach-image-btn" class="w-full flex items-center gap-3 p-3 hover:bg-brand-50 rounded-[15px] transition-colors group">
                                    <div class="w-10 h-10 rounded-[15px] bg-blue-50 text-blue-500 flex items-center justify-center group-hover:bg-blue-500 group-hover:text-white transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <span class="text-xs font-bold text-gray-600">Image</span>
                                </button>
                                <button type="button" id="attach-doc-btn" class="w-full flex items-center gap-3 p-3 hover:bg-brand-50 rounded-[15px] transition-colors group">
                                    <div class="w-10 h-10 rounded-[15px] bg-purple-50 text-purple-500 flex items-center justify-center group-hover:bg-purple-500 group-hover:text-white transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </div>
                                    <span class="text-xs font-bold text-gray-600">Document</span>
                                </button>
                            </div>

                            <input type="file" id="image-input" name="image" class="hidden" accept="image/png,image/jpeg,image/jpg,image/webp">
                            <input type="file" id="doc-input" name="document" class="hidden" accept=".pdf,.doc,.docx">
                        </div>

                        <div class="flex-1 relative group">
                            <input type="text" name="message" id="message-input" placeholder="Type your message..."
                                class="w-full pl-5 pr-14 py-4 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/5 focus:border-brand-500/50 transition-all" autocomplete="off">

                            <!-- Emoji Button -->
                            <button type="button" id="emoji-btn" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-brand-500 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </button>

                            <!-- Emoji Picker -->
                            <div id="emoji-picker" class="absolute bottom-full right-0 mb-4 p-4 bg-white rounded-[15px] shadow-2xl border border-gray-100 invisible opacity-0 translate-y-4 transition-all duration-300 z-[60] w-64">
                                <div class="grid grid-cols-6 gap-2">
                                    <?php $emojis = ['😊', '😂', '😍', '👍', '🙏', '❤️', '🔥', '🤔', '😎', '🙌', '🎉', '✨', '📍', '🏠', '🔑', '💬', '📞', '👋'];
                                    foreach ($emojis as $e): ?>
                                        <button type="button" class="emoji-select w-8 h-8 flex items-center justify-center hover:bg-gray-50 rounded-[15px] text-sm transition-all active:scale-90"><?= $e ?></button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <button type="submit" data-no-loader class="w-14 h-14 bg-brand-600 text-white rounded-[15px] flex items-center justify-center hover:bg-brand-700 transition-all shadow-xl shadow-brand-600/20 shrink-0 active:scale-95">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Offcanvas Drawer (Participant Details) -->
                <div id="info-offcanvas" class="fixed inset-0 z-50 invisible pointer-events-none transition-all duration-300">
                    <!-- Backdrop -->
                    <div id="info-backdrop" class="absolute inset-0 bg-brand-900/40 backdrop-blur-sm opacity-0 transition-opacity duration-300 pointer-events-auto"></div>

                    <!-- Drawer -->
                    <div id="info-drawer" class="absolute right-0 top-0 h-full w-72 md:w-80 bg-white shadow-2xl translate-x-full transition-transform duration-300 pointer-events-auto flex flex-col">
                        <div class="p-6 border-b border-gray-100 flex items-center justify-between bg-white shrink-0">
                            <h3 class="font-bold text-brand-900">User Details</h3>
                            <button id="close-info-btn" class="p-2 hover:bg-gray-100 rounded-[15px] text-gray-400 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <div class="flex-1 overflow-y-auto custom-scrollbar p-6 lg:p-8">
                            <div class="flex flex-col items-center text-center mb-8">
                                <div class="relative mb-6">
                                    <?php if ($otherImg): ?>
                                        <img src="<?= $otherParticipant->getAvatar() ?>" alt="<?= htmlspecialchars($otherName) ?>" class="w-32 h-32 rounded-[2rem] object-cover shadow-2xl border-4 border-white">
                                    <?php else: ?>
                                        <div class="w-32 h-32 rounded-[2rem] bg-brand-50 border-4 border-white flex items-center justify-center text-brand-600 text-2xl font-bold shadow-2xl">
                                            <?= $otherInitials ?>
                                        </div>
                                    <?php endif; ?>
                                    <span class="absolute bottom-2 right-2 w-6 h-6 bg-green-500 border-4 border-white rounded-full shadow-lg"></span>
                                </div>

                                <h3 class="text-xl font-bold text-brand-900 mb-1"><?= htmlspecialchars($otherName) ?></h3>
                                <span class="px-3 py-1 bg-brand-50 text-brand-600 text-[10px] font-bold rounded-full uppercase tracking-widest">
                                    Verified Student
                                </span>
                            </div>

                            <div class="space-y-8">
                                <!-- Account Stats -->
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="bg-gray-50 p-4 rounded-[15px] text-center">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Success</p>
                                        <p class="text-lg font-bold text-brand-900">100%</p>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-[15px] text-center">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Status</p>
                                        <p class="text-lg font-bold text-brand-900">Active</p>
                                    </div>
                                </div>

                                <!-- Contact Info -->
                                <div class="space-y-4">
                                    <h5 class="text-xs font-bold text-gray-400 uppercase tracking-widest px-2">Information</h5>
                                    <div class="p-4 rounded-[15px] border border-gray-50 space-y-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-[15px] bg-brand-50 flex items-center justify-center text-brand-500 shrink-0">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-[10px] text-gray-400 font-bold uppercase">Email</p>
                                                <p class="text-sm font-semibold text-brand-900 truncate"><?= $user->email ?? 'Not shared' ?></p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-[15px] bg-brand-50 flex items-center justify-center text-brand-500 shrink-0">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-[10px] text-gray-400 font-bold uppercase">Joined</p>
                                                <p class="text-sm font-semibold text-brand-900"><?= date('F Y', strtotime($user->created_at)) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="pt-4 flex flex-col gap-3">
                                    <button id="block-user-btn" class="w-full py-3.5 px-4 bg-gray-50 hover:bg-red-50 text-gray-500 hover:text-red-500 rounded-[15px] font-bold text-xs transition-all flex items-center justify-center gap-2 active:scale-95">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L5.636 5.636"></path>
                                        </svg>
                                        Block User
                                    </button>
                                    <button id="delete-chat-btn" class="w-full py-3.5 px-4 bg-gray-50 hover:bg-red-50 text-gray-500 hover:text-red-500 rounded-[15px] font-bold text-xs transition-all flex items-center justify-center gap-2 active:scale-95">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        Delete Chat
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
    </div>
</div>

        <!-- Action Confirmation Modal -->
        <div id="action-modal" class="fixed inset-0 z-[100] invisible pointer-events-none transition-all duration-300">
            <div id="modal-backdrop" class="absolute inset-0 bg-brand-900/60 backdrop-blur-md opacity-0 transition-opacity duration-300 pointer-events-auto"></div>
            <div class="absolute inset-0 flex items-center justify-center p-4">
                <div id="modal-content" class="bg-white rounded-[2.5rem] p-6 lg:p-8 max-w-sm w-full shadow-2xl scale-90 opacity-0 transition-all duration-300 pointer-events-auto text-center">
                    <div id="modal-icon-container" class="w-20 h-20 rounded-[2rem] mx-auto mb-6 flex items-center justify-center bg-red-50 text-red-500">
                        <svg id="modal-icon" class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"></svg>
                    </div>
                    <h3 id="modal-title" class="text-2xl font-bold text-brand-900 mb-2">Are you sure?</h3>
                    <p id="modal-description" class="text-gray-500 text-sm leading-relaxed mb-8">This action cannot be undone. Please confirm to proceed.</p>
                    <div class="flex gap-3">
                        <button id="modal-cancel-btn" class="flex-1 py-4 px-6 bg-gray-50 hover:bg-gray-100 text-gray-500 rounded-[15px] font-bold text-sm transition-all active:scale-95">Cancel</button>
                        <button id="modal-confirm-btn" class="flex-1 py-4 px-6 bg-red-500 hover:bg-red-600 text-white rounded-[15px] font-bold text-sm transition-all shadow-lg shadow-red-500/20 active:scale-95">Confirm</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Image Preview Modal -->
        <div id="preview-modal" class="fixed inset-0 z-[110] invisible pointer-events-none transition-all duration-300">
            <div id="preview-backdrop" class="absolute inset-0 bg-brand-900/90 backdrop-blur-xl opacity-0 transition-opacity duration-300 pointer-events-auto"></div>
            <div class="absolute inset-0 flex items-center justify-center p-4 sm:p-6 lg:p-8">
                <div id="preview-content" class="relative max-w-5xl w-full h-full flex flex-col items-center justify-center scale-90 opacity-0 transition-all duration-300 pointer-events-auto">
                    <!-- Close Button -->
                    <button onclick="closePreview()" class="absolute top-0 right-0 p-4 text-white/60 hover:text-white transition-colors z-10">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    
                    <!-- Preview Container -->
                    <div class="w-full h-full flex items-center justify-center overflow-hidden rounded-[15px] bg-black/20">
                        <img id="preview-image" src="" class="max-w-full max-h-full object-contain shadow-2xl hidden" alt="Preview">
                        <iframe id="preview-frame" src="" class="w-full h-full border-0 hidden rounded-[15px]" allow="autoplay"></iframe>
                    </div>

                    <!-- Footer Info -->
                    <div class="mt-6 flex items-center justify-between w-full px-4 text-white">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-[15px] bg-white/10 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <p id="preview-name" class="text-sm font-bold truncate max-w-[200px]">filename.jpg</p>
                                <p class="text-[10px] text-white/50 uppercase font-bold">Image Attachment</p>
                            </div>
                        </div>
                        <a id="preview-download" href="" target="_blank" class="px-6 py-3 bg-white text-brand-900 rounded-[15px] font-bold text-xs hover:bg-brand-50 transition-all active:scale-95 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <script>
            // Image Preview Functions
            function openPreview(url, name, downloadUrl) {
                const modal = document.getElementById('preview-modal');
                const backdrop = document.getElementById('preview-backdrop');
                const content = document.getElementById('preview-content');
                const img = document.getElementById('preview-image');
                const frame = document.getElementById('preview-frame');
                const fileName = document.getElementById('preview-name');
                const downloadBtn = document.getElementById('preview-download');

                if (url.includes('drive.google.com') && url.includes('/preview')) {
                    frame.src = url;
                    frame.classList.remove('hidden');
                    img.classList.add('hidden');
                } else {
                    img.src = url;
                    img.classList.remove('hidden');
                    frame.classList.add('hidden');
                }

                fileName.textContent = name;
                downloadBtn.href = downloadUrl || url;

                modal.classList.remove('invisible');
                setTimeout(() => {
                    backdrop.classList.add('opacity-100');
                    content.classList.add('scale-100', 'opacity-100');
                }, 10);
            }

            function closePreview() {
                const modal = document.getElementById('preview-modal');
                const backdrop = document.getElementById('preview-backdrop');
                const content = document.getElementById('preview-content');
                const frame = document.getElementById('preview-frame');

                backdrop.classList.remove('opacity-100');
                content.classList.remove('scale-100', 'opacity-100');
                setTimeout(() => {
                    modal.classList.add('invisible');
                    frame.src = ''; // Stop iframe loading
                }, 300);
            }

            // Scroll to bottom of messages
            const scrollToBottom = () => {
                const container = document.getElementById('messages-container');
                if (container) container.scrollTop = container.scrollHeight;
            };

            scrollToBottom();
            // Re-scroll after a short delay to account for image loading
            setTimeout(scrollToBottom, 100);
            setTimeout(scrollToBottom, 500);
            window.addEventListener('load', scrollToBottom);



            // Chat form handling
            const chatForm = document.getElementById('chat-form');
            const messageInput = document.getElementById('message-input');
            const attachmentBtn = document.getElementById('attachment-btn');
            const attachmentMenu = document.getElementById('attachment-menu');
            const imageInput = document.getElementById('image-input');
            const docInput = document.getElementById('doc-input');
            const previewArea = document.getElementById('attachment-preview');
            const progressBar = document.getElementById('upload-progress-bar');
            const emojiBtn = document.getElementById('emoji-btn');
            const emojiPicker = document.getElementById('emoji-picker');

            // Emoji Picker Toggle
            emojiBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                emojiPicker.classList.toggle('invisible');
                emojiPicker.classList.toggle('opacity-0');
                emojiPicker.classList.toggle('translate-y-4');
                attachmentMenu.classList.add('invisible', 'opacity-0', 'translate-y-4');
            });

            // Emoji Select
            document.querySelectorAll('.emoji-select').forEach(btn => {
                btn.addEventListener('click', () => {
                    messageInput.value += btn.innerText;
                    messageInput.focus();
                });
            });

            // Attachment Menu Toggle
            attachmentBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                attachmentMenu.classList.toggle('invisible');
                attachmentMenu.classList.toggle('opacity-0');
                attachmentMenu.classList.toggle('translate-y-4');
                emojiPicker.classList.add('invisible', 'opacity-0', 'translate-y-4');
            });

            // Close menus on outside click
            document.addEventListener('click', () => {
                emojiPicker.classList.add('invisible', 'opacity-0', 'translate-y-4');
                attachmentMenu.classList.add('invisible', 'opacity-0', 'translate-y-4');
            });

            // File selection
            document.getElementById('attach-image-btn').addEventListener('click', () => imageInput.click());
            document.getElementById('attach-doc-btn').addEventListener('click', () => docInput.click());

            const handleFileSelect = (input, type) => {
                const file = input.files[0];
                if (!file) return;

                // Validation
                const validImageTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
                const validDocTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];

                if (type === 'image' && !validImageTypes.includes(file.type)) {
                    showError('Please select a valid image (PNG, JPG, WEBP)');
                    input.value = '';
                    return;
                }
                if (type === 'doc' && !validDocTypes.includes(file.type) && !file.name.match(/\.(pdf|doc|docx)$/i)) {
                    showError('Please select a valid document (PDF, DOC, DOCX)');
                    input.value = '';
                    return;
                }

                // Preview
                previewArea.classList.remove('hidden');
                document.getElementById('preview-filename').innerText = file.name;
                document.getElementById('preview-size').innerText = (file.size / 1024).toFixed(1) + ' KB';

                const previewIcon = document.getElementById('preview-icon');
                if (type === 'image') {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        previewIcon.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-full object-cover rounded-[15px]">
                    <div id="circular-progress" class="absolute inset-0 bg-white/80 rounded-[15px] flex items-center justify-center opacity-0 transition-opacity">
                        <svg class="w-8 h-8 -rotate-90">
                            <circle cx="16" cy="16" r="14" stroke="currentColor" stroke-width="3" fill="transparent" class="text-gray-100" />
                            <circle id="progress-circle" cx="16" cy="16" r="14" stroke="currentColor" stroke-width="3" fill="transparent" stroke-dasharray="88" stroke-dashoffset="88" class="text-brand-600 transition-all duration-300" />
                        </svg>
                    </div>
                `;
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewIcon.innerHTML = `
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <div id="circular-progress" class="absolute inset-0 bg-white/80 rounded-[15px] flex items-center justify-center opacity-0 transition-opacity">
                    <svg class="w-8 h-8 -rotate-90">
                        <circle cx="16" cy="16" r="14" stroke="currentColor" stroke-width="3" fill="transparent" class="text-gray-100" />
                        <circle id="progress-circle" cx="16" cy="16" r="14" stroke="currentColor" stroke-width="3" fill="transparent" stroke-dasharray="88" stroke-dashoffset="88" class="text-brand-600 transition-all duration-300" />
                    </svg>
                </div>
            `;
                }

                attachmentMenu.classList.add('invisible', 'opacity-0', 'translate-y-4');
            };

            imageInput.addEventListener('change', () => {
                docInput.value = '';
                handleFileSelect(imageInput, 'image');
            });
            docInput.addEventListener('change', () => {
                imageInput.value = '';
                handleFileSelect(docInput, 'doc');
            });

            document.getElementById('remove-attachment').addEventListener('click', () => {
                imageInput.value = '';
                docInput.value = '';
                previewArea.classList.add('hidden');
                progressBar.style.width = '0%';
            });

            if (chatForm) {
                chatForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    const content = messageInput.value.trim();
                    const hasFile = imageInput.files.length > 0 || docInput.files.length > 0;

                    if (!content && !hasFile) return;

                    const formData = new FormData(chatForm);

                    // Show progress indicator
                    if (hasFile) {
                        const circProg = document.getElementById('circular-progress');
                        if (circProg) circProg.classList.remove('opacity-0');
                    }

                    const showError = (msg) => {
                        alert(msg); // Basic fallback, can be upgraded to toast
                    };

                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', '/agent/chat/send', true);
                    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

                    xhr.upload.onprogress = (e) => {
                        if (e.lengthComputable) {
                            const percent = (e.loaded / e.total) * 100;
                            progressBar.style.width = percent + '%';

                            const offset = 88 - (percent / 100) * 88;
                            const progCirc = document.getElementById('progress-circle');
                            if (progCirc) progCirc.style.strokeDashoffset = offset;
                        }
                    };

                    xhr.onload = () => {
                        // Reset progress indicators
                        if (progressBar) progressBar.style.width = '0%';
                        const circProg = document.getElementById('circular-progress');
                        if (circProg) circProg.classList.add('opacity-0');

                        if (xhr.status !== 200) {
                            showError('Server returned error ' + xhr.status);
                            return;
                        }

                        try {
                            const result = JSON.parse(xhr.responseText);
                            if (result.success) {
                                const msgDiv = document.createElement('div');
                                msgDiv.className = 'flex justify-end';

                                let attachmentHtml = '';
                                if (hasFile) {
                                    const file = imageInput.files[0] || docInput.files[0];
                                    attachmentHtml = `
                                        <div class="mb-2 p-2 bg-black/5 rounded-[15px] border border-black/5 flex items-center gap-2">
                                            <div class="w-8 h-8 bg-white rounded-[15px] flex items-center justify-center text-brand-600">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                            <span class="text-[10px] font-bold truncate max-w-[150px]">${file.name}</span>
                                        </div>
                                    `;
                                }

                                msgDiv.innerHTML = `
                                    <div class="max-w-[85%] sm:max-w-[70%]">
                                        <div class="p-4 rounded-[15px] text-sm shadow-sm bg-brand-600 text-white rounded-tr-none">
                                            ${attachmentHtml}
                                            ${content.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')}
                                        </div>
                                        <div class="flex items-center justify-end gap-1.5 mt-1.5 px-2">
                                            <p class="text-[9px] font-bold text-gray-400 uppercase">Just now</p>
                                            <span class="text-gray-300">
                                                <div class="relative flex items-center justify-center w-4 h-3.5">
                                                    <svg class="w-3 h-3 absolute left-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                </div>
                                            </span>
                                        </div>
                                    </div>
                                `;
                                container.appendChild(msgDiv);
                                container.scrollTop = container.scrollHeight;

                                // Clear inputs
                                messageInput.value = '';
                                imageInput.value = '';
                                docInput.value = '';
                                previewArea.classList.add('hidden');
                                if (progressBar) progressBar.style.width = '0%';
                            } else {
                                showError('Failed to send message: ' + (result.message || 'Unknown error'));
                            }
                        } catch (e) {
                            console.error('Error parsing response:', e);
                            showError('An error occurred during the upload.');
                        }
                    };

                    xhr.onerror = () => {
                        showError('An error occurred during the upload.');
                    };

                    xhr.send(formData);
                });
            }

            // Offcanvas Logic
            const offcanvas = document.getElementById('info-offcanvas');
            const drawer = document.getElementById('info-drawer');
            const backdrop = document.getElementById('info-backdrop');
            const openBtn = document.getElementById('toggle-info-btn');
            const closeBtn = document.getElementById('close-info-btn');

            if (offcanvas && openBtn) {
                const openDrawer = () => {
                    offcanvas.classList.remove('invisible');
                    offcanvas.classList.add('visible');
                    setTimeout(() => {
                        backdrop.classList.add('opacity-100');
                        drawer.classList.remove('translate-x-full');
                    }, 10);
                };

                const closeDrawer = () => {
                    backdrop.classList.remove('opacity-100');
                    drawer.classList.add('translate-x-full');
                    setTimeout(() => {
                        offcanvas.classList.remove('visible');
                        offcanvas.classList.add('invisible');
                    }, 300);
                };

                openBtn.addEventListener('click', openDrawer);
                if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
                if (backdrop) backdrop.addEventListener('click', closeDrawer);

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') {
                        closeDrawer();
                        closeModal();
                    }
                });
            }

            // Modal Logic
            const actionModal = document.getElementById('action-modal');
            const modalBackdrop = document.getElementById('modal-backdrop');
            const modalContent = document.getElementById('modal-content');
            const modalConfirmBtn = document.getElementById('modal-confirm-btn');
            const modalCancelBtn = document.getElementById('modal-cancel-btn');

            let currentAction = null;

            const showModal = (type) => {
                currentAction = type;
                const title = document.getElementById('modal-title');
                const desc = document.getElementById('modal-description');
                const icon = document.getElementById('modal-icon');
                const confirmBtn = document.getElementById('modal-confirm-btn');

                if (type === 'block') {
                    title.innerText = 'Block User?';
                    desc.innerText = 'This person will no longer be able to message you regarding your listings.';
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L5.636 5.636"></path>';
                    confirmBtn.innerText = 'Block User';
                } else {
                    title.innerText = 'Delete Conversation?';
                    desc.innerText = 'This will permanently remove the chat history with this user.';
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>';
                    confirmBtn.innerText = 'Delete Chat';
                }

                actionModal.classList.remove('invisible');
                actionModal.classList.add('visible');
                setTimeout(() => {
                    modalBackdrop.classList.add('opacity-100');
                    modalContent.classList.remove('scale-90', 'opacity-0');
                    modalContent.classList.add('scale-100', 'opacity-100');
                }, 10);
            };

            const closeModal = () => {
                modalBackdrop.classList.remove('opacity-100');
                modalContent.classList.add('scale-90', 'opacity-0');
                modalContent.classList.remove('scale-100', 'opacity-100');
                setTimeout(() => {
                    actionModal.classList.remove('visible');
                    actionModal.classList.add('invisible');
                }, 300);
            };

            document.getElementById('block-user-btn')?.addEventListener('click', () => showModal('block'));
            document.getElementById('delete-chat-btn')?.addEventListener('click', () => showModal('delete'));
            modalCancelBtn?.addEventListener('click', closeModal);
            modalBackdrop?.addEventListener('click', closeModal);

            modalConfirmBtn?.addEventListener('click', async () => {
                const uuid = '<?= $chat->uuid ?>';
                const url = currentAction === 'block' ? '/agent/chat/block' : '/agent/chat/delete';

                modalConfirmBtn.disabled = true;
                modalConfirmBtn.innerHTML = '<span class="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin inline-block"></span>';

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            uuid
                        })
                    });
                    const result = await response.json();
                    if (result.success) {
                        window.location.href = '/agent/chat';
                    } else {
                        alert(result.message || 'Action failed');
                        closeModal();
                    }
                } catch (error) {
                    console.error('Error performing action:', error);
                    closeModal();
                } finally {
                    modalConfirmBtn.disabled = false;
                }
            });

            // Real-time Status Polling & Heartbeat
            window.addEventListener('load', () => {
                const otherParticipantUuid = '<?= $otherParticipant->uuid ?>';

                // Initial status check
                const checkStatus = async () => {
                    try {
                        const response = await fetch(`/api/status/${otherParticipantUuid}`);
                        const data = await response.json();
                        const statusText = document.getElementById('online-status-text');
                        const statusDot = document.getElementById('online-status-dot');

                        if (data.online) {
                            if (statusText) {
                                statusText.innerText = 'online';
                                statusText.classList.remove('text-gray-400');
                                statusText.classList.add('text-green-500');
                            }
                            if (statusDot) {
                                statusDot.classList.remove('bg-gray-400');
                                statusDot.classList.add('bg-green-500');
                            }
                        } else {
                            if (statusText) {
                                statusText.innerText = 'offline';
                                statusText.classList.remove('text-green-500');
                                statusText.classList.add('text-gray-400');
                            }
                            if (statusDot) {
                                statusDot.classList.remove('bg-green-500');
                                statusDot.classList.add('bg-gray-400');
                            }
                        }
                    } catch (e) {
                        console.error('Status poll failed:', e);
                    }
                };

                checkStatus();
                setInterval(checkStatus, 10000);
            });
        </script>