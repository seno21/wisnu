<section>
    <header>
        <h2 class="text-lg font-medium text-body">
            Ganti Password
        </h2>
        <p class="mt-1 text-sm text-muted">
            Pastikan password baru cukup kuat dan aman.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-sm text-muted mb-1">Password Saat Ini</label>
            <input type="password" name="current_password" id="update_password_current_password" class="w-full bg-page border border-border rounded-md px-3 py-2 text-body focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" autocomplete="current-password">
            @error('current_password', 'updatePassword') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="update_password_password" class="block text-sm text-muted mb-1">Password Baru</label>
            <input type="password" name="password" id="update_password_password" class="w-full bg-page border border-border rounded-md px-3 py-2 text-body focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" autocomplete="new-password">
            @error('password', 'updatePassword') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-sm text-muted mb-1">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" id="update_password_password_confirmation" class="w-full bg-page border border-border rounded-md px-3 py-2 text-body focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" autocomplete="new-password">
            @error('password_confirmation', 'updatePassword') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-primary text-white px-6 py-2 rounded-md font-medium hover:bg-primary-dark transition">Simpan</button>
        </div>
    </form>
</section>
