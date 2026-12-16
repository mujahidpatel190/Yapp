@extends('layouts.app')

@section('title', 'Create Account — Yapp')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6">
    <div
        x-data="registerForm()"
        class="w-full max-w-md bg-white border border-slate-200 rounded-2xl p-8 space-y-6"
    >
        <div class="space-y-1.5">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Create your account</h1>
            <p class="text-sm text-slate-600">Sign up with your email to join the public chat.</p>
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
                placeholder="At least 8 characters"
                x-model="password"
                required
                minlength="8"
                autocomplete="new-password"
            />

            <x-input
                id="password_confirmation"
                type="password"
                label="Confirm password"
                placeholder="Re-enter your password"
                x-model="passwordConfirmation"
                required
                minlength="8"
                autocomplete="new-password"
            />

            <x-button type="submit" variant="primary" class="w-full" x-bind:disabled="loading">
                <span x-show="!loading">Create account</span>
                <span x-show="loading" x-cloak>Creating account...</span>
            </x-button>
        </form>

        <p class="text-center text-sm text-slate-600">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-700">
                Sign in
            </a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/auth/register.js') }}"></script>
@endpush
