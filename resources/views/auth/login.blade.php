@extends('layouts.app')

@section('title', 'Sign In — Yapp')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6">
    <div
        x-data="loginForm()"
        x-init="checkExistingSession()"
        class="w-full max-w-md bg-white border border-slate-200 rounded-2xl p-8 space-y-6"
    >
        <div class="space-y-1.5">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Sign in to Yapp</h1>
            <p class="text-sm text-slate-600">Welcome back. Enter your email and password.</p>
        </div>

        <template x-if="error">
            <x-alert type="error">
                <span x-text="error"></span>
            </x-alert>
        </template>

        <form @submit.prevent="submit" class="space-y-4">
            <x-input
                id="email"
                type="email"
                label="Email address"
                placeholder="you@example.com"
                x-model.trim="email"
                required
                autocomplete="email"
            />

            <x-input
                id="password"
                type="password"
                label="Password"
                placeholder="Your password"
                x-model="password"
                required
                autocomplete="current-password"
            />

            <x-button type="submit" variant="primary" class="w-full" x-bind:disabled="loading">
                <span x-show="!loading">Sign in</span>
                <span x-show="loading" x-cloak>Signing in...</span>
            </x-button>
        </form>

        <p class="text-center text-sm text-slate-600">
            New to Yapp?
            <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-700">
                Create an account
            </a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/auth/login.js') }}"></script>
@endpush
