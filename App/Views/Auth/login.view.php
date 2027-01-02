<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
?>
<main>
    <div class="page-head">
        <h1>Prihlásiť sa</h1>
        <p class="subtitle">Zadajte prihlasovacie meno a heslo</p>
    </div>

<?php $errors = $message === null ? [] : [$message] ?>
<?php require dirname(__DIR__) . '/_Partials/errors.view.php' ?>

    <form class="form-panel" method="post" data-validate novalidate action="<?= $link->url('auth.login') ?>">
        <div class="field">
            <label for="username">Prihlasovacie meno</label>
            <input id="username" name="username" type="text" autocomplete="username" required autofocus>
        </div>
        <div class="field">
            <label for="password">Heslo</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <div class="form-actions">
            <button class="btn" type="submit" name="submit">Prihlásiť sa</button>
        </div>
    </form>
</main>
