<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $this->title ? $this->title . ' - Nestly Admin' : 'Nestly Admin - Dashboard'; ?></title>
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
        h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #e5e7eb; border-radius: 10px; }
        aside .custom-scrollbar::-webkit-scrollbar-thumb { background-color: rgba(255, 255, 255, 0.2); }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 bg-[#FAFAFA] flex h-[100dvh] overflow-hidden">
    <?php include_once '_alerts.php'; ?>

    <!-- Sidebar -->
    <aside class="hidden lg:flex flex-col w-64 bg-gray-900 text-white h-full shrink-0 relative z-20">
        <div class="p-6 flex items-center border-b border-white/10">
            <img src="/assets/logo-white.png" alt="Nestly" class="h-9 w-auto">
            <span class="ml-2 text-[10px] font-bold bg-brand-500 text-white px-2 py-0.5 rounded">Admin</span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto custom-scrollbar">
            <?php $uri = $_SERVER['REQUEST_URI']; ?>
            <a href="/manage/dashboard" class="flex items-center gap-3 px-4 py-3 <?= $uri === '/manage/dashboard' ? 'bg-brand-500 text-white shadow-lg shadow-brand-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <div class="pt-4 pb-2 px-4 text-[10px] font-bold text-gray-500 tracking-widest">Platform</div>
            <a href="/manage/users" class="flex items-center gap-3 px-4 py-3 <?= str_contains($uri, '/manage/users') ? 'bg-brand-500 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Manage Users
            </a>
            <a href="/manage/listings" class="flex items-center gap-3 px-4 py-3 <?= str_contains($uri, '/manage/listings') ? 'bg-brand-500 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Listings
            </a>
            
            <div class="pt-4 pb-2 px-4 text-xs font-bold text-gray-500 tracking-widest">Support</div>
            <a href="/manage/support" class="flex items-center gap-3 px-4 py-3 <?= str_contains($uri, '/manage/support') ? 'bg-brand-500 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Tickets
            </a>
            <a href="/manage/disputes" class="flex items-center gap-3 px-4 py-3 <?= str_contains($uri, '/manage/disputes') ? 'bg-brand-500 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                Disputes
            </a>

            <div class="pt-4 pb-2 px-4 text-xs font-bold text-gray-500 tracking-widest">System</div>
            <a href="/manage/settings" class="flex items-center gap-3 px-4 py-3 <?= str_contains($uri, '/manage/settings') ? 'bg-brand-500 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' ?> rounded-[15px] font-medium transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31 .826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Settings
            </a>
        </nav>
        <div class="p-4 border-t border-white/10">
            <a href="/auth/logout" class="flex items-center gap-3 px-4 py-3 text-red-400 hover:text-white hover:bg-red-500/10 rounded-[15px] font-medium transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-6 0v-1m6-10V7a3 3 0 00-6 0v1"></path></svg>
                Logout
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden relative">
        <!-- Header -->
        <header class="bg-white border-b border-gray-100 flex items-center justify-between px-6 py-4 lg:px-6 shrink-0 z-10 shadow-sm">
            <h2 class="text-lg font-bold text-brand-900"><?= $this->title ?></h2>
            <div class="flex items-center gap-4 sm:gap-6">
                <!-- Notifications -->
                <button class="relative text-gray-400 hover:text-brand-900 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
                </button>

                <div class="flex items-center gap-2">
                    <span class="text-sm font-bold text-gray-500"><?= \core\Auth::user()->getDisplayName() ?></span>
                    <div class="w-8 h-8 rounded-full bg-brand-500 flex items-center justify-center text-white text-xs font-bold">
                        <?= substr(\core\Auth::user()->first_name, 0, 1) ?>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="flex-1 overflow-y-auto bg-[#FAFAFA] p-3 lg:p-5 custom-scrollbar relative">
            {{content}}
        </div>
    </main>
</body>
</html>
