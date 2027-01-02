<?php

/** @var \App\Models\Room[] $rooms */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
?>
<main>
    <div class="page-head">
        <h1>Katalóg kníh</h1>
        <p class="subtitle">Objavte knihy vo svojej domácej knižnici</p>
    </div>

<?php if ($user->isLoggedIn()) : ?>
    <p class="add-button"><a class="btn" href="<?= $link->url('book.add') ?>">+ Pridať knihu</a></p>
<?php endif ?>

    <form class="search" id="search" role="search">
        <label for="q" class="visually-hidden">Vyhľadať podľa názvu alebo autora</label>
        <input id="q" name="q" type="search" maxlength="150" placeholder="Vyhľadať podľa názvu alebo autora…">
        <button class="btn" type="submit">Hľadať</button>
    </form>

    <div class="catalog" id="catalog" data-url="<?= $link->url('book.search') ?>">
        <aside aria-label="Filtre">
            <form class="filters" id="filters">
                <h2>Filtre</h2>
                <div class="field">
                    <label for="room">Miestnosť</label>
                    <select id="room" name="room">
                        <option value="">Všetky miestnosti</option>
                        <option value="none">Nezaradené</option>
<?php if ($user->isLoggedIn()) : ?>
                        <option value="mine">Moje miestnosti</option>
<?php endif ?>
<?php foreach ($rooms as $room) : ?>
                        <option value="<?= $room->getId() ?>"><?= e($room->getName()) ?></option>
<?php endforeach ?>
                    </select>
                </div>
                <div class="field">
                    <label for="shelf">Polica</label>
                    <select id="shelf" name="shelf">
                        <option value="">Všetky police</option>
                    </select>
                </div>
                <fieldset class="field-wide">
                    <legend>Dostupnosť</legend>
                    <label class="radio"><input type="radio" name="avail" value="all" checked> Všetky</label>
                    <label class="radio"><input type="radio" name="avail" value="available"> Dostupné</label>
                    <label class="radio"><input type="radio" name="avail" value="borrowed"> Vypožičané</label>
                </fieldset>
                <button class="btn btn-outline btn-block" type="reset">Zrušiť filtre</button>
            </form>
        </aside>

        <section aria-label="Výsledky">
            <div class="toolbar">
                <p>Nájdené knihy: <span id="result-count">…</span></p>
                <div class="sort">
                    <label for="sort">Zoradiť podľa</label>
                    <select id="sort">
                        <option value="title">Názov</option>
                        <option value="author">Autor</option>
                        <option value="year">Rok vydania</option>
                    </select>
                </div>
            </div>
            <ul class="book-grid" id="books"></ul>
            <p class="empty" id="no-results" hidden>Žiadna kniha nezodpovedá zadaným filtrom.</p>
            <noscript><p class="empty">Na zobrazenie katalógu zapnite JavaScript.</p></noscript>
        </section>
    </div>
</main>

<template id="book-template">
    <li>
        <article class="book-card">
            <h3 data-field="title"></h3>
            <p class="author" data-field="author"></p>
            <p>Rok vydania: <span data-field="year"></span></p>
            <p data-field="place"></p>
            <span class="badge" data-field="status"></span>
<?php if ($user->isLoggedIn()) : ?>
            <div class="book-buttons">
                <a class="btn btn-outline" data-field="edit">Upraviť</a>
                <form method="post" action="<?= $link->url('book.delete') ?>" data-confirm="Naozaj zmazať knihu?">
                    <input type="hidden" name="id">
                    <button class="btn btn-outline" type="submit">Zmazať</button>
                </form>
            </div>
            <form class="borrow-form" method="post" action="<?= $link->url('loan.borrow') ?>" data-ajax>
                <input type="hidden" name="id">
                <button class="btn" type="submit">Vypožičať</button>
            </form>
<?php endif ?>
        </article>
    </li>
</template>
<script src="<?= $link->asset('js/catalog.js') ?>" defer></script>
