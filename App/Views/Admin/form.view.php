<?php

/** @var \App\Models\User $account */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */

use App\Models\User;

?>
<main>
  <div class="page-head">
    <h1><?= $account->getId() ? 'Úprava používateľa' : 'Nový používateľ' ?></h1>
  </div>

<?php if (count($errors) > 0) : ?>
  <div class="alert" role="alert">
    <?php foreach ($errors as $error) : ?>
      <p><?= e($error) ?></p>
    <?php endforeach ?>
  </div>
<?php endif ?>

  <form class="form-panel" method="post" action="<?= $link->url('admin.save') ?>">
    <input type="hidden" name="id" value="<?= $account->getId() ?>">
    <div class="field">
      <label for="username">Prihlasovacie meno</label>
      <input id="username" name="username" type="text" maxlength="50" required
             value="<?= e($account->getUsername() ?? '') ?>">
    </div>
    <div class="field">
      <label for="password">Heslo<?= $account->getId() ? ' (prázdne = bez zmeny)' : '' ?></label>
      <input id="password" name="password" type="password" minlength="8" autocomplete="new-password"
             <?= $account->getId() ? '' : 'required' ?>>
    </div>
    <div class="field">
      <label for="role">Rola</label>
      <select id="role" name="role">
<?php foreach (User::ROLES as $value => $label) : ?>
        <option value="<?= $value ?>"<?= $account->getRole() === $value ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach ?>
      </select>
    </div>
    <div class="form-actions">
      <button class="btn" type="submit">Uložiť</button>
      <a class="btn btn-outline" href="<?= $link->url('admin.index') ?>">Späť</a>
    </div>
  </form>
</main>
