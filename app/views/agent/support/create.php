<?php

/** @var $model \app\models\SupportTicket */
?>

<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Create Support Ticket</h1>
        <p class="text-gray-500 text-sm">Tell us what's wrong and we'll help you fix it.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column: Form -->
        <div class="lg:col-span-2">
            <form action="/agent/support/create" method="POST" enctype="multipart/form-data" class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-brand-900 mb-2">Category</label>
                        <select name="category" class="w-full bg-gray-50 border border-gray-100 rounded-[15px] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 transition cursor-pointer">
                            <option value="general">General Inquiry</option>
                            <option value="payment">Payment Issue</option>
                            <option value="listing">Listing Issue</option>
                            <option value="account">Account Settings</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-brand-900 mb-2">Priority</label>
                        <select name="priority" class="w-full bg-gray-50 border border-gray-100 rounded-[15px] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 transition cursor-pointer">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High (Urgent)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-brand-900 mb-2">Subject</label>
                    <input type="text" name="subject" required placeholder="Briefly describe the issue" class="w-full bg-gray-50 border border-gray-100 rounded-[15px] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-brand-900 mb-2">Detailed Message</label>
                    <textarea name="message" required rows="6" placeholder="Provide as much detail as possible..." class="w-full bg-gray-50 border border-gray-100 rounded-[15px] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 transition"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-brand-900 mb-2">Attachments (Optional)</label>
                    <div class="relative group">
                        <input type="file" name="attachments[]" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="w-full bg-gray-50 border-2 border-dashed border-gray-200 rounded-[15px] p-6 lg:p-8 text-center group-hover:border-brand-500 transition">
                            <svg class="w-10 h-10 text-gray-400 mx-auto mb-3 group-hover:text-brand-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            <p class="text-sm font-bold text-brand-900">Upload proof or screenshots</p>
                            <p class="text-sm text-gray-400 mt-1">Images, PDFs, or Receipts (Max 5MB each)</p>
                        </div>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-brand-500 text-white py-4 rounded-[15px] font-bold hover:bg-brand-600 transition shadow-lg shadow-brand-500/20">
                        Submit Support Ticket
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Column: Info -->
        <div class="space-y-6">
            <div class="bg-brand-50 rounded-[15px] p-6 border border-brand-100">
                <h3 class="text-lg font-bold text-brand-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Agent Support Tips
                </h3>
                <ul class="space-y-4">
                    <li class="flex gap-3">
                        <span class="w-5 h-5 rounded-full bg-brand-500 text-white text-[10px] flex items-center justify-center shrink-0 mt-0.5">1</span>
                        <p class="text-sm text-gray-600 font-medium">For payment issues, please include the transaction reference or screenshot of the receipt.</p>
                    </li>
                    <li class="flex gap-3">
                        <span class="w-5 h-5 rounded-full bg-brand-500 text-white text-[10px] flex items-center justify-center shrink-0 mt-0.5">2</span>
                        <p class="text-sm text-gray-600 font-medium">If a listing isn't appearing, verify if your subscription is active before raising a ticket.</p>
                    </li>
                    <li class="flex gap-3">
                        <span class="w-5 h-5 rounded-full bg-brand-500 text-white text-[10px] flex items-center justify-center shrink-0 mt-0.5">3</span>
                        <p class="text-sm text-gray-600 font-medium">Direct disputes regarding roommates can be managed through the Escrow Dispute section.</p>
                    </li>
                </ul>
            </div>

            <div class="bg-white rounded-[15px] p-6 border border-gray-100 shadow-sm">
                <h3 class="text-lg font-bold text-brand-900 mb-4">Partner Resources</h3>
                <div class="space-y-2">
                    <a href="/help-center" class="block p-3 rounded-[15px] hover:bg-gray-50 text-sm font-medium text-gray-600 transition border border-transparent hover:border-gray-100">Listing Guidelines</a>
                    <a href="/help-center" class="block p-3 rounded-[15px] hover:bg-gray-50 text-sm font-medium text-gray-600 transition border border-transparent hover:border-gray-100">Payout Schedules</a>
                    <a href="/help-center" class="block p-3 rounded-[15px] hover:bg-gray-50 text-sm font-medium text-gray-600 transition border border-transparent hover:border-gray-100">Account Verification</a>
                </div>
            </div>
        </div>
    </div>
</div>
