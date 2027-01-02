<?php

/** @var string[] $errors */
?>
<?php if (count($errors) > 0) : ?>
    <div class="alert" role="alert">
        <?php foreach ($errors as $error) : ?>
            <p><?= e($error) ?></p>
        <?php endforeach ?>
    </div>
<?php endif ?>
