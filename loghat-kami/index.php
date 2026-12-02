<?php
require __DIR__.'/includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="<?= language() ?>" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?= escape($_SESSION['csrf']) ?>">
    <script>
    try {
        document.documentElement.dataset.theme = JSON.parse(localStorage.getItem("lk-theme")) || "light"
    } catch {}
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= tr('Loghat Kami — documenting and preserving the Kedah Malay dialect.') ?>">
    <title><?= tr('Home · Loghat Kami') ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/heritage.css">
    <link rel="stylesheet" href="css/home-lower.css">

    <script>
    window.loghatMessages = <?= json_encode(messages(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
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
        <nav aria-label="<?= tr('Main navigation') ?>"><a href="index.php" aria-current="page"><?= tr('Home') ?></a><a
                href="corpus.php"><?= tr('Corpus') ?></a><a href="contribute.php"><?= tr('Contribute') ?></a><a
                href="about.php"><?= tr('About Us') ?></a></nav>
        <div class="nav-actions"><?php require __DIR__.'/includes/language-switch.php'; ?><button id="theme"
                class="icon-button" aria-label="<?= tr('Toggle colour theme') ?>">☀</button><button id="profile"
                class="outline"><?= tr('Account') ?></button><a class="button gold small"
                href="contribute.php"><?= tr('+ Contribute') ?></a></div>
    </header>
    <main id="main" class="home-page">
        <section class="hero">
            <img class="hero-image" src="assets/kedah-heritage.png"
                alt="<?= tr('Golden Kedah paddy fields beneath mountains, with coconut palms, a traditional wooden house and a farmer.') ?>"
                width="2172" height="724" fetchpriority="high">
            <div class="hero-content">
                <h1>Loghat Kami</h1>
                <h2><?= tr('Documenting, preserving and') ?><br><?= tr('celebrating the Kedah Malay dialect') ?></h2>
                <p><?= tr('A community platform to collect, document and celebrate the richness of our dialect for generations to come.') ?>
                </p>
                <form class="search hero-search" action="corpus.php"><span aria-hidden="true">⌕</span><input name="q"
                        aria-label="<?= tr('Search Kedah dialect words') ?>"
                        placeholder="<?= tr('Search Kedah dialect words…') ?>"><button
                        aria-label="<?= tr('Search') ?>"><?= tr('Search') ?></button></form>
                <div class="suggestions"><span><?= tr('Try searching:') ?></span><a
                        href="corpus.php?q=balah">balah</a><a href="corpus.php?q=nyior">nyior</a><a
                        href="corpus.php?q=agak">agak</a><a href="corpus.php?q=repek">repek</a><a
                        href="corpus.php?q=hang">hang</a></div>
            </div>
            <div class="heritage-ribbon"><?= tr('LANGUAGE') ?><br><?= tr('HERITAGE') ?><br><?= tr('IDENTITY') ?></div>
            <div class="hero-note"><strong><?= tr('From Kedah,') ?><br><?= tr('for generations to come.') ?></strong>
            </div>
        </section>
        <div class="home-lower">
            <section class="stats" id="home-stats" aria-label="<?= tr('Corpus statistics') ?>"></section>
            <section class="section featured-section">
                <div class="section-heading">
                    <div><span class="section-kicker"><?= tr('THE WORDS THAT CONNECT US') ?></span>
                        <h2><?= tr('Small words. A world of stories.') ?></h2>
                        <p><?= tr('Discover the everyday words and stories shared by our community.') ?></p>
                    </div><a href="corpus.php" class="text-link"><?= tr('View all words →') ?></a>
                </div>
                <div class="featured-shell"><button class="carousel-arrow previous" id="featured-previous"
                        aria-label="<?= tr('Previous featured words') ?>">‹</button>
                    <div id="featured" class="word-grid"></div><button class="carousel-arrow next" id="featured-next"
                        aria-label="<?= tr('Next featured words') ?>">›</button>
                </div>
            </section>
            <section class="section journey-section">
                <div class="section-heading">
                    <div><span class="section-kicker"><?= tr('MAKE YOURSELF AT HOME') ?></span>
                        <h2><?= tr('How will you be part of the story?') ?></h2>
                        <p><?= tr('Join Loghat Kami and play a part in preserving our language heritage.') ?></p>
                    </div>
                </div>
                <div class="journey-grid">
                    <a class="journey-card" href="corpus.php"><span
                            class="journey-icon teal">▤</span><span><strong><?= tr('Explore the corpus') ?></strong><small><?= tr('Discover the words and expressions of the Kedah dialect.') ?></small></span><b
                            aria-hidden="true">›</b></a>
                    <a class="journey-card" href="contribute.php"><span
                            class="journey-icon amber">＋</span><span><strong><?= tr('Contribute a word') ?></strong><small><?= tr('Share your knowledge and pronunciation with the community.') ?></small></span><b
                            aria-hidden="true">›</b></a>
                    <a class="journey-card" href="expert-login.php"><span
                            class="journey-icon red">♧</span><span><strong><?= tr('Professional expert access') ?></strong><small><?= tr('Approved experts review contributions for accuracy and authenticity.') ?></small></span><b
                            aria-hidden="true">›</b></a>
                    <a class="journey-card" href="about.php"><span
                            class="journey-icon cream">♧</span><span><strong><?= tr('About Loghat Kami') ?></strong><small><?= tr('Get to know our mission and our shared vision.') ?></small></span><b
                            aria-hidden="true">›</b></a>
                </div>
            </section>
            <section class="section how-section">
                <div class="section-heading">
                    <div><span class="section-kicker"><?= tr('FROM A SINGLE WORD TO A SHARED HERITAGE') ?></span>
                        <h2><?= tr('Your contribution makes a difference.') ?></h2>
                        <p><?= tr('Three simple steps help turn local knowledge into a lasting resource.') ?></p>
                    </div>
                </div>
                <div class="how-grid">
                    <div><span class="how-icon">♧</span><span>
                            <h3><?= tr('Share what you know') ?></h3>
                            <p><?= tr('Share dialect words, meanings, example sentences and audio.') ?></p>
                        </span></div><span class="flow-arrow" aria-hidden="true">→</span>
                    <div><span class="how-icon mint">✧</span><span>
                            <h3><?= tr('A thoughtful first check') ?></h3>
                            <p><?= tr('We check for missing details and possible duplicates.') ?></p>
                        </span></div><span class="flow-arrow" aria-hidden="true">→</span>
                    <div><span class="how-icon blue">♙</span><span>
                            <h3><?= tr('Reviewed, then shared') ?></h3>
                            <p><?= tr('Experts review and approve entries before they join the corpus.') ?></p>
                        </span></div>
                </div>
            </section>
        </div>
    </main>
    <footer><a class="brand" href="index.php"><span class="brand-icon" aria-hidden="true"><svg viewBox="0 0 50 60"
                    fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M25 55V9M25 55Q4 42 6 22M25 55Q46 42 44 22M25 55Q9 28 15 11M25 55Q41 28 35 11"
                        stroke="currentColor" stroke-width="2" />
                    <path
                        d="M25 5Q13 17 25 27Q37 17 25 5M14 13Q4 24 18 32Q24 22 14 13M36 13Q46 24 32 32Q26 22 36 13M5 26Q1 39 18 43Q18 32 5 26M45 26Q49 39 32 43Q32 32 45 26M5 42Q9 54 23 55Q19 44 5 42M45 42Q41 54 27 55Q31 44 45 42"
                        fill="currentColor" />
                </svg></span><span>Loghat Kami<small><?= tr('LOCAL VOICES, SHARED HERITAGE') ?></small></span></a>
        <nav class="footer-nav" aria-label="<?= tr('Footer navigation') ?>"><a href="index.php"><?= tr('Home') ?></a><a
                href="corpus.php"><?= tr('Corpus') ?></a><a href="contribute.php"><?= tr('Contribute') ?></a><a
                href="about.php"><?= tr('About') ?></a></nav><span><?= tr('Loghat Kami FYP · 2026') ?></span>
    </footer>
    <dialog id="detail"><button class="dialog-close icon-button" aria-label="<?= tr('Close') ?>">✕</button>
        <div id="detail-content"></div>
    </dialog>
    <div id="toast" role="status"></div>
</body>

</html>