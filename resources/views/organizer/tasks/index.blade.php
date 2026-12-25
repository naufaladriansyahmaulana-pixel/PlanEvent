@extends('layouts.organizer')

@section('title', 'Tugas & Tim Panitia - PlanEvent Organizer')
@section('breadcrumb', 'Tugas & Tim')

@section('content')
<div class="space-y-6" x-data="{ addTaskModal: false }">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Manajemen Tugas Panitia</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-normal mt-1">Delegasikan dan pantau kemajuan pekerjaan tim kepanitiaan event.</p>
        </div>
        <button type="button" 
                @click="addTaskModal = true"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98] self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            <span> Tambah Tugas Baru</span>
        </button>
    </div>

    <!-- Filter by Event Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <form action="{{ route('organizer.tasks.index') }}" method="GET" class="flex items-center gap-3">
            <label class="text-xs font-bold text-slate-600">Filter Event:</label>
            <select name="event_id" onchange="this.form.submit()" class="px-3.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-indigo-500 outline-none">
                <option value="">Semua Event Saya</option>
                @foreach ($myEvents as $ev)
                    <option value="{{ $ev->id }}" {{ $eventId == $ev->id ? 'selected' : '' }}>
                        {{ $ev->name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Kanban 3 Columns Board -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
        
        <!-- COLUMN 1: PENDING -->
        <div class="bg-slate-100/70 border border-slate-200/80 rounded-3xl p-5 space-y-4">
            <div class="flex items-center justify-between px-1">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-400"></span>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Belum Dimulai</h3>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-white text-slate-700 text-xs font-extrabold shadow-2xs">
                    {{ $pendingTasks->count() }}
                </span>
            </div>

            <div class="space-y-3">
                @forelse ($pendingTasks as $task)
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs space-y-3">
                        <div class="space-y-1">
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md inline-block">
                                {{ $task->event->name ?? 'Event' }}
                            </span>
                            <h4 class="text-sm font-bold text-slate-900 leading-snug">{{ $task->title }}</h4>
                            @if ($task->description)
                                <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $task->description }}</p>
                            @endif
                        </div>

                        <!-- Progress Bar -->
                        <div class="space-y-1">
                            <div class="flex justify-between text-[11px] text-slate-400 font-medium">
                                <span>Progress</span>
                                <span>{{ $task->progress }}%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5">
                                <div class="bg-slate-400 h-1.5 rounded-full" style="width: {{ $task->progress }}%"></div>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="border-t border-slate-100 pt-3 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2 min-w-0">
                                <div class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-[10px] font-bold">
                                    {{ strtoupper(substr($task->assignee->name ?? 'P', 0, 2)) }}
                                </div>
                                <span class="text-slate-600 truncate text-[11px] font-medium">{{ $task->assignee->name ?? 'Panitia' }}</span>
                            </div>

                            <!-- Move to In Progress -->
                            <form action="{{ route('organizer.tasks.update', $task->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="in_progress">
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-[11px] font-bold transition">
                                    Mulai →
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-8">Tidak ada tugas di kolom ini.</p>
                @endforelse
            </div>
        </div>

        <!-- COLUMN 2: IN PROGRESS -->
        <div class="bg-amber-50/50 border border-amber-200/60 rounded-3xl p-5 space-y-4">
            <div class="flex items-center justify-between px-1">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-amber-900">Sedang Dikerjakan</h3>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-white text-amber-800 text-xs font-extrabold shadow-2xs">
                    {{ $inProgressTasks->count() }}
                </span>
            </div>

            <div class="space-y-3">
                @forelse ($inProgressTasks as $task)
                    <div class="bg-white rounded-2xl border border-amber-200/70 p-4 shadow-xs space-y-3">
                        <div class="space-y-1">
                            <span class="text-[10px] font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md inline-block">
                                {{ $task->event->name ?? 'Event' }}
                            </span>
                            <h4 class="text-sm font-bold text-slate-900 leading-snug">{{ $task->title }}</h4>
                            @if ($task->description)
                                <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $task->description }}</p>
                            @endif
                        </div>

                        <!-- Progress Bar & Slider Form -->
                        <form action="{{ route('organizer.tasks.update', $task->id) }}" method="POST" class="space-y-1">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="in_progress">
                            <div class="flex justify-between text-[11px] text-slate-500 font-medium">
                                <span>Tenggat: {{ $task->deadline ? $task->deadline->format('d M') : '-' }}</span>
                                <span class="font-bold text-indigo-600">{{ $task->progress }}%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-amber-500 h-1.5 rounded-full" style="width: {{ $task->progress }}%"></div>
                            </div>
                        </form>

                        <!-- Card Footer -->
                        <div class="border-t border-slate-100 pt-3 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2 min-w-0">
                                <div class="w-6 h-6 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center text-[10px] font-bold">
                                    {{ strtoupper(substr($task->assignee->name ?? 'P', 0, 2)) }}
                                </div>
                                <span class="text-slate-600 truncate text-[11px] font-medium">{{ $task->assignee->name ?? 'Panitia' }}</span>
                            </div>

                            <!-- Move to Completed -->
                            <form action="{{ route('organizer.tasks.update', $task->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-[11px] font-bold transition">
                                    Selesai ✓
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-8">Tidak ada tugas sedang berjalan.</p>
                @endforelse
            </div>
        </div>

        <!-- COLUMN 3: COMPLETED -->
        <div class="bg-emerald-50/50 border border-emerald-200/60 rounded-3xl p-5 space-y-4">
            <div class="flex items-center justify-between px-1">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-900">Selesai</h3>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-white text-emerald-800 text-xs font-extrabold shadow-2xs">
                    {{ $completedTasks->count() }}
                </span>
            </div>

            <div class="space-y-3">
                @forelse ($completedTasks as $task)
                    <div class="bg-white rounded-2xl border border-emerald-200/70 p-4 shadow-xs space-y-3 opacity-95">
                        <div class="space-y-1">
                            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md inline-block">
                                {{ $task->event->name ?? 'Event' }}
                            </span>
                            <h4 class="text-sm font-bold text-slate-900 leading-snug line-through text-slate-400">{{ $task->title }}</h4>
                        </div>

                        <div class="flex items-center justify-between text-[11px] text-emerald-600 font-bold">
                            <span>100% Selesai</span>
                            <span>✓ Tuntas</span>
                        </div>

                        <!-- Card Footer -->
                        <div class="border-t border-slate-100 pt-3 flex items-center justify-between text-xs">
                            <span class="text-slate-400 text-[11px]">👤 {{ $task->assignee->name ?? 'Panitia' }}</span>
                            
                            <form action="{{ route('organizer.tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-slate-400 hover:text-rose-600 text-xs">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-8">Belum ada tugas yang diselesaikan.</p>
                @endforelse
            </div>
        </div>

    </div>

    <!-- MODAL: TAMBAH TUGAS -->
    <div x-show="addTaskModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-4 shadow-xl" @click.outside="addTaskModal = false">
            <h3 class="text-base font-bold text-slate-900">Buat Tugas Panitia Baru</h3>
            
            <form action="{{ route('organizer.tasks.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Pilih Event *</label>
                    <select name="event_id" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm">
                        @foreach ($myEvents as $ev)
                            <option value="{{ $ev->id }}" {{ $eventId == $ev->id ? 'selected' : '' }}>
                                {{ $ev->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Judul Tugas *</label>
                    <input type="text" name="title" required placeholder="Contoh: Menghubungi pembicara sesi 2" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Tenggat Waktu *</label>
                        <input type="date" name="deadline" value="{{ date('Y-m-d') }}" required class="w-full px-2.5 py-2 border border-slate-200 rounded-xl text-xs">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Tugaskan Kepada *</label>
                        <select name="assigned_to" required class="w-full px-2.5 py-2 border border-slate-200 rounded-xl text-xs">
                            @foreach ($teamMembers as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Status Awal</label>
                    <select name="status" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs">
                        <option value="pending">Belum Dimulai (Pending)</option>
                        <option value="in_progress">Sedang Dikerjakan (In Progress)</option>
                        <option value="completed">Selesai (Completed)</option>
                    </select>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Deskripsi / Detail Pekerjaan</label>
                    <textarea name="description" rows="2" placeholder="Detail instruksi untuk panitia..." class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm resize-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="addTaskModal = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700">Simpan Tugas</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
