<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-theme="light">

<head>
    <meta charset="UTF-8"><meta name="csrf-token" content="{{ csrf_token() }}">
    <script>try{document.documentElement.dataset.theme=JSON.parse(localStorage.getItem("lk-theme"))||"light"}catch{}</script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ __('Loghat Kami — documenting and preserving the Kedah Malay dialect.') }}">
    <title>{{ __('Contribute · Loghat Kami') }}</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/heritage.css">
    
    @include('partials.language-messages')
    <script src="js/connected.js" defer></script>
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
        <nav aria-label="{{ __('Main navigation') }}"><a href="index.html">{{ __('Home') }}</a><a href="corpus.html">{{ __('Corpus') }}</a><a href="contribute.html" aria-current="page">{{ __('Contribute') }}</a><a href="submissions.html">{{ __('My submissions') }}</a><a href="about.html">{{ __('About Us') }}</a></nav>
        <div class="nav-actions">@include('partials.language-switch')<button id="theme" class="icon-button" aria-label="{{ __('Toggle colour theme') }}">☀</button><button id="profile" class="outline">{{ __('Account') }}</button><a class="button gold small" href="contribute.html">{{ __('+ Contribute') }}</a></div>
    </header>
    <main id="main" class="page">
        <div class="page-intro"><span class="eyebrow">{{ __('YOUR VOICE MATTERS') }}</span>
            <h1>{{ __('Contribute a dialect word') }}</h1>
            <p>{{ __('Help us document the language that is part of our everyday lives.') }}</p>
        </div>
        <div class="workflow"><span class="active">{{ __('01 Word information') }}</span><span>{{ __('02 Preliminary screening') }}</span><span>{{ __('03 Expert review') }}</span></div>
        <form method="post" id="contribution" class="contribution-layout">
            <section class="panel">
                <h2>{{ __('Word information') }}</h2>
                <p class="muted">{{ __('Fields marked * are required.') }}</p><label>{{ __('Dialect word *') }}<input name="word" required
                        maxlength="80" placeholder="{{ __('Example: balah') }}"></label><label>{{ __('Meaning in standard Malay *') }}<textarea
                        name="contextual_meaning" required maxlength="1000"
                        placeholder="{{ __('Explain what this word means…') }}"></textarea></label><label>{{ __('Example sentence *') }}<textarea
                        name="example_sentence" required maxlength="1000"
                        placeholder="{{ __('Example: Dia balah kayu tu jadi dua.') }}"></textarea></label><label>{{ __('Word category (optional)') }}<input name="word_category" maxlength="255" placeholder="{{ __('For example: noun') }}"></label>
            </section>
            <aside>
                <section class="panel">
                    <h2>{{ __('Origin & pronunciation') }}</h2><label>{{ __('Loghat area *') }}<select name="area_id" required><option value="">{{ __('Select Hulu or Hilir') }}</option></select></label><label>{{ __('District *') }}<select name="district_id" required>
                            <option value="">{{ __('Select a district') }}</option>
                        </select></label>
                    <div class="location-card">⌖
                        <div><strong>{{ __('Every place has its own story.') }}</strong><small>{{ __('Location helps document regional dialect variations.') }}</small></div>
                    </div><label class="upload">↑<strong>{{ __('Upload word pronunciation') }}</strong><small>{{ __('MP3, WAV, OGG or M4A · maximum 5 MB') }}</small><input type="file" name="word_audio" accept="audio/*,.m4a"></label><audio id="audio-preview" controls hidden></audio><button type="button" class="outline full" id="record">{{ __('● Record pronunciation') }}</button>
                    <label class="upload"><strong>{{ __('Upload example-sentence audio') }}</strong><small>{{ __('MP3, WAV, OGG, M4A or WebM · maximum 5 MB') }}</small><input type="file" name="sentence_audio" accept="audio/*,.m4a"></label><button type="button" class="outline full" id="record-sentence">{{ __('● Record example sentence') }}</button><audio id="sentence-preview" controls hidden></audio><p id="audio-status" class="muted" role="status">{{ __('Recordings are optional. To record here, allow access to your microphone.') }}
                    </p>
                </section>
                <div class="notice">✦ <span>{{ __('An expert will review your contribution before it appears in the corpus.') }}</span></div>
            </aside>
            <div class="form-actions"><button type="button" class="outline" id="save-draft">{{ __('Save draft') }}</button><button class="button gold" type="submit">{{ __('Submit for screening ↗') }}</button></div>
        </form>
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
