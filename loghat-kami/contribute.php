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
    <script src="js/connected.js" defer></script>
</head>

<body><a class="skip" href="#main"><?= tr('Skip to content') ?></a>
    <header><a class="brand" href="index.php"><span class="brand-icon" aria-hidden="true"><svg viewBox="0 0 50 60"
                    fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M25 55V9M25 55Q4 42 6 22M25 55Q46 42 44 22M25 55Q9 28 15 11M25 55Q41 28 35 11"
                        stroke="currentColor" stroke-width="2" />
                    <path
                        d="M25 5Q13 17 25 27Q37 17 25 5M14 13Q4 24 18 32Q24 22 14 13M36 13Q46 24 32 32Q26 22 36 13M5 26Q1 39 18 43Q18 32 5 26M45 26Q49 39 32 43Q32 32 45 26M5 42Q9 54 23 55Q19 44 5 42M45 42Q41 54 27 55Q31 44 45 42"
                        fill="currentColor" />
                </svg></span><span>Loghat Kami<small><?= tr('OUR WORDS, OUR LIVING HERITAGE') ?></small></span></a>
        <nav aria-label="<?= tr('Main navigation') ?>"><a href="index.php"><?= tr('Home') ?></a><a href="corpus.php"><?= tr('Corpus') ?></a><a href="contribute.php" aria-current="page"><?= tr('Contribute') ?></a><a href="submissions.php"><?= tr('My submissions') ?></a><a href="about.php"><?= tr('About Us') ?></a></nav>
        <div class="nav-actions"><?php require __DIR__.'/includes/language-switch.php'; ?><button id="theme" class="icon-button" aria-label="<?= tr('Toggle colour theme') ?>">☀</button><button id="profile" class="outline"><?= tr('Account') ?></button><a class="button gold small" href="contribute.php"><?= tr('+ Contribute') ?></a></div>
    </header>
    <main id="main" class="page">
        <div class="page-intro"><span class="eyebrow"><?= tr('YOUR VOICE MATTERS') ?></span>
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
    <footer><a class="brand" href="index.php"><span class="brand-icon" aria-hidden="true"><svg viewBox="0 0 50 60"
                    fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M25 55V9M25 55Q4 42 6 22M25 55Q46 42 44 22M25 55Q9 28 15 11M25 55Q41 28 35 11"
                        stroke="currentColor" stroke-width="2" />
                    <path
                        d="M25 5Q13 17 25 27Q37 17 25 5M14 13Q4 24 18 32Q24 22 14 13M36 13Q46 24 32 32Q26 22 36 13M5 26Q1 39 18 43Q18 32 5 26M45 26Q49 39 32 43Q32 32 45 26M5 42Q9 54 23 55Q19 44 5 42M45 42Q41 54 27 55Q31 44 45 42"
                        fill="currentColor" />
                </svg></span><span>Loghat Kami<small><?= tr('LOCAL VOICES, SHARED HERITAGE') ?></small></span></a>
        <nav class="footer-nav" aria-label="<?= tr('Footer navigation') ?>"><a href="index.php"><?= tr('Home') ?></a><a href="corpus.php"><?= tr('Corpus') ?></a><a href="contribute.php"><?= tr('Contribute') ?></a><a href="about.php"><?= tr('About') ?></a></nav><span><?= tr('Loghat Kami FYP · 2026') ?></span>
    </footer>
    <dialog id="detail"><button class="dialog-close icon-button" aria-label="<?= tr('Close') ?>">✕</button>
        <div id="detail-content"></div>
    </dialog>
    <div id="toast" role="status"></div>
</body>

</html>
