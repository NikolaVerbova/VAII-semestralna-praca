<?php

/** @var \App\Models\User[] $users */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

use App\Models\User;

?>
<main>
  <div class="page-head">
    <h1>Správa používateľov</h1>
    <p class="subtitle">Účty a roly v aplikácii</p>
  </div>

  <p><a class="btn" href="<?= $link->url('admin.add') ?>">+ Pridať používateľa</a></p>

  <div class="room-stack">
  <?php foreach ($users as $account) : ?>
    <article class="room-box">
      <div class="room-head">
        <h3><?= e($account->getUsername()) ?></h3>
        <span class="room-floor"><?= e(User::ROLES[$account->getRole()] ?? '') ?></span>
      </div>
      <div class="room-buttons">
        <a class="btn btn-outline" href="<?= $link->url('admin.edit', ['id' => $account->getId()]) ?>">Upraviť</a>
        <?php if ($account->getId() !== $user->getId()) : ?>
        <form method="post" action="<?= $link->url('admin.delete') ?>">
          <input type="hidden" name="id" value="<?= $account->getId() ?>">
          <button class="btn btn-outline" type="submit">Zmazať</button>
        </form>
        <?php endif ?>
      </div>
    </article>
  <?php endforeach ?>
  </div>
</main>
