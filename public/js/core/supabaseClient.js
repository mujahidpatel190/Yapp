(function () {
    const url = document.querySelector('meta[name="supabase-url"]')?.content?.trim();
    const anonKey = document.querySelector('meta[name="supabase-anon-key"]')?.content?.trim();

    if (!url || !anonKey) {
        console.warn('Supabase URL or anon key is missing. Check your .env file.');
        window.supabaseClient = null;
        return;
    }

    if (!window.supabase || typeof window.supabase.createClient !== 'function') {
        console.error('Supabase JS CDN failed to load.');
        window.supabaseClient = null;
        return;
    }

    window.supabaseClient = window.supabase.createClient(url, anonKey);
})();
