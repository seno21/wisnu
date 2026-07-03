@extends('layouts.public', ['title' => 'Beranda'])

@section('content')
    {{-- ======================== HERO ======================== --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/15 via-transparent to-page/80 pointer-events-none"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-36 text-center">
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold tracking-tight leading-tight">
                Selamat Datang di <br>
                <span class="text-primary">Portal Berita Bola</span>
            </h1>
            <p class="mt-6 text-lg md:text-xl text-muted max-w-3xl mx-auto leading-relaxed">
                Portal informasi akademi sepak bola — mempermudah komunikasi antara pelatih, pemain, dan orang tua melalui
                jadwal latihan, pengumuman, absensi, serta perkembangan pemain.
            </p>
            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <a href="{{ url('/pengumuman') }}"
                    class="bg-primary text-white px-8 py-3.5 rounded-md font-semibold hover:bg-primary-dark transition shadow-lg shadow-primary/25">Lihat
                    Berita</a>
            </div>
        </div>
    </section>

    {{-- ======================== SAMBUTAN ======================== --}}
    @if ($sambutan)
        <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold">Sambutan Ketua RT</h2>
                <div class="w-20 h-1 bg-primary mx-auto mt-4 rounded-full"></div>
            </div>
            <div class="bg-surface border border-border rounded-2xl p-8 md:p-12">
                <div class="flex flex-col md:flex-row gap-8 items-center md:items-start">
                    <div
                        class="w-24 h-24 rounded-full bg-primary/10 border-2 border-primary flex items-center justify-center shrink-0">
                        <svg class="w-12 h-12 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div class="text-center md:text-left">
                        <div class="text-muted leading-relaxed text-lg max-w-3xl">
                            {!! nl2br(Str::limit(strip_tags($sambutan->content), 600)) !!}
                        </div>
                        <p class="mt-6 font-semibold text-lg">— {{ $sambutan->title }}</p>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ======================== LAYANAN ======================== --}}
    {{-- <section class="bg-page border-y border-border py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <h2 class="text-3xl md:text-4xl font-bold">Layanan Kami</h2>
            <p class="mt-3 text-muted max-w-2xl mx-auto">Berbagai layanan informasi dan pengelolaan untuk warga RT</p>
            <div class="w-20 h-1 bg-primary mx-auto mt-4 rounded-full"></div>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-surface border border-border rounded-xl p-6 text-center hover:border-primary/50 transition group">
                <div class="w-14 h-14 rounded-xl bg-primary/10 flex items-center justify-center mx-auto group-hover:bg-primary/20 transition">
                    <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
                <h3 class="mt-4 font-semibold">Informasi &amp; Pengumuman</h3>
                <p class="mt-2 text-sm text-muted">Pengumuman resmi, berita kegiatan, dan agenda RT terkini</p>
            </div>
            <div class="bg-surface border border-border rounded-xl p-6 text-center hover:border-primary/50 transition group">
                <div class="w-14 h-14 rounded-xl bg-primary/10 flex items-center justify-center mx-auto group-hover:bg-primary/20 transition">
                    <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="mt-4 font-semibold">Gallery Kegiatan</h3>
                <p class="mt-2 text-sm text-muted">Dokumentasi foto kegiatan dan acara warga RT</p>
            </div>
            <div class="bg-surface border border-border rounded-xl p-6 text-center hover:border-primary/50 transition group">
                <div class="w-14 h-14 rounded-xl bg-primary/10 flex items-center justify-center mx-auto group-hover:bg-primary/20 transition">
                    <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="mt-4 font-semibold">Keuangan RT</h3>
                <p class="mt-2 text-sm text-muted">Laporan keuangan kas RT secara transparan</p>
            </div>
            <div class="bg-surface border border-border rounded-xl p-6 text-center hover:border-primary/50 transition group">
                <div class="w-14 h-14 rounded-xl bg-primary/10 flex items-center justify-center mx-auto group-hover:bg-primary/20 transition">
                    <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="mt-4 font-semibold">Data Warga</h3>
                <p class="mt-2 text-sm text-muted">Pendataan warga RT secara digital dan terpusat</p>
            </div>
        </div>
    </div>
</section> --}}

    {{-- ======================== PENGUMUMAN & BERITA ======================== --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="flex items-center justify-between mb-12">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold">Pengumuman &amp; Berita</h2>
                <p class="mt-3 text-muted max-w-2xl">Informasi terkini berita bola</p>
                <div class="w-20 h-1 bg-primary mt-4 rounded-full"></div>
            </div>
            <a href="{{ url('/pengumuman') }}"
                class="hidden sm:inline-flex items-center gap-1 text-primary hover:text-primary-dark transition font-medium">
                Lihat semua <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        @if ($announcements->count() || $news->count())
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($announcements as $post)
                    <div
                        class="group bg-surface border border-border rounded-xl overflow-hidden hover:border-primary/50 transition relative">
                        <a href="{{ url('/pengumuman/' . $post->slug) }}" class="block">
                            <div class="h-48 bg-page overflow-hidden">
                                @if ($post->thumbnail)
                                    <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-muted">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-5">
                                <div class="flex items-center gap-3 text-xs text-muted mb-2">
                                    <span>{{ $post->published_at->format('d M Y') }}</span>
                                    <span
                                        class="px-2 py-0.5 rounded-full bg-primary/10 text-primary border border-primary/30">{{ ucfirst($post->category) }}</span>
                                </div>
                                <h3 class="font-semibold group-hover:text-primary transition line-clamp-2">
                                    {{ $post->title }}</h3>
                                <p class="mt-2 text-sm text-muted line-clamp-3 leading-relaxed">
                                    {{ strip_tags(Str::limit($post->content, 150)) }}</p>
                            </div>
                        </a>
                        <button
                            onclick="event.stopPropagation(); sharePost('{{ url('/pengumuman/' . $post->slug) }}', '{{ $post->title }}')"
                            class="absolute top-2 right-2 z-10 w-8 h-8 rounded-full bg-black/50 hover:bg-black/70 text-white flex items-center justify-center transition opacity-0 group-hover:opacity-100"
                            title="Bagikan">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                            </svg>
                        </button>
                    </div>
                @endforeach

                @foreach ($news as $post)
                    <div
                        class="group bg-surface border border-border rounded-xl overflow-hidden hover:border-primary/50 transition relative">
                        <a href="{{ url('/pengumuman/' . $post->slug) }}" class="block">
                            <div class="h-48 bg-page overflow-hidden">
                                @if ($post->thumbnail)
                                    <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-muted">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-5">
                                <div class="flex items-center gap-3 text-xs text-muted mb-2">
                                    <span>{{ $post->published_at->format('d M Y') }}</span>
                                    <span
                                        class="px-2 py-0.5 rounded-full bg-primary/10 text-primary border border-primary/30">{{ ucfirst($post->category) }}</span>
                                </div>
                                <h3 class="font-semibold group-hover:text-primary transition line-clamp-2">
                                    {{ $post->title }}</h3>
                                <p class="mt-2 text-sm text-muted line-clamp-3 leading-relaxed">
                                    {{ strip_tags(Str::limit($post->content, 150)) }}</p>
                            </div>
                        </a>
                        <button
                            onclick="event.stopPropagation(); sharePost('{{ url('/pengumuman/' . $post->slug) }}', '{{ $post->title }}')"
                            class="absolute top-2 right-2 z-10 w-8 h-8 rounded-full bg-black/50 hover:bg-black/70 text-white flex items-center justify-center transition opacity-0 group-hover:opacity-100"
                            title="Bagikan">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                            </svg>
                        </button>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16 text-muted">
                <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
                <p class="text-lg">Belum ada pengumuman atau berita.</p>
            </div>
        @endif

        <div class="text-center mt-8 sm:hidden">
            <a href="{{ url('/pengumuman') }}"
                class="inline-flex items-center gap-1 text-primary hover:text-primary-dark transition font-medium">
                Lihat semua <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </section>

    {{-- ======================== GALLERY ======================== --}}
    @if ($galleries->count())
        {{-- <section class="bg-page border-y border-border py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-12">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold">Gallery Kegiatan</h2>
                <div class="w-20 h-1 bg-primary mt-4 rounded-full"></div>
            </div>
            <a href="{{ url('/gallery') }}" class="hidden sm:inline-flex items-center gap-1 text-primary hover:text-primary-dark transition font-medium">
                Lihat semua <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
        <div id="home-gallery-grid" class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach ($galleries as $gallery)
            <button type="button"
                class="home-gallery-item group relative bg-surface border border-border rounded-xl overflow-hidden hover:border-primary/50 transition text-left w-full aspect-[4/3] cursor-pointer"
                data-src="{{ str_starts_with($gallery->image, 'http') ? $gallery->image : asset('storage/' . $gallery->image) }}"
                data-title="{{ $gallery->title }}">
                <img src="{{ str_starts_with($gallery->image, 'http') ? $gallery->image : asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}"
                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                    loading="lazy">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                <div class="absolute bottom-0 left-0 right-0 p-3 translate-y-2 group-hover:translate-y-0 transition duration-300 opacity-0 group-hover:opacity-100">
                    <p class="text-white font-medium text-sm truncate">{{ $gallery->title }}</p>
                    @if ($gallery->category)
                        <p class="text-white/70 text-xs mt-0.5">{{ $gallery->category }}</p>
                    @endif
                </div>
            </button>
            @endforeach
        </div>
        <div class="text-center mt-8 sm:hidden">
            <a href="{{ url('/gallery') }}" class="inline-flex items-center gap-1 text-primary hover:text-primary-dark transition font-medium">
                Lihat semua <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</section> --}}

        {{-- Home Gallery Lightbox --}}
        <div id="home-lightbox" class="fixed inset-0 z-50 bg-black/95 hidden items-center justify-center" role="dialog">
            <button id="home-lightbox-close"
                class="absolute top-4 right-4 z-20 w-10 h-10 flex items-center justify-center rounded-full bg-black/50 text-white hover:bg-black/70 transition text-2xl">&times;</button>
            <button id="home-lightbox-prev"
                class="absolute left-2 md:left-6 top-1/2 -translate-y-1/2 z-20 w-12 h-12 flex items-center justify-center rounded-full bg-black/50 text-white hover:bg-black/70 transition text-3xl">&lsaquo;</button>
            <button id="home-lightbox-next"
                class="absolute right-2 md:right-6 top-1/2 -translate-y-1/2 z-20 w-12 h-12 flex items-center justify-center rounded-full bg-black/50 text-white hover:bg-black/70 transition text-3xl">&rsaquo;</button>
            <div class="relative flex flex-col items-center max-w-[90vw] max-h-[90vh]">
                <img id="home-lightbox-img" class="max-w-full max-h-[80vh] object-contain rounded-lg" src=""
                    alt="">
                <div id="home-lightbox-info" class="mt-4 text-center">
                    <p id="home-lightbox-title" class="text-white text-lg font-medium"></p>
                    <p id="home-lightbox-counter" class="text-white/50 text-sm mt-1"></p>
                </div>
            </div>
        </div>

        <script>
            (function() {
                const items = Array.from(document.querySelectorAll('.home-gallery-item'));
                if (!items.length) return;
                const lb = document.getElementById('home-lightbox');
                const lbImg = document.getElementById('home-lightbox-img');
                const lbTitle = document.getElementById('home-lightbox-title');
                const lbCounter = document.getElementById('home-lightbox-counter');
                const lbClose = document.getElementById('home-lightbox-close');
                const lbPrev = document.getElementById('home-lightbox-prev');
                const lbNext = document.getElementById('home-lightbox-next');
                let currentIndex = 0;

                function open(index) {
                    if (!items.length) return;
                    currentIndex = Math.max(0, Math.min(index, items.length - 1));
                    const item = items[currentIndex];
                    lbImg.src = item.dataset.src;
                    lbTitle.textContent = item.dataset.title;
                    lbCounter.textContent = (currentIndex + 1) + ' dari ' + items.length;
                    lb.classList.remove('hidden');
                    lb.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                }

                function close() {
                    lb.classList.add('hidden');
                    lb.classList.remove('flex');
                    document.body.style.overflow = '';
                }

                function prev() {
                    if (!items.length) return;
                    currentIndex = (currentIndex - 1 + items.length) % items.length;
                    const item = items[currentIndex];
                    lbImg.src = item.dataset.src;
                    lbTitle.textContent = item.dataset.title;
                    lbCounter.textContent = (currentIndex + 1) + ' dari ' + items.length;
                }

                function next() {
                    if (!items.length) return;
                    currentIndex = (currentIndex + 1) % items.length;
                    const item = items[currentIndex];
                    lbImg.src = item.dataset.src;
                    lbTitle.textContent = item.dataset.title;
                    lbCounter.textContent = (currentIndex + 1) + ' dari ' + items.length;
                }

                items.forEach((item, i) => item.addEventListener('click', () => open(i)));

                lbClose.addEventListener('click', close);
                lbPrev.addEventListener('click', prev);
                lbNext.addEventListener('click', next);
                lb.addEventListener('click', (e) => {
                    if (e.target === lb) close();
                });

                document.addEventListener('keydown', (e) => {
                    if (!lb.classList.contains('hidden')) {
                        if (e.key === 'Escape') close();
                        if (e.key === 'ArrowLeft') prev();
                        if (e.key === 'ArrowRight') next();
                    }
                });

                let touchStartX = 0;
                lb.addEventListener('touchstart', e => touchStartX = e.changedTouches[0].screenX);
                lb.addEventListener('touchend', e => {
                    const diff = touchStartX - e.changedTouches[0].screenX;
                    if (Math.abs(diff) > 50) diff > 0 ? next() : prev();
                });
            })();
        </script>
    @endif

    {{-- ======================== STATISTIK ======================== --}}
    {{-- <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center mb-14">
            <h2 class="text-3xl md:text-4xl font-bold">RT {{ config('app.name', 'PORTAL-BERITA') }} dalam Angka</h2>
            <div class="w-20 h-1 bg-primary mx-auto mt-4 rounded-full"></div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-surface border border-border rounded-xl p-6 text-center">
                <p class="text-3xl md:text-4xl font-bold text-primary">{{ short_number($totalCitizens) }}</p>
                <p class="text-sm text-muted mt-1">Warga Aktif</p>
            </div>
            <div class="bg-surface border border-border rounded-xl p-6 text-center">
                <p class="text-3xl md:text-4xl font-bold text-primary">
                    {{ short_number($announcements->count() + $news->count()) }}</p>
                <p class="text-sm text-muted mt-1">Total Post</p>
            </div>
            <div class="bg-surface border border-border rounded-xl p-6 text-center">
                <p class="text-3xl md:text-4xl font-bold text-primary">{{ short_number($galleries->count()) }}</p>
                <p class="text-sm text-muted mt-1">Foto Gallery</p>
            </div>
            <div class="bg-surface border border-border rounded-xl p-6 text-center">
                <p class="text-3xl md:text-4xl font-bold text-primary">Rp{{ short_number($saldo) }}</p>
                <p class="text-sm text-muted mt-1">Saldo Kas</p>
            </div>
        </div>
    </section> --}}

    {{-- ======================== AGENDA ======================== --}}
    @if ($agenda->count())
        <section class="bg-page border-y border-border py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold">Agenda Mendatang</h2>
                    <div class="w-20 h-1 bg-primary mx-auto mt-4 rounded-full"></div>
                </div>
                <div class="max-w-3xl mx-auto space-y-4">
                    @foreach ($agenda as $post)
                        <div class="bg-surface border border-border rounded-xl p-5 flex items-center gap-5">
                            <div
                                class="hidden sm:flex flex-col items-center justify-center w-16 h-16 rounded-xl bg-primary/10 border border-primary/30 shrink-0">
                                <span class="text-lg font-bold text-primary">{{ $post->published_at->format('d') }}</span>
                                <span class="text-xs text-muted -mt-1">{{ $post->published_at->format('M') }}</span>
                            </div>
                            <div>
                                <p class="sm:hidden text-xs text-muted mb-1">{{ $post->published_at->format('d M Y') }}
                                </p>
                                <h3 class="font-semibold">{{ $post->title }}</h3>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ======================== KONTAK ======================== --}}
    {{-- <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold">Hubungi Kami</h2>
            <p class="mt-3 text-muted max-w-xl mx-auto">Punya saran, kritik, atau ingin bertanya? Hubungi kami melalui
                kontak di bawah</p>
            <div class="w-20 h-1 bg-primary mx-auto mt-4 rounded-full"></div>
        </div>
        <div class="max-w-4xl mx-auto bg-surface border border-border rounded-2xl p-8 md:p-10">
            <div class="grid sm:grid-cols-3 gap-6 md:gap-8">
                <div class="flex flex-col items-center text-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-muted">Telepon</p>
                        <p class="font-semibold">+62 812-3456-7890</p>
                    </div>
                </div>
                <div class="flex flex-col items-center text-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-muted">Email</p>
                        <p class="font-semibold">rt@example.com</p>
                    </div>
                </div>
                <div class="flex flex-col items-center text-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-muted">Alamat</p>
                        <p class="font-semibold">Jl. Contoh No. 123, RT 001/RW 001</p>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    <div id="share-modal" class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center"
        onclick="closeShareModal()">
        <div class="absolute inset-0 bg-black/50"></div>
        <div onclick="event.stopPropagation()"
            class="relative bg-surface border border-border rounded-t-2xl sm:rounded-2xl p-6 w-full sm:max-w-sm mx-4 shadow-xl">
            <div class="text-center mb-4">
                <p class="font-semibold">Bagikan ke</p>
            </div>
            <div class="flex justify-center gap-6">
                <button onclick="shareTo('facebook')" class="flex flex-col items-center gap-1.5 group">
                    <div
                        class="w-12 h-12 rounded-full bg-[#1877F2] flex items-center justify-center group-hover:scale-110 transition">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                        </svg>
                    </div>
                    <span class="text-xs text-muted">Facebook</span>
                </button>
                <button onclick="shareTo('twitter')" class="flex flex-col items-center gap-1.5 group">
                    <div
                        class="w-12 h-12 rounded-full bg-[#000] flex items-center justify-center group-hover:scale-110 transition">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                        </svg>
                    </div>
                    <span class="text-xs text-muted">X</span>
                </button>
                <button onclick="shareTo('whatsapp')" class="flex flex-col items-center gap-1.5 group">
                    <div
                        class="w-12 h-12 rounded-full bg-[#25D366] flex items-center justify-center group-hover:scale-110 transition">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                        </svg>
                    </div>
                    <span class="text-xs text-muted">WhatsApp</span>
                </button>
                <button onclick="shareTo('copy')" class="flex flex-col items-center gap-1.5 group">
                    <div
                        class="w-12 h-12 rounded-full bg-surface border border-border flex items-center justify-center group-hover:scale-110 transition">
                        <svg class="w-5 h-5 text-body" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                        </svg>
                    </div>
                    <span class="text-xs text-muted">Salin</span>
                </button>
            </div>
            <button onclick="closeShareModal()"
                class="mt-5 w-full py-2 rounded-lg border border-border text-sm text-muted hover:bg-page transition">Tutup</button>
        </div>
    </div>

    <script>
        let shareUrl = '';
        let shareTitle = '';

        function sharePost(url, title) {
            shareUrl = url;
            shareTitle = title;
            if (navigator.share) {
                navigator.share({
                    title: title,
                    url: url
                }).catch(() => {});
            } else {
                document.getElementById('share-modal').classList.remove('hidden');
                document.getElementById('share-modal').classList.add('flex');
            }
        }

        function closeShareModal() {
            document.getElementById('share-modal').classList.add('hidden');
            document.getElementById('share-modal').classList.remove('flex');
        }

        function shareTo(platform) {
            const encodedUrl = encodeURIComponent(shareUrl);
            const encodedTitle = encodeURIComponent(shareTitle);
            let href;
            switch (platform) {
                case 'facebook':
                    href = 'https://www.facebook.com/sharer/sharer.php?u=' + encodedUrl;
                    break;
                case 'twitter':
                    href = 'https://twitter.com/intent/tweet?text=' + encodedTitle + '&url=' + encodedUrl;
                    break;
                case 'whatsapp':
                    href = 'https://wa.me/?text=' + encodedTitle + '%20' + encodedUrl;
                    break;
                case 'copy':
                    navigator.clipboard.writeText(shareUrl).then(() => {
                        closeShareModal();
                        notyf.success('Tautan disalin!');
                    }).catch(() => {
                        notyf.error('Gagal menyalin tautan');
                    });
                    return;
            }
            if (href) {
                window.open(href, '_blank', 'noopener,noreferrer,width=600,height=500');
            }
            closeShareModal();
        }
    </script>
@endsection
