@extends('layouts.app')

@section('title', 'Edit Tugas')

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
                    <h1 class="card-title">Edit Tugas</h1>
                    <p class="card-subtitle">Perbarui informasi tugas Anda di bawah ini.</p>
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
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <svg class="alert-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <div>
                            <div class="alert-title">Terjadi kesalahan validasi</div>
                            <ul class="alert-list">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('tasks.update', $task->id) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="title" class="form-label">
                            Judul Tugas <span class="required-mark">*</span>
                        </label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $task->title) }}"
                            placeholder="Masukkan judul tugas"
                            autofocus
                        >
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea
                            id="description"
                            name="description"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Tambahkan catatan atau rincian tugas (opsional)"
                        >{{ old('description', $task->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="due_date" class="form-label">Tanggal Deadline</label>
                        <input
                            type="date"
                            id="due_date"
                            name="due_date"
                            class="form-control @error('due_date') is-invalid @enderror"
                            value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}"
                        >
                        @error('due_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @else
                            <p class="form-hint">Kosongkan apabila tidak ada tenggat waktu.</p>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-outline">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
