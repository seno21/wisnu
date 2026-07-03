<section>
    <header>
        <h2 class="text-lg font-medium text-body">
            Informasi Profil
        </h2>
        <p class="mt-1 text-sm text-muted">
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-sm text-muted mb-1">Nama</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full bg-page border border-border rounded-md px-3 py-2 text-body focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" required autofocus autocomplete="name">
            @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm text-muted mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full bg-page border border-border rounded-md px-3 py-2 text-body focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" required autocomplete="username">
            @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-primary text-white px-6 py-2 rounded-md font-medium hover:bg-primary-dark transition">Simpan</button>
        </div>
    </form>
</section>
