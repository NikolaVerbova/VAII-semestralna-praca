<?php

/** @var \App\Models\User[] $users */
/** @var \App\Models\Room[] $rooms */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

use App\Models\User;

?>
<main>
    <div class="page-head">
        <h1>Správa používateľov</h1>
        <p class="subtitle">Účty, roly a pridelené miestnosti</p>
    </div>
    <p class="add-button"><a class="btn" href="<?= $link->url('admin.add') ?>">+ Pridať používateľa</a></p>

    <div class="room-stack">
    <?php $usernames = [];
        foreach ($users as $owner) {
                $usernames[$owner->getId()] = $owner->getUsername();
        } ?>
    <?php foreach ($users as $account) : ?>
                <?php $own = array_filter($rooms, fn($room) => $room->getUserId() === $account->getId());
                $others = array_filter($rooms, fn($room) => $room->getUserId() !== $account->getId()); ?>
        <article class="room-box">
            <div class="room-head">
                <h3><?= e($account->getUsername()) ?></h3>
                <span class="room-floor"><?= e(User::ROLES[$account->getRole()] ?? '') ?></span>
            </div>

                <?php if (count($own) === 0) : ?>
            <p class="room-desc">Žiadne pridelené miestnosti.</p>
                <?php else : ?>
            <ul class="user-rooms">
                        <?php foreach ($own as $room) : ?>
                <li>
                    <form method="post" action="<?= $link->url('admin.removeRoom') ?>" data-confirm="Naozaj odobrať miestnosť?">
                        <input type="hidden" name="id" value="<?= $account->getId() ?>">
                        <input type="hidden" name="roomId" value="<?= $room->getId() ?>">
                        <span><?= e($room->getName()) ?></span>
                        <button class="btn btn-outline" type="submit"
                                        aria-label="Odobrať miestnosť <?= e($room->getName()) ?>">Odobrať</button>
                    </form>
                </li>
                        <?php endforeach ?>
            </ul>
                <?php endif ?>

                <?php if (count($others) > 0) : ?>
            <form class="add-room" method="post" action="<?= $link->url('admin.addRoom') ?>">
                <input type="hidden" name="id" value="<?= $account->getId() ?>">
                <select name="roomId" required aria-label="Miestnosť pre <?= e($account->getUsername()) ?>">
                    <option value="">Vyberte miestnosť</option>
                        <?php foreach ($others as $room) : ?>
                    <option value="<?= $room->getId() ?>"><?= e($room->getName()) ?> (<?=
                            e($room->getUserId() === null ? 'bez vlastníka' : $usernames[$room->getUserId()]) ?>)</option>
                        <?php endforeach ?>
                </select>
                <button class="btn" type="submit">Pridať miestnosť</button>
            </form>
                <?php endif ?>

            <div class="room-buttons">
                <a class="btn btn-outline" href="<?= $link->url('admin.edit', ['id' => $account->getId()]) ?>">Upraviť</a>
                <?php if ($account->getId() !== $user->getId()) : ?>
                <form method="post" action="<?= $link->url('admin.delete') ?>" data-confirm="Naozaj zmazať používateľa aj jeho hodnotenia?">
                    <input type="hidden" name="id" value="<?= $account->getId() ?>">
                    <button class="btn btn-outline" type="submit">Zmazať</button>
                </form>
                <?php endif ?>
            </div>
        </article>
    <?php endforeach ?>
    </div>
</main>
