<?php
require __DIR__.'/includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="<?= language() ?>" data-theme="light">

<head>
    <meta charset="UTF-8"><meta name="csrf-token" content="<?= escape($_SESSION['csrf']) ?>">
    <script>
        try {
            document.documentElement.dataset.theme = JSON.parse(localStorage.getItem("lk-theme")) || "light"
        } catch {}
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= tr('Loghat Kami — documenting and preserving the Kedah Malay dialect.') ?>">
    <title><?= tr('Dialect Corpus · Loghat Kami') ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/heritage.css">
    <link rel="stylesheet" href="css/corpus.css">
    
    <script>window.loghatMessages = <?= json_encode(messages(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
    <script src="js/connected.js" defer></script>
    <script defer>
        document.addEventListener("DOMContentLoaded", function() {
            var i = document.getElementById("corpus-search");
            document.querySelectorAll(".corpus-quick button").forEach(function(b) {
                b.addEventListener("click", function() {
                    i.value = b.dataset.q;
                    i.dispatchEvent(new Event("input", {
                        bubbles: true
                    }));
                    i.focus()
                })
            })
        })
    </script>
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
        <nav aria-label="<?= tr('Main navigation') ?>"><a href="index.php"><?= tr('Home') ?></a><a href="corpus.php" aria-current="page"><?= tr('Corpus') ?></a><a href="contribute.php"><?= tr('Contribute') ?></a><a href="about.php"><?= tr('About Us') ?></a></nav>
        <div class="nav-actions"><?php require __DIR__.'/includes/language-switch.php'; ?><button id="theme" class="icon-button" aria-label="<?= tr('Toggle colour theme') ?>">☀</button><button id="profile" class="outline"><?= tr('Account') ?></button><a class="button gold small" href="contribute.php"><?= tr('+ Contribute') ?></a></div>
    </header>
    <main id="main" class="page corpus-page">
        <section class="corpus-hero">
            <div class="corpus-hero-text">
                <span class="eyebrow"><?= tr('OUR DIALECT CORPUS') ?></span>
                <h1><?= tr('Which word are you looking for today?') ?></h1>
                <p><?= tr('Browse words from across Kedah, tap ▷ to hear them, and see how people really say them.') ?></p>
                <div class="corpus-quick" role="group" aria-label="<?= tr('Quick searches') ?>"><span><?= tr('Try') ?></span><button type="button" data-q="balah">balah</button><button type="button" data-q="awat">awat</button><button type="button" data-q="hang">hang</button><button type="button" data-q="ceqik">ceqik</button></div>
            </div>
            <div class="corpus-hero-art" aria-hidden="true"></div>
        </section>
        <p class="corpus-note"><b><?= tr('Verified corpus') ?></b> <?= tr('Only language-expert-approved entries are shown.') ?></p>
        <form class="toolbar" id="corpus-form">
            <div class="search"><span>⌕</span><input id="corpus-search" placeholder="<?= tr('Search words, meanings or sentences…') ?>" aria-label="<?= tr('Search the corpus') ?>"><button class="search-submit" type="submit"><?= tr('Search') ?></button></div><select id="district-filter" aria-label="<?= tr('Filter by district') ?>">
                <option value=""><?= tr('All districts') ?></option>
            </select><select id="sort" aria-label="<?= tr('Sort order') ?>">
                <option value="az"><?= tr('Word A–Z') ?></option>
                <option value="new"><?= tr('Newest first') ?></option>
            </select><button class="outline" id="view-toggle"><?= tr('Table view') ?></button>
        </form>
        <p class="muted" id="result-count" aria-live="polite"></p>
        <div id="corpus-results" class="word-grid"></div>
        <div id="pagination" class="pagination"></div>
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
