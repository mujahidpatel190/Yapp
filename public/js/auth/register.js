function registerForm() {
    return {
        email: '',
        password: '',
        passwordConfirmation: '',
        loading: false,
        error: '',

        async submit() {
            this.error = '';

            if (!this.email) {
                this.error = 'Please enter your email address.';
                return;
            }

            if (this.password.length < 8) {
                this.error = 'Password must be at least 8 characters long.';
                return;
            }

            if (this.password !== this.passwordConfirmation) {
                this.error = 'Passwords do not match.';
                return;
            }

            if (!window.supabaseClient) {
                this.error = 'Supabase is not configured. Check your .env file.';
                return;
            }

            this.loading = true;

            try {
                const { data, error } = await window.supabaseClient.auth.signUp({
                    email: this.email,
                    password: this.password,
                    options: {
                        emailRedirectTo: `${window.location.origin}/login`,
                    },
                });

                if (error) {
                    this.error = this.friendlyError(error.message);
                    return;
                }

                // If Confirm Email is turned OFF in Supabase, a session is returned immediately.
                if (data.session) {
                    window.location.href = '/login';
                    return;
                }

                const params = new URLSearchParams({ email: this.email });
                window.location.href = `/verify-email?${params.toString()}`;
            } catch (err) {
                this.error = 'Something went wrong while creating your account. Please try again.';
            } finally {
                this.loading = false;
            }
        },

        friendlyError(message) {
            const lower = (message || '').toLowerCase();
            if (lower.includes('already registered')) {
                return 'An account with this email already exists. Try signing in instead.';
            }
            if (lower.includes('rate limit') || lower.includes('too many')) {
                return 'Too many signup emails sent right now. Wait a bit or temporarily turn off "Confirm email" in Supabase during local testing.';
            }
            if (lower.includes('password')) {
                return 'Please choose a stronger password (at least 8 characters).';
            }
            return message || 'Could not create account. Please try again.';
        },
    };
}
