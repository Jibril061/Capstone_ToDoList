@extends('layouts.app')

@section('title', 'Panel Administrator')

@section('content')
    <a href="{{ route('tasks.index') }}" class="back-link">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Kembali ke Daftar Tugas
    </a>

    <section class="admin-banner">
        <h2>Panel Administrator</h2>
        <p>Halaman khusus administrator yang dilindungi oleh RoleMiddleware (<code>role:admin</code>). Login sebagai <strong>{{ auth()->user()->name }}</strong>.</p>
    </section>

    <div class="stats-grid">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total Pengguna</div>
                <div class="stat-value">{{ $totalUsers }}</div>
            </div>
            <div class="stat-icon stat-icon-navy" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <div class="stat-label">Total Seluruh Tugas</div>
                <div class="stat-value">{{ $totalTasks }}</div>
            </div>
            <div class="stat-icon stat-icon-warning" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 11l3 3L22 4"></path>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                </svg>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <div class="stat-label">Tugas Selesai</div>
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

    <div class="card">
        <div class="card-body">
            <p class="page-subtitle" style="margin-top: 0;">
                Status otorisasi berhasil diverifikasi. Pengguna dengan role <strong>user</strong> tidak dapat mengakses halaman ini dan akan menerima respon HTTP <strong>403 Forbidden</strong>.
            </p>
        </div>
    </div>
@endsection
