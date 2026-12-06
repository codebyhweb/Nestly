<?php
/** @var $this \core\View */
/** @var $model \app\models\SupportTicket */
$this->title = 'Create Ticket';
?>

    <div class="max-w-2xl mx-auto">
        <a href="/me/support" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-brand-900 transition mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Back to Tickets
        </a>

        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
            <h1 class="text-2xl font-bold text-brand-900 mb-2">Submit a Request</h1>
            <p class="text-gray-500 text-sm mb-8">Describe your issue and our team will help you shortly.</p>

            <form action="/me/support/create" method="POST" enctype="multipart/form-data" class="space-y-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Subject</label>
                    <input type="text" name="subject" placeholder="What can we help you with?" 
                           class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Category</label>
                        <select name="category" class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:border-brand-500 transition appearance-none pr-10 relative" required>
                            <option value="general">General Inquiry</option>
                            <option value="billing">Billing & Wallet</option>
                            <option value="listings">Property Listings</option>
                            <option value="technical">Technical Support</option>
                            <option value="safety">Safety & Trust</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Priority</label>
                        <select name="priority" class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:border-brand-500 transition appearance-none pr-10 relative" required>
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High (Urgent)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Description</label>
                    <textarea name="description" rows="5" placeholder="Please provide as much detail as possible..." 
                              class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-[15px] text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition" required></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Attachments (Optional)</label>
                    <div class="relative group">
                        <input type="file" name="attachments[]" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="w-full px-5 py-8 border-2 border-dashed border-gray-100 rounded-[15px] bg-gray-50 text-center group-hover:border-brand-500 transition">
                            <div class="w-12 h-12 bg-white rounded-[15px] shadow-sm flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            </div>
                            <p class="text-sm font-bold text-brand-900">Drop files here or click to upload</p>
                            <p class="text-[10px] text-gray-400 mt-1">PNG, JPG, PDF up to 10MB</p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-brand-600 text-white py-4 text-sm hover:bg-brand-700 transition shadow-xl shadow-brand-600/20 rounded-[15px] font-bold">
                    Create Ticket
                </button>
            </form>
        </div>
    </div>

