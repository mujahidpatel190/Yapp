function loginForm() {
    return {
        email: '',
        password: '',
        loading: false,
        error: '',

        async checkExistingSession() {
            if (!window.supabaseClient) return;

            const { data: { session } } = await window.supabaseClient.auth.getSession();
            if (session) {
                await this.redirectAfterAuth();
            }
        },

        async submit() {
            this.error = '';

            if (!this.email || !this.password) {
                this.error = 'Please enter both your email and password.';
                return;
            }

            if (!window.supabaseClient) {
                this.error = 'Supabase is not configured. Check your .env file.';
                return;
            }

            this.loading = true;

            try {
                const { error } = await window.supabaseClient.auth.signInWithPassword({
                    email: this.email,
                    password: this.password,
                });

                if (error) {
                    this.error = this.friendlyError(error.message);
                    return;
                }

                await this.redirectAfterAuth();
            } catch (err) {
                this.error = 'Could not sign in right now. Please try again.';
            } finally {
                this.loading = false;
            }
        },

        async redirectAfterAuth() {
            try {
                const data = await window.apiFetch('/api/profile');
                if (data.profile) {
                    window.location.href = '/chat';
                } else {
                    window.location.href = '/onboarding';
                }
            } catch (err) {
                this.error = err.message || 'Could not verify your session with the server.';
            }
        },

        friendlyError(message) {
            const lower = (message || '').toLowerCase();
            if (lower.includes('invalid login credentials')) {
                return 'Incorrect email or password. Please try again.';
            }
            if (lower.includes('email not confirmed')) {
                return 'Please verify your email address before signing in. Check your inbox (and spam folder).';
            }
            return message || 'Sign in failed. Please try again.';
        },
    };
}
