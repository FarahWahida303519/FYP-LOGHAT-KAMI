<?php
function siteIcon(string $name): string {
    $icons=[
        'bookmark'=>'<path d="M5 2h14v20l-7-5-7 5Z"/>',
        'star'=>'<path d="m12 2 3 6 7 1-5 5 1 8-6-4-6 4 1-8-5-5 7-1Z"/>',
        'plus'=>'<path d="M12 3v18M3 12h18"/>',
        'clock'=>'<circle cx="12" cy="12" r="10"/><path d="M12 6v7l4 2"/>',
        'search'=>'<circle cx="10" cy="10" r="7"/><path d="m15 15 7 7"/>',
        'trash'=>'<path d="M3 6h18M9 6V2h6v4M5 6l1 16h12l1-16M10 10v8m4-8v8"/>',
        'book'=>'<path d="M12 5C8 2 2 3 2 3v17s6-1 10 2c4-3 10-2 10-2V3s-6-1-10 2Zm0 0v17"/>',
        'voice'=>'<rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 10a7 7 0 0 0 14 0M12 17v5m-4 0h8"/>',
        'shield'=>'<path d="m12 2 9 4v6c0 5-9 10-9 10S3 17 3 12V6Z"/><path d="m7 12 3 3 7-7"/>',
        'sun'=>'<circle cx="12" cy="12" r="4"/><path d="M12 1v2m0 18v2M1 12h2m18 0h2M4 4l2 2m12 12 2 2M4 20l2-2M18 6l2-2"/>',
        'moon'=>'<path d="M20 15A9 9 0 0 1 9 4a9 9 0 1 0 11 11Z"/>',
        'menu'=>'<path d="M3 6h18M3 12h18M3 18h18"/>',
        'user'=>'<circle cx="12" cy="7" r="4"/><path d="M4 22v-4a8 8 0 0 1 16 0v4"/>',
        'arrow'=>'<path d="M4 12h16m-6-6 6 6-6 6"/>',
        'leaf'=>'<path d="M3 21C2 5 13 3 21 3c0 8-2 19-18 18Zm0 0L17 7"/>',
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($icons[$name] ?? $icons['leaf']).'</svg>';
}
function siteBrand(): string {
    return '<a class="site-brand" href="index.php" aria-label="Loghat Kami — '.tr('Home').'"><span class="site-logo-mark" aria-hidden="true"><svg viewBox="0 0 50 60" fill="none"><path d="M25 55V9M25 55Q4 42 6 22M25 55Q46 42 44 22M25 55Q9 28 15 11M25 55Q41 28 35 11" stroke="currentColor" stroke-width="2"/><path d="M25 5Q13 17 25 27Q37 17 25 5M14 13Q4 24 18 32Q24 22 14 13M36 13Q46 24 32 32Q26 22 36 13M5 26Q1 39 18 43Q18 32 5 26M45 26Q49 39 32 43Q32 32 45 26M5 42Q9 54 23 55Q19 44 5 42M45 42Q41 54 27 55Q31 44 45 42" fill="currentColor"/></svg></span><span>Loghat Kami<small>'.tr('OUR WORDS, OUR LIVING HERITAGE').'</small></span></a>';
}
