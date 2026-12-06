<?php

/** @var $ticket \app\models\SupportTicket */
/** @var $messages \app\models\TicketMessage[] */
?>

<div class="max-w-full">
    <div class="mb-8">
        <a href="/agent/support" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-brand-900 transition mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Tickets
        </a>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <h1 class="text-2xl lg:text-3xl font-bold text-brand-900"><?= $ticket->subject ?></h1>
                    <?= $ticket->getStatusBadge() ?>
                </div>
                <p class="text-gray-500 text-sm">Ticket ID: #<?= strtoupper(substr($ticket->uuid, 0, 8)) ?> • Category: <span class="capitalize"><?= $ticket->category ?></span></p>
            </div>
            <div class="text-right hidden md:block">
                <p class="text-sm text-gray-400 font-medium">Created on <?= date('M d, Y • h:i A', strtotime($ticket->created_at)) ?></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <!-- Initial Message -->
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-10 h-10 rounded-full bg-brand-50 text-brand-500 flex items-center justify-center font-bold">
                        <?= substr(\core\Auth::user()->first_name, 0, 1) ?>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-brand-900">You (Author)</p>
                        <p class="text-sm text-gray-400"><?= date('M d, Y • h:i A', strtotime($ticket->created_at)) ?></p>
                    </div>
                </div>
                <div class="text-gray-600 text-sm leading-relaxed whitespace-pre-wrap"><?= $ticket->message ?></div>

                <?php if ($attachments = $ticket->getAttachments()): ?>
                    <div class="mt-6 pt-6 border-t border-gray-50">
                        <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-3">Attachments</p>
                        <div class="flex flex-wrap gap-3">
                            <?php foreach ($attachments as $file): ?>
                                <a href="<?= $file->file_path ?>" target="_blank" class="flex items-center gap-2 p-2 bg-gray-50 border border-gray-100 rounded-[15px] hover:bg-gray-100 transition">
                                    <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                                    </svg>
                                    <span class="text-sm font-medium text-brand-900"><?= basename($file->file_path) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Conversation -->
            <div class="space-y-6">
                <?php foreach ($messages as $msg): ?>
                    <div class="bg-white rounded-[15px] border <?= $msg->sender_type === 'admin' ? 'border-brand-100' : 'border-gray-100' ?> shadow-sm p-6">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-10 h-10 rounded-full <?= $msg->sender_type === 'admin' ? 'bg-brand-500 text-white' : 'bg-brand-50 text-brand-500' ?> flex items-center justify-center font-bold">
                                <?= substr($msg->getSenderName(), 0, 1) ?>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-brand-900"><?= $msg->getSenderName() ?> <?= $msg->sender_type === 'admin' ? '<span class="ml-1 text-[10px] bg-brand-100 text-brand-600 px-1.5 py-0.5 rounded-full uppercase">Support</span>' : '' ?></p>
                                <p class="text-sm text-gray-400"><?= date('M d, Y • h:i A', strtotime($msg->created_at)) ?></p>
                            </div>
                        </div>
                        <div class="text-gray-600 text-sm leading-relaxed whitespace-pre-wrap"><?= $msg->message ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Reply Form -->
            <?php if ($ticket->status !== 'closed'): ?>
                <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
                    <form action="/agent/support/<?= $ticket->uuid ?>/reply" method="POST">
                        <label class="block text-sm font-bold text-brand-900 mb-2">Send a Reply</label>
                        <textarea name="message" required rows="4" placeholder="Write your response here..." class="w-full bg-gray-50 border border-gray-100 rounded-[15px] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 transition mb-4"></textarea>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-brand-500 text-white px-6 lg:px-8 py-3 rounded-[15px] font-bold hover:bg-brand-600 transition shadow-lg shadow-brand-500/20">
                                Send Response
                            </button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="bg-gray-50 rounded-[15px] p-6 text-center border border-dashed border-gray-200">
                    <p class="text-sm font-bold text-gray-400">This ticket is closed and cannot be replied to.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="space-y-6">
            <!-- Ticket Info Card -->
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
                <h3 class="text-sm font-bold text-brand-900 mb-4 border-b border-gray-50 pb-4">Ticket Information</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Status</p>
                        <?= $ticket->getStatusBadge() ?>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Priority</p>
                        <span class="text-sm font-bold <?= $ticket->priority === 'high' ? 'text-red-600' : ($ticket->priority === 'medium' ? 'text-orange-600' : 'text-blue-600') ?> capitalize"><?= $ticket->priority ?></span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Category</p>
                        <span class="text-sm font-bold text-gray-700 capitalize"><?= $ticket->category ?></span>
                    </div>
                </div>
            </div>

            <!-- Need Immediate Help? -->
            <div class="bg-brand-900 rounded-[15px] p-6 text-white shadow-xl shadow-brand-900/20">
                <div class="w-12 h-12 bg-white/10 rounded-[15px] flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-bold mb-2">Need immediate help?</h3>
                <p class="text-white/60 text-sm leading-relaxed mb-6">Our support team is available Mon-Fri, 9am-6pm. For urgent matters, please mark the ticket as High Priority.</p>
                <a href="/help-center" class="block w-full bg-white text-brand-900 py-3 rounded-[15px] font-bold text-center hover:bg-gray-100 transition">Visit Help Center</a>
            </div>
        </div>
    </div>
</div>
