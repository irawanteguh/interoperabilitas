<?php
$homeUrl = base_url();
$welcomeUrl = site_url('additional/welcomepage');
$destination = ! empty($_SESSION['user_id']) ? $welcomeUrl : $homeUrl;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>404 · Page Not Found</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; color: #234a54; font: 1rem/1.6 system-ui, sans-serif; background: radial-gradient(ellipse at 50% 36%, #e2f3f1, #f9fcfc 67%); }
        main { min-height: 100vh; min-height: 100svh; display: grid; place-content: center; justify-items: center; padding: 1.25rem; text-align: center; }
        .scene { display: block; width: min(100%, clamp(290px, 64vw, 780px)); max-height: 48svh; overflow: visible; }
        .status { display: inline-flex; align-items: center; gap: .5rem; margin: .8rem 0; padding: .3rem .7rem; border-radius: 2rem; background: #fff4d6; color: #805800; font-size: .8rem; font-weight: 700; }
        .status::before { content: ""; width: .45rem; height: .45rem; border-radius: 50%; background: currentColor; }
        h1 { margin: 0; font-size: clamp(1.85rem, 5vw, 3.75rem); line-height: 1.12; letter-spacing: -.045em; }
        p { max-width: 46ch; margin: .85rem 0 1.5rem; }
        .actions { display: flex; flex-wrap: wrap; justify-content: center; gap: .65rem; }
        .actions a { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; min-height: 46px; padding: .6rem 1rem; border: 1px solid #9bbfbd; border-radius: .7rem; color: #234a54; background: #fff; text-decoration: none; font-weight: 700; }
        .actions a.primary { background: #087e82; border-color: #087e82; color: #fff; }
        .actions a:hover { background: #eaf6f4; }
        .actions a.primary:hover { background: #066b6e; }
        .actions a:focus-visible { outline: 3px solid #087e82; outline-offset: 3px; }
        .actions svg { width: 1rem; height: 1rem; fill: currentColor; }
        @media (max-width: 360px) { .actions { flex-direction: column; width: 100%; } }
        @media (prefers-reduced-motion: no-preference) {
            .scene, .copy { animation: arrive .8s ease-out both; }
            .copy { animation-delay: .13s; }
            .floating { animation: float 5.5s ease-in-out infinite alternate; }
            .document { animation: float 4.8s -2s ease-in-out infinite alternate; }
            .scanner { animation: search 10s ease-in-out infinite; }
            .signal { animation: travel 10s linear infinite; }
            .destination { animation: pulse 10s ease-in-out infinite; }
            .motion-paused .animated { animation-play-state: paused; }
            .actions a { transition: transform .18s, background-color .18s, box-shadow .18s; }
            .actions a:hover { transform: translateY(-2px); box-shadow: 0 5px 14px #234a5420; }
            .actions a:active { transform: translateY(1px); }
        }
        @keyframes arrive { from { opacity: .2; transform: translateY(10px) scale(.985); } to { opacity: 1; transform: none; } }
        @keyframes float { to { transform: translateY(-7px); } }
        @keyframes search { 0%, 100% { transform: none; } 24% { transform: translate(-38px, -15px); } 53% { transform: translate(52px, 20px); } 78% { transform: translate(82px, 32px); } }
        @keyframes travel { to { stroke-dashoffset: -160; } }
        @keyframes pulse { 0%, 60%, 100% { opacity: .45; } 78% { opacity: 1; } }
    </style>
</head>
<body>
<main>
    <svg class="scene" viewBox="0 0 780 404" aria-hidden="true" focusable="false">
        <defs>
            <pattern id="grid" width="24" height="24" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="1.2" fill="#8cc4c0" opacity=".5"/></pattern>
            <linearGradient id="screen" x2=".9" y2="1"><stop stop-color="#fff"/><stop offset="1" stop-color="#d4eeeb"/></linearGradient>
            <linearGradient id="digits" x2="0" y2="1"><stop stop-color="#087e82"/><stop offset="1" stop-color="#234a54"/></linearGradient>
        </defs>
        <rect x="34" y="22" width="712" height="365" rx="65" fill="url(#grid)"/>
        <ellipse cx="394" cy="350" rx="235" ry="30" fill="#a8d3ce" opacity=".28"/>
        <path d="M74 288H163L220 330H568L636 274H674 M82 140H152L210 192 M554 98H650L695 151" fill="none" stroke="#91bbb9" stroke-width="2" stroke-dasharray="6 8"/>
        <path class="signal animated" d="M74 288H163L220 330H568L636 274H674" fill="none" stroke="#087e82" stroke-width="3" stroke-dasharray="10 30"/>
        <g class="floating animated">
            <rect x="207" y="61" width="409" height="246" rx="22" fill="#aacdca" opacity=".65"/>
            <rect x="190" y="78" width="409" height="246" rx="22" fill="#c0ddda"/>
            <rect x="174" y="94" width="409" height="246" rx="22" fill="url(#screen)" stroke="#8cbab7" stroke-width="2"/>
            <path d="M195 94H562Q583 94 583 115V139H174V115Q174 94 195 94Z" fill="#234a54"/>
            <circle cx="199" cy="117" r="4" fill="#ade0d8"/><circle cx="213" cy="117" r="4" fill="#ade0d8"/><circle cx="227" cy="117" r="4" fill="#ade0d8"/>
            <rect x="253" y="108" width="249" height="17" rx="8.5" fill="#51747b"/>
            <path d="M199 158H245 M199 169H231 M512 308H553 M522 318H553" stroke="#93c0bd" stroke-width="4" stroke-linecap="round"/>
            <g fill="url(#digits)" font-family="system-ui, sans-serif" font-weight="800" font-size="121" text-anchor="middle">
                <text x="285" y="270">4</text><text x="378" y="270">0</text><text x="471" y="270">4</text>
            </g>
            <g class="scanner animated">
                <circle cx="379" cy="225" r="56" fill="#a9e4de" fill-opacity=".15" stroke="#21878a" stroke-width="3"/>
                <circle cx="379" cy="225" r="49" fill="none" stroke="#68b1af" stroke-dasharray="4 6"/>
                <path d="M419 265l32 32" stroke="#234a54" stroke-width="9" stroke-linecap="round"/>
            </g>
        </g>
        <g class="document animated" transform-origin="0 0">
            <rect x="82" y="110" width="64" height="55" rx="10" fill="#fff" stroke="#9bbfbd"/>
            <path d="M96 130h35m-35 10h27m-27 10h19" stroke="#8ebbb7" stroke-width="3" stroke-linecap="round"/>
            <rect x="624" y="61" width="52" height="43" rx="9" fill="#fff" stroke="#9bbfbd"/>
            <path d="M635 76h29m-29 10h21" stroke="#8ebbb7" stroke-width="3" stroke-linecap="round"/>
        </g>
        <g>
            <circle class="destination animated" cx="687" cy="274" r="43" fill="#f9e7b5" opacity=".55"/>
            <circle cx="687" cy="274" r="29" fill="#fff4d6" stroke="#bd8d36" stroke-width="2" stroke-dasharray="4 4"/>
            <path d="M681 261h9l6 6v20h-18v-26z M690 261v7h6" fill="none" stroke="#805800" stroke-width="2" stroke-linejoin="round"/>
        </g>
    </svg>
    <div class="copy">
        <span class="status">404 · Page Not Found</span>
        <h1>Oops! Page Not Found</h1>
    </div>
    <p>The page you're looking for may have been moved, removed, or is temporarily unavailable.</p>
    <nav class="actions" aria-label="Recovery options">
        <a class="primary" href="<?= esc($destination, 'attr') ?>"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M8 1.3 1 7.5l.7.8L3 7.1V14h4v-4h2v4h4V7.1l1.3 1.2.7-.8L8 1.3z"/></svg> Back to Home</a>
        <a id="go-back" href="<?= esc($destination, 'attr') ?>" data-home="<?= esc($homeUrl, 'attr') ?>" data-login="<?= esc(site_url('auth/login'), 'attr') ?>" data-welcome="<?= esc($welcomeUrl, 'attr') ?>" data-monitoring="<?= esc(site_url('monitoring/satusehat'), 'attr') ?>"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M7.5 3.5 3 8l4.5 4.5.8-.8-3.2-3.2H14v-1H5.1l3.2-3.2z"/></svg> Go Back</a>
    </nav>
</main>
<script>
    const syncMotion = () => document.body.classList.toggle('motion-paused', document.hidden);
    document.addEventListener('visibilitychange', syncMotion);
    syncMotion();

    const back = document.getElementById('go-back');
    if (document.referrer) {
        const previous = new URL(document.referrer);
        const knownPages = Object.values(back.dataset).map((url) => new URL(url, location.href));
        const safePage = knownPages.find((page) => page.origin === location.origin &&
            page.origin === previous.origin && page.pathname === previous.pathname &&
            page.pathname !== location.pathname);
        if (safePage) {
            back.href = safePage.href;
        }
    }
</script>
</body>
</html>
