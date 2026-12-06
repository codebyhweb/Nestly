<?php
/** @var $this \core\View */
/** @var $user \app\models\Agent */
$this->title = 'Privacy & Account';
?>

<div class="mb-8">
    <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Account Settings</h1>
    <p class="text-gray-500 text-sm">Manage your privacy and account status.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Sidebar Navigation -->
    <div class="hidden lg:block lg:col-span-1">
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden sticky top-8">
            <div class="p-6 border-b border-gray-50 flex items-center gap-4">
                <div class="w-12 h-12 rounded-[15px] bg-brand-50 text-brand-600 flex items-center justify-center font-bold text-xl">
                    <?= substr(isset($user) ? ($user->first_name ?? '') : '', 0, 1) ?>
                </div>
                <div>
                    <h3 class="text-brand-900 font-bold"><?= isset($user) ? ($user->getDisplayName() ?? '') : '' ?></h3>
                    <p class="text-xs text-gray-400">Agent Account</p>
                </div>
            </div>
            <nav class="p-4 space-y-1">
                <a href="/agent/settings" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:text-brand-900 hover:bg-gray-50 rounded-[15px] text-sm font-medium transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Security & Password
                </a>
                <a href="/agent/settings/preferences" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:text-brand-900 hover:bg-gray-50 rounded-[15px] text-sm font-medium transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    Notifications
                </a>
                <a href="/agent/settings/privacy" class="flex items-center gap-3 px-4 py-3 bg-brand-50 text-brand-600 rounded-[15px] text-sm font-bold transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Privacy & Account
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Privacy Section -->
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
            <div class="flex items-center gap-4 mb-8">
                <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-[15px] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-brand-900">Privacy Settings</h2>
                    <p class="text-xs text-gray-500">Control who sees your information.</p>
                </div>
            </div>

            <form action="/agent/settings/privacy" method="POST" class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-[15px] border border-gray-100">
                    <div>
                        <p class="text-sm font-bold text-brand-900">Public Profile</p>
                        <p class="text-[10px] text-gray-500">Allow everyone to see your profile and listings.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="public_profile" value="1" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-brand-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-600"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-[15px] border border-gray-100">
                    <div>
                        <p class="text-sm font-bold text-brand-900">Show Phone Number</p>
                        <p class="text-[10px] text-gray-500">Show your phone number on your profile and listings.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="show_phone" value="1" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-brand-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-600"></div>
                    </label>
                </div>

                <button type="submit" class="w-full bg-brand-900 text-white py-4 rounded-[15px] font-bold text-sm hover:bg-brand-800 transition">Save Privacy Settings</button>
            </form>
        </div>

        <!-- Account Management Section -->
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8">
            <div class="flex items-center gap-4 mb-8">
                <div class="w-12 h-12 bg-red-50 text-red-500 rounded-[15px] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-brand-900">Account Management</h2>
                    <p class="text-xs text-gray-500">Deactivate or delete your account.</p>
                </div>
            </div>

            <div class="space-y-4">
                <div class="p-4 bg-gray-50 rounded-[15px] border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-brand-900">Deactivate Account</p>
                        <p class="text-[10px] text-gray-500">Temporarily disable your account. You can reactivate it later.</p>
                    </div>
                    <button onclick="showConfirmModal('deactivate')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-[15px] text-xs font-bold hover:bg-gray-300 transition">Deactivate</button>
                </div>

                <div class="p-4 bg-red-50 rounded-[15px] border border-red-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-red-600">Delete Account</p>
                        <p class="text-[10px] text-red-500">Your account will be disabled and marked for deletion. It can be restored by admin.</p>
                    </div>
                    <button onclick="showConfirmModal('delete')" class="px-4 py-2 bg-red-600 text-white rounded-[15px] text-xs font-bold hover:bg-red-700 transition">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirm-modal" class="fixed inset-0 z-[110] hidden flex items-center justify-center px-4">
    <div class="absolute inset-0 bg-brand-900/60 backdrop-blur-sm" onclick="closeConfirmModal()"></div>
    <div class="bg-white rounded-[15px] w-full max-w-xl relative z-10 overflow-hidden shadow-2xl transform transition-all duration-300 scale-95 opacity-0" id="confirm-modal-content">
        <div class="p-6 lg:p-8 text-center">
            <div id="confirm-modal-icon" class="w-20 h-20 mx-auto mb-6 rounded-full flex items-center justify-center">
                <!-- Icon will be injected here -->
            </div>
            <h3 id="confirm-modal-title" class="text-2xl font-bold text-brand-900 mb-2">Are you sure?</h3>
            <p id="confirm-modal-message" class="text-gray-500 mb-8">This action cannot be undone.</p>
            
            <form id="confirm-modal-form" method="POST" action="">
                <button type="submit" id="confirm-modal-btn" class="w-full py-4 bg-brand-900 text-white rounded-[15px] font-bold hover:bg-brand-500 transition shadow-lg shadow-brand-500/20 mb-4">
                    Confirm
                </button>
            </form>
            <button onclick="closeConfirmModal()" class="w-full py-4 bg-gray-100 text-gray-700 rounded-[15px] font-bold hover:bg-gray-200 transition">
                Cancel
            </button>
        </div>
    </div>
</div>

<script>
    function showConfirmModal(type) {
        const modal = document.getElementById('confirm-modal');
        const content = document.getElementById('confirm-modal-content');
        const title = document.getElementById('confirm-modal-title');
        const message = document.getElementById('confirm-modal-message');
        const icon = document.getElementById('confirm-modal-icon');
        const form = document.getElementById('confirm-modal-form');
        const btn = document.getElementById('confirm-modal-btn');

        if (type === 'deactivate') {
            title.innerText = "Deactivate Account?";
            message.innerText = "Are you sure you want to deactivate your account? You can reactivate it later by logging back in (if allowed) or contacting support.";
            icon.className = "w-20 h-20 mx-auto mb-6 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600";
            icon.innerHTML = `<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>`;
            form.action = "/agent/settings/deactivate";
            btn.className = "w-full py-4 bg-yellow-600 text-white rounded-[15px] font-bold hover:bg-yellow-700 transition shadow-lg shadow-yellow-500/20 mb-4";
            btn.innerText = "Yes, Deactivate";
        } else if (type === 'delete') {
            title.innerText = "Delete Account?";
            message.innerText = "Are you sure you want to delete your account? It will be disabled and marked for deletion. Admin can restore it if needed.";
            icon.className = "w-20 h-20 mx-auto mb-6 rounded-full bg-red-100 flex items-center justify-center text-red-600";
            icon.innerHTML = `<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>`;
            form.action = "/agent/settings/delete";
            btn.className = "w-full py-4 bg-red-600 text-white rounded-[15px] font-bold hover:bg-red-700 transition shadow-lg shadow-red-500/20 mb-4";
            btn.innerText = "Yes, Delete";
        }

        modal.classList.remove('hidden');
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeConfirmModal() {
        const modal = document.getElementById('confirm-modal');
        const content = document.getElementById('confirm-modal-content');
        
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }
</script>
        </div>
    </div>
</div>
