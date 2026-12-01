document.addEventListener('alpine:init', () => {
    Alpine.store('auth', {
        user: null,
        modalOpen: false,
        tab: 'login',
        async checkSession() {
            const res = await JiwaApi.get('auth/session.php');
            if (res.success && res.data.authenticated) {
                this.user = res.data.user;
            }
        },
        openModal(tab = 'login') {
            this.tab = tab;
            this.modalOpen = true;
        },
        async logout() {
            await JiwaApi.post('auth/logout.php');
            this.user = null;
            window.location.href = `${window.APP_URL}/public/index.php`;
        }
    });
});