'use strict';

/** Zobrazí krátku správu o výsledku akcie. */
function showStatus(message) {
    const status = document.getElementById('status');
    status.textContent = message;
    status.hidden = false;
}

/** Načíta JSON zo servera. Po vypršaní prihlásenia presmeruje na prihlasovaciu stránku. */
async function fetchJson(url, options = {}) {
    const response = await fetch(url, {
        ...options,
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    });
    if (response.redirected) {
        window.location.assign(response.url);
    }
    if (!response.ok) {
        throw new Error(`Server vrátil chybu ${response.status}`);
    }
    return response.json();
}

/** Odošle formulár (vypožičanie, vrátenie) bez obnovenia stránky. */
async function submitWithAjax(form) {
    const button = form.querySelector('button');
    button.disabled = true;
    try {
        const result = await fetchJson(form.getAttribute('action'), { method: 'POST', body: new FormData(form) });
        showStatus(result.message);
        document.dispatchEvent(new CustomEvent('books:changed'));

        // na stránke výpožičiek vrátená kniha zmizne z tabuľky
        const row = form.closest('tr');
        if (row && result.success) {
            const body = row.parentElement;
            row.remove();
            if (body.children.length === 0) {
                body.closest('.table-wrap').hidden = true;
                document.getElementById('no-loans').hidden = false;
            }
        }
    } catch (error) {
        showStatus('Akciu sa nepodarilo vykonať. Skúste to znova.');
    } finally {
        button.disabled = false;
    }
}

// jeden spoločný obslužný kód aj pre formuláre, ktoré vzniknú až neskôr (katalóg)
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    } else if (form.hasAttribute('data-ajax')) {
        event.preventDefault();
        submitWithAjax(form);
    }
});
