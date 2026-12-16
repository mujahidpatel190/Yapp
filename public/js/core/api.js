(function () {
    /**
     * Fetch wrapper that automatically attaches the current Supabase Bearer token.
     */
    window.apiFetch = async function apiFetch(path, options = {}) {
        if (!window.supabaseClient) {
            throw new Error('Supabase client is not configured.');
        }

        const { data: { session } } = await window.supabaseClient.auth.getSession();

        if (!session || !session.access_token) {
            window.location.href = '/login';
            throw new Error('Not signed in.');
        }

        const headers = {
            'Accept': 'application/json',
            'Authorization': `Bearer ${session.access_token}`,
            ...(options.headers || {}),
        };

        if (options.body && !(options.body instanceof FormData) && !headers['Content-Type']) {
            headers['Content-Type'] = 'application/json';
        }

        const response = await fetch(path, {
            ...options,
            headers,
        });

        let payload = null;
        try {
            payload = await response.json();
        } catch {
            payload = null;
        }

        if (!response.ok) {
            const error = new Error(payload?.message || `Request failed (${response.status})`);
            error.status = response.status;
            error.payload = payload;
            throw error;
        }

        return payload;
    };
})();
