'use strict';

/** Katalóg kníh – knihy sa filtrujú a zoraďujú na serveri a načítavajú cez AJAX. */
class BookCatalog {
    constructor(root) {
        this.url = root.dataset.url;
        this.list = document.getElementById('books');
        this.template = document.getElementById('book-template');
        this.searchForm = document.getElementById('search');
        this.searchInput = document.getElementById('q');
        this.filterForm = document.getElementById('filters');
        this.shelfSelect = document.getElementById('shelf');
        this.sortSelect = document.getElementById('sort');
        this.counter = document.getElementById('result-count');
        this.noResults = document.getElementById('no-results');
        this.request = null;
        this.timer = null;

        this.bindEvents();
        this.load();
    }

    bindEvents() {
        this.searchForm.addEventListener('submit', (event) => {
            event.preventDefault();
            this.load();
        });
        // počas písania počkáme chvíľu, aby sa neposielala požiadavka po každom písmene
        this.searchInput.addEventListener('input', () => {
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.load(), 300);
        });
        this.filterForm.addEventListener('change', (event) => {
            if (event.target.name === 'room') this.shelfSelect.value = '';
            this.load();
        });
        this.filterForm.addEventListener('reset', () => {
            // hodnoty sa obnovia až po udalosti reset
            setTimeout(() => {
                this.searchInput.value = '';
                this.load();
            });
        });
        this.sortSelect.addEventListener('change', () => this.load());
        document.addEventListener('books:changed', () => this.load());
    }

    async load() {
        const url = new URL(this.url, window.location.href);
        const params = new FormData(this.filterForm);
        params.set('q', this.searchInput.value);
        params.set('sort', this.sortSelect.value);
        for (const [name, value] of params) url.searchParams.set(name, value);

        // staršia nedokončená požiadavka by mohla prepísať novší výsledok
        this.request?.abort();
        this.request = new AbortController();
        try {
            const data = await fetchJson(url, { signal: this.request.signal });
            this.renderShelves(data.shelves);
            this.renderBooks(data.books);
        } catch (error) {
            if (error.name !== 'AbortError') showStatus('Knihy sa nepodarilo načítať.');
        }
    }

    renderShelves(shelves) {
        const selected = this.shelfSelect.value;
        const first = this.shelfSelect.options[0];
        this.shelfSelect.replaceChildren(first, ...shelves.map((shelf) => new Option(shelf.label, shelf.id)));
        this.shelfSelect.value = shelves.some((shelf) => String(shelf.id) === selected) ? selected : '';
    }

    renderBooks(books) {
        this.list.replaceChildren(...books.map((book) => this.createCard(book)));
        this.counter.textContent = books.length;
        this.noResults.hidden = books.length > 0;
    }

    /** Údaje vkladáme cez textContent, takže sa nikdy nevykonajú ako HTML. */
    createCard(book) {
        const card = this.template.content.firstElementChild.cloneNode(true);
        const field = (name) => card.querySelector(`[data-field="${name}"]`);

        field('title').textContent = book.title;
        field('author').textContent = book.author;
        field('year').textContent = book.year ?? '—';
        field('place').textContent = book.room ? `${book.room} · ${book.shelf}` : 'Nezaradená';
        field('status').textContent = book.available ? 'Dostupné' : 'Vypožičané';

        // tlačidlá šablóna obsahuje iba pre prihláseného používateľa
        const buttons = card.querySelector('.book-buttons');
        if (buttons) {
            card.querySelectorAll('input[name="id"]').forEach((input) => { input.value = book.id; });
            field('edit').href = book.editUrl;
            field('edit').hidden = !book.canEdit;
            buttons.querySelector('form').hidden = !book.canDelete;
            card.querySelector('.borrow-form').hidden = !book.available;
        }
        return card;
    }
}

new BookCatalog(document.getElementById('catalog'));
