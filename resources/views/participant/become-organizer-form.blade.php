@extends('layouts.participant')

@section('title', 'Application Form - Tell us what you’re building - PlanEvent')
@section('breadcrumb', 'Application Form')

@section('content')
<div class="max-w-6xl mx-auto space-y-6" 
     x-data="{ 
        fileList: [],
        maxFiles: 10,
        fileError: '',
        syncInputFiles() {
            if (!this.$refs.fileInput) return;
            const dt = new DataTransfer();
            this.fileList.forEach(file => dt.items.add(file));
            this.$refs.fileInput.files = dt.files;
        },
        removeFile(index) {
            this.fileList.splice(index, 1);
            this.syncInputFiles();
            if (this.fileList.length === 0) {
                this.fileError = 'Harap unggah minimal 1 dokumen verifikasi organisasi.';
            } else {
                this.fileError = '';
            }
        },
        handleFileSelect(e) {
            const selected = Array.from(e.target.files || []);
            if (!selected.length) return;

            let remainingSlots = this.maxFiles - this.fileList.length;
            if (remainingSlots <= 0) {
                alert('Maksimal 10 file yang diperbolehkan.');
                this.syncInputFiles();
                return;
            }

            const allowed = selected.slice(0, remainingSlots);
            if (selected.length > remainingSlots) {
                alert(`Hanya ${remainingSlots} file tambahan yang ditambahkan. Total maksimal adalah 10 file.`);
            }

            this.fileList = [...this.fileList, ...allowed];
            this.syncInputFiles();
            if (this.fileList.length > 0) {
                this.fileError = '';
            }
        },
        validateAndSubmit(e) {
            this.syncInputFiles();
            if (this.fileList.length === 0) {
                e.preventDefault();
                this.fileError = 'Harap unggah minimal 1 dokumen verifikasi organisasi.';
                return false;
            }
            this.fileError = '';
        }
     }">

    <!-- Top Navigation Link -->
    <div>
        <a href="{{ route('participant.become-organizer') }}" 
           class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-500 hover:text-slate-800 transition group">
            <span class="group-hover:-translate-x-0.5 transition-transform">←</span>
            <span>Back to Become an Organizer</span>
        </a>
    </div>

    <!-- Page Title & Subtitle -->
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Tell us what you’re building</h1>
        <p class="text-slate-500 text-xs sm:text-sm font-normal mt-1">Apply for Organizer access. All fields below are required.</p>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-semibold">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Main Form & Sidebar Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Form Column (8 of 12 cols) -->
        <div class="lg:col-span-8 space-y-6">
            
            <form action="{{ route('participant.apply-organizer') }}" method="POST" enctype="multipart/form-data" @submit="validateAndSubmit($event)">
                @csrf

                <!-- Organization & Contact Details Card -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-5">
                    
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Organization & contact details</h2>

                    <!-- Organization Name -->
                    <div class="space-y-1.5">
                        <label for="organization_name" class="block text-xs font-bold text-slate-800">
                            Organization Name <span class="text-[#FF4F17] font-bold">*</span>
                        </label>
                        <input type="text" 
                               id="organization_name" 
                               name="organization_name" 
                               value="{{ old('organization_name', '') }}"
                               required
                               placeholder="e.g. Studio North" 
                               class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-[#FF4F17] focus:border-[#FF4F17] outline-none transition placeholder-slate-400">
                    </div>

                    <!-- Full Name & Email Row -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="full_name" class="block text-xs font-bold text-slate-800">
                                Full Name <span class="text-[#FF4F17] font-bold">*</span>
                            </label>
                            <input type="text" 
                                   id="full_name" 
                                   name="full_name" 
                                   value="{{ old('full_name', $user->name ?? '') }}"
                                   required
                                   placeholder="Your full name" 
                                   class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-[#FF4F17] focus:border-[#FF4F17] outline-none transition placeholder-slate-400">
                        </div>

                        <div class="space-y-1.5">
                            <label for="email" class="block text-xs font-bold text-slate-800">
                                Email <span class="text-[#FF4F17] font-bold">*</span>
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $user->email ?? '') }}"
                                   required
                                   placeholder="you@email.com" 
                                   class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-[#FF4F17] focus:border-[#FF4F17] outline-none transition placeholder-slate-400">
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="space-y-1.5">
                        <label for="phone" class="block text-xs font-bold text-slate-800">
                            Phone <span class="text-[#FF4F17] font-bold">*</span>
                        </label>
                        <input type="text" 
                               id="phone" 
                               name="phone" 
                               value="{{ old('phone', '') }}" 
                               required
                               placeholder="+1 (415) 555-0182" 
                               class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-[#FF4F17] focus:border-[#FF4F17] outline-none transition placeholder-slate-400">
                    </div>

                    <!-- Reason -->
                    <div class="space-y-1.5">
                        <label for="reason" class="block text-xs font-bold text-slate-800">
                            Reason <span class="text-[#FF4F17] font-bold">*</span>
                        </label>
                        <textarea id="reason" 
                                  name="reason" 
                                  rows="4" 
                                  required
                                  placeholder="Tell us about your organization and the experiences you want to host..."
                                  class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-normal leading-relaxed focus:ring-2 focus:ring-[#FF4F17] focus:border-[#FF4F17] outline-none transition resize-none placeholder-slate-400">{{ old('reason', '') }}</textarea>
                        <span class="text-xs text-slate-400 font-normal block">Tell us about your organization and the experiences you want to host.</span>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-slate-100 my-4"></div>

                    <!-- Organization Verification Document -->
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-800">
                            Organization verification document(s) <span class="text-[#FF4F17] font-bold">*</span>
                        </label>
                        <p class="text-xs text-slate-400 font-normal">
                            Upload documents that verify your organization, such as business registration, permits, or certificates (up to 10 files).
                        </p>

                        <!-- Hidden Multiple File Input -->
                        <input type="file" 
                               name="verification_documents[]"
                               id="verification_documents"
                               x-ref="fileInput" 
                               @change="handleFileSelect($event)" 
                               accept=".pdf,.jpg,.jpeg,.png" 
                               multiple
                               class="hidden">

                        <!-- Document Upload Box (When files are uploaded) -->
                        <div x-show="fileList.length > 0" class="space-y-2.5">
                            <template x-for="(file, index) in fileList" :key="index">
                                <div class="border border-[#E2E8F0] bg-[#F1F5F9] rounded-2xl p-3.5 sm:p-4 flex items-center justify-between gap-3 shadow-2xs">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-xl bg-[#FFEAE3] text-[#FF4F17] flex items-center justify-center flex-shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <span class="text-xs sm:text-sm font-bold text-slate-900 block truncate" x-text="file.name"></span>
                                            <span class="text-[11px] text-slate-400 font-medium block mt-0.5" x-text="(file.size / (1024 * 1024)).toFixed(2) + ' MB'"></span>
                                        </div>
                                    </div>
                                    <button type="button" 
                                            @click="removeFile(index)" 
                                            class="text-slate-400 hover:text-rose-600 p-2 rounded-lg hover:bg-white transition flex-shrink-0" 
                                            title="Hapus file ini">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </template>

                            <!-- Add More Files Button (if less than 10) -->
                            <div x-show="fileList.length < 10" class="pt-1">
                                <button type="button"
                                        @click="$refs.fileInput.click()"
                                        class="inline-flex items-center gap-1.5 text-xs font-bold text-[#FF4F17] hover:text-[#E03E0B] bg-[#FFEAE3]/70 hover:bg-[#FFEAE3] px-3.5 py-2 rounded-xl transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span>Tambah dokumen lainnya (<span x-text="fileList.length"></span>/10)</span>
                                </button>
                            </div>
                        </div>

                        <!-- Document Upload Dropzone (When no file uploaded) -->
                        <div x-show="fileList.length === 0" 
                             @click="$refs.fileInput.click()" 
                             class="border-2 border-dashed border-slate-200 hover:border-[#FF4F17] bg-[#F1F5F9] hover:bg-[#FFEAE3]/20 rounded-2xl p-6 text-center cursor-pointer transition">
                            <svg class="w-8 h-8 text-slate-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            <span class="text-xs sm:text-sm font-bold text-slate-700 block">Klik untuk memilih dokumen verifikasi <span class="text-[#FF4F17]">*</span></span>
                            <span class="text-xs text-slate-400 font-medium block mt-1">PDF, JPG, atau PNG hingga 10 MB per file (Minimal 1 dokumen, maksimal 10)</span>
                        </div>

                        <!-- Client-side Document Error Notice -->
                        <div x-show="fileError" class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <span x-text="fileError"></span>
                        </div>

                        <!-- Document Checklist Guide -->
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2 text-xs">
                            <span class="font-bold text-slate-800 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#FF4F17]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Rekomendasi Berkas Verifikasi:
                            </span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-slate-600 text-[11px] leading-relaxed">
                                <div><span class="font-bold text-slate-900">• Wajib:</span> KTP/Paspor Penanggung Jawab</div>
                                <div><span class="font-bold text-slate-900">• Wajib/Legalitas:</span> NIB / Akta / SK Komunitas</div>
                                <div><span class="font-bold text-slate-900">• Pendukung:</span> NPWP Perusahaan/Pribadi</div>
                                <div><span class="font-bold text-slate-900">• Rekening:</span> Buku Tabungan / Bukti Rekening Bank</div>
                            </div>
                        </div>

                        <!-- Document Footer Helper & Action -->
                        <div class="flex items-center justify-between text-[11px] sm:text-xs pt-1 px-1">
                            <span class="text-slate-400 font-medium">Format PDF, JPG, atau PNG · Maks. 10 MB per file · Minimal 1 & maks. 10 file</span>
                            <span x-show="fileList.length > 0" class="font-semibold text-slate-600" x-text="fileList.length + ' dari 10 file dipilih'"></span>
                        </div>
                    </div>

                </div>

                <!-- Authorization Confirmation Checkbox -->
                <div class="flex items-start gap-3 mt-6">
                    <input type="checkbox" 
                           id="terms" 
                           name="terms" 
                           value="1"
                           required
                           class="mt-1 w-4 h-4 rounded text-[#FF4F17] focus:ring-[#FF4F17] accent-[#FF4F17] border-slate-300">
                    <label for="terms" class="text-xs sm:text-sm text-slate-600 font-normal leading-relaxed cursor-pointer">
                        I confirm these details are accurate and that I’m authorized to represent this organization. I agree to the Organizer guidelines. <span class="text-[#FF4F17] font-bold">*</span>
                    </label>
                </div>

                <!-- Form Action Buttons -->
                <div class="flex items-center gap-3 mt-6">
                    <button type="submit" 
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                        <span>Submit application</span>
                    </button>

                    <a href="{{ route('participant.become-organizer') }}" 
                       class="px-6 py-3 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-bold shadow-xs transition">
                        Cancel
                    </a>
                </div>

            </form>

        </div>

        <!-- Right Sidebar Column (4 of 12 cols) -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Card 1: What happens next? -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                <div>
                    <span class="px-3 py-1 rounded-full bg-[#FFEAE3] text-[#FF4F17] text-[11px] font-bold tracking-tight inline-block">
                        Same account. New possibilities.
                    </span>
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 mt-3">What happens next?</h3>
                </div>

                <div class="space-y-3.5 text-xs sm:text-sm text-slate-600 font-medium">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        <span>Submit your completed application</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Review in 3–5 business days</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span>Decision by email and notification</span>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-3.5">
                    <p class="text-xs text-slate-500 leading-relaxed font-normal">
                        You remain a Participant during review. Approval adds Organizer access without changing your login.
                    </p>
                </div>
            </div>

            <!-- Card 2: Verification documents -->
            <div class="bg-[#F1F5F9] border border-[#E2E8F0] rounded-2xl p-5 space-y-2">
                <div class="flex items-center gap-2.5 text-[#FF4F17]">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h4 class="text-sm font-bold text-slate-900">Upload up to 10 documents</h4>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed font-normal">
                    You can upload multiple files (up to 10 documents) such as business permits, tax IDs, or official registration to support your application.
                </p>
            </div>

            <!-- Card 3: Questions before you apply? -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-2">
                <h4 class="text-sm font-bold text-slate-900">Questions before you apply?</h4>
                <p class="text-xs text-slate-500 font-normal">We're here to help you get started.</p>
                <button type="button" 
                        onclick="window.dispatchEvent(new CustomEvent('open-support-chat'))" 
                        class="text-xs font-bold text-[#FF4F17] hover:underline inline-flex items-center gap-1 group pt-1">
                    <span>Contact support</span>
                    <span class="group-hover:translate-x-0.5 transition-transform">→</span>
                </button>
            </div>

        </div>

    </div>

</div>
@endsection
