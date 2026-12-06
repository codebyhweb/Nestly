<?php

/** @var \core\Router $router */

$router->get('/', [\app\controllers\HomeController::class, 'index']);
$router->get('/about', [\app\controllers\HomeController::class, 'about']);
$router->get('/how-it-works', [\app\controllers\HomeController::class, 'howItWorks']);
$router->get('/pricing', [\app\controllers\HomeController::class, 'pricing']);
$router->get('/contact', [\app\controllers\HomeController::class, 'contact']);

// Location API
$router->get('/api/locations/cities', [\app\controllers\LocationController::class, 'cities']);
$router->get('/api/locations/axes', [\app\controllers\LocationController::class, 'axes']);

// Real-time Status API
$router->post('/api/heartbeat', [\app\controllers\me\MessagesController::class, 'heartbeat']);
$router->get('/api/status/{uuid}', [\app\controllers\me\MessagesController::class, 'status']);

// Listing & Search Routes
$router->get('/find-room', [\app\controllers\HomeController::class, 'findRoom']);
$router->get('/find-roommate', [\app\controllers\HomeController::class, 'findRoommate']);
$router->get('/list-property', [\app\controllers\HomeController::class, 'listProperty']);

// Corporate / Info Routes
$router->get('/trust-safety', [\app\controllers\HomeController::class, 'trustSafety']);
$router->get('/careers', [\app\controllers\HomeController::class, 'careers']);
$router->get('/help-center', [\app\controllers\HomeController::class, 'helpCenter']);
$router->get('/privacy-policy', [\app\controllers\HomeController::class, 'privacyPolicy']);
$router->get('/terms-of-service', [\app\controllers\HomeController::class, 'termsOfService']);
$router->get('/cookie-policy', [\app\controllers\HomeController::class, 'cookiePolicy']);
$router->get('/security', [\app\controllers\HomeController::class, 'security']);
$router->get('/escrow-terms', [\app\controllers\HomeController::class, 'escrowTerms']);
$router->get('/acceptable-use', [\app\controllers\HomeController::class, 'acceptableUse']);
$router->get('/listing-policy', [\app\controllers\HomeController::class, 'listingPolicy']);
$router->get('/community-guidelines', [\app\controllers\HomeController::class, 'communityGuidelines']);

// Auth Routes (Pre-fixed with /auth)
$router->post('/api/report', [\app\controllers\ReportController::class, 'submit']);
$router->post('/api/hwebpay/webhook', [\app\controllers\WebhookController::class, 'hwebpay']);
$router->get('/auth/signin', [\app\controllers\auth\AuthController::class, 'login']);
$router->post('/auth/signin', [\app\controllers\auth\AuthController::class, 'login']);
$router->get('/auth/signup', [\app\controllers\auth\AuthController::class, 'register']);
$router->post('/auth/signup', [\app\controllers\auth\AuthController::class, 'register']);
$router->get('/auth/logout', [\app\controllers\auth\AuthController::class, 'logout']);
$router->get('/auth/verify', [\app\controllers\auth\AuthController::class, 'verify']);
$router->post('/auth/verify', [\app\controllers\auth\AuthController::class, 'verify']);
$router->post('/auth/resend-otp', [\app\controllers\auth\AuthController::class, 'resendOtp']);
$router->get('/auth/forgot-password', [\app\controllers\auth\AuthController::class, 'forgotPassword']);
$router->post('/auth/forgot-password', [\app\controllers\auth\AuthController::class, 'forgotPassword']);
$router->get('/auth/reset-password', [\app\controllers\auth\AuthController::class, 'resetPassword']);
$router->post('/auth/reset-password', [\app\controllers\auth\AuthController::class, 'resetPassword']);

// Legacy redirects for convenience (Optional, but good for UX)
$router->get('/login', fn($req, $res) => $res->redirect('/auth/signin'));
$router->get('/register', fn($req, $res) => $res->redirect('/auth/signup'));
$router->get('/auth/login', fn($req, $res) => $res->redirect('/auth/signin'));
$router->get('/auth/register', fn($req, $res) => $res->redirect('/auth/signup'));
$router->get('/signin', fn($req, $res) => $res->redirect('/auth/signin'));
$router->get('/register', fn($req, $res) => $res->redirect('/auth/signup'));
$router->get('/signup', fn($req, $res) => $res->redirect('/auth/signup'));
$router->get('/logout', fn($req, $res) => $res->redirect('/auth/logout'));

// Student Routes (Pre-fixed with /me)
$router->get('/me/dashboard', [\app\controllers\me\DashboardController::class, 'index']);
$router->get('/me/profile', [\app\controllers\me\ProfileController::class, 'index']);
$router->get('/me/profile/edit', [\app\controllers\me\ProfileController::class, 'edit']);
$router->post('/me/profile/edit', [\app\controllers\me\ProfileController::class, 'edit']);
$router->get('/me/settings', [\app\controllers\me\ProfileController::class, 'settings']);
$router->post('/me/settings', [\app\controllers\me\ProfileController::class, 'settings']);
$router->get('/me/settings/password', [\app\controllers\me\ProfileController::class, 'password']);
$router->post('/me/settings/password', [\app\controllers\me\ProfileController::class, 'password']);
$router->get('/me/settings/preferences', [\app\controllers\me\ProfileController::class, 'preferences']);
$router->post('/me/settings/preferences', [\app\controllers\me\ProfileController::class, 'preferences']);
$router->get('/me/settings/privacy', [\app\controllers\me\ProfileController::class, 'privacy']);
$router->post('/me/settings/privacy', [\app\controllers\me\ProfileController::class, 'privacy']);
$router->post('/me/settings/deactivate', [\app\controllers\me\ProfileController::class, 'deactivate']);
$router->post('/me/settings/delete', [\app\controllers\me\ProfileController::class, 'delete']);
$router->get('/me/wallet', [\app\controllers\me\WalletController::class, 'index']);
$router->get('/me/wallet/fund', [\app\controllers\me\WalletController::class, 'fund']);
$router->post('/me/wallet/fund', [\app\controllers\me\WalletController::class, 'fund']);
$router->post('/me/wallet/initialize', [\app\controllers\me\WalletController::class, 'initializePayment']);
$router->get('/me/wallet/verify', [\app\controllers\me\WalletController::class, 'verifyFunding']);
$router->post('/me/wallet/verify', [\app\controllers\me\WalletController::class, 'verifyFunding']);
$router->get('//me/wallet/verify', [\app\controllers\me\WalletController::class, 'verifyFunding']);
$router->get('/me/wallet/history', [\app\controllers\me\WalletController::class, 'history']);
$router->get('/me/payments', [\app\controllers\me\PaymentsController::class, 'index']);
$router->get('/me/notifications', [\app\controllers\me\NotificationController::class, 'index']);
$router->get('/me/notifications/read/{uuid}', [\app\controllers\me\NotificationController::class, 'read']);
$router->post('/me/notifications/mark-all-read', [\app\controllers\me\NotificationController::class, 'markAllRead']);

// User Escrow Routes
$router->get('/me/escrow', [\app\controllers\me\EscrowController::class, 'index']);
$router->post('/me/escrow/pay', [\app\controllers\me\EscrowController::class, 'pay']);
$router->post('/me/escrow/release', [\app\controllers\me\EscrowController::class, 'release']);
$router->post('/me/escrow/dispute', [\app\controllers\me\EscrowController::class, 'dispute']);
$router->post('/me/escrow/schedule', [\app\controllers\me\EscrowController::class, 'schedule']);

// User Support Routes
$router->get('/me/support', [\app\controllers\me\SupportController::class, 'index']);
$router->get('/me/support/create', [\app\controllers\me\SupportController::class, 'create']);
$router->post('/me/support/create', [\app\controllers\me\SupportController::class, 'create']);
$router->get('/me/support/{uuid}', [\app\controllers\me\SupportController::class, 'view']);
$router->post('/me/support/{uuid}/reply', [\app\controllers\me\SupportController::class, 'reply']);

// User Messages Routes
$router->get('/me/messages', [\app\controllers\me\MessagesController::class, 'index']);
$router->get('/me/messages/{uuid}', [\app\controllers\me\MessagesController::class, 'view']);
$router->post('/me/messages/send', [\app\controllers\me\MessagesController::class, 'send']);
$router->post('/me/messages/block', [\app\controllers\me\MessagesController::class, 'block']);
$router->post('/me/messages/unblock', [\app\controllers\me\MessagesController::class, 'unblock']);
$router->post('/me/messages/delete', [\app\controllers\me\MessagesController::class, 'delete']);
$router->get('/me/messages/blocked', [\app\controllers\me\MessagesController::class, 'blocked']);

// User Listings / Apartment Browse Routes
$router->get('/me/listings', [\app\controllers\me\ListingsController::class, 'index']);
$router->get('/me/listings/view/{uuid}', [\app\controllers\me\ListingsController::class, 'view']);
$router->post('/me/listings/save', [\app\controllers\me\ListingsController::class, 'save']);
$router->post('/me/listings/interest', [\app\controllers\me\ListingsController::class, 'interest']);
$router->post('/me/listings/chat', [\app\controllers\me\ListingsController::class, 'chat']);
$router->get('/me/saved-listings', [\app\controllers\me\ListingsController::class, 'savedListings']);

// Roommate System Routes
$router->get('/me/roommates', [\app\controllers\me\RoommateController::class, 'index']);
$router->get('/me/roommates/create', [\app\controllers\me\RoommateController::class, 'create']);
$router->post('/me/roommates/create', [\app\controllers\me\RoommateController::class, 'create']);
$router->get('/me/roommates/my-posts', [\app\controllers\me\RoommateController::class, 'myPosts']);
$router->get('/me/roommates/interests', [\app\controllers\me\RoommateController::class, 'interests']);
$router->get('/me/roommates/view/{uuid}', [\app\controllers\me\RoommateController::class, 'view']);
$router->post('/me/roommates/interest', [\app\controllers\me\RoommateController::class, 'interest']);
$router->post('/me/roommates/chat', [\app\controllers\me\RoommateController::class, 'startChat']);
$router->post('/me/roommates/close', [\app\controllers\me\RoommateController::class, 'close']);
$router->get('/me/roommates/chat-with/{uuid}', [\app\controllers\me\RoommateController::class, 'startChatFromInterest']);
$router->post('/me/roommates/respond', [\app\controllers\me\RoommateController::class, 'respond']);
$router->post('/me/roommates/boost', [\app\controllers\me\RoommateController::class, 'boost']);

// Agent Routes (Pre-fixed with /agent)
$router->get('/agent/dashboard', [\app\controllers\agent\DashboardController::class, 'index']);
$router->get('/agent/profile', [\app\controllers\agent\ProfileController::class, 'index']);
$router->get('/agent/profile/edit', [\app\controllers\agent\ProfileController::class, 'edit']);
$router->post('/agent/profile/edit', [\app\controllers\agent\ProfileController::class, 'edit']);
$router->get('/agent/verification', [\app\controllers\agent\ProfileController::class, 'verification']);
$router->post('/agent/verification', [\app\controllers\agent\ProfileController::class, 'verification']);
$router->get('/agent/settings', [\app\controllers\agent\SettingsController::class, 'index']);
$router->post('/agent/settings', [\app\controllers\agent\SettingsController::class, 'index']);
$router->get('/agent/settings/preferences', [\app\controllers\agent\SettingsController::class, 'preferences']);
$router->post('/agent/settings/preferences', [\app\controllers\agent\SettingsController::class, 'preferences']);
$router->get('/agent/settings/privacy', [\app\controllers\agent\SettingsController::class, 'privacy']);
$router->post('/agent/settings/privacy', [\app\controllers\agent\SettingsController::class, 'privacy']);
$router->post('/agent/settings/deactivate', [\app\controllers\agent\SettingsController::class, 'deactivate']);
$router->post('/agent/settings/delete', [\app\controllers\agent\SettingsController::class, 'delete']);
$router->get('/agent/payments', [\app\controllers\agent\PaymentsController::class, 'index']);
$router->get('/agent/payments/history', [\app\controllers\agent\PaymentsController::class, 'history']);
$router->get('/agent/payments/checkout/{uuid}', [\app\controllers\agent\PaymentsController::class, 'checkout']);
$router->post('/agent/payments/wallet', [\app\controllers\agent\PaymentsController::class, 'payViaWallet']);
$router->post('/agent/payments/initialize', [\app\controllers\agent\PaymentsController::class, 'initializePayment']);
$router->get('/agent/payments/verify', [\app\controllers\agent\PaymentsController::class, 'verifyPayment']);
$router->post('/agent/payments/verify', [\app\controllers\agent\PaymentsController::class, 'verifyPayment']);
$router->get('/agent/wallet', [\app\controllers\agent\WalletController::class, 'index']);
$router->get('/agent/wallet/fund', [\app\controllers\agent\WalletController::class, 'fund']);
$router->post('/agent/wallet/fund', [\app\controllers\agent\WalletController::class, 'fund']);
$router->post('/agent/wallet/initialize', [\app\controllers\agent\WalletController::class, 'initializePayment']);
$router->get('/agent/wallet/verify', [\app\controllers\agent\WalletController::class, 'verifyFunding']);
$router->post('/agent/wallet/verify', [\app\controllers\agent\WalletController::class, 'verifyFunding']);
$router->get('/agent/wallet/history', [\app\controllers\agent\WalletController::class, 'history']);
$router->get('/agent/listings', [\app\controllers\agent\ListingsController::class, 'index']);
$router->get('/agent/listings/create', [\app\controllers\agent\ListingsController::class, 'create']);
$router->post('/agent/listings/create', [\app\controllers\agent\ListingsController::class, 'create']);
$router->get('/agent/listings/view/{uuid}', [\app\controllers\agent\ListingsController::class, 'view']);
$router->post('/agent/listings/activate', [\app\controllers\agent\ListingsController::class, 'activate']);
$router->get('/agent/listings/edit/{uuid}', [\app\controllers\agent\ListingsController::class, 'edit']);
$router->post('/agent/listings/edit/{uuid}', [\app\controllers\agent\ListingsController::class, 'edit']);
$router->get('/agent/listings/pay/{uuid}', [\app\controllers\agent\ListingsController::class, 'pay']);
$router->post('/agent/listings/mark-occupied', [\app\controllers\agent\ListingsController::class, 'markAsOccupied']);
$router->post('/agent/listings/upload', [\app\controllers\agent\UploadController::class, 'upload']);
$router->post('/agent/listings/delete', [\app\controllers\agent\ListingsController::class, 'delete']);

// Agent Chat Routes
$router->get('/agent/chat', [\app\controllers\agent\ChatController::class, 'index']);
$router->get('/agent/chat/{chat_uuid}', [\app\controllers\agent\ChatController::class, 'view']);
$router->get('/agent/users/{uuid}', [\app\controllers\agent\ChatController::class, 'viewUser']);
$router->post('/agent/chat/send', [\app\controllers\agent\ChatController::class, 'send']);
$router->post('/agent/chat/block', [\app\controllers\agent\ChatController::class, 'block']);
$router->post('/agent/chat/unblock', [\app\controllers\agent\ChatController::class, 'unblock']);
$router->post('/agent/chat/delete', [\app\controllers\agent\ChatController::class, 'delete']);
$router->get('/agent/chat/blocked', [\app\controllers\agent\ChatController::class, 'blocked']);

// Agent Leads Routes
$router->get('/agent/leads', [\app\controllers\agent\LeadsController::class, 'index']);
$router->get('/agent/listings/{uuid}/leads', [\app\controllers\agent\LeadsController::class, 'viewListingLeads']);
$router->post('/agent/leads/start-chat', [\app\controllers\agent\LeadsController::class, 'startChat']);

// Agent Support Routes
$router->get('/agent/support', [\app\controllers\agent\SupportController::class, 'index']);
$router->get('/agent/support/create', [\app\controllers\agent\SupportController::class, 'create']);
$router->post('/agent/support/create', [\app\controllers\agent\SupportController::class, 'create']);
$router->get('/agent/support/{uuid}', [\app\controllers\agent\SupportController::class, 'view']);
$router->post('/agent/support/{uuid}/reply', [\app\controllers\agent\SupportController::class, 'reply']);
$router->get('/agent/notifications', [\app\controllers\agent\NotificationController::class, 'index']);
$router->get('/agent/notifications/read/{uuid}', [\app\controllers\agent\NotificationController::class, 'read']);
$router->post('/agent/notifications/mark-all-read', [\app\controllers\agent\NotificationController::class, 'markAllRead']);

// Agent Escrow Routes
$router->get('/agent/escrow', [\app\controllers\agent\EscrowController::class, 'index']);
$router->get('/agent/agreements', [\app\controllers\agent\AgreementController::class, 'index']);





// Admin Authentication
$router->get('/manage', fn($req, $res) => $res->redirect('/manage/signin'));
$router->get('/manage/signin', [\app\controllers\manage\AuthController::class, 'signin']);
$router->post('/manage/signin', [\app\controllers\manage\AuthController::class, 'signin']);
$router->get('/manage/signout', [\app\controllers\manage\AuthController::class, 'signout']);

// Admin Dashboard & Core Routes
$router->get('/manage/dashboard', [\app\controllers\manage\DashboardController::class, 'index']);
$router->get('/admin', fn($req, $res) => $res->redirect('/manage/dashboard'));

// Admin User Management
$router->get('/manage/users', [\app\controllers\manage\UserController::class, 'index']);
$router->get('/manage/users/{id}', [\app\controllers\manage\UserController::class, 'view']);
$router->post('/manage/users/{id}/status', [\app\controllers\manage\UserController::class, 'updateStatus']);
$router->post('/manage/users/{id}/verify', [\app\controllers\manage\UserController::class, 'verify']);

// Admin Agent Management
$router->get('/manage/agents', [\app\controllers\manage\AgentController::class, 'index']);
$router->get('/manage/agents/{id}', [\app\controllers\manage\AgentController::class, 'view']);
$router->post('/manage/agents/{id}/status', [\app\controllers\manage\AgentController::class, 'updateStatus']);
$router->post('/manage/agents/{id}/verify', [\app\controllers\manage\AgentController::class, 'verify']);
$router->post('/manage/agents/{id}/verification-status', [\app\controllers\manage\AgentController::class, 'updateVerificationStatus']);

// Admin Listing Management
$router->get('/manage/listings', [\app\controllers\manage\ListingController::class, 'index']);
$router->get('/manage/listings/{uuid}', [\app\controllers\manage\ListingController::class, 'view']);
$router->post('/manage/listings/{uuid}/approve', [\app\controllers\manage\ListingController::class, 'approve']);
$router->post('/manage/listings/{uuid}/reject', [\app\controllers\manage\ListingController::class, 'reject']);
$router->post('/manage/listings/{uuid}/delete', [\app\controllers\manage\ListingController::class, 'delete']);
$router->post('/manage/listings/{uuid}/flag', [\app\controllers\manage\ListingController::class, 'flag']);
$router->post('/manage/listings/{uuid}/fraud-check', [\app\controllers\manage\ListingController::class, 'runFraudCheck']);

// Admin Roommate Management
$router->get('/manage/roommates', [\app\controllers\manage\RoommateController::class, 'index']);
$router->get('/manage/roommates/{uuid}', [\app\controllers\manage\RoommateController::class, 'view']);
$router->post('/manage/roommates/{uuid}/status', [\app\controllers\manage\RoommateController::class, 'updateStatus']);
$router->post('/manage/roommates/{uuid}/delete', [\app\controllers\manage\RoommateController::class, 'delete']);
$router->post('/manage/roommates/{uuid}/flag', [\app\controllers\manage\RoommateController::class, 'flag']);

// Admin Chat Monitoring
$router->get('/manage/chats', [\app\controllers\manage\ChatController::class, 'index']);
$router->get('/manage/chats/{uuid}', [\app\controllers\manage\ChatController::class, 'view']);

// Admin Finance Management
$router->get('/manage/finance', [\app\controllers\manage\FinanceController::class, 'index']);
$router->get('/manage/finance/transactions', [\app\controllers\manage\FinanceController::class, 'transactions']);
$router->get('/manage/finance/wallets', [\app\controllers\manage\FinanceController::class, 'wallets']);
$router->get('/manage/finance/wallets/{uuid}', [\app\controllers\manage\FinanceController::class, 'viewWallet']);
$router->post('/manage/finance/wallets/{uuid}/adjust', [\app\controllers\manage\FinanceController::class, 'adjustBalance']);

// Admin Dispute Management
$router->get('/manage/disputes', [\app\controllers\manage\DisputeController::class, 'index']);
$router->get('/manage/disputes/{uuid}', [\app\controllers\manage\DisputeController::class, 'view']);
$router->post('/manage/disputes/{uuid}/resolve', [\app\controllers\manage\DisputeController::class, 'resolve']);
$router->post('/manage/disputes/{uuid}/refund', [\app\controllers\manage\DisputeController::class, 'refund']);
$router->post('/manage/disputes/{uuid}/release', [\app\controllers\manage\DisputeController::class, 'release']);

// Admin Support & System Routes
$router->get('/manage/support', [\app\controllers\manage\SupportController::class, 'index']);
$router->get('/manage/support/{uuid}', [\app\controllers\manage\SupportController::class, 'view']);
$router->post('/manage/support/{uuid}/reply', [\app\controllers\manage\SupportController::class, 'reply']);
$router->post('/manage/support/{uuid}/status', [\app\controllers\manage\SupportController::class, 'updateStatus']);
$router->post('/manage/support/{uuid}/assign', [\app\controllers\manage\SupportController::class, 'assign']);

// Admin Notification Management
$router->get('/manage/notifications', [\app\controllers\manage\NotificationController::class, 'index']);
$router->post('/manage/notifications/send', [\app\controllers\manage\NotificationController::class, 'send']);

// Admin Platform Settings
$router->get('/manage/settings', [\app\controllers\manage\DashboardController::class, 'settings']);
$router->post('/manage/settings', [\app\controllers\manage\DashboardController::class, 'updateSettings']);

// Admin Analytics & Reports
$router->get('/manage/analytics', [\app\controllers\manage\DashboardController::class, 'analytics']);
$router->get('/manage/reports/revenue', [\app\controllers\manage\DashboardController::class, 'revenueReport']);


// System Routes
$router->get('/system/migrate', [\app\controllers\SystemController::class, 'migrate']);

// SEO Routes
$router->get('/sitemap.xml', [\app\controllers\SEOController::class, 'sitemap']);
$router->get('/robots.txt', [\app\controllers\SEOController::class, 'robots']);
