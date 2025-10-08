<?php if (!empty($errors)) : ?>
    <?php foreach ($errors as $error) : ?>
        <div class="flex items-center justify-start mb-4 text-red-600 dark:text-white">
            <span class="pr-2 text-start"><?= esc($error) ?></span>
        </div>
    <?php endforeach ?>
<?php endif ?>
