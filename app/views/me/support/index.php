<?php
/** @var $this \core\View */
/** @var $tickets \app\models\SupportTicket[] */
$this->title = 'Support Tickets';
?>

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-brand-900 mb-1">Support Center</h1>
            <p class="text-gray-500 text-sm">Need help? Create a ticket and we'll assist you.</p>
        </div>
        <a href="/me/support/create" class="inline-flex items-center gap-2 px-6 py-3 bg-brand-600 text-white font-bold rounded-[15px] hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            New Ticket
        </a>
    </div>

    <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50 bg-gray-50/50">
                        <th class="px-6 py-4">Ticket Info</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Last Update</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (empty($tickets)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                </div>
                                <h3 class="text-lg font-bold text-brand-900 mb-1">No tickets yet</h3>
                                <p class="text-gray-400 text-sm">When you create a support ticket, it will appear here.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tickets as $ticket): ?>
                            <?php 
                                $statusClasses = [
                                    'open' => 'bg-blue-50 text-blue-600 border-blue-100',
                                    'in_progress' => 'bg-yellow-50 text-yellow-600 border-yellow-100',
                                    'resolved' => 'bg-green-50 text-green-600 border-green-100',
                                    'closed' => 'bg-gray-50 text-gray-600 border-gray-100'
                                ];
                                $cls = $statusClasses[$ticket->status] ?? 'bg-gray-50 text-gray-600';
                            ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-bold text-brand-900"><?= htmlspecialchars($ticket->subject) ?></p>
                                    <p class="text-[10px] text-gray-400">#<?= strtoupper(substr($ticket->uuid, 0, 8)) ?></p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs font-medium text-gray-600 capitalize"><?= str_replace('_', ' ', $ticket->category) ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border <?= $cls ?>">
                                        <?= str_replace('_', ' ', $ticket->status) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-[10px] text-gray-400 font-medium">
                                    <?= date('M d, Y', strtotime($ticket->updated_at)) ?>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="/me/support/<?= $ticket->uuid ?>" class="text-xs font-bold text-brand-600 hover:text-brand-900 transition">View Ticket</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

