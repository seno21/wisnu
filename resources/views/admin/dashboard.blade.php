@extends('layouts.admin', ['title' => 'Dashboard'])

@section('content')
    <div class="grid md:grid-cols-4 gap-4 mb-8">
        <div class="bg-surface border border-border rounded-lg p-5 hover:bg-page transition-all duration-200 ease-in-out">
            <div class="flex items-center justify-between mb-2">
                <p class="text-sm text-muted">Total Post</p>
                <span class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-body mt-1">{{ $totalPosts }}</p>
        </div>
    </div>
@endsection
