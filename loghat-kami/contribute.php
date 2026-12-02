<?php
require __DIR__.'/includes/bootstrap.php';
requireMember();
?>
<!DOCTYPE html>
<html lang="<?= language() ?>" data-theme="light">

<head>
    <meta charset="UTF-8"><meta name="csrf-token" content="<?= escape($_SESSION['csrf']) ?>">
    <script>try{document.documentElement.dataset.theme=JSON.parse(localStorage.getItem("lk-theme"))||"light"}catch{}</script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= tr('Loghat Kami — documenting and preserving the Kedah Malay dialect.') ?>">
    <title><?= tr('Contribute · Loghat Kami') ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/heritage.css">
    
    <script>window.loghatMessages = <?= json_encode(messages(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
    <script src="js/connected.js?v=20261203-2" defer></script>
<?php require __DIR__.'/includes/site-head.php'; ?>
</head>

<body><a class="skip" href="#main"><?= tr('Skip to content') ?></a>
    <?php require __DIR__.'/includes/site-header.php'; ?>
    <main id="main" class="page">
        <div class="page-intro internal-banner"><span class="eyebrow"><?= tr('YOUR VOICE MATTERS') ?></span>
            <h1><?= tr('Contribute a dialect word') ?></h1>
            <p><?= tr('Help us document the language that is part of our everyday lives.') ?></p>
        </div>
        <div class="workflow"><span class="active"><?= tr('01 Word information') ?></span><span><?= tr('02 Preliminary screening') ?></span><span><?= tr('03 Expert review') ?></span></div>
        <form method="post" id="contribution" class="contribution-layout">
            <section class="panel">
                <h2><?= tr('Word information') ?></h2>
                <p class="muted"><?= tr('Fields marked * are required.') ?></p><label><?= tr('Dialect word *') ?><input name="word" required
                        maxlength="80" placeholder="<?= tr('Example: balah') ?>"></label><label><?= tr('Meaning in standard Malay *') ?><textarea
                        name="contextual_meaning" required maxlength="1000"
                        placeholder="<?= tr('Explain what this word means…') ?>"></textarea></label><label><?= tr('Example sentence *') ?><textarea
                        name="example_sentence" required maxlength="1000"
                        placeholder="<?= tr('Example: Dia balah kayu tu jadi dua.') ?>"></textarea></label><label><?= tr('Word category (optional)') ?><input name="word_category" maxlength="255" placeholder="<?= tr('For example: noun') ?>"></label>
            </section>
            <aside>
                <section class="panel">
                    <h2><?= tr('Origin & pronunciation') ?></h2><label><?= tr('Loghat area *') ?><select name="area_id" required><option value=""><?= tr('Select Hulu or Hilir') ?></option></select></label><label><?= tr('District *') ?><select name="district_id" required>
                            <option value=""><?= tr('Select a district') ?></option>
                        </select></label>
                    <div class="location-card">⌖
                        <div><strong><?= tr('Every place has its own story.') ?></strong><small><?= tr('Location helps document regional dialect variations.') ?></small></div>
                    </div><label class="upload">↑<strong><?= tr('Upload word pronunciation') ?></strong><small><?= tr('MP3, WAV, OGG or M4A · maximum 5 MB') ?></small><input type="file" name="word_audio" accept="audio/*,.m4a"></label><audio id="audio-preview" controls hidden></audio><button type="button" class="outline full" id="record"><?= tr('● Record pronunciation') ?></button>
                    <label class="upload"><strong><?= tr('Upload example-sentence audio') ?></strong><small><?= tr('MP3, WAV, OGG, M4A or WebM · maximum 5 MB') ?></small><input type="file" name="sentence_audio" accept="audio/*,.m4a"></label><button type="button" class="outline full" id="record-sentence"><?= tr('● Record example sentence') ?></button><audio id="sentence-preview" controls hidden></audio><p id="audio-status" class="muted" role="status"><?= tr('Recordings are optional. To record here, allow access to your microphone.') ?>
                    </p>
                </section>
                <div class="notice">✦ <span><?= tr('An expert will review your contribution before it appears in the corpus.') ?></span></div>
            </aside>
            <div class="form-actions"><button type="button" class="outline" id="save-draft"><?= tr('Save draft') ?></button><button class="button gold" type="submit"><?= tr('Submit for screening ↗') ?></button></div>
        </form>
    </main>
    <?php require __DIR__.'/includes/site-footer.php'; ?>
    <dialog id="detail"><button class="dialog-close icon-button" aria-label="<?= tr('Close') ?>">✕</button>
        <div id="detail-content"></div>
    </dialog>
    <div id="toast" role="status"></div>
</body>

</html>
