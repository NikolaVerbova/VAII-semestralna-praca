<?php

/** @var \App\Models\Review[] $reviews */
/** @var \App\Models\Book[] $books */
/** @var \Framework\Support\LinkGenerator $link */

$count = count($reviews);
$average = $count ? array_sum(array_map(fn($r) => $r->getRating(), $reviews)) / $count : 0;
$word = $count === 1 ? 'hodnotenie' : ($count >= 2 && $count <= 4 ? 'hodnotenia' : 'hodnotení');
?>
<main>
    <div class="page-head">
        <h1>Moje hodnotenia</h1>
        <p class="subtitle">Prezrite si, upravte alebo odstráňte svoje hodnotenia kníh.</p>
    </div>

    <p class="add-button"><a class="btn" href="<?= $link->url('review.add') ?>">+ Pridať hodnotenie</a></p>

<?php if ($count === 0) : ?>
    <p class="empty">Zatiaľ nemáte žiadne hodnotenie.</p>
<?php else : ?>
    <div class="review-tools">
        <label for="review-search" class="visually-hidden">Vyhľadať podľa názvu knihy</label>
        <input id="review-search" type="search" placeholder="Vyhľadať hodnotenie podľa názvu knihy…">
        <label for="review-sort" class="visually-hidden">Zoradiť</label>
        <select id="review-sort">
            <option value="newest">Najnovšie hodnotenia</option>
            <option value="oldest">Najstaršie hodnotenia</option>
            <option value="best">Najlepšie hodnotené</option>
            <option value="worst">Najhoršie hodnotené</option>
        </select>
    </div>

    <h2 class="review-summary"><?= $count ?> <?= $word ?> · priemer <?= number_format($average, 1, ',', '') ?> z 5</h2>

    <div class="room-stack" id="review-list">
        <?php foreach ($reviews as $review) : ?>
                <?php $book = $books[$review->getBookId()]; ?>
        <article class="review-card" data-title="<?= e($book->getTitle()) ?>"
                          data-date="<?= e($review->getCreatedAt()) ?>" data-rating="<?= $review->getRating() ?>">
            <div>
                <h3><?= e($book->getTitle()) ?></h3>
                <p class="room-desc"><?= e($book->getAuthor()) ?></p>
                <p class="review-meta">
                    <span class="badge"><?= $review->getRating() ?> z 5</span>
                    <span class="room-desc"><?= date('j. n. Y', strtotime($review->getCreatedAt())) ?></span>
                </p>
                <p class="review-text"><?= e($review->getComment() ?? '') ?></p>
            </div>
            <div class="room-buttons">
                <a class="btn btn-outline" href="<?= $link->url('review.edit', ['id' => $review->getId()]) ?>">Upraviť</a>
                <form method="post" action="<?= $link->url('review.delete') ?>" data-confirm="Naozaj odstrániť hodnotenie?">
                    <input type="hidden" name="id" value="<?= $review->getId() ?>">
                    <button class="btn btn-outline btn-danger" type="submit">Odstrániť</button>
                </form>
            </div>
        </article>
        <?php endforeach ?>
    </div>
    <p class="empty" id="review-empty" hidden>Žiadne hodnotenie nezodpovedá hľadaniu.</p>
    <script src="<?= $link->asset('js/reviews.js') ?>" defer></script>
<?php endif ?>
</main>
