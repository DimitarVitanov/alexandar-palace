// Image path helpers shared by admin forms.
// Stored paths are relative to /assets/paradise (e.g. "img/logo.png", "uploads/2026/12/x.webp");
// older values may already be absolute ("/assets/paradise/..." or "https://...").

export const assetUrl = (path) => {
    if (!path || typeof path !== 'string') return '';
    const trimmed = path.trim();
    if (/^(https?:)?\/\//i.test(trimmed) || trimmed.startsWith('/') || trimmed.startsWith('data:') || trimmed.startsWith('blob:')) {
        return trimmed;
    }
    return `/assets/paradise/${trimmed.replace(/^\/+/, '')}`;
};

const xsrfToken = () => {
    const cookie = document.cookie.split('; ').find((row) => row.startsWith('XSRF-TOKEN='));
    if (cookie) return decodeURIComponent(cookie.split('=').slice(1).join('='));
    return null;
};

const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || null;

/**
 * Upload an image to the admin media endpoint.
 * Resolves to { path: 'uploads/YYYY/MM/name.ext', url: 'https://.../assets/paradise/uploads/...' }.
 */
export const uploadImage = async (file, endpoint = '/admin/media/upload') => {
    const body = new FormData();
    body.append('file', file);

    const headers = { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
    const xsrf = xsrfToken();
    const csrf = csrfToken();
    if (xsrf) headers['X-XSRF-TOKEN'] = xsrf;
    else if (csrf) headers['X-CSRF-TOKEN'] = csrf;

    const response = await fetch(endpoint, { method: 'POST', body, headers, credentials: 'same-origin', redirect: 'manual' });

    if (response.type === 'opaqueredirect' || (response.status >= 300 && response.status < 400)) {
        throw new Error('Your session expired or you are not allowed to upload. Please reload the page and log in again.');
    }
    let payload = null;
    try {
        payload = await response.json();
    } catch {
        payload = null;
    }

    if (!response.ok) {
        const message =
            payload?.errors?.file?.[0] ||
            payload?.message ||
            (response.status === 419 ? 'Your session expired. Please reload the page.' : `Upload failed (${response.status}).`);
        throw new Error(message);
    }

    if (!payload?.path) {
        throw new Error('Upload failed: unexpected server response.');
    }

    return payload;
};
