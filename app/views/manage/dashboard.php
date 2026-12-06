<?php
/** @var $this \core\View */
/** @var $roommateFees float */
/** @var $escrowCommissions float */
/** @var $pendingCommissions float */
/** @var $totalUsers int */
/** @var $activeListings int */
/** @var $totalRevenue float */
$this->title = 'Admin Dashboard';
?>


        <header class="mb-12">
            <div class="flex items-center gap-4 mb-2">
                <span class="px-3 py-1 bg-dark text-white text-sm font-bold rounded-full uppercase tracking-widest">Admin Control</span>
                <span class="text-xs font-bold text-gray-400">ID: #<?= \core\Auth::user()->id ?></span>
            </div>
            <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">System Overview</h1>
            <p class="text-dark-muted font-medium">Monitoring Nestly platform performance and user security.</p>
        </header>

        <!-- Revenue Stats -->
        <div class="mb-12">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-6 flex items-center gap-2">
                <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                Financial Performance
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="glass-card p-6 border-b-4 border-green-500 bg-white/50">
                    <p class="text-xs font-bold text-gray-400 uppercase mb-2">Total Revenue</p>
                    <p class="text-2xl font-bold text-dark">₦<?= number_format($totalRevenue, 2) ?></p>
                    <p class="text-[10px] text-green-600 font-bold mt-1">Realized Earnings</p>
                </div>
                <div class="glass-card p-6 border-b-4 border-brand-500 bg-white/50">
                    <p class="text-xs font-bold text-gray-400 uppercase mb-2">Roommate Fees</p>
                    <p class="text-2xl font-bold text-dark">₦<?= number_format($roommateFees, 2) ?></p>
                    <p class="text-[10px] text-brand-400 font-bold mt-1">Listing & Boosts</p>
                </div>
                <div class="glass-card p-6 border-b-4 border-orange-400 bg-white/50">
                    <p class="text-xs font-bold text-gray-400 uppercase mb-2">Escrow (3%)</p>
                    <p class="text-2xl font-bold text-dark">₦<?= number_format($escrowCommissions, 2) ?></p>
                    <p class="text-[10px] text-orange-400 font-bold mt-1">Released Commissions</p>
                </div>
                <div class="glass-card p-6 border-b-4 border-gray-300 bg-white/50">
                    <p class="text-xs font-bold text-gray-400 uppercase mb-2">Pending (Held)</p>
                    <p class="text-2xl font-bold text-gray-400">₦<?= number_format($pendingCommissions, 2) ?></p>
                    <p class="text-[10px] text-gray-400 font-bold mt-1">In Escrow Pipeline</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="glass-card p-6 lg:p-8 border-l-4 border-primary">
                <h3 class="text-sm font-bold text-dark-subtle uppercase mb-4">Total Users</h3>
                <div class="flex items-end gap-3">
                    <span class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1"><?= number_format($totalUsers) ?></span>
                    <span class="text-sm text-accent font-bold mb-1">Growth Engine</span>
                </div>
            </div>

            <div class="glass-card p-6 lg:p-8 border-l-4 border-accent">
                <h3 class="text-sm font-bold text-dark-subtle uppercase mb-4">Active Listings</h3>
                <div class="flex items-end gap-3">
                    <span class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1"><?= number_format($activeListings) ?></span>
                    <span class="text-sm text-accent font-bold mb-1">Verified Supply</span>
                </div>
            </div>

            <div class="glass-card p-6 lg:p-8 border-l-4 border-alert">
                <h3 class="text-sm font-bold text-dark-subtle uppercase mb-4">Flagged Reports</h3>
                <div class="flex items-end gap-3">
                    <span class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">8</span>
                    <span class="text-sm text-alert font-bold mb-1">Requires Attention</span>
                </div>
            </div>
        </div>

        <div class="mt-12 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="glass-card p-6 lg:p-8">
                <h3 class="font-bold mb-6">User Management</h3>
                <div class="space-y-4">
                    <a href="/manage/users" class="flex items-center justify-between p-4 hover:bg-light-surface rounded-nestly transition-colors group">
                        <span class="font-semibold">Manage Students</span>
                        <svg class="w-5 h-5 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                    <a href="/manage/agents" class="flex items-center justify-between p-4 hover:bg-light-surface rounded-nestly transition-colors group border-t border-gray-100">
                        <span class="font-semibold">Approve Agents</span>
                        <svg class="w-5 h-5 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>

            <div class="glass-card p-6 lg:p-8">
                <h3 class="font-bold mb-6">Platform Settings</h3>
                <div class="space-y-4">
                    <a href="/manage/settings" class="flex items-center justify-between p-4 hover:bg-light-surface rounded-nestly transition-colors group">
                        <span class="font-semibold">Global Config</span>
                        <svg class="w-5 h-5 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                    <a href="/manage/analytics" class="flex items-center justify-between p-4 hover:bg-light-surface rounded-nestly transition-colors group border-t border-gray-100">
                        <span class="font-semibold">System Logs</span>
                        <svg class="w-5 h-5 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    