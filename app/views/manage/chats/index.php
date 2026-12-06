<?php
/** @var $this \core\View */
/** @var $chats \app\models\Chat[] */
/** @var $flaggedOnly bool */
$this->title = 'Chat Monitoring';
?>


        <header class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="flex items-center gap-4 mb-2">
                    <span class="px-3 py-1 bg-red-600 text-white text-[10px] font-bold rounded-full uppercase tracking-widest">Limited Oversight</span>
                </div>
                <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Communication Logs</h1>
                <p class="text-dark-muted font-medium">Investigate flagged conversations and platform disputes.</p>
            </div>
            
            <div class="flex gap-2">
                <a href="/manage/chats" class="px-5 py-3 <?= !$flaggedOnly ? 'bg-dark text-white' : 'bg-white text-gray-500' ?> rounded-[15px] text-xs font-bold transition shadow-sm border border-transparent">All Sessions</a>
                <a href="/manage/chats?flagged=1" class="px-5 py-3 <?= $flaggedOnly ? 'bg-red-600 text-white' : 'bg-white text-gray-500' ?> rounded-[15px] text-xs font-bold transition shadow-sm border border-transparent">Flagged Only</a>
            </div>
        </header>

        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Participants</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Context</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Last Activity</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest">Status</th>
                            <th class="p-6 text-xs font-bold text-gray-500 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php if (empty($chats)): ?>
                            <tr>
                                <td colspan="5" class="px-6 lg:px-8 py-16 text-center text-gray-400 italic font-medium">No chat sessions found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($chats as $chat): ?>
                                <?php 
                                    $u1 = $chat->getUserOne();
                                    $u2 = $chat->getUserTwo() ?: $chat->getAgent();
                                    $lastMsg = $chat->getLastMessage();
                                ?>
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="p-6">
                                        <div class="flex items-center gap-3">
                                            <div class="flex -space-x-3">
                                                <div class="w-8 h-8 rounded-full bg-brand-900 text-white text-[10px] flex items-center justify-center border-2 border-white font-bold">
                                                    <?= strtoupper(substr($u1->first_name ?? 'U', 0, 1)) ?>
                                                </div>
                                                <div class="w-8 h-8 rounded-full bg-dark text-white text-[10px] flex items-center justify-center border-2 border-white font-bold">
                                                    <?= strtoupper(substr($u2->first_name ?? ($u2->company_name ?? 'A'), 0, 1)) ?>
                                                </div>
                                            </div>
                                            <div>
                                                <p class="text-xs font-bold text-dark"><?= htmlspecialchars(($u1->first_name ?? 'Unknown') . ' & ' . ($u2->first_name ?? ($u2->company_name ?? 'Agent'))) ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-6">
                                        <?php if ($listing = $chat->getListing()): ?>
                                            <p class="text-[10px] font-bold text-brand-900 uppercase tracking-tighter">Property Inquiry</p>
                                            <p class="text-[11px] text-gray-500 font-medium truncate max-w-[200px]"><?= htmlspecialchars($listing->title) ?></p>
                                        <?php else: ?>
                                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">Direct Chat</p>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-6">
                                        <p class="text-xs font-medium text-gray-500"><?= $lastMsg ? date('M j, H:i', strtotime($lastMsg->created_at)) : 'No messages' ?></p>
                                    </td>
                                    <td class="p-6">
                                        <?php if ($chat->is_flagged): ?>
                                            <span class="px-2.5 py-1 bg-red-50 text-red-600 text-[9px] font-black rounded-full border border-red-100 uppercase tracking-widest">Flagged</span>
                                        <?php else: ?>
                                            <span class="text-gray-300 font-bold text-[9px] uppercase tracking-widest">Standard</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-6 text-right">
                                        <a href="/manage/chats/<?= $chat->uuid ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-50 text-gray-600 text-xs font-bold rounded-[15px] hover:bg-dark hover:text-white transition group">
                                            Investigate
                                            <svg class="w-3.5 h-3.5 opacity-50 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    