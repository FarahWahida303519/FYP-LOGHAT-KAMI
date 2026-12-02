<?php
require __DIR__.'/includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="<?= language() ?>" data-theme="light">

<head>
    <meta charset="UTF-8"><meta name="csrf-token" content="<?= escape($_SESSION['csrf']) ?>">
    <script>try{document.documentElement.dataset.theme=JSON.parse(localStorage.getItem("lk-theme"))||"light"}catch{}</script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= tr('Loghat Kami — documenting and preserving the Kedah Malay dialect.') ?>">
    <title><?= tr('About Us · Loghat Kami') ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/heritage.css">
    
    <script>window.loghatMessages = <?= json_encode(messages(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
    <script src="js/connected.js?v=20261203-2" defer></script>
<?php require __DIR__.'/includes/site-head.php'; ?>
</head>

<body><a class="skip" href="#main"><?= tr('Skip to content') ?></a>
    <?php require __DIR__.'/includes/site-header.php'; ?>
    <main id="main" class="page">
        <div class="page-intro internal-banner"><span class="eyebrow"><?= tr('FROM KEDAH, FOR GENERATIONS TO COME') ?></span>
            <h1><?= tr('A language inherited.') ?><br><em><?= tr('A responsibility shared.') ?></em></h1>
            <p><?= tr('Loghat Kami documents the Kedah Malay dialect through community participation and language expert review.') ?></p>
        </div>
        <div class="about-grid">
            <section class="panel">
                <h2><?= tr('Every voice belongs') ?></h2>
                <p><?= tr('Words, meanings, sentence contexts and pronunciation help us understand the unique language passed down through generations.') ?></p>
                <p><?= tr('This project focuses on text and audio collection, AI-assisted preliminary screening and final decisions by language experts.') ?></p><a class="button gold" href="contribute.php"><?= tr('Be part of the story ↗') ?></a>
            </section>
            <section class="panel"><span class="eyebrow"><?= tr('ABOUT THIS PROTOTYPE') ?></span>
                <h2>Voices of the North</h2>
                <p><?= tr('An AI-Assisted Crowdsourcing System for Documenting Kedah Malay Dialect') ?></p>
                <p><?= tr('Final Year Project · Farah Wahida Binti Ahmad Faizu') ?><br><?= tr('Supervisor: Dr Musyrifah Binti Mahmod') ?></p>
                <p class="muted"><?= tr('The database stores accounts, contributions, audio metadata and expert decisions. Preliminary text checks currently use rules; AI integration remains a separate phase.') ?></p>
            </section>
        </div>
    </main>
    <?php require __DIR__.'/includes/site-footer.php'; ?>
    <dialog id="detail"><button class="dialog-close icon-button" aria-label="<?= tr('Close') ?>">✕</button>
        <div id="detail-content"></div>
    </dialog>
    <div id="toast" role="status"></div>
</body>

</html>
