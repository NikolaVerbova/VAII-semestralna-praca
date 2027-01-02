<?php

/** @var \App\Models\Shelf $shelf */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
?>
<main>
    <div class="page-head">
        <h1><?= $shelf->getId() ? 'Úprava police' : 'Nová polica' ?></h1>
    </div>

<?php require dirname(__DIR__) . '/_Partials/errors.view.php' ?>

    <form class="form-panel" method="post" data-validate novalidate action="<?= $link->url('shelf.save') ?>">
        <input type="hidden" name="id" value="<?= $shelf->getId() ?>">
        <input type="hidden" name="roomId" value="<?= $shelf->getRoomId() ?>">
        <div class="field">
            <label for="name">Názov police</label>
            <input id="name" name="name" type="text" maxlength="30" required value="<?= e($shelf->getName() ?? '') ?>">
        </div>
        <div class="form-actions">
            <button class="btn" type="submit">Uložiť</button>
            <a class="btn btn-outline" href="<?= $link->url('room.show', ['id' => $shelf->getRoomId()]) ?>">Späť</a>
        </div>
    </form>
</main>
