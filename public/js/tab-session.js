(function () {
    const body = document.body;

    if (!body.hasAttribute('data-cf-tab-session')) {
        return;
    }

    const scope = body.dataset.cfTabScope;
    const registryKey = `campusfix:active-tabs:${scope}`;
    const tabIdKey = `campusfix:tab-id:${scope}`;
    const staleAfter = 120000;

    function readRegistry() {
        try {
            const value = JSON.parse(localStorage.getItem(registryKey) || '{}');
            return value && typeof value === 'object' && !Array.isArray(value) ? value : {};
        } catch (_) {
            return {};
        }
    }

    function writeRegistry(registry) {
        try {
            localStorage.setItem(registryKey, JSON.stringify(registry));
            return true;
        } catch (_) {
            return false;
        }
    }

    function createTabId() {
        if (window.crypto && typeof window.crypto.randomUUID === 'function') {
            return window.crypto.randomUUID();
        }

        return `${Date.now()}-${Math.random().toString(36).slice(2)}`;
    }

    function pruneRegistry(registry) {
        const cutoff = Date.now() - staleAfter;
        Object.keys(registry).forEach((id) => {
            if (typeof registry[id] !== 'number' || registry[id] < cutoff) {
                delete registry[id];
            }
        });

        return registry;
    }

    function submitLogout() {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = body.dataset.cfTabLogout;
        form.hidden = true;

        const token = document.querySelector('meta[name="csrf-token"]')?.content;
        if (token) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = '_token';
            input.value = token;
            form.appendChild(input);
        }

        document.body.appendChild(form);
        form.submit();
    }

    try {
        let registry = pruneRegistry(readRegistry());
        let tabId = sessionStorage.getItem(tabIdKey);

        if (!tabId && Object.keys(registry).length === 0 && body.dataset.cfTabFresh !== '1') {
            submitLogout();
            return;
        }

        if (!tabId || Object.prototype.hasOwnProperty.call(registry, tabId)) {
            tabId = createTabId();
            sessionStorage.setItem(tabIdKey, tabId);
        }

        registry[tabId] = Date.now();
        if (!writeRegistry(registry)) {
            throw new Error('Tab session storage is unavailable.');
        }

        const updateHeartbeat = () => {
            const current = pruneRegistry(readRegistry());
            current[tabId] = Date.now();
            writeRegistry(current);
        };

        let heartbeat = window.setInterval(updateHeartbeat, 10000);

        window.addEventListener('pagehide', () => {
            window.clearInterval(heartbeat);
            heartbeat = null;
            const current = readRegistry();
            delete current[tabId];
            writeRegistry(current);
        });

        window.addEventListener('pageshow', () => {
            updateHeartbeat();
            if (!heartbeat) {
                heartbeat = window.setInterval(updateHeartbeat, 10000);
            }
        });

        document.documentElement.classList.remove('cf-tab-session-pending');
    } catch (_) {
        // Keep sign-in usable when browser storage is disabled.
        document.documentElement.classList.remove('cf-tab-session-pending');
    }
})();
