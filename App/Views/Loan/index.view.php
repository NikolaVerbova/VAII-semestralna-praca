<?php

/** @var \App\Models\Book[] $books */
/** @var string[] $roomNames */
/** @var \Framework\Support\LinkGenerator $link */
?>
<main>
    <div class="page-head">
        <h1>Moje vypožičané knihy</h1>
        <p class="subtitle">Prehľad kníh, ktoré máte vypožičané.</p>
    </div>

    <section aria-labelledby="loans">
        <h2 id="loans">Aktívne výpožičky</h2>
<?php if (count($books) === 0) : ?>
        <p class="empty">Momentálne nemáte vypožičanú žiadnu knihu.</p>
<?php else : ?>
        <div class="table-wrap">
            <table class="loan-table">
                <thead>
                    <tr>
                        <th scope="col">Kniha a autor</th>
                        <th scope="col">Miestnosť</th>
                        <th scope="col">Vypožičané od</th>
                        <th scope="col">Stav</th>
                        <th scope="col"><span class="visually-hidden">Akcia</span></th>
                    </tr>
                </thead>
                <tbody>
        <?php foreach ($books as $book) : ?>
                    <tr>
                        <td><?= e($book->getTitle()) ?><small><?= e($book->getAuthor()) ?></small></td>
                        <td><?= e($book->getShelfId() === null ? 'Nezaradená' : $roomNames[$book->getShelfId()]) ?></td>
                        <td><?= date('j. n. Y', strtotime($book->getBorrowedAt())) ?></td>
                        <td><span class="badge">Vypožičané</span></td>
                        <td>
                            <form method="post" data-ajax action="<?= $link->url('loan.giveBack') ?>">
                                <input type="hidden" name="id" value="<?= $book->getId() ?>">
                                <button class="btn btn-outline" type="submit">Vrátiť</button>
                            </form>
                        </td>
                    </tr>
        <?php endforeach ?>
                </tbody>
            </table>
        </div>
<?php endif ?>
        <p class="empty" id="no-loans" hidden>Momentálne nemáte vypožičanú žiadnu knihu.</p>
    </section>
</main>
