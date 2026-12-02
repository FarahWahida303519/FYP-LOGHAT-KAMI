<div class="language-switch" role="group" aria-label="<?= tr('Language') ?>">
    <?php foreach (['en'=>'English','ms'=>'Bahasa Melayu'] as $code=>$name): ?>
        <a href="?<?= escape(http_build_query(array_merge($_GET,['lang'=>$code]))) ?>" lang="<?= $code ?>" title="<?= $name ?>" aria-label="<?= $name ?>" <?= language()===$code?'aria-current="true"':'' ?>><?= $code==='ms'?'BM':'EN' ?></a>
    <?php endforeach ?>
</div>
