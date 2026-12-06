<?php
/** @var $this \core\View */
/** @var $settings array */
$this->title = 'Platform Settings';
?>

<div class="py-8 bg-light-surface min-h-screen">
    <div class="max-w-4xl mx-auto px-6">
        <header class="mb-8">
            <h1 class="text-3xl font-black text-dark tracking-tighter italic">Platform Settings</h1>
            <p class="text-dark-muted font-medium">Manage global platform configuration keys and values.</p>
        </header>

        <?php if ($flash = session()->getFlash('success')): ?>
            <div class="mb-6 p-4 rounded-[15px] bg-green-50 border border-green-200 text-green-700 text-sm font-medium">
                <?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php elseif ($flash = session()->getFlash('error')): ?>
            <div class="mb-6 p-4 rounded-[15px] bg-red-50 border border-red-200 text-red-700 text-sm font-medium">
                <?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="/manage/settings" method="POST" class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-6 lg:p-8">
            <div class="space-y-4">
                <?php if (empty($settings)): ?>
                    <p class="text-sm text-gray-500">No settings defined yet. Add a key/value pair below.</p>
                <?php else: ?>
                    <?php foreach ($settings as $setting): ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="hidden" name="keys[]" value="<?= htmlspecialchars($setting->key_name ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Key</label>
                                <input type="text" value="<?= htmlspecialchars($setting->key_name ?? '', ENT_QUOTES, 'UTF-8') ?>" class="w-full px-4 py-3 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition text-brand-900 bg-gray-50" readonly>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Value</label>
                                <input type="text" name="values[]" value="<?= htmlspecialchars($setting->key_value ?? '', ENT_QUOTES, 'UTF-8') ?>" class="w-full px-4 py-3 rounded-[15px] border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition text-brand-900">
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="flex items-center justify-end gap-3 mt-8">
                <button type="submit" class="px-6 py-3 rounded-[15px] bg-brand-600 text-white font-bold hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">
                    Save Settings
                </button>
            </div>
        </form>
    </div>
</div>
