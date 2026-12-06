<?php
/** @var $this \core\View */
/** @var $ticket \app\models\SupportTicket */
/** @var $messages \app\models\TicketMessage[] */
$this->title = 'Ticket: ' . $ticket->subject;
?>

<div class="flex-1 overflow-hidden flex flex-col bg-gray-50">
    <!-- Header -->
    <div class="p-6 border-b border-gray-100 flex items-center justify-between bg-white shrink-0 z-10 shadow-sm">
        <div class="flex items-center gap-4">
            <a href="/me/support" class="p-2 hover:bg-gray-50 rounded-full text-gray-400 transition lg:hidden">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <h1 class="text-lg font-bold text-brand-900"><?= htmlspecialchars($ticket->subject) ?></h1>
                    <?php 
                        $statusClasses = [
                            'open' => 'bg-blue-50 text-blue-600 border-blue-100',
                            'in_progress' => 'bg-yellow-50 text-yellow-600 border-yellow-100',
                            'resolved' => 'bg-green-50 text-green-600 border-green-100',
                            'closed' => 'bg-gray-50 text-gray-600 border-gray-100'
                        ];
                    ?>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border <?= $statusClasses[$ticket->status] ?? '' ?>">
                        <?= str_replace('_', ' ', $ticket->status) ?>
                    </span>
                </div>
                <p class="text-[10px] text-gray-400 font-medium">#<?= strtoupper(substr($ticket->uuid, 0, 8)) ?> &bull; Created <?= date('M d, Y', strtotime($ticket->created_at)) ?></p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 bg-gray-50 text-gray-500 text-[10px] font-bold rounded-[15px] uppercase tracking-widest border border-gray-100"><?= $ticket->category ?></span>
        </div>
    </div>

    <!-- Scrollable content -->
    <div class="flex-1 overflow-y-auto p-6 custom-scrollbar">
        <div class="max-w-4xl mx-auto space-y-6">
            <!-- Initial Description -->
            <div class="bg-white rounded-[15px] border border-gray-100 p-6 shadow-sm">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-brand-50 text-brand-600 rounded-[15px] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-brand-900">You (Student)</p>
                        <p class="text-[10px] text-gray-400"><?= date('M d, Y h:i A', strtotime($ticket->created_at)) ?></p>
                    </div>
                </div>
                <div class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap"><?= htmlspecialchars($ticket->description) ?></div>
                
                <?php $attachments = $ticket->getAttachments(); if ($attachments): ?>
                    <div class="mt-6 pt-6 border-t border-gray-50">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Attachments</p>
                        <div class="flex flex-wrap gap-3">
                            <?php foreach ($attachments as $att): ?>
                                <a href="<?= $att->file_path ?>" target="_blank" class="flex items-center gap-2 p-2 bg-gray-50 border border-gray-100 rounded-[15px] hover:border-brand-500 transition group">
                                    <div class="w-8 h-8 bg-white rounded-[15px] flex items-center justify-center text-gray-400 group-hover:text-brand-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                    </div>
                                    <span class="text-[10px] font-bold text-gray-500"><?= basename($att->file_path) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Messages/Replies -->
            <?php foreach ($messages as $msg): ?>
                <?php $isAdmin = ($msg->sender_type === 'admin'); ?>
                <div class="bg-white rounded-[15px] border border-gray-100 p-6 shadow-sm <?= $isAdmin ? 'bg-brand-50/30' : '' ?>">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-[15px] flex items-center justify-center <?= $isAdmin ? 'bg-brand-900 text-white' : 'bg-gray-50 text-gray-400' ?>">
                            <?php if ($isAdmin): ?>
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <?php else: ?>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-brand-900"><?= $isAdmin ? 'Nestly Support' : 'You' ?> <?= $isAdmin ? '<span class="ml-2 px-2 py-0.5 bg-brand-900 text-white text-[8px] rounded font-bold uppercase tracking-widest">Support Agent</span>' : '' ?></p>
                            <p class="text-[10px] text-gray-400"><?= date('M d, Y h:i A', strtotime($msg->created_at)) ?></p>
                        </div>
                    </div>
                    <div class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap"><?= htmlspecialchars($msg->message) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Footer Input -->
    <?php if ($ticket->status !== 'closed' && $ticket->status !== 'resolved'): ?>
        <div class="p-6 bg-white border-t border-gray-100 shrink-0">
            <form action="/me/support/<?= $ticket->uuid ?>/reply" method="POST" class="max-w-4xl mx-auto">
                <div class="relative">
                    <textarea name="message" rows="3" placeholder="Type your reply here..." 
                              class="w-full pl-5 pr-16 py-4 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition shadow-inner" required></textarea>
                    <button type="submit" class="absolute right-3 bottom-3 w-10 h-10 bg-brand-600 text-white rounded-[15px] flex items-center justify-center hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="p-6 bg-gray-100/50 text-center shrink-0 border-t border-gray-100">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">This ticket is marked as <?= $ticket->status ?>. Reply to reopen.</p>
            <form action="/me/support/<?= $ticket->uuid ?>/reply" method="POST" class="mt-4 max-w-lg mx-auto">
                <input type="hidden" name="message" value="I need further assistance with this ticket.">
                <button type="submit" class="text-xs font-bold text-brand-600 hover:underline">Reopen Ticket</button>
            </form>
        </div>
    <?php endif; ?>
</div>
