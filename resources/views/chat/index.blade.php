@extends('layouts.app')

@section('title', 'Chat — Yapp')

@section('content')
<div
    x-data="chatApp()"
    x-init="init()"
    class="h-screen w-screen overflow-hidden bg-slate-50 flex"
>
    <!-- Full-screen loading / error state -->
    <template x-if="initializing">
        <div class="flex-1 flex items-center justify-center p-6">
            <div class="text-center space-y-2">
                <div class="mx-auto h-8 w-8 animate-spin rounded-full border-2 border-slate-200 border-t-indigo-600"></div>
                <p class="text-sm text-slate-500">Loading chat...</p>
            </div>
        </div>
    </template>

    <template x-if="!initializing && initError">
        <div class="flex-1 flex items-center justify-center p-6">
            <div class="w-full max-w-md bg-white border border-slate-200 rounded-2xl p-6 space-y-4">
                <x-alert type="error">
                    <span x-text="initError"></span>
                </x-alert>
                <x-button variant="secondary" class="w-full" @click="window.location.reload()">
                    Reload page
                </x-button>
            </div>
        </div>
    </template>

    <!-- Main Chat App -->
    <template x-if="!initializing && !initError">
        <div class="flex-1 flex min-w-0 h-full relative">
            <!-- Mobile sidebar backdrop -->
            <div
                x-show="mobileMenuOpen"
                x-cloak
                @click="mobileMenuOpen = false"
                class="fixed inset-0 z-20 bg-slate-900/30 md:hidden"
            ></div>

            <!-- Left Sidebar -->
            <aside
                :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
                class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-slate-200 flex flex-col transition-transform duration-200 md:static md:z-auto"
            >
                <!-- Brand -->
                <div class="h-14 px-5 border-b border-slate-200 flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-600 text-xs font-bold text-white">
                            Y
                        </span>
                        <span class="text-base font-semibold tracking-tight text-slate-900">Yapp</span>
                    </div>
                    <button
                        type="button"
                        @click="mobileMenuOpen = false"
                        class="rounded-md p-1 text-slate-400 hover:text-slate-600 md:hidden"
                        aria-label="Close menu"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Room List -->
                <div class="flex-1 overflow-y-auto p-3 space-y-1">
                    <p class="px-2.5 py-1.5 text-xs font-medium uppercase tracking-wider text-slate-400">
                        Rooms
                    </p>
                    <template x-for="room in rooms" :key="room.id">
                        <div
                            :class="activeRoom && activeRoom.id === room.id
                                ? 'bg-indigo-50 text-indigo-700 font-medium'
                                : 'text-slate-600 hover:bg-slate-100'"
                            class="flex items-center gap-2 rounded-lg px-2.5 py-2 text-sm"
                        >
                            <span class="text-indigo-500">#</span>
                            <span x-text="room.name" class="truncate"></span>
                        </div>
                    </template>
                </div>

                <!-- Current User + Logout -->
                <div class="p-3 border-t border-slate-200 flex items-center justify-between gap-2 shrink-0">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-semibold text-white"
                            :style="`background-color: ${profile?.avatar_color || '#4F46E5'}`"
                            x-text="initial(profile?.username)"
                        ></div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-slate-900 truncate" x-text="profile?.username"></p>
                            <p class="text-xs text-slate-500">Signed in</p>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="logout"
                        class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 shrink-0"
                    >
                        Log out
                    </button>
                </div>
            </aside>

            <!-- Main Chat Area -->
            <main class="flex-1 flex flex-col min-w-0 bg-white">
                <!-- Room Header -->
                <header class="h-14 px-4 sm:px-6 border-b border-slate-200 flex items-center justify-between gap-3 shrink-0">
                    <div class="flex items-center gap-3 min-w-0">
                        <button
                            type="button"
                            @click="mobileMenuOpen = true"
                            class="rounded-lg border border-slate-200 p-1.5 text-slate-600 hover:bg-slate-50 md:hidden"
                            aria-label="Open menu"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5">
                                <span class="text-slate-400 font-medium">#</span>
                                <h1 class="text-base font-semibold text-slate-900 truncate" x-text="activeRoom?.name"></h1>
                            </div>
                            <p
                                x-show="activeRoom?.description"
                                class="text-xs text-slate-500 truncate hidden sm:block"
                                x-text="activeRoom?.description"
                            ></p>
                        </div>
                    </div>

                    <!-- Realtime Connection Indicator -->
                    <div class="flex items-center gap-1.5 text-xs text-slate-500 shrink-0">
                        <span
                            class="h-2 w-2 rounded-full"
                            :class="{
                                'bg-emerald-500': realtimeStatus === 'connected',
                                'bg-amber-400': realtimeStatus === 'connecting',
                                'bg-red-500': realtimeStatus === 'error',
                            }"
                        ></span>
                        <span
                            x-text="realtimeStatus === 'connected' ? 'Live' : (realtimeStatus === 'error' ? 'Reconnecting' : 'Connecting...')"
                        ></span>
                    </div>
                </header>

                <!-- Scrollable Message List -->
                <div
                    x-ref="messageScroll"
                    @scroll="onScroll"
                    class="flex-1 overflow-y-auto px-4 sm:px-6 py-5 space-y-1 relative"
                >
                    <!-- Load Older Messages Button -->
                    <div x-show="hasMore" x-cloak class="flex justify-center pb-4">
                        <button
                            type="button"
                            @click="loadOlderMessages"
                            :disabled="loadingOlder"
                            class="rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50 disabled:opacity-50"
                        >
                            <span x-show="!loadingOlder">Load older messages</span>
                            <span x-show="loadingOlder" x-cloak>Loading...</span>
                        </button>
                    </div>

                    <!-- Loading Initial Messages -->
                    <div x-show="loadingMessages" class="py-12 text-center text-sm text-slate-400">
                        Loading messages...
                    </div>

                    <!-- Empty State -->
                    <div
                        x-show="!loadingMessages && messages.length === 0"
                        x-cloak
                        class="py-16 text-center space-y-1.5"
                    >
                        <p class="text-sm font-medium text-slate-700">No messages yet</p>
                        <p class="text-xs text-slate-500">Be the first to say hello in #<span x-text="activeRoom?.name"></span>.</p>
                    </div>

                    <!-- Messages -->
                    <template x-for="(msg, index) in messages" :key="msg.id">
                        <div :class="isGrouped(index) ? 'pt-0.5' : 'pt-4 first:pt-0'">
                            <!-- First message in a consecutive user group -->
                            <template x-if="!isGrouped(index)">
                                <div class="flex items-start gap-3">
                                    <div
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-semibold text-white mt-0.5"
                                        :style="`background-color: ${msg.avatar_color}`"
                                        x-text="initial(msg.username)"
                                    ></div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-baseline gap-2">
                                            <span class="text-sm font-semibold text-slate-900" x-text="msg.username"></span>
                                            <span class="text-xs text-slate-400" x-text="formatTime(msg.created_at)"></span>
                                        </div>
                                        <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-wrap break-words" x-text="msg.text"></p>
                                    </div>
                                </div>
                            </template>

                            <!-- Consecutive message from the same user -->
                            <template x-if="isGrouped(index)">
                                <div class="pl-12">
                                    <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-wrap break-words" x-text="msg.text"></p>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                <!-- Floating New Messages Pill (when scrolled up) -->
                <div
                    x-show="showNewMessagesBadge"
                    x-cloak
                    class="flex justify-center pb-2"
                >
                    <button
                        type="button"
                        @click="scrollToBottom"
                        class="rounded-full bg-indigo-600 px-3.5 py-1 text-xs font-medium text-white hover:bg-indigo-700"
                    >
                        New messages ↓
                    </button>
                </div>

                <!-- Message Input Pinned at Bottom -->
                <div class="border-t border-slate-200 bg-white px-4 sm:px-6 py-3.5 shrink-0">
                    <form @submit.prevent="sendMessage" class="flex items-center gap-2.5">
                        <input
                            x-ref="messageInput"
                            type="text"
                            x-model="draft"
                            @input="sendError = ''"
                            maxlength="500"
                            :placeholder="`Message #${activeRoom?.name || 'General'}...`"
                            :disabled="sending"
                            class="flex-1 rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 disabled:opacity-50"
                        >
                        <x-button
                            type="submit"
                            variant="primary"
                            x-bind:disabled="sending || draft.trim().length === 0"
                        >
                            <span x-show="!sending">Send</span>
                            <span x-show="sending" x-cloak>Sending...</span>
                        </x-button>
                    </form>

                    <div class="mt-1.5 flex items-center justify-between gap-2 min-h-[1rem]">
                        <p class="text-xs text-red-600" x-show="sendError" x-text="sendError" x-cloak></p>
                        <p
                            class="ml-auto text-xs"
                            :class="draft.length >= 450 ? 'text-amber-600 font-medium' : 'text-slate-400'"
                            x-text="`${draft.length} / 500`"
                        ></p>
                    </div>
                </div>
            </main>
        </div>
    </template>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/chat/messageList.js') }}"></script>
    <script src="{{ asset('js/chat/chat.js') }}"></script>
@endpush
