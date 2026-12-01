window.JiwaApi = {
    async request(endpoint, options = {}) {
        const config = {
            headers: { 'Content-Type': 'application/json', ...(options.headers || {}) },
            ...options,
        };
        if (config.body && typeof config.body !== 'string') {
            config.body = JSON.stringify(config.body);
        }
        const res = await fetch(`${window.APP_URL}/api/${endpoint}`, config);
        return await res.json();
    },
    get(endpoint) {
        return this.request(endpoint, { method: 'GET' });
    },
    post(endpoint, body = {}) {
        return this.request(endpoint, { method: 'POST', body });
    }
};