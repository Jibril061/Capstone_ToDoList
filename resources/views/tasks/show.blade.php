@extends('layouts.app')

@section('title', 'Detail Tugas')

@section('content')
    <div class="card-narrow">
        <a href="{{ route('tasks.index') }}" class="back-link">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali ke Daftar Tugas
        </a>

        <div class="card">
            <div class="card-header">
                <div>
                    <h1 class="card-title">{{ $task->title }}</h1>
                    <p class="card-subtitle">
                        Dibuat pada {{ $task->created_at ? $task->created_at->format('d M Y, H:i') : '-' }}
                    </p>
                </div>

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
            </div>

            <div class="card-body">
                <div class="detail-meta-grid">
                    <div>
                        <div class="detail-meta-label">Status Tugas</div>
                        <div class="detail-meta-value">
                            {{ $task->is_completed ? 'Selesai' : 'Belum Selesai' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-meta-label">Tanggal Deadline</div>
                        <div class="detail-meta-value">
                            {{ $task->due_date ? $task->due_date->format('d M Y') : 'Tidak ditentukan' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-meta-label">Terakhir Diperbarui</div>
                        <div class="detail-meta-value">
                            {{ $task->updated_at ? $task->updated_at->format('d M Y, H:i') : '-' }}
                        </div>
                    </div>
                </div>

                <div>
                    <div class="detail-section-label">Deskripsi Tugas</div>
                    @if ($task->description)
                        <div class="detail-description">{{ $task->description }}</div>
                    @else
                        <div class="detail-description is-empty">Tidak ada deskripsi untuk tugas ini.</div>
                    @endif
                </div>
            </div>

            <div class="card-footer">
                <form action="{{ route('tasks.toggleStatus', $task->id) }}" method="POST" class="inline-form">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn {{ $task->is_completed ? 'btn-warning-outline' : 'btn-success' }}">
                        @if ($task->is_completed)
                            Tandai Belum Selesai
                        @else
                            Tandai Selesai
                        @endif
                    </button>
                </form>

                <div class="action-group">
                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-primary">Edit Tugas</a>

                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline-form">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="btn btn-danger-outline"
                            onclick="return confirm('Yakin ingin menghapus tugas ini?')"
                        >
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
