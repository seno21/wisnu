<footer class="bg-gradient-to-r from-[#ca2c3c] to-[#e17d3d] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid md:grid-cols-3 gap-8">
            <div>
                <h4 class="font-bold text-lg">{{ config('app.name', 'PORTAL-BERITA') }}</h4>
                <p class="text-white/70 text-sm mt-2 leading-relaxed">Portal informasi akademi sepak bola — mempermudah
                    komunikasi antara pelatih, pemain, dan orang tua melalui jadwal latihan, pengumuman, absensi, serta
                    perkembangan pemain.</p>
            </div>
            <div>
                <h4 class="font-semibold mb-3">Menu Cepat</h4>
                <ul class="space-y-2 text-sm text-white/70">
                    <li><a href="{{ url('/') }}" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="{{ url('/pengumuman') }}" class="hover:text-white transition">Post</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-3">Kontak</h4>
                <ul class="space-y-2 text-sm text-white/70">
                    <li>Gesik, Tengah Tani, Cirebon</li>
                    <li>+62 812-3456-7890</li>
                    <li>wisnu@mail.com</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="border-t border-white/20 py-6 text-center text-sm text-white/60">
        <p>Made With &hearts; By <a href="#" class="text-white bold italic">Wisnu Yanuar</a>.</p>
    </div>
</footer>
