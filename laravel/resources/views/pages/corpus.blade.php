<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-theme="light">

<head>
    <meta charset="UTF-8"><meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        try {
            document.documentElement.dataset.theme = JSON.parse(localStorage.getItem("lk-theme")) || "light"
        } catch {}
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ __('Loghat Kami — documenting and preserving the Kedah Malay dialect.') }}">
    <title>{{ __('Dialect Corpus · Loghat Kami') }}</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/heritage.css">
    <link rel="stylesheet" href="css/corpus.css">
    
    @include('partials.language-messages')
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

<body><a class="skip" href="#main">{{ __('Skip to content') }}</a>
    <header><a class="brand" href="index.html"><span class="brand-icon" aria-hidden="true"><svg viewBox="0 0 50 60"
                    fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M25 55V9M25 55Q4 42 6 22M25 55Q46 42 44 22M25 55Q9 28 15 11M25 55Q41 28 35 11"
                        stroke="currentColor" stroke-width="2" />
                    <path
                        d="M25 5Q13 17 25 27Q37 17 25 5M14 13Q4 24 18 32Q24 22 14 13M36 13Q46 24 32 32Q26 22 36 13M5 26Q1 39 18 43Q18 32 5 26M45 26Q49 39 32 43Q32 32 45 26M5 42Q9 54 23 55Q19 44 5 42M45 42Q41 54 27 55Q31 44 45 42"
                        fill="currentColor" />
                </svg></span><span>Loghat Kami<small>{{ __('OUR WORDS, OUR LIVING HERITAGE') }}</small></span></a>
        <nav aria-label="{{ __('Main navigation') }}"><a href="index.html">{{ __('Home') }}</a><a href="corpus.html" aria-current="page">{{ __('Corpus') }}</a><a href="contribute.html">{{ __('Contribute') }}</a><a href="about.html">{{ __('About Us') }}</a></nav>
        <div class="nav-actions">@include('partials.language-switch')<button id="theme" class="icon-button" aria-label="{{ __('Toggle colour theme') }}">☀</button><button id="profile" class="outline">{{ __('Account') }}</button><a class="button gold small" href="contribute.html">{{ __('+ Contribute') }}</a></div>
    </header>
    <main id="main" class="page corpus-page">
        <section class="corpus-hero">
            <div class="corpus-hero-text">
                <span class="eyebrow">{{ __('OUR DIALECT CORPUS') }}</span>
                <h1>{{ __('Which word are you looking for today?') }}</h1>
                <p>{{ __('Browse words from across Kedah, tap ▷ to hear them, and see how people really say them.') }}</p>
                <div class="corpus-quick" role="group" aria-label="{{ __('Quick searches') }}"><span>{{ __('Try') }}</span><button type="button" data-q="balah">balah</button><button type="button" data-q="awat">awat</button><button type="button" data-q="hang">hang</button><button type="button" data-q="ceqik">ceqik</button></div>
            </div>
            <div class="corpus-hero-art" aria-hidden="true"></div>
        </section>
        <p class="corpus-note"><b>{{ __('Verified corpus') }}</b> {{ __('Only language-expert-approved entries are shown.') }}</p>
        <form class="toolbar" id="corpus-form">
            <div class="search"><span>⌕</span><input id="corpus-search" placeholder="{{ __('Search words, meanings or sentences…') }}" aria-label="{{ __('Search the corpus') }}"><button class="search-submit" type="submit">{{ __('Search') }}</button></div><select id="district-filter" aria-label="{{ __('Filter by district') }}">
                <option value="">{{ __('All districts') }}</option>
            </select><select id="sort" aria-label="{{ __('Sort order') }}">
                <option value="az">{{ __('Word A–Z') }}</option>
                <option value="new">{{ __('Newest first') }}</option>
            </select><button class="outline" id="view-toggle">{{ __('Table view') }}</button>
        </form>
        <p class="muted" id="result-count" aria-live="polite"></p>
        <div id="corpus-results" class="word-grid"></div>
        <div id="pagination" class="pagination"></div>
    </main>
    <footer><a class="brand" href="index.html"><span class="brand-icon" aria-hidden="true"><svg viewBox="0 0 50 60"
                    fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M25 55V9M25 55Q4 42 6 22M25 55Q46 42 44 22M25 55Q9 28 15 11M25 55Q41 28 35 11"
                        stroke="currentColor" stroke-width="2" />
                    <path
                        d="M25 5Q13 17 25 27Q37 17 25 5M14 13Q4 24 18 32Q24 22 14 13M36 13Q46 24 32 32Q26 22 36 13M5 26Q1 39 18 43Q18 32 5 26M45 26Q49 39 32 43Q32 32 45 26M5 42Q9 54 23 55Q19 44 5 42M45 42Q41 54 27 55Q31 44 45 42"
                        fill="currentColor" />
                </svg></span><span>Loghat Kami<small>{{ __('LOCAL VOICES, SHARED HERITAGE') }}</small></span></a>
        <nav class="footer-nav" aria-label="{{ __('Footer navigation') }}"><a href="index.html">{{ __('Home') }}</a><a href="corpus.html">{{ __('Corpus') }}</a><a href="contribute.html">{{ __('Contribute') }}</a><a href="about.html">{{ __('About') }}</a></nav><span>{{ __('Loghat Kami FYP · 2026') }}</span>
    </footer>
    <dialog id="detail"><button class="dialog-close icon-button" aria-label="{{ __('Close') }}">✕</button>
        <div id="detail-content"></div>
    </dialog>
    <div id="toast" role="status"></div>
</body>

</html>
