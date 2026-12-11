const API = 'https://api.nullweb.org/cookiecloud';

let currentRevision = 0;
let hasCloudSave = false;

function getEl(id) {
    const el = document.getElementById(id);
    if (!el) {
        console.warn(`[CookieCloud] Missing element #${id}`);
    }
    return el;
}

function setText(id, value) {
    const el = getEl(id);
    if (el) {
        el.textContent = value;
    }
}

function setDownloadEnabled(enabled) {
    const button = getEl('downloadSave');
    if (button) {
        button.disabled = !enabled;
    }
}

function message(text, error = false) {
    const el = getEl('cookieMessage');
    if (!el) return;

    el.textContent = text;
    el.style.color = error ? '#ff4444' : '#44cc88';
}

document.addEventListener('DOMContentLoaded', () => {
    setDownloadEnabled(false);

    getEl('uploadSave')?.addEventListener('click', uploadSave);
    getEl('downloadSave')?.addEventListener('click', downloadSave);

    initializeCookieCloud();
});

async function api(path, options = {}) {
    const response = await fetch(API + path, {
        ...options,
        credentials: 'include',
        headers: {
            ...(options.body ? { 'Content-Type': 'application/json' } : {}),
            ...options.headers
        }
    });

    const data = await response.json().catch(() => ({}));

    if (response.status === 401) {
        window.location.href = '/socialmedia/login.php';
        throw new Error('Authentication required');
    }

    if (response.status === 403) {
        throw new Error(data.msg || 'Access denied: account banned.');
    }

    if (!response.ok) {
        const error = new Error(data.msg || data.error || 'Request failed');
        error.status = response.status;
        error.data = data;
        throw error;
    }

    return data;
}

async function initializeCookieCloud() {
    try {
        const user = await api('/me');
        setText('cookieUsername', user.username ?? 'Unknown');

        await refreshStatus();
    } catch (err) {
        if (err.message !== 'Authentication required') {
            message(err.message, true);
        }
    }
}

async function refreshStatus() {
    const status = await api('/status');

    hasCloudSave = Boolean(status.exists);
    currentRevision = Number(status.revision) || 0;

    setDownloadEnabled(hasCloudSave);
    setText('saveExists', hasCloudSave ? 'Available' : 'No cloud save');
    setText('saveRevision', currentRevision);
    setText(
        'saveUpdated',
        status.updatedAt
            ? new Date(status.updatedAt).toLocaleString()
            : 'Never'
    );
}

async function uploadSave() {
    const saveInput = getEl('saveData');
    const uploadBtn = getEl('uploadSave');
    if (!saveInput || !uploadBtn) return;

    const saveData = saveInput.value;
    if (!saveData.trim()) {
        return message('Enter save data first.', true);
    }

    if (!confirm('Replace your current cloud save?')) return;

    uploadBtn.disabled = true;
    setDownloadEnabled(false);
    const expected = currentRevision;

    try {
        const result = await api('/save', {
            method: 'PUT',
            body: JSON.stringify({
                saveData,
                expectedRevision: expected
            })
        });

        currentRevision = Number(result.revision ?? (expected + 1));

        const sizeNote = (result.originalSize && result.compressedSize)
            ? ` ${result.originalSize} bytes stored as ${result.compressedSize} compressed bytes.`
            : '';

        message(`Save uploaded. Revision ${currentRevision}.${sizeNote}`);
        await refreshStatus();
    } catch (err) {
        if (err.status === 409) {
            const cloudRev = err.data?.currentRevision ?? 'unknown';
            message(
                `Revision conflict! Your expected revision was ${expected}, ` +
                `but the cloud is at ${cloudRev}. Refreshing status.`,
                true
            );
            await refreshStatus();
        } else {
            message(err.message, true);
        }
    } finally {
        uploadBtn.disabled = false;
        setDownloadEnabled(hasCloudSave);
    }
}

async function downloadSave() {
    if (!hasCloudSave) {
        return message('No cloud save found to download. Upload a save first.', true);
    }

    const downloadBtn = getEl('downloadSave');
    if (!downloadBtn) return;

    downloadBtn.disabled = true;

    try {
        const result = await api('/save');
        const rawSave = result.save_data ?? result.saveData;

        if (typeof rawSave !== 'string') {
            throw new Error('The server returned invalid save data.');
        }

        const blob = new Blob([rawSave], {
            type: 'text/plain;charset=utf-8'
        });

        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = 'cookie-clicker-save.txt';
        document.body.appendChild(link);
        link.click();
        link.remove();

        URL.revokeObjectURL(url);

        message(`Downloaded cloud save, revision ${result.revision ?? currentRevision}.`);
    } catch (err) {
        if (err.status === 404) {
            hasCloudSave = false;
            message('No cloud save found to download. Upload a save first.', true);
            await refreshStatus();
        } else {
            message(err.message, true);
        }
    } finally {
        setDownloadEnabled(hasCloudSave);
    }
}
