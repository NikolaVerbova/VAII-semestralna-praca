<?php

/** @var \App\Models\Review $review */
/** @var \App\Models\Book[] $books */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
?>
<main>
    <div class="page-head">
        <h1><?= $review->getId() ? 'Úprava hodnotenia' : 'Nové hodnotenie' ?></h1>
    </div>

<?php require dirname(__DIR__) . '/_Partials/errors.view.php' ?>

<?php if (count($books) === 0) : ?>
    <p class="empty">Všetky knihy z katalógu ste už ohodnotili.</p>
<?php else : ?>
    <form class="form-panel" method="post" data-validate novalidate action="<?= $link->url('review.save') ?>">
        <input type="hidden" name="id" value="<?= $review->getId() ?>">
        <div class="field">
            <label for="bookId">Kniha</label>
            <select id="bookId" name="bookId" required <?= $review->getId() ? 'disabled' : '' ?>>
        <?php if (!$review->getId()) : ?>
                <option value="">Vyberte knihu</option>
        <?php endif ?>
        <?php foreach ($books as $book) : ?>
                <option value="<?= $book->getId() ?>"<?= $review->getBookId() === $book->getId() ? ' selected' : '' ?>>
                    <?= e($book->getTitle() . ' – ' . $book->getAuthor()) ?>
                </option>
        <?php endforeach ?>
            </select>
        </div>
        <div class="field">
            <label for="rating">Hodnotenie</label>
            <select id="rating" name="rating" required>
                <option value="">Vyberte 1 až 5</option>
        <?php for ($i = 5; $i >= 1; $i--) : ?>
                <option value="<?= $i ?>"<?= $review->getRating() === $i ? ' selected' : '' ?>><?= $i ?> z 5</option>
        <?php endfor ?>
            </select>
        </div>
        <div class="field">
            <label for="comment">Text hodnotenia</label>
            <textarea id="comment" name="comment" maxlength="1000"><?= e($review->getComment() ?? '') ?></textarea>
        </div>
        <div class="form-actions">
            <button class="btn" type="submit">Uložiť</button>
            <a class="btn btn-outline" href="<?= $link->url('review.index') ?>">Späť</a>
        </div>
    </form>
<?php endif ?>
</main>
