<?php
/** @var $tickets \app\models\SupportTicket[] */
?>

    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Support Management</h1>
        <p class="text-gray-500 text-sm">Respond to user and agent issues across the platform.</p>
    </div>

    <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <select class="bg-gray-50 border border-gray-100 rounded-[15px] px-3 py-2 text-sm font-bold text-gray-500 outline-none focus:ring-2 focus:ring-brand-500 transition">
                    <option value="">All Statuses</option>
                    <option value="open">Open</option>
                    <option value="in_progress">In Progress</option>
                    <option value="resolved">Resolved</option>
                    <option value="closed">Closed</option>
                </select>
                <select class="bg-gray-50 border border-gray-100 rounded-[15px] px-3 py-2 text-sm font-bold text-gray-500 outline-none focus:ring-2 focus:ring-brand-500 transition">
                    <option value="">All Categories</option>
                    <option value="general">General</option>
                    <option value="payment">Payment</option>
                    <option value="listing">Listing</option>
                    <option value="escrow">Escrow</option>
                </select>
            </div>
            <div class="relative">
                <input type="text" placeholder="Search tickets..." class="bg-gray-50 border border-gray-100 rounded-[15px] px-6 lg:px-10 py-2 text-sm outline-none focus:ring-2 focus:ring-brand-500 transition w-full md:w-64">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50/50 text-sm text-gray-400 uppercase tracking-widest">
                        <th class="px-6 py-4 font-bold">Ticket</th>
                        <th class="px-6 py-4 font-bold">User</th>
                        <th class="px-6 py-4 font-bold">Category</th>
                        <th class="px-6 py-4 font-bold">Priority</th>
                        <th class="px-6 py-4 font-bold">Status</th>
                        <th class="px-6 py-4 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (empty($tickets)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">No support tickets found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tickets as $ticket): ?>
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold text-brand-900"><?= $ticket->subject ?></span>
                                        <span class="text-xs text-gray-400 font-bold uppercase">#<?= strtoupper(substr($ticket->uuid, 0, 8)) ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="w-7 h-7 rounded-full bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-600"><?= substr($ticket->getUser()->getDisplayName() ?? 'U', 0, 1) ?></span>
                                        <div class="flex flex-col">
                                            <span class="text-xs font-bold text-brand-900"><?= $ticket->getUser()->getDisplayName() ?></span>
                                            <span class="text-xs text-gray-400 capitalize"><?= $ticket->user_type ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded capitalize"><?= $ticket->category ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs font-bold <?= $ticket->priority === 'high' ? 'text-red-600' : ($ticket->priority === 'medium' ? 'text-orange-600' : 'text-blue-600') ?> uppercase"><?= $ticket->priority ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <?= $ticket->getStatusBadge() ?>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="/manage/support/<?= $ticket->uuid ?>" class="text-sm font-bold text-brand-500 hover:text-brand-900 transition">Manage</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

