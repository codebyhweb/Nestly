<?php
$session = \core\Application::$app->session;
$flashMessages = [
    'success' => $session->getFlash('success'),
    'error' => $session->getFlash('error'),
    'warning' => $session->getFlash('warning'),
    'info' => $session->getFlash('info'),
];
?>

<div id="flash-container" class="fixed top-6 right-6 z-[9999] flex flex-col gap-4 max-w-sm w-full pointer-events-none">
    <?php foreach ($flashMessages as $type => $message): ?>
        <?php if ($message): ?>
            <div class="flash-message pointer-events-auto transform translate-x-full opacity-0 transition-all duration-500 ease-out"
                 data-type="<?= $type ?>">
                <div class="glass-card shadow-2xl border-l-4 overflow-hidden <?= 
                    match($type) {
                        'success' => 'border-accent bg-white/90',
                        'error' => 'border-red-500 bg-white/90',
                        'warning' => 'border-yellow-500 bg-white/90',
                        default => 'border-primary bg-white/90',
                    }
                ?> p-4 flex items-start gap-3">
                    <div class="shrink-0 mt-0.5">
                        <?php if ($type === 'success'): ?>
                            <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <?php elseif ($type === 'error'): ?>
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <?php elseif ($type === 'warning'): ?>
                            <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <?php else: ?>
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-dark leading-tight">
                            <?= ucfirst($type) ?>
                        </p>
                        <p class="text-xs text-dark/70 mt-1">
                            <?= $message ?>
                        </p>
                    </div>
                    <button onclick="this.parentElement.parentElement.classList.add('translate-x-full', 'opacity-0'); setTimeout(() => this.parentElement.parentElement.remove(), 500);" 
                            class="shrink-0 text-dark/30 hover:text-dark/60 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const alerts = document.querySelectorAll('.flash-message');
        alerts.forEach((alert, index) => {
            // Animate in with delay
            setTimeout(() => {
                alert.classList.remove('translate-x-full', 'opacity-0');
            }, index * 150 + 100);

            // Auto animate out after 5 seconds
            setTimeout(() => {
                alert.classList.add('translate-x-full', 'opacity-0');
                setTimeout(() => alert.remove(), 500);
            }, 5000 + (index * 150));
        });
    });
</script>
