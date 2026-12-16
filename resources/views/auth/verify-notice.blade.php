@extends('layouts.app')

@section('title', 'Verify Your Email — Yapp')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6">
    <div
        x-data="{ email: new URLSearchParams(window.location.search).get('email') || '' }"
        class="w-full max-w-md bg-white border border-slate-200 rounded-2xl p-8 space-y-6 text-center"
    >
        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-50 text-indigo-600">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
            </svg>
        </div>

        <div class="space-y-2">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Check your email</h1>
            <p class="text-sm text-slate-600">
                We sent a verification link
                <span x-show="email" x-cloak>to <strong class="text-slate-900" x-text="email"></strong></span>.
                Click the link in your inbox (or spam folder) to activate your account.
            </p>
        </div>

        <a
            href="{{ route('login') }}"
            class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700 transition-colors"
        >
            Back to sign in
        </a>
    </div>
</div>
@endsection
