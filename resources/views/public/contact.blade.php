@extends('layouts.public', ['title' => 'Kontak'])

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold mb-8">Kontak</h1>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-surface border border-border rounded-lg p-6 space-y-4">
            <div>
                <p class="text-sm text-muted">Ketua RT</p>
                <p class="font-medium">Bapak RT</p>
            </div>
            <div>
                <p class="text-sm text-muted">Nomor HP</p>
                <p class="font-medium">+62 812-3456-7890</p>
            </div>
            <div>
                <p class="text-sm text-muted">Alamat</p>
                <p class="font-medium">Jl. Contoh No. 123, RT 001/ RW 001, Kelurahan Contoh, Kecamatan Contoh</p>
            </div>
            <div>
                <p class="text-sm text-muted">Email</p>
                <p class="font-medium">rt@example.com</p>
            </div>
        </div>

        <div class="bg-surface border border-border rounded-lg overflow-hidden h-64">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.0!2d106.8!3d-6.2!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTInMDAuMCJTIDEwNsKwNDgnMDAuMCJF!5e0!3m2!1sid!2sid!4v1" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</section>
@endsection
