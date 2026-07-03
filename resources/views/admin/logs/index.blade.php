@extends('layouts.admin', ['title' => 'Log Aktivitas'])

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-sm font-medium bg-gray-700 text-white hover:bg-gray-600 transition">&larr; Kembali</a>
    <h1 class="text-2xl font-bold">Log Aktivitas</h1>
</div>

<div class="bg-surface border border-border rounded-lg overflow-x-auto">
    <table class="w-full text-sm min-w-[600px]">
        <thead>
            <tr class="bg-surface text-body border-b border-border">
                <th class="text-left px-5 py-3">Waktu</th>
                <th class="text-left px-5 py-3">User</th>
                <th class="text-left px-5 py-3">Aksi</th>
                <th class="text-left px-5 py-3">Deskripsi</th>
                <th class="text-left px-5 py-3">IP Address</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr class="border-b border-border hover:bg-page">
                    <td class="px-5 py-3 text-muted whitespace-nowrap">{{ $log->created_at->format('d M Y H:i') }}</td>
                    <td class="px-5 py-3">{{ $log->user?->name ?? 'System' }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-0.5 rounded text-xs
                            {{ $log->action === 'create' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $log->action === 'update' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $log->action === 'delete' ? 'bg-red-100 text-red-700' : '' }}
                        ">
                            {{ $log->action === 'create' ? 'Membuat' : ($log->action === 'update' ? 'Mengupdate' : 'Menghapus') }}
                        </span>
                    </td>
                    <td class="px-5 py-3">{{ $log->description }}</td>
                    <td class="px-5 py-3 text-muted font-mono text-xs">{{ $log->ip_address ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-muted">Belum ada log aktivitas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $logs->links() }}
</div>
@endsection
