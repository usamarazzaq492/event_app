@extends('layouts.redesign')

@section('title', 'Account & Data Deletion — EventGo')
@section('meta_description', 'How to permanently delete your EventGo account and personal data on web, iOS, and Android.')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-8">
    <div class="space-y-2 border-b border-[var(--eg-border)] pb-6">
        <x-badge variant="danger">Data &amp; Privacy</x-badge>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[var(--eg-text)]">Account &amp; Data Deletion</h1>
        <p class="text-sm text-[var(--eg-text-secondary)]">
            You are in full control of your data. You can permanently delete your account directly from the website or the EventGo mobile app at any time.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <x-card class="space-y-3">
            <h2 class="text-base font-bold text-[var(--eg-text)]">Delete on Website</h2>
            <ol class="list-decimal list-inside space-y-2 text-sm text-[var(--eg-text-secondary)]">
                <li>Sign in to your account at <strong>eventgo-live.com</strong>.</li>
                <li>Open <strong>My Account (Profile)</strong>.</li>
                <li>Scroll to <strong>Account Settings &rarr; Delete Account</strong>.</li>
                <li>Confirm your request to permanently remove your account.</li>
            </ol>
        </x-card>

        <x-card class="space-y-3">
            <h2 class="text-base font-bold text-[var(--eg-text)]">Delete in Mobile App (iOS &amp; Android)</h2>
            <ol class="list-decimal list-inside space-y-2 text-sm text-[var(--eg-text-secondary)]">
                <li>Open the <strong>EventGo</strong> app and sign in.</li>
                <li>Tap the <strong>Profile</strong> tab in the bottom bar.</li>
                <li>Open <strong>Settings &rarr; Delete Account</strong>.</li>
                <li>Confirm deletion — all active tokens are revoked immediately.</li>
            </ol>
        </x-card>
    </div>

    <x-card class="space-y-4 text-sm text-[var(--eg-text-secondary)]">
        <h2 class="text-base font-bold text-[var(--eg-text)]">What happens when you delete your account?</h2>
        <ul class="space-y-2">
            <li><strong class="text-[var(--eg-text)]">Deleted immediately:</strong> Your profile details (name, email, phone, bio, avatar), saved events, follows, and all active web &amp; mobile sessions.</li>
            <li><strong class="text-[var(--eg-text)]">Retained only when legally required:</strong> Anonymized payment and invoice records may be retained for up to 30 days in backups or as required by financial and tax regulations.</li>
        </ul>

        <div class="pt-4 border-t border-[var(--eg-border)] flex flex-wrap gap-3">
            @auth
                <x-button href="{{ route('profile') }}" variant="danger" size="sm">Go to Profile Settings</x-button>
            @else
                <x-button href="{{ route('login') }}" variant="primary" size="sm">Sign In to Delete Account</x-button>
            @endauth
            <x-button href="{{ route('contact') }}" variant="secondary" size="sm">Need Help? Contact Support</x-button>
        </div>
    </x-card>
</div>
@endsection
