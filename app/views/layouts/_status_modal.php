<!-- Global Status Modal -->
<div id="status-modal" class="fixed inset-0 z-[110] hidden flex items-center justify-center px-4">
    <div class="absolute inset-0 bg-brand-900/60 backdrop-blur-sm status-modal-close"></div>
    <div class="bg-white rounded-[15px] w-full max-w-sm relative z-10 overflow-hidden shadow-2xl transform transition-all duration-300 scale-95 opacity-0" id="status-modal-content">
        <div class="p-6 lg:p-8 text-center">
            <div id="status-modal-icon" class="w-20 h-20 mx-auto mb-6 rounded-full flex items-center justify-center">
                <!-- Icon will be injected here -->
            </div>
            <h3 id="status-modal-title" class="text-2xl font-bold text-brand-900 mb-2">Success!</h3>
            <p id="status-modal-message" class="text-gray-500 mb-8">Your request has been processed successfully.</p>
            <button class="status-modal-close w-full py-4 bg-brand-900 text-white rounded-[15px] font-bold hover:bg-brand-500 transition shadow-lg shadow-brand-500/20">
                Got it, thanks
            </button>
        </div>
    </div>
</div>

<script>
    function showStatusModal(type, title, message) {
        const statusModal = document.getElementById('status-modal');
        const statusModalContent = document.getElementById('status-modal-content');
        const statusModalTitle = document.getElementById('status-modal-title');
        const statusModalMessage = document.getElementById('status-modal-message');
        const statusModalIcon = document.getElementById('status-modal-icon');

        if (!statusModal) return;

        // Set content
        statusModalTitle.innerText = title;
        statusModalMessage.innerText = message;
        
        // Set icon/colors based on type
        if (type === 'success') {
            statusModalIcon.className = "w-20 h-20 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center text-green-600";
            statusModalIcon.innerHTML = `<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>`;
        } else if (type === 'error') {
            statusModalIcon.className = "w-20 h-20 mx-auto mb-6 rounded-full bg-red-100 flex items-center justify-center text-red-600";
            statusModalIcon.innerHTML = `<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>`;
        } else {
            statusModalIcon.className = "w-20 h-20 mx-auto mb-6 rounded-full bg-brand-50 flex items-center justify-center text-brand-500";
            statusModalIcon.innerHTML = `<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
        }

        // Show modal
        statusModal.classList.remove('hidden');
        setTimeout(() => {
            statusModalContent.classList.remove('scale-95', 'opacity-0');
            statusModalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeStatusModal() {
        const statusModal = document.getElementById('status-modal');
        const statusModalContent = document.getElementById('status-modal-content');
        if (!statusModalContent) return;

        statusModalContent.classList.remove('scale-100', 'opacity-100');
        statusModalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            statusModal.classList.add('hidden');
        }, 300);
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.status-modal-close').forEach(btn => {
            btn.addEventListener('click', closeStatusModal);
        });
    });

    // Replace window.alert if needed, or just provide this as a better alternative
    window.showSuccess = (message, title = 'Success!') => showStatusModal('success', title, message);
    window.showError = (message, title = 'Oops!') => showStatusModal('error', title, message);
</script>
