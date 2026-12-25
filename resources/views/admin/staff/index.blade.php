@extends('layouts.admin')

@section('title', 'Kelola Admin & Tugas - Admin Portal PlanEvent')
@section('page_title', 'Kelola Akun Admin & Pembagian Tugas')
@section('page_subtitle', 'Superadmin memiliki hak membuat, mengedit wewenang, dan menghapus akun staf administrasi.')

@section('content')
<div class="space-y-6" x-data="{ 
    openCreateModal: false,
    openEditModal: false,
    openDeleteModal: false,
    openForcePasswordModal: false,
    showCreatePassword: false,
    showEditPassword: false,
    showForcePassword: false,
    editAdmin: { id: '', name: '', email: '', role: 'admin_cs' },
    deleteAdmin: { id: '', name: '', email: '' },
    forcePasswordAdmin: { id: '', name: '', email: '' },
    openEdit(id, name, email, role) {
        this.editAdmin = { id: id, name: name, email: email, role: role };
        this.showEditPassword = false;
        this.openEditModal = true;
        this.$nextTick(() => {
            const form = document.getElementById('editAdminForm');
            if (form) {
                form.action = '/admin/staff/' + id;
            }
        });
    },
    openDelete(id, name, email) {
        this.deleteAdmin = { id: id, name: name, email: email };
        this.openDeleteModal = true;
        this.$nextTick(() => {
            const form = document.getElementById('deleteAdminForm');
            if (form) {
                form.action = '/admin/staff/' + id;
            }
        });
    },
    openForcePassword(id, name, email) {
        this.forcePasswordAdmin = { id: id, name: name, email: email };
        this.showForcePassword = false;
        this.openForcePasswordModal = true;
        this.$nextTick(() => {
            const form = document.getElementById('forcePasswordForm');
            if (form) {
                form.action = '/admin/staff/' + id + '/password';
            }
        });
    }
}">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        
        <!-- Search & Filter Form -->
        <form action="{{ route('admin.staff.index') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1 max-w-xl">
            <div class="relative flex-1 min-w-[200px]">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau email admin..." class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none shadow-xs">
            </div>

            <select name="role" onchange="this.form.submit()" class="px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none cursor-pointer shadow-xs">
                <option value="">Semua Role / Tugas</option>
                <option value="superadmin" {{ $roleFilter === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                <option value="admin_cs" {{ $roleFilter === 'admin_cs' ? 'selected' : '' }}>Admin CS Support</option>
                <option value="admin_verifier" {{ $roleFilter === 'admin_verifier' ? 'selected' : '' }}>Admin Verifikator Organizer</option>
            </select>

            @if ($search || $roleFilter)
                <a href="{{ route('admin.staff.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 transition py-2">
                    Reset
                </a>
            @endif
        </form>

        <!-- Add Admin Button -->
        <button type="button" @click="openCreateModal = true" class="px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs sm:text-sm shadow-md shadow-purple-600/30 transition flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Admin Baru</span>
        </button>
    </div>

    <!-- Admin Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50/80 text-slate-400 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200/70">
                    <tr>
                        <th class="py-4 px-6">Nama & Email Staf</th>
                        <th class="py-4 px-6">Tugas / Wewenang Role</th>
                        <th class="py-4 px-6">Terdaftar Sejak</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($admins as $admin)
                        <tr class="hover:bg-slate-50/50 transition">
                            <!-- Name & Email -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl font-extrabold flex items-center justify-center text-xs shadow-xs
                                        @if($admin->isSuperAdmin()) bg-purple-100 text-purple-700
                                        @elseif($admin->isAdminCs()) bg-teal-100 text-teal-700
                                        @else bg-amber-100 text-amber-700 @endif">
                                        {{ substr($admin->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-extrabold text-slate-900">{{ $admin->name }}</span>
                                            @if (Auth::id() === $admin->id)
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-black bg-indigo-50 text-indigo-700 border border-indigo-100 uppercase">
                                                    Anda
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-xs text-slate-400 font-medium">{{ $admin->email }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Role Badge -->
                            <td class="py-4 px-6">
                                @if ($admin->isSuperAdmin())
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-purple-50 text-purple-700 border border-purple-200 text-xs font-bold">
                                        <span>👑</span>
                                        <span>Superadmin</span>
                                    </span>
                                @elseif ($admin->isAdminCs())
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-50 text-teal-700 border border-teal-200 text-xs font-bold">
                                        <span>🎧</span>
                                        <span>Admin CS Support</span>
                                    </span>
                                @elseif ($admin->isAdminVerifier())
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold">
                                        <span>🛡️</span>
                                        <span>Admin Verifikasi Organizer</span>
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                                        {{ $admin->role_label }}
                                    </span>
                                @endif
                            </td>

                            <!-- Registered date -->
                            <td class="py-4 px-6 text-slate-500 font-medium text-xs">
                                {{ $admin->created_at ? $admin->created_at->format('d M Y, H:i') : '-' }}
                            </td>

                            <!-- Actions -->
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Edit Button -->
                                    <button type="button" 
                                            @click="openEdit({{ $admin->id }}, '{{ addslashes($admin->name) }}', '{{ addslashes($admin->email) }}', '{{ $admin->role }}')" 
                                            class="px-3 py-1.5 rounded-xl border border-slate-200 hover:border-slate-300 text-slate-700 hover:text-indigo-600 bg-white font-bold text-xs shadow-2xs transition">
                                        Edit Tugas
                                    </button>

                                    <!-- Force Reset Password Button -->
                                    <button type="button" 
                                            @click="openForcePassword({{ $admin->id }}, '{{ addslashes($admin->name) }}', '{{ addslashes($admin->email) }}')" 
                                            class="px-2.5 py-1.5 rounded-xl border border-amber-200 hover:bg-amber-50 text-amber-700 font-bold text-xs shadow-2xs transition flex items-center gap-1"
                                            title="Reset sandi admin ini secara paksa">
                                        <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                        <span>Reset Sandi</span>
                                    </button>

                                    <!-- Delete Button (Only for other admins) -->
                                    @if (Auth::id() !== $admin->id)
                                        <button type="button" 
                                                @click="openDelete({{ $admin->id }}, '{{ addslashes($admin->name) }}', '{{ addslashes($admin->email) }}')" 
                                                class="px-3 py-1.5 rounded-xl border border-rose-200 hover:bg-rose-50 text-rose-600 font-bold text-xs shadow-2xs transition">
                                            Hapus
                                        </button>

                                        <!-- Hidden Delete Form (Native, reliable Laravel submission) -->
                                        <form id="delete-admin-form-{{ $admin->id }}" action="/admin/staff/{{ $admin->id }}" method="POST" class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400 font-medium">
                                Tidak ada data admin yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($admins->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $admins->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL: Tambah Admin Baru -->
    <div x-show="openCreateModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="openCreateModal" @click="openCreateModal = false" class="fixed inset-0 z-10 bg-slate-900/50 backdrop-blur-xs transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="openCreateModal" class="relative z-20 inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-200">
                <div class="p-6 sm:p-8 space-y-6">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-base font-extrabold text-slate-900">Tambah Akun Admin Baru</h3>
                                <p class="text-xs text-slate-500">Tentukan wewenang dan kredensial staf</p>
                            </div>
                        </div>
                        <button type="button" @click="openCreateModal = false" class="text-slate-400 hover:text-slate-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form action="{{ route('admin.staff.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Name -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-800">Nama Lengkap Staf</label>
                            <input type="text" name="name" required placeholder="Contoh: Siti Rahmawati" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <!-- Email -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-800">Alamat Email</label>
                            <input type="email" name="email" required placeholder="siti@planevent.com" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <!-- Password -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-800">Kata Sandi (Password)</label>
                            <div class="relative">
                                <input :type="showCreatePassword ? 'text' : 'password'" 
                                       name="password" 
                                       required 
                                       minlength="8" 
                                       placeholder="Minimal 8 karakter" 
                                       class="w-full pl-4 pr-10 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-purple-500 outline-none">
                                <button type="button" 
                                        @click="showCreatePassword = !showCreatePassword" 
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                    <svg x-show="!showCreatePassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showCreatePassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Role / Duty Assignment -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-800">Tugas / Wewenang Admin</label>
                            <select name="role" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-indigo-500 outline-none cursor-pointer">
                                <option value="admin_cs">🎧 Admin CS Support (Bantuan Peserta & Tiket)</option>
                                <option value="admin_verifier">🛡️ Admin Verifikasi Organizer (Review Pengajuan)</option>
                                <option value="superadmin">👑 Superadmin (Akses Penuh Seluruh Sistem)</option>
                            </select>
                            <p class="text-[11px] text-slate-400 leading-relaxed mt-1">
                                Setiap aksi yang dilakukan oleh admin ini akan otomatis tercatat di Audit Log dan dipantau oleh Superadmin.
                            </p>
                        </div>

                        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                            <button type="button" @click="openCreateModal = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                                Batal
                            </button>
                            <button type="submit" class="px-5 py-2 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs sm:text-sm shadow-md transition">
                                Simpan Akun Admin
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: Edit Admin & Tugas -->
    <div x-show="openEditModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="openEditModal" @click="openEditModal = false" class="fixed inset-0 z-10 bg-slate-900/50 backdrop-blur-xs transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="openEditModal" class="relative z-20 inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-200">
                <div class="p-6 sm:p-8 space-y-6">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-base font-extrabold text-slate-900">Edit Data & Tugas Admin</h3>
                                <p class="text-xs text-slate-500">Perubahan akan dicatat dalam histori sistem</p>
                            </div>
                        </div>
                        <button type="button" @click="openEditModal = false" class="text-slate-400 hover:text-slate-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form id="editAdminForm" :action="'/admin/staff/' + editAdmin.id" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-800">Nama Lengkap</label>
                            <input type="text" name="name" x-model="editAdmin.name" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <!-- Email -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-800">Alamat Email</label>
                            <input type="email" name="email" x-model="editAdmin.email" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <!-- Password (Optional) -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-800">Ganti Kata Sandi (Opsional)</label>
                            <div class="relative">
                                <input :type="showEditPassword ? 'text' : 'password'" 
                                       name="password" 
                                       minlength="8" 
                                       placeholder="Kosongkan jika tidak ingin mengubah" 
                                       class="w-full pl-4 pr-10 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none">
                                <button type="button" 
                                        @click="showEditPassword = !showEditPassword" 
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                    <svg x-show="!showEditPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showEditPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Role / Duty Assignment -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-800">Tugas / Wewenang Role</label>
                            <select name="role" x-model="editAdmin.role" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-indigo-500 outline-none cursor-pointer">
                                <option value="admin_cs">🎧 Admin CS Support (Bantuan Peserta & Tiket)</option>
                                <option value="admin_verifier">🛡️ Admin Verifikasi Organizer (Review Pengajuan)</option>
                                <option value="superadmin">👑 Superadmin (Akses Penuh Seluruh Sistem)</option>
                            </select>
                        </div>

                        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                            <button type="button" @click="openEditModal = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                                Batal
                            </button>
                            <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs sm:text-sm shadow-md transition">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: Hapus Admin -->
    <div x-show="openDeleteModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="openDeleteModal" @click="openDeleteModal = false" class="fixed inset-0 z-10 bg-slate-900/50 backdrop-blur-xs transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="openDeleteModal" class="relative z-20 inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-slate-200 p-6 sm:p-8 space-y-5">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                
                <div class="space-y-1">
                    <h3 class="text-lg font-extrabold text-slate-900">Hapus Akun Admin Ini?</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Anda akan menghapus akun admin <strong x-text="deleteAdmin.name"></strong> (<span x-text="deleteAdmin.email"></span>). Tindakan ini akan dicatat dalam histori audit log.
                    </p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="openDeleteModal = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                        Batal
                    </button>
                    <button type="button" 
                            @click="const form = document.getElementById('delete-admin-form-' + deleteAdmin.id); if (form) { form.submit(); } else { document.getElementById('deleteAdminForm').submit(); }" 
                            class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs sm:text-sm shadow-md transition">
                        Ya, Hapus Akun
                    </button>
                </div>

                <!-- Fallback Form if triggered outside table rows -->
                <form id="deleteAdminForm" :action="'/admin/staff/' + deleteAdmin.id" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL: Reset Sandi Paksa oleh Superadmin -->
    <div x-show="openForcePasswordModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="openForcePasswordModal" @click="openForcePasswordModal = false" class="fixed inset-0 z-10 bg-slate-900/50 backdrop-blur-xs transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="openForcePasswordModal" class="relative z-20 inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-slate-200 p-6 sm:p-8 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Reset Sandi Paksa</h3>
                            <p class="text-xs text-slate-500">Oleh Superadmin</p>
                        </div>
                    </div>
                    <button type="button" @click="openForcePasswordModal = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700">
                    <p class="font-medium">Admin yang akan direset:</p>
                    <p class="font-black text-slate-900 mt-0.5" x-text="forcePasswordAdmin.name"></p>
                    <p class="text-slate-500 font-mono text-[11px]" x-text="forcePasswordAdmin.email"></p>
                </div>

                <form id="forcePasswordForm" :action="'/admin/staff/' + forcePasswordAdmin.id + '/password'" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-800">Kata Sandi Baru</label>
                        <div class="relative">
                            <input :type="showForcePassword ? 'text' : 'password'" 
                                   name="new_password" 
                                   required 
                                   minlength="8" 
                                   placeholder="Minimal 8 karakter baru" 
                                   class="w-full pl-4 pr-10 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-amber-500 outline-none">
                            <button type="button" 
                                    @click="showForcePassword = !showForcePassword" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                <svg x-show="!showForcePassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showForcePassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <p class="text-[11px] text-amber-700 bg-amber-50 p-2.5 rounded-lg border border-amber-200/80">
                        ⚠️ Perubahan ini akan segera aktif dan terekam di Audit Trail sistem.
                    </p>

                    <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
                        <button type="button" @click="openForcePasswordModal = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs sm:text-sm shadow-md transition">
                            Reset Sandi Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
