@extends('layouts.admin', ['title' => 'Manajemen User'])

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-sm font-medium bg-gray-700 text-white hover:bg-gray-600 transition">&larr; Kembali</a>
        <h1 class="text-2xl font-bold">Manajemen User</h1>
    </div>
    <a href="{{ route('admin.users.create') }}" class="bg-primary text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-primary-dark transition self-start sm:self-auto">+ Tambah User</a>
</div>

<div class="bg-surface border border-border rounded-lg overflow-x-auto">
    <table class="w-full text-sm min-w-[500px]">
        <thead>
            <tr class="bg-surface text-body border-b border-border">
                <th class="text-left px-5 py-3">Nama</th>
                <th class="text-left px-5 py-3">Email</th>
                <th class="text-left px-5 py-3">Role</th>
                <th class="text-left px-5 py-3">Dibuat</th>
                <th class="text-right px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr class="border-b border-border hover:bg-page">
                    <td class="px-5 py-3">{{ $user->name }}</td>
                    <td class="px-5 py-3 text-muted">{{ $user->email }}</td>
                    <td class="px-5 py-3">
                        @php
                            $roleClasses = [
                                'admin' => 'bg-primary text-white',
                                'ketua_rt' => 'bg-secondary text-white',
                                'bendahara' => 'bg-blue-500 text-white',
                                'sekretaris' => 'bg-gray-500 text-white',
                            ];
                        @endphp
                        <span class="px-2 py-0.5 rounded text-xs {{ $roleClasses[$user->role] ?? 'border border-muted text-muted' }}">
                            {{ \App\Models\User::roleLabel($user->role) }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-muted">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('admin.users.edit', $user) }}" class="text-muted hover:text-body transition mr-3">Edit</a>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-muted hover:text-body transition">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-muted">Belum ada user.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
