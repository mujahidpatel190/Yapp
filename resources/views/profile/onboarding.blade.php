@extends('layouts.app')

@section('title', 'Choose a Username — Yapp')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6">
    <div
        x-data="onboardingForm()"
        x-init="init()"
        class="w-full max-w-md bg-white border border-slate-200 rounded-2xl p-8 space-y-6"
    >
        <div x-show="checking" class="py-8 text-center text-sm text-slate-500">
            Checking your account...
        </div>

        <div x-show="!checking" x-cloak class="space-y-6">
            <div class="flex items-center gap-4">
                <div
                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-lg font-semibold text-white"
                    x-text="avatarInitial"
                ></div>
                <div>
                    <h1 class="text-xl font-semibold tracking-tight text-slate-900">Pick your username</h1>
                    <p class="text-sm text-slate-600">This is how others will see you in chat.</p>
                </div>
            </div>

            <template x-if="error">
                <x-alert type="error">
                    <span x-text="error"></span>
                </x-alert>
            </template>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <x-input
                        id="username"
                        type="text"
                        label="Username"
                        placeholder="e.g. alex_dev"
                        x-model.trim="username"
                        required
                        minlength="3"
                        maxlength="20"
                        autocomplete="username"
                    />
                    <p class="mt-1.5 text-xs text-slate-500">
                        3–20 characters. Letters, numbers, and underscores only.
                    </p>
                </div>

                <x-button type="submit" variant="primary" class="w-full" x-bind:disabled="loading">
                    <span x-show="!loading">Continue to chat</span>
                    <span x-show="loading" x-cloak>Saving...</span>
                </x-button>
            </form>

            <div class="pt-2 text-center">
                <button
                    type="button"
                    @click="logout"
                    class="text-xs font-medium text-slate-500 hover:text-slate-700"
                >
                    Sign out and use another account
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/profile/onboarding.js') }}"></script>
@endpush
