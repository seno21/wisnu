@extends('layouts.admin', ['title' => 'Edit User'])

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-sm font-medium bg-gray-700 text-white hover:bg-gray-600 transition">&larr; Kembali</a>
    <h1 class="text-2xl font-bold">Edit User</h1>
</div>

<div class="max-w-xl bg-surface border border-border rounded-lg p-6">
    <form action="{{ route('admin.users.update', $user) }}" method="POST" x-data="permissionsForm()">
        @csrf
        @method('PATCH')

        <div class="mb-4">
            <label for="name" class="block text-sm text-muted mb-1">Nama</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full bg-page border border-border rounded-md px-3 py-2 text-body focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" required>
            @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm text-muted mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full bg-page border border-border rounded-md px-3 py-2 text-body focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" required>
            @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label for="password" class="block text-sm text-muted mb-1">Password Baru (kosongkan jika tidak diubah)</label>
            <input type="password" name="password" id="password" class="w-full bg-page border border-border rounded-md px-3 py-2 text-body focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
            @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="block text-sm text-muted mb-1">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="w-full bg-page border border-border rounded-md px-3 py-2 text-body focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
        </div>

        <div class="mb-6">
            <label for="role" class="block text-sm text-muted mb-1">Role</label>
            <select name="role" id="role" x-model="role" @change="setDefaultsForRole" class="w-full bg-page border border-border rounded-md px-3 py-2 text-body focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                <option value="admin" {{ (old('role', $user->role)) === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="ketua_rt" {{ (old('role', $user->role)) === 'ketua_rt' ? 'selected' : '' }}>RT</option>
                <option value="bendahara" {{ (old('role', $user->role)) === 'bendahara' ? 'selected' : '' }}>Bendahara</option>
                <option value="sekretaris" {{ (old('role', $user->role)) === 'sekretaris' ? 'selected' : '' }}>Sekretaris</option>
            </select>
            @error('role') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-sm text-muted mb-3">Permissions / Hak Akses</label>
            <p class="text-xs text-muted mb-3">Centang menu yang bisa diakses user. Saat role dipilih, permission akan terisi otomatis.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                <template x-for="perm in permissionList" :key="perm.key">
                    <label class="flex items-center gap-2 px-3 py-2 rounded-md border border-border cursor-pointer hover:bg-page transition" :class="{'bg-primary-light border-primary': permissions.includes(perm.key)}">
                        <input type="checkbox" name="permissions[]" :value="perm.key" x-model="permissions" class="rounded border-border text-primary focus:ring-primary">
                        <span class="text-sm" x-text="perm.label"></span>
                    </label>
                </template>
            </div>
            @error('permissions') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="bg-primary text-white px-6 py-2 rounded-md font-medium hover:bg-primary-dark transition">Simpan</button>
    </form>
</div>

<script>
function permissionsForm() {
    return {
        role: '{{ old('role', $user->role) }}',
        permissions: {{ Js::from(old('permissions', $user->permissions ?? \App\Models\User::getDefaultPermissions($user->role))) }},
        permissionList: [
            { key: 'posts', label: 'Posts & Pengumuman' },
            { key: 'galleries', label: 'Gallery Foto' },
            { key: 'citizens', label: 'Data Warga' },
            { key: 'teams', label: 'Struktur Organisasi' },
            { key: 'categories', label: 'Master Kategori' },
            { key: 'finance_view', label: 'Keuangan - Lihat Transaksi' },
            { key: 'finance_manage', label: 'Keuangan - Kelola Transaksi' },
            { key: 'finance_report', label: 'Laporan & Cetak PDF' },
            { key: 'users', label: 'Manajemen User' },
            { key: 'logs', label: 'Log Aktivitas' },
        ],
        defaults: {
            admin: ['posts', 'galleries', 'citizens', 'teams', 'categories', 'finance_view', 'finance_manage', 'finance_report', 'users', 'logs'],
            ketua_rt: ['posts', 'galleries', 'citizens', 'teams', 'categories', 'finance_view', 'finance_manage', 'finance_report'],
            sekretaris: ['posts', 'galleries', 'citizens', 'teams', 'categories', 'finance_view', 'finance_report'],
            bendahara: ['citizens', 'finance_view', 'finance_manage', 'finance_report'],
        },
        setDefaultsForRole() {
            this.permissions = this.defaults[this.role] || [];
        }
    }
}
</script>
@endsection
