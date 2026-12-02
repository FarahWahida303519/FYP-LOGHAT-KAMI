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
    <title><?= tr('Preliminary Screening · Loghat Kami') ?></title>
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
        <nav aria-label="<?= tr('Main navigation') ?>"><a href="index.php"><?= tr('Home') ?></a><a href="corpus.php"><?= tr('Corpus') ?></a><a href="contribute.php"><?= tr('Contribute') ?></a><a href="about.php"><?= tr('About Us') ?></a></nav>
        <div class="nav-actions"><?php require __DIR__.'/includes/language-switch.php'; ?><button id="theme" class="icon-button" aria-label="<?= tr('Toggle colour theme') ?>">☀</button><button id="profile" class="outline"><?= tr('Account') ?></button><a class="button gold small" href="contribute.php"><?= tr('+ Contribute') ?></a></div>
    </header>
    <main id="main" class="page">
        <div class="page-intro"><span class="eyebrow"><?= tr('STEP TWO') ?></span>
            <h1><?= tr('Preliminary screening results') ?></h1>
            <p><?= tr('Basic rule checks to support the expert review process.') ?></p>
        </div>
        <div class="notice">ⓘ <span><strong><?= tr('Preliminary rule checks.') ?></strong> <?= tr('No AI model is connected yet. These results do not verify linguistic accuracy or analyse pronunciation.') ?></span></div>
        <div id="screening-content" class="screen-grid"></div>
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
