<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
?>
<main>
  <div class="page-head">
    <h1>Prihlásiť sa</h1>
    <p class="subtitle">Zadajte prihlasovacie meno a heslo</p>
  </div>

<?php if ($message !== null) : ?>
  <div class="alert" role="alert"><p><?= e($message) ?></p></div>
<?php endif ?>

  <form class="form-panel" method="post" action="<?= $link->url('auth.login') ?>">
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
