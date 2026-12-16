function chatApp() {
    return {
        initializing: true,
        initError: '',
        mobileMenuOpen: false,

        profile: null,
        rooms: [],
        activeRoom: null,

        messages: [],
        hasMore: false,
        loadingMessages: false,
        loadingOlder: false,

        draft: '',
        sending: false,
        sendError: '',

        realtimeStatus: 'connecting',
        realtimeChannel: null,
        showNewMessagesBadge: false,

        async init() {
            if (!window.supabaseClient) {
                this.initError = 'Supabase is not configured. Check your .env file.';
                this.initializing = false;
                return;
            }

            // 1. Protect /chat: redirect to /login if there is no active session
            const { data: { session } } = await window.supabaseClient.auth.getSession();
            if (!session) {
                window.location.href = '/login';
                return;
            }

            try {
                // 2. Ensure the user has completed profile onboarding
                const profileRes = await window.apiFetch('/api/profile');
                if (!profileRes.profile) {
                    window.location.href = '/onboarding';
                    return;
                }
                this.profile = profileRes.profile;
                window.MessageListHelper.rememberColor(this.profile.id, this.profile.avatar_color);

                // 3. Load rooms and select General (or first room)
                const roomsRes = await window.apiFetch('/api/rooms');
                this.rooms = roomsRes.rooms || [];

                if (this.rooms.length === 0) {
                    this.initError = 'No chat rooms found. Run: php artisan db:seed --class=RoomSeeder';
                    this.initializing = false;
                    return;
                }

                const general = this.rooms.find((r) => r.name.toLowerCase() === 'general') || this.rooms[0];
                this.activeRoom = general;
                this.initializing = false;

                // 4. Load initial message history, then subscribe to realtime inserts
                await this.loadLatestMessages();
                this.subscribeToRoom(this.activeRoom.id);

                window.addEventListener('beforeunload', () => this.unsubscribeRealtime());
            } catch (err) {
                this.initError = err.message || 'Could not load chat. Please refresh the page.';
                this.initializing = false;
            }
        },

        async loadLatestMessages() {
            if (!this.activeRoom) return;
            this.loadingMessages = true;

            try {
                const res = await window.apiFetch(`/api/rooms/${this.activeRoom.id}/messages?limit=30`);
                this.messages = window.MessageListHelper.mergeUnique([], res.messages || []);
                this.hasMore = Boolean(res.has_more);
                this.$nextTick(() => this.scrollToBottom());
            } catch (err) {
                this.sendError = err.message || 'Failed to load messages.';
            } finally {
                this.loadingMessages = false;
            }
        },

        async loadOlderMessages() {
            if (!this.activeRoom || !this.hasMore || this.loadingOlder || this.messages.length === 0) {
                return;
            }

            this.loadingOlder = true;
            const oldestId = this.messages[0].id;
            const container = this.$refs.messageScroll;
            const previousHeight = container ? container.scrollHeight : 0;

            try {
                const res = await window.apiFetch(
                    `/api/rooms/${this.activeRoom.id}/messages?before=${oldestId}&limit=30`
                );
                this.messages = window.MessageListHelper.mergeUnique(this.messages, res.messages || []);
                this.hasMore = Boolean(res.has_more);

                // Preserve scroll position so the screen doesn't jump to the top
                this.$nextTick(() => {
                    if (container) {
                        const newHeight = container.scrollHeight;
                        container.scrollTop = newHeight - previousHeight;
                    }
                });
            } catch (err) {
                this.sendError = err.message || 'Could not load older messages.';
            } finally {
                this.loadingOlder = false;
            }
        },

        subscribeToRoom(roomId) {
            this.unsubscribeRealtime();
            this.realtimeStatus = 'connecting';

            this.realtimeChannel = window.supabaseClient
                .channel(`room-messages-${roomId}`)
                .on(
                    'postgres_changes',
                    {
                        event: 'INSERT',
                        schema: 'public',
                        table: 'messages',
                        filter: `room_id=eq.${roomId}`,
                    },
                    (payload) => {
                        if (!payload || !payload.new) return;
                        this.appendIncomingMessage(payload.new);
                    }
                )
                .subscribe((status) => {
                    if (status === 'SUBSCRIBED') {
                        this.realtimeStatus = 'connected';
                    } else if (status === 'CHANNEL_ERROR' || status === 'TIMED_OUT') {
                        this.realtimeStatus = 'error';
                    }
                });
        },

        unsubscribeRealtime() {
            if (this.realtimeChannel && window.supabaseClient) {
                window.supabaseClient.removeChannel(this.realtimeChannel);
                this.realtimeChannel = null;
            }
        },

        appendIncomingMessage(rawMessage) {
            const wasNearBottom = this.isNearBottom();
            const beforeCount = this.messages.length;

            // De-duplicate by id so sender doesn't see their message twice
            this.messages = window.MessageListHelper.mergeUnique(this.messages, [rawMessage]);

            if (this.messages.length > beforeCount) {
                this.$nextTick(() => {
                    if (wasNearBottom || (this.profile && String(rawMessage.user_id) === String(this.profile.id))) {
                        this.scrollToBottom();
                        this.showNewMessagesBadge = false;
                    } else {
                        this.showNewMessagesBadge = true;
                    }
                });
            }
        },

        async sendMessage() {
            this.sendError = '';
            const trimmed = this.draft.trim();

            if (!trimmed) {
                this.sendError = 'Message cannot be empty.';
                return;
            }

            if (trimmed.length > 500) {
                this.sendError = 'Message cannot be longer than 500 characters.';
                return;
            }

            if (!this.activeRoom || this.sending) return;

            this.sending = true;

            try {
                const res = await window.apiFetch(`/api/rooms/${this.activeRoom.id}/messages`, {
                    method: 'POST',
                    body: JSON.stringify({ text: trimmed }),
                });

                this.draft = '';
                if (res.message) {
                    this.appendIncomingMessage(res.message);
                }
            } catch (err) {
                const firstValidationError = err.payload?.errors?.text?.[0];
                this.sendError = firstValidationError || err.message || 'Could not send message.';
            } finally {
                this.sending = false;
                this.$nextTick(() => this.$refs.messageInput?.focus());
            }
        },

        isNearBottom() {
            const el = this.$refs.messageScroll;
            if (!el) return true;
            return (el.scrollHeight - el.scrollTop - el.clientHeight) < 120;
        },

        onScroll() {
            if (this.isNearBottom()) {
                this.showNewMessagesBadge = false;
            }
        },

        scrollToBottom() {
            const el = this.$refs.messageScroll;
            if (el) {
                el.scrollTop = el.scrollHeight;
            }
            this.showNewMessagesBadge = false;
        },

        isGrouped(index) {
            return window.MessageListHelper.isGroupedWithPrevious(this.messages, index);
        },

        formatTime(isoString) {
            return window.MessageListHelper.formatTime(isoString);
        },

        initial(name) {
            return (name || '?').trim().charAt(0).toUpperCase() || '?';
        },

        async logout() {
            this.unsubscribeRealtime();
            await window.supabaseClient.auth.signOut();
            window.location.href = '/login';
        },
    };
}
