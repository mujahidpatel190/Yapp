function onboardingForm() {
    return {
        username: '',
        checking: true,
        loading: false,
        error: '',

        get avatarInitial() {
            const clean = (this.username || '').trim();
            return clean ? clean.charAt(0).toUpperCase() : '?';
        },

        async init() {
            if (!window.supabaseClient) {
                this.error = 'Supabase is not configured. Check your .env file.';
                this.checking = false;
                return;
            }

            const { data: { session } } = await window.supabaseClient.auth.getSession();
            if (!session) {
                window.location.href = '/login';
                return;
            }

            try {
                const data = await window.apiFetch('/api/profile');
                if (data.profile) {
                    window.location.href = '/chat';
                    return;
                }
            } catch (err) {
                this.error = err.message || 'Could not load your profile status.';
            } finally {
                this.checking = false;
            }
        },

        async submit() {
            this.error = '';

            if (!/^[A-Za-z0-9_]{3,20}$/.test(this.username)) {
                this.error = 'Username must be 3–20 characters using only letters, numbers, and underscores.';
                return;
            }

            this.loading = true;

            try {
                await window.apiFetch('/api/profile', {
                    method: 'POST',
                    body: JSON.stringify({ username: this.username }),
                });

                window.location.href = '/chat';
            } catch (err) {
                if (err.status === 409) {
                    window.location.href = '/chat';
                    return;
                }
                const firstFieldError = err.payload?.errors?.username?.[0];
                this.error = firstFieldError || err.message || 'Could not save username.';
            } finally {
                this.loading = false;
            }
        },

        async logout() {
            await window.supabaseClient.auth.signOut();
            window.location.href = '/login';
        },
    };
}
