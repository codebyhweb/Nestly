<?php
/** @var $this \core\View */
$this->title = 'Tenancy Agreements';
?>

<div class="mb-8">
    <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Tenancy Agreements</h1>
    <p class="text-gray-500 text-sm">Manage and track all signed rental agreements with your tenants.</p>
</div>

<!-- Agreement Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-[15px] border border-gray-100 shadow-sm">
        <p class="text-sm font-bold text-gray-400 uppercase mb-1">Total Generated</p>
        <h3 class="text-3xl font-bold text-brand-900">0</h3>
    </div>
    <div class="bg-white p-6 rounded-[15px] border border-gray-100 shadow-sm">
        <p class="text-sm font-bold text-gray-400 uppercase mb-1">Pending Signature</p>
        <h3 class="text-3xl font-bold text-orange-500">0</h3>
    </div>
    <div class="bg-white p-6 rounded-[15px] border border-gray-100 shadow-sm">
        <p class="text-sm font-bold text-gray-400 uppercase mb-1">Fully Executed</p>
        <h3 class="text-3xl font-bold text-green-500">0</h3>
    </div>
</div>

<!-- Agreements List -->
<div class="bg-white rounded-[15px] border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-6 lg:p-8 text-center py-20">
        <div class="w-20 h-20 bg-brand-50 rounded-full flex items-center justify-center text-brand-500 mx-auto mb-6">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-brand-900 mb-2">No Agreements Found</h3>
        <p class="text-gray-500 text-sm max-w-sm mx-auto mb-8">You haven't generated any tenancy agreements yet. Agreements are usually created after a tenant pays their inspection or rent through escrow.</p>
        <button class="bg-brand-900 text-white px-6 lg:px-8 py-3 rounded-[15px] font-bold hover:bg-brand-500 transition shadow-lg shadow-brand-500/10">
            Generate New Agreement
        </button>
    </div>
</div>

<div class="mt-8 bg-brand-900 rounded-[15px] p-6 lg:p-8 text-white relative overflow-hidden">
    <div class="relative z-10 max-w-2xl">
        <h4 class="text-xl font-bold mb-3">Automated Rental Agreements</h4>
        <p class="text-brand-100 text-sm leading-relaxed mb-6">Nestly provides legally-vetted tenancy agreement templates that you can customize for your properties. Digital signatures make it easy for you and your tenants to finalize the paperwork without meeting in person.</p>
        <div class="flex flex-wrap gap-4">
            <div class="flex items-center gap-2 text-xs font-bold bg-white/10 px-3 py-1.5 rounded-full">
                <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Legally Valid
            </div>
            <div class="flex items-center gap-2 text-xs font-bold bg-white/10 px-3 py-1.5 rounded-full">
                <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Digital Signatures
            </div>
            <div class="flex items-center gap-2 text-xs font-bold bg-white/10 px-3 py-1.5 rounded-full">
                <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Secure Cloud Storage
            </div>
        </div>
    </div>
    <!-- Decorative Shape -->
    <div class="absolute -right-16 -bottom-16 w-64 h-64 bg-brand-500 rounded-full opacity-20 blur-3xl"></div>
</div>
