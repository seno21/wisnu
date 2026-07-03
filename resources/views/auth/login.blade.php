<x-guest-layout title="Login">
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="space-y-5">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 text-gray-900 placeholder-gray-400 focus:border-[#ca2c3c] focus:ring-2 focus:ring-[#ca2c3c]/20 focus:outline-none transition"
                    placeholder="masukkan email">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 text-gray-900 placeholder-gray-400 focus:border-[#ca2c3c] focus:ring-2 focus:ring-[#ca2c3c]/20 focus:outline-none transition"
                    placeholder="masukkan password">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between">
                <label for="remember_me" class="flex items-center gap-2 cursor-pointer">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#ca2c3c] focus:ring-[#ca2c3c] focus:ring-offset-0" name="remember">
                    <span class="text-sm text-gray-600">Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-[#ca2c3c] hover:text-[#a32030] font-medium transition" href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>

            <button type="submit"
                class="w-full py-3 rounded-lg font-semibold text-white bg-gradient-to-r from-[#ca2c3c] to-[#e17d3d] hover:from-[#a32030] hover:to-[#c96a2e] transition shadow-lg shadow-[#ca2c3c]/25">
                Masuk
            </button>
        </div>
    </form>
</x-guest-layout>