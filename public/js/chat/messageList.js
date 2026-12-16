(function () {
    const FALLBACK_COLORS = [
        '#4F46E5', '#0D9488', '#D97706', '#E11D48', '#7C3AED',
        '#2563EB', '#059669', '#DB2777', '#EA580C', '#0284C7',
    ];

    function deterministicColor(userId) {
        let hash = 0;
        const str = String(userId || '');
        for (let i = 0; i < str.length; i++) {
            hash = ((hash << 5) - hash) + str.charCodeAt(i);
            hash |= 0;
        }
        return FALLBACK_COLORS[Math.abs(hash) % FALLBACK_COLORS.length];
    }

    function formatTime(isoString) {
        if (!isoString) return '';
        const date = new Date(isoString);
        if (Number.isNaN(date.getTime())) return '';

        const now = new Date();
        const isToday =
            date.getFullYear() === now.getFullYear() &&
            date.getMonth() === now.getMonth() &&
            date.getDate() === now.getDate();

        const timeStr = date.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
        if (isToday) return timeStr;

        const dateStr = date.toLocaleDateString([], { month: 'short', day: 'numeric' });
        return `${dateStr}, ${timeStr}`;
    }

    window.MessageListHelper = {
        colorCache: {},

        rememberColor(userId, color) {
            if (userId && color) {
                this.colorCache[userId] = color;
            }
        },

        resolveColor(userId, explicitColor) {
            if (explicitColor) {
                this.rememberColor(userId, explicitColor);
                return explicitColor;
            }
            return this.colorCache[userId] || deterministicColor(userId);
        },

        normalize(raw) {
            return {
                id: Number(raw.id),
                room_id: Number(raw.room_id),
                user_id: String(raw.user_id),
                username: String(raw.username || 'unknown'),
                avatar_color: this.resolveColor(raw.user_id, raw.avatar_color),
                text: String(raw.text || ''),
                created_at: raw.created_at || new Date().toISOString(),
            };
        },

        /**
         * Merge messages, de-duplicate by id, and keep sorted oldest-first.
         */
        mergeUnique(existing, incoming) {
            const byId = new Map();
            for (const msg of existing) {
                byId.set(Number(msg.id), msg);
            }
            for (const raw of incoming) {
                const msg = this.normalize(raw);
                byId.set(msg.id, msg);
            }
            return Array.from(byId.values()).sort((a, b) => a.id - b.id);
        },

        isGroupedWithPrevious(messages, index) {
            if (index === 0) return false;
            const prev = messages[index - 1];
            const curr = messages[index];
            if (!prev || !curr) return false;
            if (prev.user_id !== curr.user_id) return false;

            const prevTime = new Date(prev.created_at).getTime();
            const currTime = new Date(curr.created_at).getTime();
            // Start a fresh header if more than 5 minutes elapsed
            return (currTime - prevTime) < 5 * 60 * 1000;
        },

        formatTime,
    };
})();
