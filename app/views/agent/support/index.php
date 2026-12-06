<?php

/** @var $tickets \app\models\SupportTicket[] */
?>

<div class="max-w-7xl mx-auto">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Support Tickets</h1>
            <p class="text-gray-500 text-sm">Need help with your listings or payments? Create a ticket and we'll resolve it.</p>
        </div>
        <a href="/agent/support/create" class="inline-flex items-center gap-2 bg-brand-500 text-white px-6 py-3 rounded-[15px] font-bold hover:bg-brand-600 transition shadow-lg shadow-brand-500/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            New Ticket
        </a>
    </div>

    <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50/50 text-sm text-gray-400">
                        <th class="px-6 py-4 font-bold">Ticket ID</th>
                        <th class="px-6 py-4 font-bold">Subject</th>
                        <th class="px-6 py-4 font-bold">Category</th>
                        <th class="px-6 py-4 font-bold">Status</th>
                        <th class="px-6 py-4 font-bold">Last Updated</th>
                        <th class="px-6 py-4 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (empty($tickets)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">You haven't raised any support tickets yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tickets as $ticket): ?>
                            <tr class="hover:bg-gray-50/50 transition group">
                                <td class="px-6 py-4">
                                    <span class="text-sm font-bold text-brand-900">#<?= strtoupper(substr($ticket->uuid, 0, 8)) ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-bold text-brand-900 line-clamp-1"><?= $ticket->subject ?></p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded capitalize"><?= $ticket->category ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <?= $ticket->getStatusBadge() ?>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-400 font-medium"><?= date('M d, Y • h:i A', strtotime($ticket->updated_at)) ?></span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="/agent/support/<?= $ticket->uuid ?>" class="inline-flex items-center gap-1.5 text-sm font-bold text-brand-500 hover:text-brand-900 transition">
                                        View
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
