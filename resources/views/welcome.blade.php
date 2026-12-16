@extends('layouts.app')

@section('title', 'Yapp — Public Chat')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white border border-slate-200 rounded-2xl p-8 space-y-6">
        <div class="space-y-2">
            <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">
                Phase 4 Ready
            </span>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Yapp</h1>
            <p class="text-sm text-slate-600">
                Your Core layout, Blade components, Supabase JS client, and Bearer token middleware are all wired up without npm or Vite.
            </p>
        </div>

        <x-alert type="info">
            Tailwind CSS, Inter font, Alpine.js, and Supabase JS are loaded cleanly via CDN.
        </x-alert>

        <div class="flex items-center gap-3 pt-2">
            <x-button variant="primary" class="w-full" onclick="alert('Phase 5 will wire up /login and /register!')">
                Ready for Phase 5 (Auth)
            </x-button>
        </div>
    </div>
</div>
@endsection
