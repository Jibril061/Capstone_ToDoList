@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
    @php
        $totalTasks = $tasks->count();
        $completedTasks = $tasks->where('is_completed', true)->count();
        $pendingTasks = $totalTasks - $completedTasks;
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">Daftar Tugas</h1>
            <p class="page-subtitle">Halo, <strong>{{ auth()->user()->name }}</strong>. Pantau dan selesaikan tugas Anda hari ini.</p>
        </div>

        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Tambah Tugas
        </a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total Tugas</div>
                <div class="stat-value">{{ $totalTasks }}</div>
            </div>
            <div class="stat-icon stat-icon-navy" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="8" y1="6" x2="21" y2="6"></line>
                    <line x1="8" y1="12" x2="21" y2="12"></line>
                    <line x1="8" y1="18" x2="21" y2="18"></line>
                    <line x1="3" y1="6" x2="3.01" y2="6"></line>
                    <line x1="3" y1="12" x2="3.01" y2="12"></line>
                    <line x1="3" y1="18" x2="3.01" y2="18"></line>
                </svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <div class="stat-label">Belum Selesai</div>
                <div class="stat-value stat-value-warning">{{ $pendingTasks }}</div>
            </div>
            <div class="stat-icon stat-icon-warning" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <div class="stat-label">Selesai</div>
                <div class="stat-value stat-value-success">{{ $completedTasks }}</div>
            </div>
            <div class="stat-icon stat-icon-success" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
        </div>
    </div>

    @if ($tasks->isEmpty())
        <div class="empty-state">
            <div class="empty-icon" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 11l3 3L22 4"></path>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                </svg>
            </div>
            <h2 class="empty-title">Belum ada tugas</h2>
            <p class="empty-text">Mulai buat daftar tugas pertama Anda agar pekerjaan lebih teratur.</p>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">Tambah Tugas Pertama</a>
        </div>
    @else
        <div class="task-list">
            @foreach ($tasks as $task)
                @php
                    $isOverdue = !$task->is_completed && $task->due_date && $task->due_date->isPast() && !$task->due_date->isToday();
                @endphp

                <article class="task-item {{ $task->is_completed ? 'is-completed' : '' }}">
                    <div class="task-main">
                        <form action="{{ route('tasks.toggleStatus', $task->id) }}" method="POST" class="inline-form">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                class="toggle-btn {{ $task->is_completed ? 'is-done' : '' }}"
                                title="{{ $task->is_completed ? 'Tandai belum selesai' : 'Tandai selesai' }}"
                                aria-label="{{ $task->is_completed ? 'Tandai belum selesai' : 'Tandai selesai' }}"
                            >
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </button>
                        </form>

                        <div class="task-content">
                            <a href="{{ route('tasks.show', $task->id) }}" class="task-title">
                                {{ $task->title }}
                            </a>

                            @if ($task->description)
                                <p class="task-excerpt">{{ \Illuminate\Support\Str::limit($task->description, 110) }}</p>
                            @endif

                            <div class="task-meta">
                                @if ($task->is_completed)
                                    <span class="badge badge-completed">
                                        <span class="badge-dot"></span>
                                        Selesai
                                    </span>
                                @else
                                    <span class="badge badge-pending">
                                        <span class="badge-dot"></span>
                                        Belum Selesai
                                    </span>
                                @endif

                                @if ($isOverdue)
                                    <span class="badge badge-overdue">Melewati Deadline</span>
                                @endif

                                <span class="meta-date">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    {{ $task->due_date ? $task->due_date->format('d M Y') : 'Tanpa deadline' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="task-actions">
                        <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-secondary btn-sm">Detail</a>
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-outline btn-sm">Edit</a>

                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline-form">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="btn btn-danger-outline btn-sm"
                                onclick="return confirm('Yakin ingin menghapus tugas ini?')"
                            >
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
