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
    <link rel="stylesheet" href="css/corpus.css?v=20261203-4">
    
    <script>window.loghatMessages = <?= json_encode(messages(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
    <script src="js/connected.js?v=20261203-4" defer></script>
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
<?php require __DIR__.'/includes/site-head.php'; ?>
</head>

<body><a class="skip" href="#main"><?= tr('Skip to content') ?></a>
    <?php require __DIR__.'/includes/site-header.php'; ?>
    <main id="main" class="page corpus-page">
        <section class="corpus-hero internal-banner">
            <div class="corpus-hero-text"><span class="eyebrow"><?= tr('THE KEDAH DIALECT COLLECTION') ?></span><h1><?= tr('Every word, a little of home.') ?></h1><p><?= tr('Discover the meanings, stories and familiar sounds of Kedah. Find a word, hear its pronunciation, and make it part of your own collection.') ?></p><span class="corpus-assurance"><?= siteIcon('shield') ?><?= tr('Reviewed by language experts. Shared by our community.') ?></span></div>
            <div class="corpus-landscape"><span><?= tr('Our words.') ?><br><em><?= tr('Our living heritage.') ?></em></span></div>
        </section>
        <section class="corpus-search-panel" aria-label="<?= tr('Explore the collection') ?>"><div class="corpus-search-heading"><h2><?= tr('Find a word that feels familiar.') ?></h2><span><?= tr('Search by word, meaning or example sentence') ?></span></div>
        <form class="toolbar" id="corpus-form">
            <label class="corpus-search-label"><span><?= tr('Search the corpus') ?></span><div class="search"><?= siteIcon('search') ?><input id="corpus-search" placeholder="<?= tr('What would you like to discover?') ?>" autocomplete="off"><button class="search-submit" type="submit"><?= tr('Search') ?></button></div></label>
            <label class="corpus-filter-label"><span><?= tr('District') ?></span><select id="district-filter"><option value=""><?= tr('All districts') ?></option></select></label>
            <label class="corpus-filter-label"><span><?= tr('Sort by') ?></span><select id="sort"><option value="az"><?= tr('Word A–Z') ?></option><option value="new"><?= tr('Newest first') ?></option></select></label>
        </form>
        <div class="corpus-search-bottom"><div class="corpus-quick" role="group" aria-label="<?= tr('Quick searches') ?>"><span><?= tr('Try a local favourite:') ?></span><button type="button" data-q="balah">balah</button><button type="button" data-q="awat">awat</button><button type="button" data-q="hang">hang</button><button type="button" data-q="ceqik">ceqik</button></div><button type="button" class="corpus-reset" id="corpus-reset"><?= tr('Clear filters') ?></button></div></section>
        <div class="corpus-results-heading"><div><span class="corpus-results-label"><?= tr('EXPLORE OUR WORDS') ?></span><p class="muted" id="result-count" aria-live="polite"><?= tr('Loading the collection…') ?></p></div><button class="outline" type="button" id="view-toggle"><?= siteIcon('book') ?><span><?= tr('Table view') ?></span></button></div>
        <div id="corpus-results" class="word-grid"></div>
        <div id="pagination" class="pagination"></div>
    </main>
    <?php require __DIR__.'/includes/site-footer.php'; ?>
    <dialog id="detail"><button class="dialog-close icon-button" aria-label="<?= tr('Close') ?>">✕</button>
        <div id="detail-content"></div>
    </dialog>
    <div id="toast" role="status"></div>
</body>

</html>
