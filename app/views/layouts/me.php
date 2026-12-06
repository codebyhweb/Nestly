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
    $isChatConversation = preg_match('/\/me\/messages\/[a-f0-9-]+/', $uri);
    ?>

    <?php if (!$isChatConversation): ?>
        <aside id="student-sidebar" class="fixed inset-y-0 left-0 w-64 bg-brand-900 text-white z-[70] transform -translate-x-full lg:translate-x-0 lg:static flex flex-col border-r border-brand-800 shrink-0 transition-transform duration-300">
            <div class="p-6 flex items-center justify-between border-b border-white/10">
                <img src="/assets/logo-white.png" alt="Nestly" class="h-9 w-auto">
                <button id="close-sidebar-btn" class="lg:hidden text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto custom-scrollbar">
                <?php $uri = $_SERVER['REQUEST_URI']; ?>
                <a href="/me/dashboard" class="flex items-center gap-3 px-4 py-3 <?= $uri === '/me/dashboard' ? 'bg-brand-500 text-white shadow-lg shadow-brand-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                    Dashboard
                </a>

                <!-- Roommate Submenu -->
                <div class="space-y-1">
                    <button type="button" onclick="toggleSubmenu('roommate-submenu')" class="w-full flex items-center justify-between px-4 py-3 <?= str_contains($uri, '/roommates') ? 'text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition group">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Roommates
                        </div>
                        <svg id="roommate-submenu-arrow" class="w-4 h-4 transition-transform <?= str_contains($uri, '/roommates') ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div id="roommate-submenu" class="<?= str_contains($uri, '/roommates') ? '' : 'hidden' ?> space-y-1 ml-4 border-l border-white/10 pl-2">
                        <a href="/me/roommates" class="block px-4 py-2 text-sm <?= $uri === '/me/roommates' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Find Roommate</a>
                        <a href="/me/roommates/my-posts" class="block px-4 py-2 text-sm <?= str_contains($uri, '/my-posts') ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">My Posts</a>
                        <a href="/me/roommates/interests" class="block px-4 py-2 text-sm <?= str_contains($uri, '/interests') ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Interests</a>
                    </div>
                </div>

                <!-- Listings Submenu -->
                <div class="space-y-1">
                    <button type="button" onclick="toggleSubmenu('listings-submenu')" class="w-full flex items-center justify-between px-4 py-3 <?= str_contains($uri, '/listings') || str_contains($uri, '/saved-listings') ? 'text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition group">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m3-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            Listings
                        </div>
                        <svg id="listings-submenu-arrow" class="w-4 h-4 transition-transform <?= str_contains($uri, '/listings') || str_contains($uri, '/saved-listings') ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div id="listings-submenu" class="<?= str_contains($uri, '/listings') || str_contains($uri, '/saved-listings') ? '' : 'hidden' ?> space-y-1 ml-4 border-l border-white/10 pl-2">
                        <a href="/me/listings" class="block px-4 py-2 text-sm <?= $uri === '/me/listings' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">All Listings</a>
                        <a href="/me/saved-listings" class="block px-4 py-2 text-sm <?= $uri === '/me/saved-listings' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Saved Listings</a>
                    </div>
                </div>

                <a href="/me/messages" class="flex items-center justify-between px-4 py-3 <?= str_contains($uri, '/messages') ? 'bg-brand-500 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition">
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
                        <a href="/me/wallet" class="block px-4 py-2 text-sm <?= $uri === '/me/wallet' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Overview</a>
                        <a href="/me/wallet/fund" class="block px-4 py-2 text-sm <?= str_contains($uri, '/wallet/fund') || str_contains($uri, '/wallet/checkout') ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Fund Wallet</a>
                        <a href="/me/wallet/history" class="block px-4 py-2 text-sm <?= str_contains($uri, '/wallet/history') ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">History</a>
                    </div>
                </div>

                <!-- Payments Submenu -->
                <div class="space-y-1">
                    <button type="button" onclick="toggleSubmenu('payments-submenu')" class="w-full flex items-center justify-between px-4 py-3 <?= str_contains($uri, '/escrow') || str_contains($uri, '/payments') ? 'text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition group">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Payments
                        </div>
                        <svg id="payments-submenu-arrow" class="w-4 h-4 transition-transform <?= str_contains($uri, '/escrow') || str_contains($uri, '/payments') ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div id="payments-submenu" class="<?= str_contains($uri, '/escrow') || str_contains($uri, '/payments') ? '' : 'hidden' ?> space-y-1 ml-4 border-l border-white/10 pl-2">
                        <a href="/me/escrow" class="block px-4 py-2 text-sm <?= $uri === '/me/escrow' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Escrow</a>
                        <a href="/me/payments" class="block px-4 py-2 text-sm <?= $uri === '/me/payments' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Payment History</a>
                    </div>
                </div>
                <!-- Settings Submenu -->
                <div class="space-y-1">
                    <button type="button" onclick="toggleSubmenu('settings-submenu')" class="w-full flex items-center justify-between px-4 py-3 <?= str_contains($uri, '/me/settings') ? 'text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition group">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31 .826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Settings
                        </div>
                        <svg id="settings-submenu-arrow" class="w-4 h-4 transition-transform <?= str_contains($uri, '/me/settings') ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div id="settings-submenu" class="<?= str_contains($uri, '/me/settings') ? '' : 'hidden' ?> space-y-1 ml-4 border-l border-white/10 pl-2">
                        <a href="/me/settings" class="block px-4 py-2 text-sm <?= $uri === '/me/settings' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Profile Settings</a>
                        <a href="/me/settings/password" class="block px-4 py-2 text-sm <?= $uri === '/me/settings/password' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Password</a>
                        <a href="/me/settings/preferences" class="block px-4 py-2 text-sm <?= $uri === '/me/settings/preferences' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Preferences</a>
                        <a href="/me/settings/privacy" class="block px-4 py-2 text-sm <?= $uri === '/me/settings/privacy' ? 'text-brand-500 font-bold' : 'text-gray-400 hover:text-white' ?> transition">Privacy & Account</a>
                    </div>
                </div>
                <a href="/me/support" class="flex items-center gap-3 px-4 py-3 <?= str_contains($uri, '/support') ? 'bg-brand-500 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition">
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

    <main class="flex-1 flex flex-col h-full overflow-hidden relative">

        <!-- Header -->
        <?php if (!$isChatConversation): ?>
            <header class="bg-white border-b border-gray-100 flex items-center justify-between px-4 py-4 lg:px-6 shrink-0 z-10 shadow-sm">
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
                        <input type="text" placeholder="Search cities, neighborhoods..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-transparent rounded-full text-sm focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition">
                    </div>
                </div>

                <div class="flex items-center gap-4 sm:gap-6">
                    <!-- Notifications -->
                    <div class="relative">
                        <?php $unreadCount = \app\models\Notification::getUnreadCount('user', \core\Auth::user()->id); ?>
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
                                <a href="/me/notifications" class="text-[10px] font-bold text-brand-600 uppercase tracking-widest">View All</a>
                            </div>
                            <div class="max-h-[300px] overflow-y-auto custom-scrollbar">
                                <?php
                                $latestNotifs = \app\models\Notification::getForRecipient('user', \core\Auth::user()->id, 5);
                                if (empty($latestNotifs)):
                                ?>
                                    <div class="px-4 py-8 text-center">
                                        <p class="text-xs text-gray-400">No new notifications</p>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($latestNotifs as $notif): ?>
                                        <a href="/me/notifications/read/<?= $notif->uuid ?>" class="block px-4 py-3 hover:bg-gray-50 transition border-b border-gray-50 last:border-0">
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
                        <button id="profile-dropdown-btn" class="flex items-center gap-2 p-1 rounded-full hover:bg-gray-100 transition focus:outline-none">
                            <?php if (\core\Auth::user()->profile_image): ?>
                                <img src="<?= \core\Auth::user()->getAvatar() ?>" alt="User" class="w-9 h-9 rounded-full border-2 border-white shadow-sm object-cover">
                            <?php else: ?>
                                <div class="w-9 h-9 rounded-full border-2 border-white shadow-sm bg-brand-500 flex items-center justify-center text-white text-xs font-bold">
                                    <?= \core\Auth::user()->getInitials() ?>
                                </div>
                            <?php endif; ?>
                            <svg class="w-4 h-4 text-gray-400 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="profile-dropdown-menu" class="absolute right-0 mt-2 w-48 bg-white rounded-[15px] shadow-xl border border-gray-100 py-2 hidden z-50">
                            <a href="/me/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">My Profile</a>
                            <a href="/me/settings" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">Settings</a>
                            <hr class="my-1 border-gray-50">
                            <a href="/auth/logout" class="block px-4 py-2 text-sm text-red-500 hover:bg-red-50 transition">Logout</a>
                        </div>
                    </div>
                </div>
            </header>
        <?php endif; ?>

        <!-- Content Area -->
        <div class="flex-1 overflow-y-auto bg-gray-50 <?= $isChatConversation ? '' : 'p-4 lg:p-6' ?> custom-scrollbar relative">
            {{content}}
        </div>

    </main>
    <!-- Global Report Modal -->
    <div id="report-modal" class="fixed inset-0 z-[100] hidden flex items-center justify-center px-4">
        <div class="absolute inset-0 bg-brand-900/60 backdrop-blur-sm modal-close"></div>
        <div class="bg-white rounded-[15px] w-full max-w-md relative z-10 overflow-hidden shadow-2xl">
            <div class="bg-brand-900 p-6 text-white flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold">Report Content</h3>
                    <p class="text-xs text-brand-300">Help us keep Nestly safe</p>
                </div>
                <button class="modal-close p-2 hover:bg-white/10 rounded-[15px] transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form id="report-form" class="p-6 space-y-4">
                <input type="hidden" name="reported_item_id" id="report-item-id">
                <input type="hidden" name="reported_item_type" id="report-item-type">

                <div>
                    <label class="block text-sm font-bold text-brand-900 mb-2">Reason for reporting</label>
                    <select name="reason" required class="w-full px-4 py-3 rounded-[15px] border border-gray-100 bg-gray-50 focus:bg-white focus:border-brand-500 outline-none transition text-sm">
                        <option value="">Select a reason</option>
                        <option value="scam">Potential Scam / Fraud</option>
                        <option value="inappropriate">Inappropriate Content</option>
                        <option value="misleading">Misleading Information</option>
                        <option value="harassment">Harassment / Bullying</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-brand-900 mb-2">Details (Optional)</label>
                    <textarea name="description" rows="4" placeholder="Tell us more about the issue..." class="w-full px-4 py-3 rounded-[15px] border border-gray-100 bg-gray-50 focus:bg-white focus:border-brand-500 outline-none transition text-sm resize-none"></textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-4 bg-brand-900 text-white rounded-[15px] font-bold hover:bg-brand-500 transition shadow-lg shadow-brand-500/20">
                        Submit Report
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php include_once '_status_modal.php'; ?>

    <script>
        // Report Modal Logic
        const reportModal = document.getElementById('report-modal');
        const reportForm = document.getElementById('report-form');

        function openReportModal(itemId, itemType) {
            document.getElementById('report-item-id').value = itemId;
            document.getElementById('report-item-type').value = itemType;
            reportModal.classList.remove('hidden');
        }

        function closeReportModal() {
            reportModal.classList.add('hidden');
            reportForm.reset();
        }

        document.querySelectorAll('.modal-close').forEach(btn => {
            btn.addEventListener('click', closeReportModal);
        });

        reportForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            fetch('/api/report', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams(data)
                })
                .then(res => res.json())
                .then(res => {
                    if (res.success) {
                        showSuccess(res.message, 'Thank You!');
                        closeReportModal();
                    } else {
                        showError(res.message || 'Submission failed');
                    }
                })
                .catch(err => {
                    console.error(err);
                    showError('An error occurred. Please try again.');
                });
        });

        // Mobile Sidebar
        // ... (existing JS)
        const mobileBtn = document.getElementById('mobile-sidebar-btn');
        const closeBtn = document.getElementById('close-sidebar-btn');
        const sidebar = document.getElementById('student-sidebar');
        const backdrop = document.getElementById('mobile-sidebar-backdrop');

        function openSidebar() {
            backdrop.classList.remove('hidden');
            setTimeout(() => {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.replace('opacity-0', 'opacity-100');
            }, 10);
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.replace('opacity-100', 'opacity-0');
            setTimeout(() => backdrop.classList.add('hidden'), 300);
        }

        if (mobileBtn) mobileBtn.addEventListener('click', openSidebar);
        if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
        if (backdrop) backdrop.addEventListener('click', closeSidebar);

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

        // Profile Dropdown
        const profBtn = document.getElementById('profile-dropdown-btn');
        const profMenu = document.getElementById('profile-dropdown-menu');

        if (profBtn && profMenu) {
            profBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                profMenu.classList.toggle('hidden');
                notifMenu.classList.add('hidden');
            });
        }

        // Notification Dropdown
        const notifBtn = document.getElementById('notification-dropdown-btn');
        const notifMenu = document.getElementById('notification-dropdown-menu');

        if (notifBtn && notifMenu) {
            notifBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                notifMenu.classList.toggle('hidden');
                profMenu.classList.add('hidden');
            });
        }

        document.addEventListener('click', () => {
            profMenu.classList.add('hidden');
            notifMenu.classList.add('hidden');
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
                fetch('/api/heartbeat', {
                    method: 'POST'
                });
            }, 15000);
        });
    </script>
</body>

</html>