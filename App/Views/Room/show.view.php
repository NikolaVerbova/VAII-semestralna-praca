<?php

/** @var \App\Models\Room $room */
/** @var \App\Models\Book[] $books */
/** @var \Framework\Support\LinkGenerator $link */
?>
<main>
  <div class="page-head">
    <h1><?= e($room->getName() ?? '') ?></h1>
    <p class="subtitle">Knihy v miestnosti zoradené podľa políc</p>
  </div>

  <p class="add-button"><a class="btn btn-outline" href="<?= $link->url('room.index') ?>">Späť</a></p>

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
    <?php foreach ($books as $book) : ?>
        <tr>
          <td><?= e($book->getTitle() ?? '') ?></td>
          <td><?= e($book->getAuthor() ?? '') ?></td>
          <td><?= e($book->getShelf() ?? 'bez police') ?></td>
          <td><span class="badge"><?= $book->isAvailable() ? 'Dostupné' : 'Vypožičané' ?></span></td>
          <td>
            <div class="table-buttons">
              <a class="btn btn-outline"
                 href="<?= $link->url('book.edit', ['id' => $book->getId(), 'returnRoom' => $room->getId()]) ?>">Upraviť</a>
              <form method="post" action="<?= $link->url('book.delete') ?>">
                <input type="hidden" name="id" value="<?= $book->getId() ?>">
                <input type="hidden" name="returnRoom" value="<?= $room->getId() ?>">
                <button class="btn btn-outline" type="submit">Zmazať</button>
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
