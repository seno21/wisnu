@extends('layouts.admin', ['title' => 'Profil'])

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-surface border border-border rounded-lg p-6">
        @include('profile.partials.update-profile-information-form')
    </div>

    <div class="bg-surface border border-border rounded-lg p-6">
        @include('profile.partials.update-password-form')
    </div>
</div>
@endsection
