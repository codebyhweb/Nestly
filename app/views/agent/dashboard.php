<?php
/** @var \core\Router $this */
/** @var array $stats */
/** @var \stdClass[] $recentInquiries */
?>

<div class="mb-8">
    <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Agent Overview</h1>
    <p class="text-gray-500 text-sm">Welcome back! Here's what's happening with your listings today.</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Listings -->
    <div class="bg-white p-6 rounded-[15px] border border-gray-100 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-blue-50 rounded-[15px] flex items-center justify-center text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m3-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
            <span class="text-sm font-bold text-gray-400">Lifetime</span>
        </div>
        <h3 class="text-3xl font-bold text-brand-900 mb-1"><?= number_format($stats['total_listings']) ?></h3>
        <p class="text-sm text-gray-500 font-medium">Total Listings</p>
    </div>

    <!-- Active Listings -->
    <div class="bg-white p-6 rounded-[15px] border border-gray-100 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-green-50 rounded-[15px] flex items-center justify-center text-green-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <span class="text-sm font-bold text-green-500">Live Now</span>
        </div>
        <h3 class="text-3xl font-bold text-brand-900 mb-1"><?= number_format($stats['active_listings']) ?></h3>
        <p class="text-sm text-gray-500 font-medium">Active Listings</p>
    </div>

    <!-- Total Leads -->
    <div class="bg-white p-6 rounded-[15px] border border-gray-100 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-purple-50 rounded-[15px] flex items-center justify-center text-purple-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <span class="text-sm font-bold text-purple-500">Inquiries</span>
        </div>
        <h3 class="text-3xl font-bold text-brand-900 mb-1"><?= number_format($stats['total_leads']) ?></h3>
        <p class="text-sm text-gray-500 font-medium">Total Leads</p>
    </div>

    <!-- Total Earnings -->
    <div class="bg-white p-6 rounded-[15px] border border-gray-100 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-orange-50 rounded-[15px] flex items-center justify-center text-orange-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <span class="text-sm font-bold text-orange-500">Coming Soon</span>
        </div>
        <h3 class="text-3xl font-bold text-brand-900 mb-1"><?= \app\models\SystemSetting::get('currency_symbol', '₦') ?>0.00</h3>
        <p class="text-sm text-gray-500 font-medium">Total Earnings</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Recent Inquiries -->
    <div class="lg:col-span-2 bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex items-center justify-between">
            <h3 class="text-lg font-bold text-brand-900">Recent Inquiries</h3>
            <a href="/agent/leads" class="text-xs font-bold text-brand-500 hover:text-brand-900 transition font-bold">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50/50 text-sm text-gray-400">
                        <th class="px-6 py-4 font-bold">Applicant</th>
                        <th class="px-6 py-4 font-bold">Property</th>
                        <th class="px-6 py-4 font-bold">Date</th>
                        <th class="px-6 py-4 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (empty($recentInquiries)): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-400 italic">No inquiries received yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentInquiries as $inquiry): ?>
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center font-bold text-xs shrink-0 border border-brand-100">
                                            <?= strtoupper(substr($inquiry->first_name, 0, 1) . substr($inquiry->last_name, 0, 1)) ?>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-brand-900 truncate"><?= htmlspecialchars($inquiry->first_name . ' ' . $inquiry->last_name) ?></p>
                                            <p class="text-[10px] text-gray-400 font-medium truncate"><?= htmlspecialchars($inquiry->email ?? 'Student') ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs text-gray-500 font-medium"><?= $inquiry->listing_title ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-400"><?= date('M d, Y', strtotime($inquiry->created_at)) ?></span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button class="text-xs font-bold text-brand-500 hover:text-brand-900 transition">Contact</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions / Activity -->
    <div class="space-y-8">
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6">
            <h3 class="text-lg font-bold text-brand-900 mb-6">Quick Actions</h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="/agent/listings/create" class="flex flex-col items-center justify-center p-4 rounded-[15px] bg-brand-50 text-brand-600 hover:bg-brand-900 hover:text-white transition group">
                    <svg class="w-6 h-6 mb-2 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span class="text-sm font-bold">New Listing</span>
                </a>
                <a href="/agent/profile" class="flex flex-col items-center justify-center p-4 rounded-[15px] bg-gray-50 text-gray-600 hover:bg-brand-900 hover:text-white transition group">
                    <svg class="w-6 h-6 mb-2 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span class="text-sm font-bold">Profile</span>
                </a>
                <a href="/agent/payments" class="flex flex-col items-center justify-center p-4 rounded-[15px] bg-gray-50 text-gray-600 hover:bg-brand-900 hover:text-white transition group">
                    <svg class="w-6 h-6 mb-2 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm font-bold">Payments</span>
                </a>
                <a href="/agent/settings" class="flex flex-col items-center justify-center p-4 rounded-[15px] bg-gray-50 text-gray-600 hover:bg-brand-900 hover:text-white transition group">
                    <svg class="w-6 h-6 mb-2 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31 .826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span class="text-sm font-bold">Settings</span>
                </a>
            </div>
        </div>

        <div class="bg-brand-900 rounded-[15px] p-6 lg:p-8 text-white relative overflow-hidden">
            <div class="relative z-10">
                <h4 class="text-xl font-bold mb-2">Need help?</h4>
                <p class="text-brand-200 text-sm mb-6">Access our partner support or view the knowledge base.</p>
                <button class="bg-white text-brand-900 px-6 py-2 rounded-[15px] text-sm font-bold hover:bg-brand-50 transition">Support Center</button>
            </div>
            <!-- Abstract background shape -->
            <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-brand-500 rounded-full opacity-20 blur-2xl"></div>
        </div>
    </div>
</div>
