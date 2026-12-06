/** @var $ticket \app\models\SupportTicket */
/** @var $messages \app\models\TicketMessage[] */
/** @var $admins \app\models\Admin[] */
?>

    <div class="mb-8">
        <a href="/manage/support" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-brand-900 transition mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Back to Tickets
        </a>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <h1 class="text-2xl lg:text-3xl font-bold text-brand-900"><?= $ticket->subject ?></h1>
                    <?= $ticket->getStatusBadge() ?>
                </div>
                <p class="text-gray-500 text-sm">Ticket ID: #<?= strtoupper(substr($ticket->uuid, 0, 8)) ?> • User: <span class="font-bold text-brand-900"><?= $ticket->getUser()->getDisplayName() ?></span> (<?= ucfirst($ticket->user_type) ?>)</p>
            </div>
            
            <form action="/manage/support/<?= $ticket->uuid ?>/status" method="POST" class="flex items-center gap-2">
                <select name="status" onchange="this.form.submit()" class="bg-white border border-gray-100 rounded-[15px] px-4 py-2 text-sm font-bold text-brand-900 outline-none focus:ring-2 focus:ring-brand-500 transition shadow-sm">
                    <option value="open" <?= $ticket->status === 'open' ? 'selected' : '' ?>>Open</option>
                    <option value="in_progress" <?= $ticket->status === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                    <option value="resolved" <?= $ticket->status === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                    <option value="closed" <?= $ticket->status === 'closed' ? 'selected' : '' ?>>Closed</option>
                </select>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <!-- Initial Message -->
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-10 h-10 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center font-bold">
                        <?= substr($ticket->getUser()->getDisplayName(), 0, 1) ?>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-brand-900"><?= $ticket->getUser()->getDisplayName() ?> (Author)</p>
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
                                    <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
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
                    <div class="bg-white rounded-[15px] border <?= $msg->sender_type === 'admin' ? 'border-brand-500 bg-brand-50/10' : 'border-gray-100' ?> shadow-sm p-6">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-10 h-10 rounded-full <?= $msg->sender_type === 'admin' ? 'bg-brand-500 text-white' : 'bg-gray-100 text-gray-500' ?> flex items-center justify-center font-bold">
                                <?= substr($msg->getSenderName(), 0, 1) ?>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-brand-900"><?= $msg->getSenderName() ?> <?= $msg->sender_type === 'admin' ? '<span class="ml-1 text-[10px] bg-brand-100 text-brand-600 px-1.5 py-0.5 rounded-full uppercase">You</span>' : '' ?></p>
                                <p class="text-sm text-gray-400"><?= date('M d, Y • h:i A', strtotime($msg->created_at)) ?></p>
                            </div>
                        </div>
                        <div class="text-gray-600 text-sm leading-relaxed whitespace-pre-wrap"><?= $msg->message ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Reply Form -->
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
                <form action="/manage/support/<?= $ticket->uuid ?>/reply" method="POST">
                    <label class="block text-sm font-bold text-brand-900 mb-2">Send Response to User</label>
                    <textarea name="message" required rows="4" placeholder="Write your response here..." class="w-full bg-gray-50 border border-gray-100 rounded-[15px] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 transition mb-4"></textarea>
                    <div class="flex justify-end">
                        <button type="submit" class="bg-brand-500 text-white px-6 lg:px-8 py-3 rounded-[15px] font-bold hover:bg-brand-600 transition shadow-lg shadow-brand-500/20">
                            Send Response
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-6">
            <!-- User Info Card -->
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
                <h3 class="text-sm font-bold text-brand-900 mb-4 border-b border-gray-50 pb-4">User Details</h3>
                <div class="flex items-center gap-4 mb-6">
                    <img src="<?= $ticket->getUser()->profile_image ?? '/assets/images/avatars/default.png' ?>" class="w-12 h-12 rounded-full object-cover border-2 border-gray-50">
                    <div>
                        <p class="text-sm font-bold text-brand-900"><?= $ticket->getUser()->getDisplayName() ?></p>
                        <p class="text-xs text-gray-400"><?= $ticket->getUser()->email ?></p>
                    </div>
                </div>
                <div class="space-y-4">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Account Type</p>
                        <span class="text-sm font-bold text-brand-900 capitalize"><?= $ticket->user_type ?></span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Member Since</p>
                        <span class="text-sm font-bold text-brand-900"><?= date('M Y', strtotime($ticket->getUser()->created_at)) ?></span>
                    </div>
                    <a href="/manage/users/<?= $ticket->getUser()->uuid ?>" class="block w-full text-center py-3 bg-gray-50 text-sm font-bold text-brand-500 rounded-[15px] hover:bg-gray-100 transition mt-4">View Full Profile</a>
                </div>
            </div>

            <!-- Ticket Metadata -->
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
                <h3 class="text-sm font-bold text-brand-900 mb-4 border-b border-gray-50 pb-4">Ticket Metadata</h3>
                <div class="space-y-4 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Priority</span>
                        <span class="font-bold capitalize <?= $ticket->priority === 'high' ? 'text-red-600' : 'text-brand-900' ?>"><?= $ticket->priority ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Category</span>
                        <span class="font-bold capitalize text-brand-900"><?= $ticket->category ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Created</span>
                        <span class="font-bold text-brand-900"><?= date('M d, Y', strtotime($ticket->created_at)) ?></span>
                    </div>
                </div>
            </div>

            <!-- Assignment Control -->
            <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
                <h3 class="text-sm font-bold text-brand-900 mb-4 border-b border-gray-50 pb-4">Assign Ticket</h3>
                <form action="/manage/support/<?= $ticket->uuid ?>/assign" method="POST">
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Select Admin</label>
                    <select name="admin_id" class="w-full bg-gray-50 border border-gray-100 rounded-[15px] px-4 py-3 text-sm font-bold text-brand-900 outline-none focus:ring-2 focus:ring-brand-500 transition mb-4">
                        <option value="">Unassigned</option>
                        <?php foreach ($admins as $admin): ?>
                            <option value="<?= $admin->id ?>" <?= $ticket->assigned_admin_id == $admin->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($admin->first_name . ' ' . $admin->last_name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="w-full py-3 bg-dark text-white text-xs font-bold rounded-[15px] hover:bg-brand-900 transition">
                        Update Assignment
                    </button>
                </form>
            </div>
        </div>
    </div>

