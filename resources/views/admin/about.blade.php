@extends('layouts.admin', ['title' => 'Tentang Aplikasi'])

@section('content')
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.dashboard') }}"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-primary text-white text-sm font-medium hover:bg-primary-dark transition-all duration-200 ease-in-out">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>
        <h1 class="text-2xl font-bold text-body">Tentang Aplikasi</h1>
    </div>

    <div class="max-w-2xl bg-surface border border-border rounded-lg p-6 space-y-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-lg bg-primary flex items-center justify-center shrink-0">
                <span class="text-2xl font-bold text-white">G</span>
            </div>
            <div>
                <h2 class="text-xl font-bold text-body">{{ config('app.name', 'PORTAL-BERITA') }}</h2>
                <p class="text-muted text-sm">Sistem Informasi Manajemen RT</p>
            </div>
        </div>

        <p class="text-muted text-sm leading-relaxed">
            PORTAL-BERITA adalah aplikasi manajemen RT berbasis web yang dirancang untuk membantu pengurus RT
            dalam mengelola administrasi, informasi, dan keuangan secara digital. Aplikasi ini dibangun
            dengan teknologi modern untuk memberikan pengalaman yang cepat, aman, dan mudah digunakan.
        </p>

        <hr class="border-border">

        <div class="grid grid-cols-2 gap-4 text-sm">
            <div class="bg-page rounded-lg p-3">
                <p class="text-muted text-xs">Versi Aplikasi</p>
                <p class="font-medium text-body">1.0.0</p>
            </div>
            <div class="bg-page rounded-lg p-3">
                <p class="text-muted text-xs">Framework</p>
                <p class="font-medium text-body">Laravel {{ app()->version() }}</p>
            </div>
            <div class="bg-page rounded-lg p-3">
                <p class="text-muted text-xs">PHP Version</p>
                <p class="font-medium text-body">{{ PHP_VERSION }}</p>
            </div>
            <div class="bg-page rounded-lg p-3">
                <p class="text-muted text-xs">Database</p>
                <p class="font-medium text-body">MySQL 8</p>
            </div>
            <div class="bg-page rounded-lg p-3">
                <p class="text-muted text-xs">UI Framework</p>
                <p class="font-medium text-body">Tailwind CSS v4</p>
            </div>
            <div class="bg-page rounded-lg p-3">
                <p class="text-muted text-xs">Developer</p>
                <p class="font-medium text-body">Fega Suseno <a href="https://seno21.github.io/"
                        class="bg-secondary px-1 py-1 rounded-md text-white">Info</a></p>
            </div>
        </div>

        <hr class="border-border">

        <div class="text-sm space-y-3">
            <h3 class="font-semibold text-body">Fitur Unggulan:</h3>
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <li class="flex items-center gap-2 text-muted">
                    <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Manajemen Pengumuman, Berita & Agenda
                </li>
                <li class="flex items-center gap-2 text-muted">
                    <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Galeri Foto Kegiatan
                </li>
                <li class="flex items-center gap-2 text-muted">
                    <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Pendataan Warga
                </li>
                <li class="flex items-center gap-2 text-muted">
                    <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Struktur Organisasi Tim
                </li>
                <li class="flex items-center gap-2 text-muted">
                    <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Pencatatan Keuangan (Pemasukan & Pengeluaran)
                </li>
                <li class="flex items-center gap-2 text-muted">
                    <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Laporan Keuangan & Export PDF
                </li>
                <li class="flex items-center gap-2 text-muted">
                    <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Manajemen User & Role
                </li>
                <li class="flex items-center gap-2 text-muted">
                    <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Log Aktivitas (Audit Trail)
                </li>
            </ul>
        </div>
    </div>
@endsection
