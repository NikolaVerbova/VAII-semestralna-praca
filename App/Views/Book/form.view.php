<?php

/** @var \App\Models\Book $book */
/** @var \App\Models\Room[] $rooms */
/** @var \App\Models\Shelf[][] $shelves police podľa id miestnosti */
/** @var string[] $errors */
/** @var int $returnRoom */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>
<main>
    <div class="page-head">
        <h1><?= $book->getId() ? 'Úprava knihy' : 'Nová kniha' ?></h1>
        <p class="subtitle">Vyplňte údaje o knihe a vyberte policu, na ktorej sa nachádza</p>
    </div>

<?php require dirname(__DIR__) . '/_Partials/errors.view.php' ?>

    <form class="form-panel" method="post" data-validate novalidate action="<?= $link->url('book.save') ?>">
        <input type="hidden" name="id" value="<?= $book->getId() ?>">
        <input type="hidden" name="returnRoom" value="<?= $returnRoom ?>">
        <div class="field">
            <label for="title">Názov</label>
            <input id="title" name="title" type="text" maxlength="150" required
                          value="<?= e($book->getTitle() ?? '') ?>">
        </div>
        <div class="field">
            <label for="author">Autor</label>
            <input id="author" name="author" type="text" maxlength="100" required
                          value="<?= e($book->getAuthor() ?? '') ?>">
        </div>
        <div class="field">
            <label for="publishYear">Rok vydania</label>
            <input id="publishYear" name="publishYear" type="number" step="1" min="<?= \App\Models\Book::MIN_YEAR ?>" max="<?= date('Y') ?>"
                          value="<?= e((string)$book->getPublishYear()) ?>">
        </div>
        <div class="field">
            <label for="shelfId">Miestnosť a polica</label>
            <select id="shelfId" name="shelfId">
                <option value="">Nezaradená (bez police a miestnosti)</option>
<?php foreach ($rooms as $room) : ?>
                <optgroup label="<?= e($room->getName()) ?>">
    <?php foreach ($shelves[$room->getId()] ?? [] as $shelf) : ?>
                    <option value="<?= $shelf->getId() ?>"<?= $book->getShelfId() === $shelf->getId() ? ' selected' : '' ?>>
                        <?= e($shelf->getName()) ?></option>
    <?php endforeach ?>
                </optgroup>
<?php endforeach ?>
            </select>
        </div>
        <div class="form-actions">
            <button class="btn" type="submit">Uložiť</button>
            <a class="btn btn-outline" href="<?= $returnRoom > 0
                    ? $link->url('room.show', ['id' => $returnRoom])
                    : $link->url('book.index') ?>">Späť</a>
        </div>
    </form>
</main>
