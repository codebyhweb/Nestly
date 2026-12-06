<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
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
                        },
                        glass: 'rgba(255, 255, 255, 0.7)',
                        'glass-border': 'rgba(0, 0, 0, 0.05)'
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
        /* Standard CSS to avoid IDE warnings while maintaining Tailwind theme consistency */
        body {
            background-color: #FAFAFA;
            /* light.surface */
            color: #020617;
            /* dark.DEFAULT */
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 16px;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #020617;
        }

        ::selection {
            background-color: #6C3BFF;
            /* primary */
            color: #FFFFFF;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 15px;
        }

        .btn-primary {
            background-color: #6C3BFF;
            color: #FFFFFF;
            padding: 0.875rem 2rem;
            border-radius: 15px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-4px);
            box-shadow: 0 10px 30px -10px rgba(108, 59, 255, 0.5);
        }

        .btn-secondary {
            background-color: #FFFFFF;
            color: #020617;
            border: 1px solid #E5E7EB;
            padding: 0.875rem 2rem;
            border-radius: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-secondary:hover {
            background-color: #F9FAFB;
        }

        .nav-link {
            color: rgba(2, 6, 23, 0.6);
            transition: color 0.2s ease;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #6C3BFF;
        }

        .gradient-text {
            background: linear-gradient(to right, #6C3BFF, #A385FF);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Accordion transition */
        .accordion-content {
            transition: all 0.3s ease-in-out;
            max-height: 0;
            overflow: hidden;
            opacity: 0;
        }
        .accordion-content.active {
            max-height: 200px;
            opacity: 1;
            padding-bottom: 1rem;
        }
        .accordion-trigger.active svg {
            transform: rotate(180deg);
        }
    </style>
</head>
<?php
$isHome = $_SERVER['REQUEST_URI'] === '/';
?>

<body class="min-h-screen flex flex-col overflow-x-hidden <?= $isHome ? '' : 'pt-20' ?>">
    <?php include_once '_alerts.php'; ?>
    <?php 
    $user = null;
    $userType = null;
    $portalLink = '#';
    $profileLink = '#';
    $fallbackColor = 'bg-gray-200';

    if (!\core\Auth::isGuest()):
        $user = \core\Auth::user();
        $userType = \core\Auth::type();
        $portalLink = $userType === 'agent' ? '/agent/dashboard' : ($userType === 'admin' ? '/manage/dashboard' : '/me/dashboard');
        $profileLink = $userType === 'agent' ? '/agent/profile' : ($userType === 'admin' ? '/manage/settings' : '/me/profile');
        $fallbackColor = $userType === 'agent' ? 'bg-brand-900' : 'bg-brand-500';
    endif; ?>

    <!-- Navbar -->
    <nav id="main-nav" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 !rounded-none <?= $isHome ? 'bg-transparent' : 'glass-card border-x-0 border-t-0 bg-white/70 backdrop-blur-md' ?>">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center group">
                <img id="nav-logo" src="<?= $isHome ? '/assets/logo-white.png' : '/assets/logo.png' ?>" alt="Nestly" class="h-9 w-auto">
            </a>

            <!-- Desktop Nav -->
            <div class="hidden lg:flex items-center gap-8">
                <a href="/" class="nav-link font-medium <?= $isHome ? '!text-white' : '' ?>">Home</a>

                <!-- Platform Dropdown -->
                <div class="relative group py-6">
                    <button class="nav-link font-medium <?= $isHome ? '!text-white' : '' ?> flex items-center gap-1 outline-none">
                        Platform <svg class="w-4 h-4 opacity-70 group-hover:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="absolute top-full -left-4 w-56 bg-white rounded-[15px] shadow-2xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-2 group-hover:translate-y-0">
                        <div class="p-2 flex flex-col">
                            <a href="/find-room" class="px-4 py-3 text-base text-dark hover:text-primary hover:bg-secondary rounded-[10px] transition-colors font-medium">Find a Room</a>
                            <a href="/find-roommate" class="px-4 py-3 text-base text-dark hover:text-primary hover:bg-secondary rounded-[10px] transition-colors font-medium">Find a Roommate</a>
                            <a href="/list-property" class="px-4 py-3 text-base text-dark hover:text-primary hover:bg-secondary rounded-[10px] transition-colors font-medium">List a Property</a>
                        </div>
                    </div>
                </div>

                <a href="/pricing" class="nav-link font-medium <?= $isHome ? '!text-white' : '' ?>">Pricing</a>
                <a href="/trust-safety" class="nav-link font-medium <?= $isHome ? '!text-white' : '' ?>">Trust & Safety</a>

                <!-- Company Dropdown -->
                <div class="relative group py-6">
                    <button class="nav-link font-medium <?= $isHome ? '!text-white' : '' ?> flex items-center gap-1 outline-none">
                        Company <svg class="w-4 h-4 opacity-70 group-hover:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="absolute top-full -left-4 w-48 bg-white rounded-[15px] shadow-2xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-2 group-hover:translate-y-0">
                        <div class="p-2 flex flex-col">
                            <a href="/about" class="px-4 py-3 text-sm text-dark hover:text-primary hover:bg-secondary rounded-[10px] transition-colors font-medium">About Us</a>
                            <a href="/careers" class="px-4 py-3 text-sm text-dark hover:text-primary hover:bg-secondary rounded-[10px] transition-colors font-medium">Careers</a>
                            <a href="/contact" class="px-4 py-3 text-sm text-dark hover:text-primary hover:bg-secondary rounded-[10px] transition-colors font-medium">Contact Support</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <?php if (\core\Auth::isGuest()): ?>
                    <a href="/auth/signin" id="nav-signin" class="hidden sm:block text-sm font-semibold hover:text-primary transition-colors <?= $isHome ? 'text-white/80' : 'text-dark/70' ?>">Sign In</a>
                    <a href="/auth/signup" id="nav-cta" class="hidden lg:inline-block px-6 py-2.5 rounded-nestly text-sm font-semibold bg-primary text-white hover:bg-opacity-90 transition-all shadow-lg shadow-primary/20">Sign Up</a>
                <?php else: ?>
                    <!-- User Dropdown -->
                    <div class="relative group hidden lg:block">
                        <button id="profile-dropdown-btn" class="flex items-center p-0.5 rounded-full hover:bg-black/5 transition outline-none">
                            <?php if ($user->profile_image): ?>
                                <img src="<?= $user->getAvatar() ?>" alt="User" class="w-9 h-9 rounded-full border-2 border-white shadow-sm object-cover">
                            <?php else: ?>
                                <div class="w-9 h-9 rounded-full border-2 border-white shadow-sm <?= $fallbackColor ?> flex items-center justify-center text-white text-xs font-bold">
                                    <?= $user->getInitials() ?>
                                </div>
                            <?php endif; ?>
                        </button>

                        <div id="profile-dropdown-menu" class="absolute top-full right-0 mt-2 w-56 bg-white rounded-[15px] shadow-2xl border border-gray-100 py-3 hidden z-50">
                            <div class="px-4 pb-3 mb-3 border-b border-gray-50">
                                <p class="text-sm font-bold text-brand-900 truncate"><?= $user->getDisplayName() ?></p>
                                <p class="text-xs text-gray-500 truncate"><?= $user->email ?></p>
                            </div>
                            <a href="<?= $portalLink ?>" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition group">
                                <svg class="w-4 h-4 text-gray-400 group-hover:text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                                Portal Dashboard
                            </a>
                            <a href="<?= $profileLink ?>" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition group">
                                <svg class="w-4 h-4 text-gray-400 group-hover:text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                My Profile
                            </a>
                            <a href="/settings" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition group">
                                <svg class="w-4 h-4 text-gray-400 group-hover:text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31 .826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Settings
                            </a>
                            <hr class="my-2 border-gray-50">
                            <a href="/auth/logout" class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition group">
                                <svg class="w-4 h-4 text-red-400 group-hover:text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Sign Out
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="lg:hidden p-2 <?= $isHome ? 'text-white' : 'text-dark/70' ?> hover:text-primary transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobile-menu-container" class="fixed inset-0 z-[60] hidden">
        <!-- Backdrop -->
        <div id="mobile-menu-backdrop" class="absolute inset-0 bg-dark/60 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>

        <!-- Sidebar -->
        <div id="mobile-menu-sidebar" class="absolute right-0 top-0 h-full w-[320px] bg-white p-6 flex flex-col translate-x-full transition-transform duration-300 shadow-2xl">
            <div class="flex items-center justify-between mb-12">
                <div class="flex items-center">
                    <img src="/assets/logo.png" alt="Nestly" class="h-8 w-auto">
                </div>
                <button id="close-menu-btn" class="p-2 text-dark/70 hover:text-primary transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar space-y-2">
                <a href="/" class="flex items-center justify-between py-3 px-4 rounded-[15px] text-lg font-bold text-brand-900 hover:bg-gray-50 transition-colors">
                    Home
                </a>

                <!-- Platform -->
                <div class="mobile-accordion border-b border-gray-50 pb-2">
                    <button class="w-full flex items-center justify-between py-3 px-4 rounded-[15px] text-sm font-bold text-brand-900 hover:bg-gray-50 transition-colors accordion-trigger">
                        Platform
                        <svg class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="accordion-content pl-4">
                        <div class="flex flex-col gap-4 pt-2">
                            <a href="/find-room" class="block text-base font-semibold text-gray-500 hover:text-brand-900">Find a Room</a>
                            <a href="/find-roommate" class="block text-base font-semibold text-gray-500 hover:text-brand-900">Find a Roommate</a>
                            <a href="/list-property" class="block text-base font-semibold text-gray-500 hover:text-brand-900">List a Property</a>
                        </div>
                    </div>
                </div>

                <!-- Discover -->
                <div class="mobile-accordion border-b border-gray-50 pb-2">
                    <button class="w-full flex items-center justify-between py-3 px-4 rounded-[15px] text-sm font-bold text-brand-900 hover:bg-gray-50 transition-colors accordion-trigger">
                        Discover
                        <svg class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="accordion-content pl-4">
                        <div class="flex flex-col gap-4 pt-2">
                            <a href="/pricing" class="block text-base font-semibold text-gray-500 hover:text-brand-900">Pricing</a>
                            <a href="/trust-safety" class="block text-base font-semibold text-gray-500 hover:text-brand-900">Trust & Safety</a>
                        </div>
                    </div>
                </div>

                <!-- Company -->
                <div class="mobile-accordion">
                    <button class="w-full flex items-center justify-between py-3 px-4 rounded-[15px] text-sm font-bold text-brand-900 hover:bg-gray-50 transition-colors accordion-trigger">
                        Company
                        <svg class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="accordion-content pl-4">
                        <div class="flex flex-col gap-4 pt-2">
                            <a href="/about" class="block text-base font-semibold text-gray-500 hover:text-brand-900">About Us</a>
                            <a href="/careers" class="block text-base font-semibold text-gray-500 hover:text-brand-900">Careers</a>
                            <a href="/contact" class="block text-base font-semibold text-gray-500 hover:text-brand-900">Contact Support</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-auto pt-6">
                <?php if (\core\Auth::isGuest()): ?>
                    <div class="flex flex-col gap-3">
                        <a href="/auth/signin" class="btn-secondary w-full text-center py-3">Sign In</a>
                        <a href="/auth/signup" class="btn-primary w-full text-center py-3">Get Started</a>
                    </div>
                <?php else: ?>
                    <a href="<?= $portalLink ?>" class="p-4 rounded-[15px] bg-brand-50/30 border border-brand-100 mb-4 block hover:bg-brand-50 transition-colors">
                        <div class="flex items-center gap-3">
                            <?php if ($user->profile_image): ?>
                                <img src="<?= $user->getAvatar() ?>" alt="User" class="w-12 h-12 rounded-full border-2 border-white object-cover shadow-sm">
                            <?php else: ?>
                                <div class="w-12 h-12 rounded-full border-2 border-white shadow-sm <?= $fallbackColor ?> flex items-center justify-center text-white font-bold">
                                    <?= $user->getInitials() ?>
                                </div>
                            <?php endif; ?>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-brand-900 truncate leading-tight"><?= $user->getDisplayName() ?></p>
                                <p class="text-[10px] text-gray-400 font-medium truncate mt-0.5"><?= $user->email ?></p>
                            </div>
                        </div>
                    </a>
                    <a href="/auth/logout" class="w-full py-3 px-4 rounded-[15px] text-center text-sm font-bold text-red-500 bg-red-50 hover:bg-red-100 transition-colors block">
                        Sign Out
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <main class="flex-grow flex flex-col h-full overflow-hidden">
        {{content}}
    </main>

    <!-- Footer -->
    <footer class="bg-dark border-t border-white/10 py-12 lg:py-20 text-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-12 mb-16">

                <div class="lg:col-span-2">
                    <div class="flex items-center mb-6">
                        <img src="/assets/logo-white.png" alt="Nestly" class="h-9 w-auto">
                    </div>
                    <p class="text-white/60 text-base leading-relaxed max-w-sm mb-8">
                        Nestly is a trusted infrastructure for renting and shared living. We make finding apartments and roommates safe, simple, and social.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 bg-white/5 border border-white/10 rounded-nestly flex items-center justify-center hover:bg-primary hover:border-primary transition-colors text-white/50 hover:text-white shadow-sm hover:-translate-y-1">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/5 border border-white/10 rounded-nestly flex items-center justify-center hover:bg-primary hover:border-primary transition-colors text-white/50 hover:text-white shadow-sm hover:-translate-y-1">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold mb-6 text-white leading-tight">Product</h4>
                    <ul class="space-y-4 text-sm text-white/60">
                        <li><a href="/find-room" class="hover:text-primary transition">Find a Room</a></li>
                        <li><a href="/find-roommate" class="hover:text-primary transition">Find a Roommate</a></li>
                        <li><a href="/list-property" class="hover:text-primary transition">List a Property</a></li>
                        <li><a href="/pricing" class="hover:text-primary transition">Pricing</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold mb-6 text-white leading-tight">Company</h4>
                    <ul class="space-y-4 text-sm text-white/60">
                        <li><a href="/about" class="hover:text-primary transition">About Us</a></li>
                        <li><a href="/trust-safety" class="hover:text-primary transition">Trust & Safety</a></li>
                        <li><a href="/careers" class="hover:text-primary transition">Careers</a></li>
                        <li><a href="#" class="hover:text-primary transition">Blog</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold mb-6 text-white leading-tight">Support</h4>
                    <ul class="space-y-4 text-sm text-white/60">
                        <li><a href="/help-center" class="hover:text-primary transition">Help Center</a></li>
                        <li><a href="/contact" class="hover:text-primary transition">Contact Us</a></li>
                        <li><a href="/privacy-policy" class="hover:text-primary transition">Privacy Policy</a></li>
                        <li><a href="/terms-of-service" class="hover:text-primary transition">Terms of Service</a></li>
                        <li><a href="/escrow-terms" class="hover:text-primary transition">Escrow Terms</a></li>
                        <li><a href="/acceptable-use" class="hover:text-primary transition">Acceptable Use</a></li>
                        <li><a href="/listing-policy" class="hover:text-primary transition">Listing Policy</a></li>
                        <li><a href="/community-guidelines" class="hover:text-primary transition">Community Guidelines</a></li>
                    </ul>
                </div>

            </div>

            <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-white/40 font-medium">
                <p>&copy; <?= date('Y') ?> Nestly (H-Web Technologies Limited). All rights reserved.</p>
                <div class="flex gap-8">
                    <a href="/cookie-policy" class="hover:text-white transition">Cookie Policy</a>
                    <a href="/security" class="hover:text-white transition">Security</a>
                </div>
            </div>
        </div>
    </footer>

    <?php include_once '_status_modal.php'; ?>

    <script>
        // Mobile menu logic
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const closeMenuBtn = document.getElementById('close-menu-btn');
        const mobileMenuContainer = document.getElementById('mobile-menu-container');
        const mobileMenuSidebar = document.getElementById('mobile-menu-sidebar');
        const mobileMenuBackdrop = document.getElementById('mobile-menu-backdrop');

        function openMenu() {
            mobileMenuContainer.classList.remove('hidden');
            setTimeout(() => {
                mobileMenuSidebar.classList.remove('translate-x-full');
                mobileMenuBackdrop.classList.replace('opacity-0', 'opacity-100');
            }, 10);
        }

        function closeMenu() {
            mobileMenuSidebar.classList.add('translate-x-full');
            mobileMenuBackdrop.classList.replace('opacity-100', 'opacity-0');
            setTimeout(() => {
                mobileMenuContainer.classList.add('hidden');
            }, 300);
        }

        if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', openMenu);
        if (closeMenuBtn) closeMenuBtn.addEventListener('click', closeMenu);
        if (mobileMenuBackdrop) mobileMenuBackdrop.addEventListener('click', closeMenu);

        // Profile dropdown logic
        const profileDropdownBtn = document.getElementById('profile-dropdown-btn');
        const profileDropdownMenu = document.getElementById('profile-dropdown-menu');

        if (profileDropdownBtn && profileDropdownMenu) {
            profileDropdownBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                profileDropdownMenu.classList.toggle('hidden');
            });

            document.addEventListener('click', (e) => {
                if (!profileDropdownBtn.contains(e.target) && !profileDropdownMenu.contains(e.target)) {
                    profileDropdownMenu.classList.add('hidden');
                }
            });
        }

        // Mobile Accordion Logic
        const accordionTriggers = document.querySelectorAll('.accordion-trigger');
        accordionTriggers.forEach(trigger => {
            trigger.addEventListener('click', () => {
                const content = trigger.nextElementSibling;
                const isActive = content.classList.contains('active');
                
                // Close all other accordions
                document.querySelectorAll('.accordion-content').forEach(c => c.classList.remove('active'));
                document.querySelectorAll('.accordion-trigger').forEach(t => t.classList.remove('active'));
                
                if (!isActive) {
                    content.classList.add('active');
                    trigger.classList.add('active');
                }
            });
        });

        const mainNav = document.getElementById('main-nav');
        const navLogo = document.getElementById('nav-logo');
        const navLinks = document.querySelectorAll('.nav-link');
        const navSignin = document.getElementById('nav-signin');
        const navCta = document.getElementById('nav-cta');
        const isHome = <?= $isHome ? 'true' : 'false' ?>;

        if (isHome) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    mainNav.classList.remove('bg-transparent');
                    mainNav.classList.add('glass-card', 'border-x-0', 'border-t-0', 'bg-white/70', 'backdrop-blur-md');
                    if (navLogo) navLogo.src = '/assets/logo.png';
                    if (navSignin) {
                        navSignin.classList.remove('text-white/80');
                        navSignin.classList.add('text-dark/70');
                    }
                    if (mobileMenuBtn) {
                        mobileMenuBtn.classList.remove('text-white');
                        mobileMenuBtn.classList.add('text-dark/70');
                    }
                    navLinks.forEach(link => link.classList.remove('!text-white'));
                } else {
                    mainNav.classList.add('bg-transparent');
                    mainNav.classList.remove('glass-card', 'border-x-0', 'border-t-0', 'bg-white/70', 'backdrop-blur-md');
                    if (navLogo) navLogo.src = '/assets/logo-white.png';
                    if (navSignin) {
                        navSignin.classList.add('text-white/80');
                        navSignin.classList.remove('text-dark/70');
                    }
                    if (mobileMenuBtn) {
                        mobileMenuBtn.classList.add('text-white');
                        mobileMenuBtn.classList.remove('text-dark/70');
                    }
                    navLinks.forEach(link => link.classList.add('!text-white'));
                }
            });
        }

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
    </script>
</body>

</html>
