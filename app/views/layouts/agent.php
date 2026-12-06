<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php 
    if (isset($this->title)) {
        \core\Application::$app->seo->setTitle($this->title);
    }
    echo \core\Application::$app->seo->render(); 
    ?>
    <link rel="icon" type="image/png" href="/assets/favicon.png">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6C3BFF',
                        secondary: '#F0F6FC',
                        accent: '#22C55E',
                        alert: '#EF4444',
                        dark: {
                            DEFAULT: '#020617',
                            muted: '#4B5563',
                            subtle: '#9CA3AF'
                        },
                        light: {
                            DEFAULT: '#FFFFFF',
                            surface: '#FAFAFA',
                            elevated: '#F3F4F6'
                        },
                        brand: {
                            DEFAULT: '#6C3BFF',
                            50: '#F0F6FC',
                            100: '#E0EFFF',
                            500: '#6C3BFF',
                            600: '#582CFF',
                            800: '#0f172a',
                            900: '#020617',
                        }
                    },
                    fontFamily: {
                        jakarta: ['"Plus Jakarta Sans"', 'sans-serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    borderRadius: {
                        'nestly': '15px',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 16px;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #e5e7eb;
            border-radius: 10px;
        }

        aside .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.2);
        }

        aside .custom-scrollbar:hover::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.3);
        }
    </style>
</head>

<body class="font-sans antialiased text-gray-800 bg-[#FAFAFA] flex h-[100dvh] overflow-hidden">
    <?php include_once '_alerts.php'; ?>

    <!-- Mobile Menu Backdrop -->
    <div id="mobile-sidebar-backdrop" class="fixed inset-0 bg-brand-900/60 backdrop-blur-sm z-[60] hidden opacity-0 transition-opacity duration-300"></div>

    <!-- Sidebar -->
    <?php 
    $uri = $_SERVER['REQUEST_URI'];
    $isChatConversation = preg_match('/\/agent\/chat\/[a-f0-9-]+/', $uri);
    ?>

    <?php if (!$isChatConversation): ?>
    <aside id="agent-sidebar" class="fixed inset-y-0 left-0 w-64 bg-brand-900 text-white z-[70] transform -translate-x-full lg:translate-x-0 lg:static flex flex-col border-r border-brand-800 shrink-0 transition-transform duration-300">
        <div class="p-6 flex items-center justify-between border-b border-white/10">
            <div class="flex items-center gap-2 text-xl font-bold">
                <svg class="w-6 h-6 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Nestly <span class="text-sm font-bold text-brand-500 bg-brand-500/20 px-2 py-0.5 rounded ml-1">Partner</span>
            </div>
            <button id="close-sidebar-btn" class="lg:hidden text-gray-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto custom-scrollbar">
            <?php $uri = $_SERVER['REQUEST_URI']; ?>
            <a href="/agent/dashboard" class="flex items-center gap-3 px-4 py-3 <?= $uri === '/agent/dashboard' ? 'bg-brand-500 text-white shadow-lg shadow-brand-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                </svg>
                Overview
            </a>
            <!-- Listings Submenu -->
            <div class="space-y-1">
                <button type="button" onclick="toggleSubmenu('listings-submenu')" class="w-full flex items-center justify-between px-4 py-3 <?= str_contains($uri, '/listings') || str_contains($uri, '/leads') || str_contains($uri, '/agreements') ? 'text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition group">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m3-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        Listings
                    </div>
                    <svg id="listings-submenu-arrow" class="w-4 h-4 transition-transform <?= str_contains($uri, '/listings') || str_contains($uri, '/leads') || str_contains($uri, '/agreements') ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="listings-submenu" class="<?= str_contains($uri, '/listings') || str_contains($uri, '/leads') || str_contains($uri, '/agreements') ? '' : 'hidden' ?> space-y-1 ml-4 border-l border-white/10 pl-2">
                    <a href="/agent/listings" class="block px-4 py-2 text-sm <?= $uri === '/agent/listings' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">My Listings</a>
                    <a href="/agent/leads" class="block px-4 py-2 text-sm <?= $uri === '/agent/leads' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Interests</a>
                    <a href="/agent/agreements" class="block px-4 py-2 text-sm <?= $uri === '/agent/agreements' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Agreements</a>
                </div>
            </div>

            <a href="/agent/chat" class="flex items-center justify-between px-4 py-3 <?= str_contains($uri, '/chat') ? 'bg-brand-500 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                    </svg>
                    Messages
                </div>
            </a>

            <!-- Wallet Submenu -->
            <div class="space-y-1">
                <button type="button" onclick="toggleSubmenu('wallet-submenu')" class="w-full flex items-center justify-between px-4 py-3 <?= str_contains($uri, '/wallet') ? 'text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition group">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        Wallet
                    </div>
                    <svg id="wallet-submenu-arrow" class="w-4 h-4 transition-transform <?= str_contains($uri, '/wallet') ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="wallet-submenu" class="<?= str_contains($uri, '/wallet') ? '' : 'hidden' ?> space-y-1 ml-4 border-l border-white/10 pl-2">
                    <a href="/agent/wallet" class="block px-4 py-2 text-sm <?= $uri === '/agent/wallet' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Overview</a>
                    <a href="/agent/wallet/fund" class="block px-4 py-2 text-sm <?= str_contains($uri, '/wallet/fund') || str_contains($uri, '/wallet/checkout') ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Fund Wallet</a>
                    <a href="/agent/wallet/history" class="block px-4 py-2 text-sm <?= str_contains($uri, '/wallet/history') ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">History</a>
                </div>
            </div>

            <!-- Payments Submenu -->
            <div class="space-y-1">
                <button type="button" onclick="toggleSubmenu('payments-submenu')" class="w-full flex items-center justify-between px-4 py-3 <?= str_contains($uri, '/escrow') || str_contains($uri, '/payments') ? 'text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition group">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Payments
                    </div>
                    <svg id="payments-submenu-arrow" class="w-4 h-4 transition-transform <?= str_contains($uri, '/escrow') || str_contains($uri, '/payments') ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="payments-submenu" class="<?= str_contains($uri, '/escrow') || str_contains($uri, '/payments') ? '' : 'hidden' ?> space-y-1 ml-4 border-l border-white/10 pl-2">
                    <a href="/agent/escrow" class="block px-4 py-2 text-sm <?= $uri === '/agent/escrow' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Escrow</a>
                    <a href="/agent/payments" class="block px-4 py-2 text-sm <?= $uri === '/agent/payments' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Payment History</a>
                </div>
            </div>
            <!-- Settings Submenu -->
            <div class="space-y-1">
                <button type="button" onclick="toggleSubmenu('settings-submenu')" class="w-full flex items-center justify-between px-4 py-3 <?= str_contains($uri, '/agent/settings') ? 'text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition group">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31 .826 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Settings
                    </div>
                    <svg id="settings-submenu-arrow" class="w-4 h-4 transition-transform <?= str_contains($uri, '/agent/settings') ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="settings-submenu" class="<?= str_contains($uri, '/agent/settings') ? '' : 'hidden' ?> space-y-1 ml-4 border-l border-white/10 pl-2">
                    <a href="/agent/settings" class="block px-4 py-2 text-sm <?= $uri === '/agent/settings' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Password</a>
                    <a href="/agent/settings/preferences" class="block px-4 py-2 text-sm <?= $uri === '/agent/settings/preferences' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Preferences</a>
                    <a href="/agent/settings/privacy" class="block px-4 py-2 text-sm <?= $uri === '/agent/settings/privacy' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Privacy & Account</a>
                </div>
            </div>
            <a href="/agent/support" class="flex items-center gap-3 px-4 py-3 <?= str_contains($uri, '/support') ? 'bg-brand-500 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                Support
            </a>
        </nav>

        <div class="p-4 border-t border-white/10">
            <a href="/auth/logout" class="flex items-center gap-3 px-4 py-3 text-red-400 hover:text-white hover:bg-red-500/10 rounded-[15px] font-medium transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-6 0v-1m6-10V7a3 3 0 00-6 0v1"></path>
                </svg>
                Logout
            </a>
        </div>
    </aside>
    <?php endif; ?>

    <main class="flex-1 flex flex-col h-full overflow-hidden">

        <?php if (!$isChatConversation): ?>
        <header class="bg-white border-b border-gray-100 flex items-center justify-between px-6 py-4 lg:px-6 shrink-0 z-10 shadow-sm">
            <div class="flex items-center gap-4 w-full max-w-md">
                <button id="mobile-sidebar-btn" class="lg:hidden text-gray-500 hover:text-brand-900 focus:outline-none shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <div class="relative w-full hidden md:block">
                    <svg class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" placeholder="Search properties, applicants, messages..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border-none rounded-full text-sm focus:ring-2 focus:ring-brand-500/20 outline-none transition">
                </div>
            </div>

            <div class="flex items-center gap-4 sm:gap-6">
                <!-- Messages -->
                <a href="/agent/chat" class="relative text-gray-400 hover:text-brand-900 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                    </svg>
                    <span class="absolute top-0 right-0 w-2 h-2 bg-brand-500 rounded-full border border-white"></span>
                </a>

                <!-- Notifications -->
                <div class="relative">
                    <?php $unreadCount = \app\models\Notification::getUnreadCount('agent', \core\Auth::user()->id); ?>
                    <button id="notification-dropdown-btn" class="relative text-gray-400 hover:text-brand-900 transition focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <?php if ($unreadCount > 0): ?>
                            <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-[10px] font-bold rounded-full border-2 border-white flex items-center justify-center"><?= $unreadCount ?></span>
                        <?php endif; ?>
                    </button>

                    <div id="notification-dropdown-menu" class="absolute right-0 mt-2 w-80 bg-white rounded-[15px] shadow-2xl border border-gray-100 py-4 hidden z-50">
                        <div class="px-4 mb-4 flex items-center justify-between">
                            <h3 class="font-bold text-brand-900">Notifications</h3>
                            <a href="/agent/notifications" class="text-[10px] font-bold text-brand-600 uppercase tracking-widest">View All</a>
                        </div>
                        <div class="max-h-[300px] overflow-y-auto custom-scrollbar">
                            <?php
                            $latestNotifs = \app\models\Notification::getForRecipient('agent', \core\Auth::user()->id, 5);
                            if (empty($latestNotifs)):
                            ?>
                                <div class="px-4 py-8 text-center">
                                    <p class="text-xs text-gray-400">No new notifications</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($latestNotifs as $notif): ?>
                                    <a href="/agent/notifications/read/<?= $notif->uuid ?>" class="block px-4 py-3 hover:bg-gray-50 transition border-b border-gray-50 last:border-0">
                                        <div class="flex gap-3">
                                            <div class="w-8 h-8 rounded-[15px] flex items-center justify-center shrink-0 <?= !$notif->is_read ? 'bg-brand-50 text-brand-500' : 'bg-gray-50 text-gray-400' ?>">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-brand-900 truncate"><?= htmlspecialchars($notif->title) ?></p>
                                                <p class="text-[10px] text-gray-500 line-clamp-1"><?= htmlspecialchars(strip_tags($notif->message)) ?></p>
                                            </div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <div class="relative">
                    <button id="profile-dropdown-btn" class="flex items-center gap-2 p-1 rounded-full hover:bg-gray-100 transition focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                        <?php if (\core\Auth::user()->profile_image): ?>
                            <img src="<?= \core\Auth::user()->getAvatar() ?>" alt="User" class="w-9 h-9 rounded-full border-2 border-white shadow-sm object-cover">
                        <?php else: ?>
                            <div class="w-9 h-9 rounded-full border-2 border-white shadow-sm bg-brand-900 flex items-center justify-center text-white text-xs font-bold">
                                <?= \core\Auth::user()->getInitials() ?>
                            </div>
                        <?php endif; ?>
                        <svg class="w-4 h-4 text-gray-400 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="profile-dropdown-menu" class="absolute right-0 mt-2 w-56 bg-white rounded-[15px] shadow-2xl border border-gray-100 py-2 hidden z-50 transform origin-top-right transition-all duration-200 opacity-0 scale-95">
                        <div class="px-4 py-3 border-b border-gray-50">
                            <p class="text-sm font-bold text-brand-900 truncate"><?= \core\Auth::user()->getDisplayName() ?></p>
                            <p class="text-sm text-gray-500 truncate"><?= \core\Auth::user()->company_name ?></p>
                        </div>
                        <div class="py-1">
                            <a href="/agent/profile" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-600 hover:text-brand-900 hover:bg-brand-50 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                My Profile
                            </a>
                            <a href="/agent/settings" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-600 hover:text-brand-900 hover:bg-brand-50 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31 .826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Account Settings
                            </a>
                        </div>
                        <div class="border-t border-gray-50 pt-1 mt-1">
                            <a href="/auth/logout" class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-6 0v-1m6-10V7a3 3 0 00-6 0v1"></path>
                                </svg>
                                Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <?php endif; ?>

        <div class="flex-1 overflow-y-auto bg-gray-50 <?= $isChatConversation ? '' : 'p-3 lg:p-5' ?> custom-scrollbar">
            {{content}}
        </div>
    </main>

    <?php include_once '_status_modal.php'; ?>

    <script>
        // Mobile Sidebar Logic
        const mobileSidebarBtn = document.getElementById('mobile-sidebar-btn');
        const closeSidebarBtn = document.getElementById('close-sidebar-btn');
        const agentSidebar = document.getElementById('agent-sidebar');
        const sidebarBackdrop = document.getElementById('mobile-sidebar-backdrop');

        function openSidebar() {
            sidebarBackdrop.classList.remove('hidden');
            setTimeout(() => {
                agentSidebar.classList.remove('-translate-x-full');
                sidebarBackdrop.classList.replace('opacity-0', 'opacity-100');
            }, 10);
        }

        function closeSidebar() {
            agentSidebar.classList.add('-translate-x-full');
            sidebarBackdrop.classList.replace('opacity-100', 'opacity-0');
            setTimeout(() => {
                sidebarBackdrop.classList.add('hidden');
            }, 300);
        }

        if (mobileSidebarBtn) mobileSidebarBtn.addEventListener('click', openSidebar);
        if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', closeSidebar);
        if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', closeSidebar);
        
        // Submenu Toggle (accordion — only one open at a time)
        function toggleSubmenu(id) {
            const menu = document.getElementById(id);
            const arrow = document.getElementById(id + '-arrow');
            const isHidden = menu.classList.contains('hidden');

            // Close all other open submenus
            document.querySelectorAll('[id$="-submenu"]').forEach(el => {
                if (el.id !== id && !el.classList.contains('hidden')) {
                    el.classList.add('hidden');
                    const a = document.getElementById(el.id + '-arrow');
                    if (a) a.classList.remove('rotate-180');
                }
            });

            // Toggle the clicked one
            if (isHidden) {
                menu.classList.remove('hidden');
                if (arrow) arrow.classList.add('rotate-180');
            } else {
                menu.classList.add('hidden');
                if (arrow) arrow.classList.remove('rotate-180');
            }
        }

        // Profile Dropdown Logic
        const profileBtn = document.getElementById('profile-dropdown-btn');
        const profileMenu = document.getElementById('profile-dropdown-menu');

        if (profileBtn && profileMenu) {
            profileBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = profileMenu.classList.contains('hidden');
                if (isHidden) {
                    profileMenu.classList.remove('hidden');
                    notifMenu.classList.add('hidden'); // Close other
                    setTimeout(() => {
                        profileMenu.classList.remove('opacity-0', 'scale-95');
                        profileMenu.classList.add('opacity-100', 'scale-100');
                    }, 10);
                } else {
                    profileMenu.classList.remove('opacity-100', 'scale-100');
                    profileMenu.classList.add('opacity-0', 'scale-95');
                    setTimeout(() => profileMenu.classList.add('hidden'), 200);
                }
            });
        }

        // Notification Dropdown Logic
        const notifBtn = document.getElementById('notification-dropdown-btn');
        const notifMenu = document.getElementById('notification-dropdown-menu');

        if (notifBtn && notifMenu) {
            notifBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = notifMenu.classList.contains('hidden');
                if (isHidden) {
                    notifMenu.classList.remove('hidden');
                    profileMenu.classList.add('hidden'); // Close other
                } else {
                    notifMenu.classList.add('hidden');
                }
            });
        }

        document.addEventListener('click', (e) => {
            if (profileMenu && !profileMenu.contains(e.target)) {
                profileMenu.classList.add('hidden');
            }
            if (notifMenu && !notifMenu.contains(e.target)) {
                notifMenu.classList.add('hidden');
            }
        });

        // Form submission loading state
        document.addEventListener('submit', function(e) {

            const form = e.target;
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.hasAttribute('data-no-loader')) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-70', 'cursor-not-allowed');

                if (!submitBtn.querySelector('.loading-spinner')) {
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block loading-spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        ${originalText}
                    `;
                }
            }
        });

        // Heartbeat system
        window.addEventListener('load', () => {
            setInterval(() => {
                fetch('/api/heartbeat', { method: 'POST' });
            }, 15000);
        });
    </script>
</body>

</html>
