<?php
/** @var $this \core\View */
$this->title = 'Broadcast Center';
?>

<div class="py-12 bg-light-surface min-h-[70vh]">
    <div class="max-w-4xl mx-auto px-6">
        <header class="mb-10 text-center">
            <div class="inline-flex items-center gap-4 mb-4">
                <span class="px-4 py-1.5 bg-brand-900 text-white text-[10px] font-black rounded-full uppercase tracking-widest shadow-xl shadow-brand-900/20">Global Communication</span>
            </div>
            <h1 class="text-4xl font-black text-dark tracking-tighter italic">Broadcast Center</h1>
            <p class="text-dark-muted font-medium mt-2">Send system-wide notifications and manual alerts to users.</p>
        </header>

        <div class="bg-white rounded-[3rem] border border-gray-100 shadow-2xl overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-5">
                <div class="md:col-span-2 bg-dark p-6 lg:p-12 text-white flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-bold italic mb-6">Broadcast Rules</h3>
                        <ul class="space-y-6">
                            <li class="flex items-start gap-4">
                                <div class="w-6 h-6 shrink-0 bg-white/10 rounded-[15px] flex items-center justify-center text-[10px] font-bold">1</div>
                                <p class="text-xs text-white/70 leading-relaxed font-medium">Keep notifications concise and professional.</p>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="w-6 h-6 shrink-0 bg-white/10 rounded-[15px] flex items-center justify-center text-[10px] font-bold">2</div>
                                <p class="text-xs text-white/70 leading-relaxed font-medium">Avoid excessive broadcasting to prevent notification fatigue.</p>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="w-6 h-6 shrink-0 bg-white/10 rounded-[15px] flex items-center justify-center text-[10px] font-bold">3</div>
                                <p class="text-xs text-white/70 leading-relaxed font-medium">Use for critical updates, maintenance, or platform news.</p>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="p-6 bg-white/5 rounded-[15px] border border-white/10">
                        <p class="text-[9px] font-black uppercase tracking-widest text-white/40 mb-2">Notice</p>
                        <p class="text-[11px] text-white/60 font-medium italic leading-relaxed">Broadcasts are delivered instantly to active users' notification centers.</p>
                    </div>
                </div>

                <div class="md:col-span-3 p-6 lg:p-12">
                    <form action="/manage/notifications/send" method="POST" class="space-y-8">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 px-1">Target Audience</label>
                            <div class="grid grid-cols-3 gap-3">
                                <label class="cursor-pointer group">
                                    <input type="radio" name="target" value="all" checked class="hidden peer">
                                    <div class="py-4 text-center border border-gray-100 rounded-[15px] text-[10px] font-black uppercase tracking-tighter peer-checked:bg-dark peer-checked:text-white peer-checked:border-dark transition-all">All Users</div>
                                </label>
                                <label class="cursor-pointer group">
                                    <input type="radio" name="target" value="students" class="hidden peer">
                                    <div class="py-4 text-center border border-gray-100 rounded-[15px] text-[10px] font-black uppercase tracking-tighter peer-checked:bg-dark peer-checked:text-white peer-checked:border-dark transition-all">Students</div>
                                </label>
                                <label class="cursor-pointer group">
                                    <input type="radio" name="target" value="agents" class="hidden peer">
                                    <div class="py-4 text-center border border-gray-100 rounded-[15px] text-[10px] font-black uppercase tracking-tighter peer-checked:bg-dark peer-checked:text-white peer-checked:border-dark transition-all">Agents</div>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 px-1">Message Title</label>
                            <input type="text" name="title" required placeholder="e.g. System Maintenance Scheduled" class="w-full bg-gray-50 border border-gray-100 rounded-[15px] px-6 py-4 text-sm font-bold text-dark outline-none focus:ring-2 focus:ring-brand-500 transition">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 px-1">Content Body</label>
                            <textarea name="message" rows="5" required placeholder="Enter the full message content..." class="w-full bg-gray-50 border border-gray-100 rounded-[15px] px-6 py-4 text-sm font-medium text-dark outline-none focus:ring-2 focus:ring-brand-500 transition"></textarea>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full py-4 bg-brand-900 text-white rounded-[15px] font-black text-xs uppercase tracking-widest shadow-2xl shadow-brand-900/30 hover:bg-dark transition active:scale-[0.98]" onclick="return confirm('WARNING: You are about to send a system-wide broadcast. This cannot be undone. Proceed?')">
                                Send Broadcast Now
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
