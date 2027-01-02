<?php

/** @var \App\Models\Room $room */
/** @var \App\Models\Shelf[] $shelves */
/** @var array{book: \App\Models\Book, shelf: string}[] $books */
/** @var \Framework\Support\LinkGenerator $link */
?>
<main>
    <div class="page-head">
        <h1><?= e($room->getName() ?? '') ?></h1>
        <p class="subtitle">Police a knihy v miestnosti</p>
    </div>

    <p class="add-button"><a class="btn btn-outline" href="<?= $link->url('room.index') ?>">Späť</a></p>

    <section class="content-box shelf-box" aria-labelledby="shelves">
        <h2 id="shelves">Police</h2>
<?php if (count($shelves) === 0) : ?>
        <p class="empty">Miestnosť zatiaľ nemá žiadnu policu. Knihu sem zaradíte až po jej pridaní.</p>
<?php else : ?>
        <ul class="user-rooms">
    <?php foreach ($shelves as $shelf) : ?>
            <li>
                <form method="post" action="<?= $link->url('shelf.delete') ?>" data-confirm="Zmazať policu? Knihy ostanú nezaradené.">
                    <input type="hidden" name="id" value="<?= $shelf->getId() ?>">
                    <span><?= e($shelf->getName()) ?></span>
                    <a class="btn btn-outline" href="<?= $link->url('shelf.edit', ['id' => $shelf->getId()]) ?>">Premenovať</a>
                    <button class="btn btn-outline" type="submit">Zmazať</button>
                </form>
            </li>
    <?php endforeach ?>
        </ul>
<?php endif ?>
        <p><a class="btn" href="<?= $link->url('shelf.add', ['roomId' => $room->getId()]) ?>">+ Pridať policu</a></p>
    </section>

<?php if (count($books) === 0) : ?>
    <p class="empty">V tejto miestnosti zatiaľ nie je žiadna kniha.</p>
<?php else : ?>
    <div class="table-wrap">
        <table class="loan-table">
            <thead>
                <tr>
                    <th scope="col">Názov</th>
                    <th scope="col">Autor</th>
                    <th scope="col">Polica</th>
                    <th scope="col">Dostupnosť</th>
                    <th scope="col"><span class="visually-hidden">Akcie</span></th>
                </tr>
            </thead>
            <tbody>
        <?php foreach ($books as ['book' => $book, 'shelf' => $shelfName]) : ?>
                <tr>
                    <td><?= e($book->getTitle() ?? '') ?></td>
                    <td><?= e($book->getAuthor() ?? '') ?></td>
                    <td><?= e($shelfName) ?></td>
                    <td><span class="badge"><?= $book->isAvailable() ? 'Dostupné' : 'Vypožičané' ?></span></td>
                    <td>
                        <div class="table-buttons">
                            <a class="btn btn-outline"
                                  href="<?= $link->url('book.edit', ['id' => $book->getId(), 'returnRoom' => $room->getId()]) ?>">Upraviť</a>
                            <form method="post" action="<?= $link->url('book.unassign') ?>">
                                <input type="hidden" name="id" value="<?= $book->getId() ?>">
                                <input type="hidden" name="returnRoom" value="<?= $room->getId() ?>">
                                <button class="btn btn-outline" type="submit">Vyradiť z miestnosti</button>
                            </form>
                        </div>
                    </td>
                </tr>
        <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
</main>
