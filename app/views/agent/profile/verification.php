<?php

/** @var \app\models\AgentVerification $verification */
/** @var \app\models\Agent $agent */
?>

<div class="mb-8 flex items-center gap-4">
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold text-brand-900 mb-1">Identity Verification</h1>
        <p class="text-gray-500 text-sm">Verify your identity to increase your credibility and visibility.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Status Card -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-6 lg:p-8 sticky top-8">
            <h3 class="text-sm font-bold text-brand-900 mb-6 text-center">Verification Status</h3>

            <div class="flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-[15px] mb-4 flex items-center justify-center
                    <?php
                    if ($agent->is_verified) echo 'bg-green-100 text-green-600';
                    elseif ($agent->verification_status === 'pending' && $verification->id_document) echo 'bg-amber-100 text-amber-600';
                    elseif ($agent->verification_status === 'rejected') echo 'bg-red-100 text-red-600';
                    else echo 'bg-gray-100 text-gray-400';
                    ?>
                ">
                    <?php if ($agent->is_verified): ?>
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    <?php elseif ($agent->verification_status === 'pending' && $verification->id_document): ?>
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    <?php else: ?>
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    <?php endif; ?>
                </div>

                <h4 class="text-lg font-bold text-brand-900 mb-1">
                    <?php
                    if ($agent->is_verified) echo 'Verified';
                    elseif ($agent->verification_status === 'pending' && $verification->id_document) echo 'Review in Progress';
                    elseif ($agent->verification_status === 'rejected') echo 'Verification Failed';
                    else echo 'Not Verified';
                    ?>
                </h4>
                <p class="text-xs text-gray-500 max-w-[200px]">
                    <?php
                    if ($agent->is_verified) echo 'Your account is fully verified. You can now post and manage listings with priority visibility.';
                    elseif ($agent->verification_status === 'pending' && $verification->id_document) echo 'Our team is currently reviewing your documents. This usually takes 24-48 hours.';
                    elseif ($agent->verification_status === 'rejected') echo 'There was an issue with your documents. Please review the notes and resubmit.';
                    else echo 'To start listing properties, you need to verify your identity and business details.';
                    ?>
                </p>
            </div>

            <?php if ($verification->admin_note): ?>
                <div class="mt-8 p-4 bg-red-50 border border-red-100 rounded-[15px]">
                    <p class="text-sm text-red-400 uppercase font-bold tracking-widest mb-1">Admin Note</p>
                    <p class="text-xs text-red-600 leading-relaxed"><?= $verification->admin_note ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Upload Form -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-[15px] border border-gray-100 shadow-sm p-8 lg:p-6">
            <h3 class="text-xl font-bold text-brand-900 mb-8 pb-4 border-b border-gray-50">Document Submission</h3>

            <?php if ($agent->is_verified): ?>
                <div class="p-6 lg:p-10 bg-green-50 rounded-[15px] border border-green-100 text-center">
                    <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4 border-4 border-white shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h4 class="text-green-900 font-bold mb-2">You're all set!</h4>
                    <p class="text-green-700 text-sm">Your verification is complete. No further action is required.</p>
                </div>
            <?php elseif ($agent->verification_status === 'pending' && $verification->id_document): ?>
                <div class="p-6 lg:p-10 bg-amber-50 rounded-[15px] border border-amber-100 text-center">
                    <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-4 border-4 border-white shadow-sm">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h4 class="text-amber-900 font-bold mb-2">Review in Progress</h4>
                    <p class="text-amber-700 text-sm">Our team is currently reviewing your documents. This usually takes 24-48 hours. You will be notified once the process is complete.</p>
                </div>
            <?php else: ?>

                <form action="/agent/verification" method="POST" enctype="multipart/form-data">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-2">ID Type</label>
                            <select name="id_type" class="w-full px-5 py-3 bg-gray-50 border-none rounded-[15px] text-sm focus:ring-2 focus:ring-brand-500/20 outline-none transition appearance-none cursor-pointer" required>
                                <option value="">Select ID Type</option>
                                <option value="passport" <?= $verification->id_type === 'passport' ? 'selected' : '' ?>>International Passport</option>
                                <option value="national_id" <?= $verification->id_type === 'national_id' ? 'selected' : '' ?>>National ID Card</option>
                                <option value="drivers_license" <?= $verification->id_type === 'drivers_license' ? 'selected' : '' ?>>Driver's License</option>
                                <option value="business_reg" <?= $verification->id_type === 'business_reg' ? 'selected' : '' ?>>Business Registration</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-2">ID/Document Number</label>
                            <input type="text" name="id_number" value="<?= $verification->id_number ?>" class="w-full px-5 py-3 bg-gray-50 border-none rounded-[15px] text-sm focus:ring-2 focus:ring-brand-500/20 outline-none transition" placeholder="Enter number..." required>
                        </div>
                    </div>

                    <div class="mb-10">
                        <label class="block text-xs font-bold text-gray-400 mb-4">Upload Document (Image or PDF)</label>
                        <div class="relative">
                            <label for="id_document" class="flex flex-col items-center justify-center w-full h-48 bg-gray-50 border-2 border-dashed border-gray-200 rounded-[15px] hover:bg-brand-50 hover:border-brand-200 transition cursor-pointer group">
                                <div id="document-preview" class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300 group-hover:text-brand-500 transition mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    <p class="text-sm text-gray-400 group-hover:text-brand-900 transition">Click to upload or drag and drop</p>
                                    <p class="text-sm text-gray-400 mt-1 font-bold italic">PDF, JPG, PNG up to 10MB</p>
                                </div>
                                <input type="file" name="id_document" id="id_document" class="hidden" onchange="handleFile(this)">
                            </label>
                        </div>
                        <?php if ($verification->id_document): ?>
                            <div class="mt-4 flex items-center gap-2 p-3 bg-brand-50 rounded-[15px] border border-brand-100">
                                <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-xs text-brand-900 font-medium truncate"><?= basename($verification->id_document) ?></span>
                                <span class="ml-auto text-sm text-brand-600 font-bold uppercase">Previously Uploaded</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="bg-brand-900 p-6 rounded-[15px] text-white mb-10">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-[15px] bg-brand-500/20 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h5 class="font-bold text-sm mb-1">Privacy & Security</h5>
                                <p class="text-xs text-gray-400 leading-relaxed">Your identification documents are stored securely and only used for identity verification purposes. They will never be shared with third parties.</p>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 bg-brand-600 text-white rounded-[15px] text-sm font-bold hover:bg-brand-700 transition shadow-xl shadow-brand-600/30">
                        Submit for Verification
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function handleFile(input) {
        if (input.files && input.files[0]) {
            const preview = document.getElementById('document-preview');
            preview.innerHTML = `
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-brand-100 text-brand-600 rounded-[15px] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div class="text-left">
                    <p class="text-sm font-bold text-brand-900">${input.files[0].name}</p>
                    <p class="text-xs text-gray-400">${(input.files[0].size / 1024 / 1024).toFixed(2)} MB</p>
                </div>
            </div>
        `;
        }
    }
</script>
