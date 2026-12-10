<x-layout bodyClass="guest-info-page">
    @php
        /*
         * Theme from $company->color_scheme: ONE or TWO hex colors ("#0d4730" or "#0d4730, #e0a030").
         *  - first color  = primary (banner, icons, buttons)
         *  - second color = accent  (swooshes, borders, underline bars)
         * One color -> accent is a lighter tint of it. None/invalid -> green + gold default.
         */
        $hexOk  = fn ($c) => (bool) preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/iD', $c);
        $expand = fn ($c) => strtolower(strlen($c) === 4 ? '#'.$c[1].$c[1].$c[2].$c[2].$c[3].$c[3] : $c);
        $rgbOf  = fn ($c) => [hexdec(substr($c, 1, 2)), hexdec(substr($c, 3, 2)), hexdec(substr($c, 5, 2))];
        $lumOf  = function ($c) use ($rgbOf) { [$r, $g, $b] = $rgbOf($c); return (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255; };
        $mixHex = function ($c, array $to, float $w) use ($rgbOf) {
            $rgb = $rgbOf($c);
            return sprintf('#%02x%02x%02x', round($rgb[0] + ($to[0] - $rgb[0]) * $w), round($rgb[1] + ($to[1] - $rgb[1]) * $w), round($rgb[2] + ($to[2] - $rgb[2]) * $w));
        };

        $schemeColors = collect(explode(',', $company->color_scheme ?? ''))
            ->map(fn ($c) => trim($c))
            ->filter($hexOk)
            ->map($expand)
            ->values();

        $primary = $schemeColors->get(0, '#0d4730');
        $accent  = $schemeColors->get(1) ?? ($schemeColors->isNotEmpty() ? $mixHex($primary, [255, 255, 255], .45) : '#e0a030');

        // "ink" = primary, darkened if needed so white text/icons stay readable on it
        $ink = $primary;
        for ($w = .15; $lumOf($ink) > .36 && $w <= .8; $w += .1) {
            $ink = $mixHex($primary, [0, 0, 0], $w);
        }

        $contactList  = collect($contacts)->values();
        $emailList    = collect($emails)->values();
        $locationList = collect($locations)->values();
        $step = 1; // stagger index for the entrance animation
    @endphp

    <style>
        .guest-info-page { min-height: 100vh; background: #f6f7f4; color: #14281f; }

        .gi-root {
            --page: #f6f7f4;
            --line: color-mix(in srgb, var(--ink) 14%, #e3e8e2);
            --bn1: color-mix(in srgb, var(--ink) 58%, #000);
            --bn2: var(--ink);
            --btn: linear-gradient(135deg, var(--ink), color-mix(in srgb, var(--ink) 68%, var(--c2)));
            min-height: 100vh;
            background:
                radial-gradient(55% 38% at 100% 0%, color-mix(in srgb, var(--c2) 14%, transparent), transparent 70%),
                radial-gradient(50% 40% at 0% 100%, color-mix(in srgb, var(--c1) 11%, transparent), transparent 70%),
                var(--page);
        }

        /* ---------- Entrance (backwards fill so hover transforms still work afterwards) ---------- */
        @keyframes gi-rise { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }
        .gi-reveal { animation: gi-rise .6s calc(.1s + var(--i, 0) * .09s) cubic-bezier(.2,.8,.2,1) backwards; }

        /* ---------- Back button + desktop top bar ---------- */
        .gi-back {
            display: inline-flex; align-items: center; gap: .5rem; padding: .45rem .85rem;
            border: 1px solid var(--line); border-radius: 10px; background: #fff; color: var(--ink);
            font-size: .92rem; font-weight: 700; text-decoration: none;
            transition: transform .25s, box-shadow .25s, border-color .25s;
        }
        .gi-back i { transition: transform .25s; }
        .gi-back:hover, .gi-back:focus-visible { border-color: var(--c2); transform: translateX(-2px); box-shadow: 0 6px 14px -6px color-mix(in srgb, var(--ink) 40%, transparent); }
        .gi-back:hover i, .gi-back:focus-visible i { transform: translateX(-4px); }
        .gi-back:focus-visible { outline: 3px solid color-mix(in srgb, var(--c2) 70%, #000); outline-offset: 2px; }

        .gi-topbar {
            position: sticky; top: 0; z-index: 20; display: none; align-items: center; justify-content: center;
            min-height: 66px; padding: .6rem 1.2rem; background: rgba(255,255,255,.88); backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--line);
        }
        .gi-topbar .gi-back { position: absolute; left: 1.2rem; }
        .gi-topbar-logo { max-width: 170px; height: 38px; object-fit: contain; }
        .gi-topbar-name { color: var(--ink); font-size: 1.25rem; font-weight: 800; letter-spacing: -.03em; }

        /* ---------- Shell + banner ---------- */
        .gi-shell { max-width: 640px; margin: 0 auto; }

        .gi-banner {
            position: relative; overflow: hidden; isolation: isolate; padding: 4.3rem 1.25rem 3.4rem;
            background: linear-gradient(135deg, var(--bn1), var(--bn2)); color: #fff; text-align: center;
        }
        /* Swooshes are SVG shapes (smooth, anti-aliased edges) instead of hard-stop gradients, which render jagged */
        .gi-swoosh { position: absolute; z-index: 0; display: block; pointer-events: none; }
        .gi-swoosh-bottom { bottom: -1px; left: 0; width: 100%; height: 38px; }
        .gi-swoosh-accent { fill: var(--c2); }
        .gi-swoosh-fill { fill: var(--page); }
        /* Flowing two-tone wave pattern, built from the company's two colors (dark -> light) */
        .gi-banner {
            --t2: color-mix(in srgb, var(--ink) 78%, var(--c2));
            --t3: color-mix(in srgb, var(--ink) 52%, var(--c2));
            --t4: color-mix(in srgb, var(--c2) 72%, var(--ink));
            --t5: color-mix(in srgb, var(--c2) 55%, #fff);
        }
        .gi-waves { position: absolute; inset: 0; z-index: 0; width: 100%; height: 100%; pointer-events: none; }
        .gi-waves .w1 { fill: var(--t2); } .gi-waves .w2 { fill: var(--t3); } .gi-waves .w3 { fill: var(--t4); } .gi-waves .w4 { fill: var(--t5); opacity: .92; }
        .gi-waves .line { fill: none; stroke: rgba(255,255,255,.2); stroke-width: 1.2; vector-effect: non-scaling-stroke; }
        .gi-waves .curl { fill: none; stroke: rgba(255,255,255,.28); stroke-width: 1.3; stroke-linecap: round; vector-effect: non-scaling-stroke; }
        .gi-waves .drift { animation: gi-drift 11s ease-in-out infinite alternate; will-change: transform; }
        .gi-waves .drift-b { animation-duration: 14s; animation-delay: -4s; animation-direction: alternate-reverse; }
        .gi-waves .drift-c { animation-duration: 9s; animation-delay: -2s; }
        @keyframes gi-drift { from { transform: translate3d(-26px, 3px, 0); } to { transform: translate3d(26px, -3px, 0); } }
        .gi-banner h1, .gi-banner p { text-shadow: 0 1px 12px rgba(0,0,0,.35); }
        .gi-banner-sheen {
            position: absolute; top: 0; bottom: 0; left: 0; z-index: 0; width: 32%; pointer-events: none;
            background: linear-gradient(100deg, transparent, rgba(255,255,255,.2), transparent);
            transform: translateX(-170%) skewX(-18deg); will-change: transform;
            animation: gi-sheen 7s 1.4s ease-in-out infinite;
        }
        @keyframes gi-sheen { 0% { transform: translateX(-170%) skewX(-18deg); } 35%, 100% { transform: translateX(430%) skewX(-18deg); } }

        .gi-banner .gi-back { position: absolute; top: 1rem; left: 1rem; z-index: 2; background: rgba(255,255,255,.14); border-color: rgba(255,255,255,.3); color: #fff; backdrop-filter: blur(4px); }
        .gi-banner .gi-back:hover, .gi-banner .gi-back:focus-visible { background: rgba(255,255,255,.26); border-color: var(--c2); }

        .gi-banner-body { position: relative; z-index: 1; display: flex; flex-direction: column; align-items: center; gap: .9rem; }
        .gi-banner-logo {
            display: grid; place-items: center; width: 120px; height: 82px; padding: .55rem; border-radius: 16px;
            background: rgba(255,255,255,.95); color: var(--ink); font-size: 2rem;
            box-shadow: 0 10px 22px -8px rgba(0,0,0,.4), 0 0 0 3px color-mix(in srgb, var(--c2) 55%, transparent);
            transition: transform .4s cubic-bezier(.2,.8,.2,1);
        }
        .gi-banner-logo img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .gi-banner:hover .gi-banner-logo { transform: scale(1.05) rotate(-1.5deg); }
        .gi-banner h1 { margin: 0; font-size: clamp(1.45rem, 5vw, 1.9rem); font-weight: 800; letter-spacing: -.03em; overflow-wrap: anywhere; }
        .gi-banner p { margin: .3rem 0 0; color: rgba(255,255,255,.86); overflow-wrap: anywhere; }

        /* ---------- Content ---------- */
        .gi-content { display: grid; gap: .75rem; padding: 1.1rem 1.1rem 3.5rem; }
        .gi-heading { margin: .9rem 0 0; font-size: 1.08rem; font-weight: 800; }

        .gi-row {
            position: relative; overflow: hidden; display: flex; align-items: center; gap: .9rem; width: 100%;
            padding: .85rem 1rem; border: 1px solid var(--line); border-radius: 14px; background: #fff; color: #14281f;
            text-align: left; cursor: pointer; font: inherit;
            box-shadow: 0 3px 10px color-mix(in srgb, var(--ink) 7%, transparent);
            transition: transform .3s cubic-bezier(.2,.8,.2,1), box-shadow .3s, border-color .3s;
        }
        .gi-row::before {
            content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px;
            background: linear-gradient(var(--c2), var(--ink)); transform: scaleY(0); transition: transform .3s;
        }
        .gi-row-icon {
            display: grid; flex: 0 0 46px; height: 46px; place-items: center; border-radius: 12px;
            border: 2px solid var(--c2); background: color-mix(in srgb, var(--ink) 8%, #fff); color: var(--ink); font-size: 1.1rem;
            transition: transform .35s cubic-bezier(.2,.8,.2,1), background .3s, color .3s;
        }
        .gi-row-text { flex: 1; min-width: 0; }
        .gi-row-label { display: block; font-size: 1rem; font-weight: 800; }
        .gi-row-value { display: block; margin-top: .1rem; overflow: hidden; color: #4a5750; font-size: .92rem; text-overflow: ellipsis; white-space: nowrap; }
        .gi-row-more { flex: 0 0 auto; padding: .15rem .5rem; border-radius: 99px; background: color-mix(in srgb, var(--c2) 22%, #fff); color: var(--ink); font-size: .75rem; font-weight: 800; }
        .gi-row-chevron { color: var(--c2); transition: transform .3s, color .3s; }

        .gi-row:hover, .gi-row:focus-visible {
            transform: translateY(-3px); border-color: color-mix(in srgb, var(--c2) 70%, #fff);
            box-shadow: 0 16px 26px -12px color-mix(in srgb, var(--ink) 40%, transparent);
        }
        .gi-row:hover::before, .gi-row:focus-visible::before { transform: scaleY(1); }
        .gi-row:hover .gi-row-icon, .gi-row:focus-visible .gi-row-icon { background: var(--btn); color: #fff; transform: rotate(-6deg) scale(1.08); }
        .gi-row:hover .gi-row-chevron, .gi-row:focus-visible .gi-row-chevron { color: var(--ink); transform: translateX(5px); }
        .gi-row:focus-visible, .gi-connection:focus-visible, .gi-chip:focus-visible { outline: 3px solid color-mix(in srgb, var(--c2) 70%, #000); outline-offset: 2px; }
        .gi-row:active { scale: .985; }

        /* ---------- Location ---------- */
        .gi-location {
            display: grid; overflow: hidden; border: 1px solid var(--line); border-radius: 14px; background: #fff;
            box-shadow: 0 3px 10px color-mix(in srgb, var(--ink) 7%, transparent);
            transition: box-shadow .3s, transform .3s cubic-bezier(.2,.8,.2,1);
        }
        @media (hover: hover) { .gi-location:hover { transform: translateY(-2px); box-shadow: 0 16px 26px -12px color-mix(in srgb, var(--ink) 38%, transparent); } }
        .gi-location-info { display: flex; flex-direction: column; justify-content: center; gap: .8rem; min-width: 0; padding: 1rem; }
        .gi-location-head { display: flex; align-items: flex-start; gap: .8rem; }
        .gi-location-address { flex: 1; min-width: 0; margin: 0; align-self: center; font-weight: 800; overflow-wrap: anywhere; }
        .gi-location-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
        .gi-chip {
            display: inline-flex; align-items: center; gap: .4rem; padding: .4rem .8rem; border: 1px solid var(--line); border-radius: 99px;
            background: color-mix(in srgb, var(--ink) 6%, #fff); color: var(--ink); font: inherit; font-size: .82rem; font-weight: 700; text-decoration: none; cursor: pointer;
            transition: transform .25s, background .25s, color .25s, border-color .25s;
        }
        .gi-chip:hover:not(:disabled), .gi-chip:focus-visible { background: var(--btn); color: #fff; border-color: transparent; transform: translateY(-2px); }
        .gi-chip:disabled { opacity: .6; cursor: default; }
        /* Map: Leaflet (OpenStreetMap tiles) by default; Google's embed is an optional view */
        .gi-location-map { position: relative; min-height: 210px; overflow: hidden; background: #e9eee8; }
        .gi-leaflet { position: absolute; inset: 0; z-index: 0; font: inherit; }
        .gi-location-map.is-google .gi-leaflet { visibility: hidden; }
        .gi-location-map iframe { position: absolute; inset: 0; z-index: 0; display: block; width: 100%; height: 100%; border: 0; }
        .gi-leaflet img.leaflet-tile, .gi-leaflet .leaflet-marker-icon { max-width: none !important; max-height: none !important; }
        .gi-leaflet .leaflet-bar a { color: var(--ink); }
        .gi-leaflet .leaflet-bar a:hover { background: color-mix(in srgb, var(--ink) 8%, #fff); }
        .gi-leaflet .leaflet-control-attribution { font-size: .65rem; }
        .gi-map-skeleton {
            position: absolute; inset: 0; z-index: 800; pointer-events: none;
            background: linear-gradient(100deg, #e9eee8 30%, #f6f8f5 50%, #e9eee8 70%) 0 0 / 200% 100%;
            animation: gi-skeleton 1.4s linear infinite; transition: opacity .5s, visibility 0s .5s;
        }
        .gi-location-map.is-ready .gi-map-skeleton { opacity: 0; visibility: hidden; animation: none; }
        .gi-pin {
            position: relative; display: grid; place-items: center; width: 40px; height: 40px; border-radius: 50%;
            background: var(--btn); border: 3px solid #fff; color: #fff; font-size: 1rem;
            box-shadow: 0 10px 18px -6px rgba(0,0,0,.45); animation: gi-pin-drop .7s .3s cubic-bezier(.2,.8,.2,1) backwards;
        }
        .gi-pin::after { content: ''; position: absolute; inset: -4px; border-radius: 50%; border: 2px solid var(--c2); animation: gi-pin-ring 2.4s ease-out infinite; }
        @keyframes gi-pin-drop { from { opacity: 0; translate: 0 -26px; } to { opacity: 1; translate: 0 0; } }
        @keyframes gi-pin-ring { 0% { transform: scale(.85); opacity: .9; } 80%, 100% { transform: scale(1.7); opacity: 0; } }
        @media (max-width: 767px) {
            .gi-location.has-map { grid-template-columns: minmax(0, 1fr); }
            .gi-location-map { height: 270px; }
        }
        @keyframes gi-skeleton { to { background-position: -200% 0; } }

        /* ---------- Connections (4 per row) ---------- */
        .gi-connections { display: flex; flex-wrap: wrap; justify-content: center; gap: .75rem; }
        .gi-connection {
            position: relative; overflow: hidden; flex: 0 0 calc((100% - 2.25rem) / 4);
            display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .5rem; min-width: 0; min-height: 92px;
            padding: .9rem .4rem 1.1rem; border: 1px solid var(--line); border-radius: 12px; background: #fff; color: #14281f;
            font-size: .85rem; font-weight: 700; text-decoration: none;
            box-shadow: 0 3px 10px color-mix(in srgb, var(--ink) 6%, transparent);
            transition: transform .3s cubic-bezier(.2,.8,.2,1), box-shadow .3s, border-color .3s;
        }
        .gi-connection::after {
            content: ''; position: absolute; left: 50%; bottom: 0; width: 34%; height: 3px; border-radius: 3px 3px 0 0;
            background: linear-gradient(90deg, var(--c2), color-mix(in srgb, var(--c2) 60%, var(--ink))); transform: translateX(-50%); transition: width .35s cubic-bezier(.2,.8,.2,1);
        }
        .gi-connection-icon { width: 30px; height: 30px; object-fit: contain; transition: transform .35s cubic-bezier(.2,.8,.2,1); }
        .gi-connection-name { max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .gi-connection:hover, .gi-connection:focus-visible {
            transform: translateY(-5px); border-color: color-mix(in srgb, var(--c2) 70%, #fff);
            box-shadow: 0 16px 24px -12px color-mix(in srgb, var(--ink) 40%, transparent);
        }
        .gi-connection:hover::after, .gi-connection:focus-visible::after { width: 76%; }
        .gi-connection:hover .gi-connection-icon, .gi-connection:focus-visible .gi-connection-icon { transform: scale(1.18) rotate(-6deg); }
        .gi-connection:active { scale: .96; }

        .gi-empty { padding: 2.2rem 1.2rem; border: 1px dashed var(--line); border-radius: 14px; background: #fff; color: #596963; text-align: center; }
        .gi-empty i { display: block; margin-bottom: .6rem; color: var(--c2); font-size: 1.8rem; }

        /* ---------- Desktop (reference layout) ---------- */
        @media (min-width: 768px) {
            .gi-topbar { display: flex; }
            .gi-banner .gi-back { display: none; }
            .gi-shell { padding: 1.6rem 1.25rem 0; }
            .gi-banner {
                padding: 2.1rem 2rem 3.2rem; border-radius: 20px; text-align: left;
                box-shadow: 0 22px 40px -20px color-mix(in srgb, var(--ink) 65%, transparent);
            }
            .gi-swoosh-bottom { height: 46px; }
            .gi-swoosh-fill { fill: none; } /* desktop card: the banner itself shows below the stripe */
            .gi-banner-body { flex-direction: row; gap: 1.5rem; }
            .gi-content { padding: 1.25rem 0 3.5rem; }
            .gi-location.has-map { grid-template-columns: 1fr 1.15fr; }
        }
        @media (max-width: 767px) {
            .gi-connections { gap: .5rem; }
            .gi-connection { flex-basis: calc((100% - 1.5rem) / 4); min-height: 76px; padding: .75rem .25rem .95rem; font-size: .72rem; }
            .gi-connection-icon { width: 26px; height: 26px; }
        }

        /* ---------- Touch devices: no hover, so add gentle ambient motion ---------- */
        @keyframes gi-nudge { 0%, 55%, 100% { transform: translateX(0); } 72% { transform: translateX(5px); } 88% { transform: translateX(0); } }
        @keyframes gi-breathe { 0%, 100% { width: 34%; } 50% { width: 62%; } }
        @media (hover: none) {
            .gi-row-chevron { animation: gi-nudge 3s calc(var(--i, 0) * .4s) ease-in-out infinite; }
            .gi-row-icon { animation: gi-wobble 4s calc(var(--i, 0) * .5s) ease-in-out infinite; }
            .gi-connection::after { animation: gi-breathe 3.2s calc(var(--n, 0) * .35s) ease-in-out infinite; }
        }
        @keyframes gi-wobble { 0%, 80%, 100% { rotate: 0deg; } 88% { rotate: -8deg; } 94% { rotate: 6deg; } }

        /* ============ SweetAlert theme ============ */
        .swal2-container.guest-swal-container { background: rgba(6, 28, 20, .52) !important; backdrop-filter: blur(4px); }
        .swal2-popup.guest-swal {
            --line-s: color-mix(in srgb, var(--ink) 16%, #e2e8e2);
            position: relative; width: min(94vw, 560px); padding: 0 0 1.5rem; overflow: hidden; border-radius: 22px; background: #fff; color: #14281f;
            box-shadow: 0 30px 60px -22px rgba(6, 30, 20, .55); font-family: inherit;
        }
        .guest-swal::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 7px; background: linear-gradient(90deg, var(--ink), var(--c2)); }
        .guest-swal .swal2-icon.guest-swal-icon {
            width: 66px; height: 66px; margin: 2.1rem auto .3rem; border: 0; color: #fff;
            background: linear-gradient(135deg, var(--ink), color-mix(in srgb, var(--ink) 65%, var(--c2)));
            box-shadow: 0 0 0 6px color-mix(in srgb, var(--c2) 30%, transparent), 0 12px 22px -8px color-mix(in srgb, var(--ink) 60%, transparent);
            animation: guest-swal-pop .55s .1s cubic-bezier(.2,.8,.2,1) backwards;
        }
        .guest-swal .swal2-icon.guest-swal-icon .swal2-icon-content { font-size: 1.7rem; animation: none !important; }
        .guest-swal .swal2-title { padding: .5rem 1.2rem .1rem; color: var(--ink); font-size: 1.35rem; font-weight: 800; letter-spacing: -.02em; }
        .guest-swal .swal2-html-container { max-height: 55vh; margin: .9rem 1.5rem .2rem; padding: 0 .15rem .3rem; overflow-y: auto; }
        .guest-swal .swal2-close {
            top: .8rem; right: .8rem; width: 34px; height: 34px; border-radius: 50%; color: var(--ink); font-size: 1.6rem; transition: transform .3s, background .3s;
        }
        .guest-swal .swal2-close:hover { background: color-mix(in srgb, var(--ink) 10%, #fff); color: var(--ink); transform: rotate(90deg); }
        .guest-swal .swal2-close:focus-visible { box-shadow: 0 0 0 3px color-mix(in srgb, var(--c2) 60%, transparent); }
        .guest-swal .swal2-actions { margin: 1.1rem 0 0; }
        .guest-swal-btn.swal2-confirm {
            padding: .7rem 2rem; border: 0; border-radius: 12px; background: var(--btn, linear-gradient(135deg, var(--ink), color-mix(in srgb, var(--ink) 68%, var(--c2))));
            color: #fff; font-size: 1rem; font-weight: 800; cursor: pointer;
            box-shadow: 0 10px 18px -8px color-mix(in srgb, var(--ink) 60%, transparent); transition: transform .25s, box-shadow .25s;
        }
        .guest-swal-btn.swal2-confirm:hover { transform: translateY(-2px); box-shadow: 0 16px 24px -10px color-mix(in srgb, var(--ink) 60%, transparent); }
        .guest-swal-btn.swal2-confirm:focus-visible { outline: 3px solid color-mix(in srgb, var(--c2) 70%, #000); outline-offset: 2px; }

        .guest-swal-in { animation: guest-swal-in .5s cubic-bezier(.2,.8,.2,1); }
        .guest-swal-out { animation: guest-swal-out .22s ease-in forwards; }
        @keyframes guest-swal-in { 0% { opacity: 0; transform: translateY(28px) scale(.92); } 60% { opacity: 1; transform: translateY(-4px) scale(1.01); } 100% { opacity: 1; transform: none; } }
        @keyframes guest-swal-out { to { opacity: 0; transform: translateY(14px) scale(.95); } }
        @keyframes guest-swal-pop { 0% { transform: scale(.4) rotate(-20deg); opacity: 0; } 70% { transform: scale(1.12) rotate(4deg); opacity: 1; } 100% { transform: none; } }
        @keyframes guest-swal-item { from { opacity: 0; transform: translateX(-14px); } to { opacity: 1; transform: none; } }

        .guest-contact-list { display: grid; gap: .6rem; text-align: left; }
        .guest-contact-item {
            display: flex; align-items: center; gap: .8rem; width: 100%; padding: .75rem .85rem; border: 1px solid var(--line-s); border-radius: 14px;
            background: linear-gradient(135deg, color-mix(in srgb, var(--ink) 5%, #fff), #fff); color: #14281f; font: inherit; text-align: left; overflow-wrap: anywhere;
            animation: guest-swal-item .4s calc(.18s + var(--i, 0) * .07s) cubic-bezier(.2,.8,.2,1) backwards;
            transition: transform .25s, box-shadow .25s, border-color .25s;
        }
        .guest-contact-item:hover { transform: translateY(-2px); border-color: var(--c2); box-shadow: 0 12px 20px -12px color-mix(in srgb, var(--ink) 45%, transparent); }
        button.guest-contact-item { cursor: pointer; }
        button.guest-contact-item:focus-visible { outline: 3px solid color-mix(in srgb, var(--c2) 70%, #000); outline-offset: 2px; }
        .guest-contact-avatar {
            display: grid; flex: 0 0 40px; height: 40px; place-items: center; border-radius: 12px; border: 2px solid var(--c2);
            background: color-mix(in srgb, var(--ink) 8%, #fff); color: var(--ink); transition: transform .3s, background .3s, color .3s;
        }
        .guest-contact-item:hover .guest-contact-avatar { background: var(--btn, var(--ink)); color: #fff; transform: rotate(-6deg) scale(1.06); }
        .guest-contact-details { flex: 1; min-width: 0; }
        .guest-contact-name { display: block; color: var(--ink); font-weight: 800; line-height: 1.35; }
        .guest-contact-value { display: block; margin-top: .15rem; color: #4a5750; font-size: .95rem; line-height: 1.4; overflow-wrap: anywhere; }
        .guest-contact-action {
            display: grid; flex: 0 0 42px; height: 42px; place-items: center; border-radius: 50%; text-decoration: none;
            background: color-mix(in srgb, var(--ink) 9%, #fff); color: var(--ink); transition: transform .25s, background .25s, color .25s, box-shadow .25s;
        }
        .guest-contact-action:hover, .guest-contact-action:focus-visible { background: var(--btn, var(--ink)); color: #fff; transform: scale(1.12); box-shadow: 0 0 0 5px color-mix(in srgb, var(--c2) 25%, transparent); }
        .guest-contact-chevron { color: var(--c2); transition: transform .25s; }
        button.guest-contact-item:hover .guest-contact-chevron { transform: translateX(4px); }
        .guest-contact-empty { margin: 0; padding: 1rem; color: #596963; text-align: center; }

        @media (prefers-reduced-motion: reduce) {
            .gi-reveal, .gi-banner-sheen, .gi-waves .drift, .gi-map-skeleton, .gi-pin, .gi-pin::after, .gi-row-chevron, .gi-row-icon, .gi-connection::after,
            .guest-swal-in, .guest-swal-out, .guest-swal .swal2-icon.guest-swal-icon, .guest-contact-item { animation: none !important; }
            .gi-row, .gi-row *, .gi-connection, .gi-connection *, .gi-back, .gi-back *, .gi-location, .gi-chip,
            .guest-contact-item, .guest-contact-item *, .guest-contact-action { transition: none !important; }
        }
    </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css">

    <div class="gi-root" style="--c1: {{ $primary }}; --c2: {{ $accent }}; --ink: {{ $ink }};">
        <div class="gi-topbar">
            <a class="gi-back" href="{{ route('guest') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back</a>
            @if ($company->logo_path)
                <img class="gi-topbar-logo" src="{{ asset($company->logo_path) }}" alt="{{ $company->company_name }}">
            @else
                <span class="gi-topbar-name">{{ $company->company_name }}</span>
            @endif
        </div>

        <main class="gi-shell">
            <header class="gi-banner gi-reveal" style="--i: 0">
                <svg class="gi-waves" viewBox="0 0 800 400" preserveAspectRatio="xMidYMax slice" aria-hidden="true" focusable="false">
                    <defs>
                        <path id="gi-w1" d="M-60 400V190C30 150 120 245 235 205C350 165 400 70 530 105C640 135 720 70 860 20V400Z"/>
                        <path id="gi-w2" d="M-60 400V262C40 230 130 308 255 276C385 243 440 160 575 188C690 212 760 150 860 100V400Z"/>
                        <path id="gi-w3" d="M-60 400V322C50 296 150 356 290 330C430 303 510 238 640 262C740 281 800 236 860 200V400Z"/>
                        <path id="gi-w4" d="M-60 400V374C80 352 190 392 330 372C480 350 600 312 860 296V400Z"/>
                    </defs>
                    <g class="drift"><use href="#gi-w1" class="w1"/><use href="#gi-w1" class="line" transform="translate(0 -10)"/></g>
                    <g class="drift drift-b"><use href="#gi-w2" class="w2"/><use href="#gi-w2" class="line" transform="translate(0 -10)"/></g>
                    <g class="drift drift-c"><use href="#gi-w3" class="w3"/><use href="#gi-w3" class="line" transform="translate(0 -10)"/></g>
                    <g class="drift drift-b"><use href="#gi-w4" class="w4"/></g>
                    <path class="curl" d="M470 118C500 82 565 84 578 118C588 146 552 164 530 146C514 132 526 112 546 116"/>
                    <path class="curl" d="M520 200C545 170 610 172 622 202C630 226 598 240 580 224C568 213 578 196 594 200"/>
                    <path class="curl" d="M205 292C228 262 285 262 296 290C304 312 276 324 262 310C252 300 260 286 274 290"/>
                </svg>
                <svg class="gi-swoosh gi-swoosh-bottom" viewBox="0 0 600 60" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                    <path class="gi-swoosh-accent" d="M0 50C200 48 420 28 600 0V14C420 40 200 58 0 60Z"/>
                    <path class="gi-swoosh-fill" d="M0 60C200 58 420 40 600 14V60Z"/>
                </svg>
                <span class="gi-banner-sheen" aria-hidden="true"></span>
                <a class="gi-back" href="{{ route('guest') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back</a>
                <div class="gi-banner-body">
                    <div class="gi-banner-logo">
                        @if ($company->logo_path)
                            <img src="{{ asset($company->logo_path) }}" alt="">
                        @else
                            <i class="fa-solid fa-building" aria-hidden="true"></i>
                        @endif
                    </div>
                    <div>
                        <h1>{{ $company->company_name }}</h1>
                        @if ($company->category)<p>{{ $company->category }}</p>@endif
                    </div>
                </div>
            </header>

            <div class="gi-content">
                {{-- Each block below only renders when the company has that information --}}
                @if ($contactList->isNotEmpty())
                    <button type="button" class="gi-row gi-reveal" id="businessContact" style="--i: {{ $step++ }}">
                        <span class="gi-row-icon"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                        <span class="gi-row-text">
                            <span class="gi-row-label">Business Contact</span>
                            <span class="gi-row-value">{{ data_get($contactList->first(), 'contact') }}</span>
                        </span>
                        @if ($contactList->count() > 1)<span class="gi-row-more">+{{ $contactList->count() - 1 }}</span>@endif
                        <i class="fa-solid fa-chevron-right gi-row-chevron" aria-hidden="true"></i>
                    </button>
                @endif

                @if ($emailList->isNotEmpty())
                    <button type="button" class="gi-row gi-reveal" id="businessEmail" style="--i: {{ $step++ }}">
                        <span class="gi-row-icon"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                        <span class="gi-row-text">
                            <span class="gi-row-label">Business Email</span>
                            <span class="gi-row-value">{{ data_get($emailList->first(), 'email') }}</span>
                        </span>
                        @if ($emailList->count() > 1)<span class="gi-row-more">+{{ $emailList->count() - 1 }}</span>@endif
                        <i class="fa-solid fa-chevron-right gi-row-chevron" aria-hidden="true"></i>
                    </button>
                @endif

                @if ($locationList->isNotEmpty())
                    <h2 class="gi-heading gi-reveal" style="--i: {{ $step++ }}">Business Location</h2>
                    <div id="businessLocation"></div>
                @endif

                @if ($connections->isNotEmpty())
                    <h2 class="gi-heading gi-reveal" style="--i: {{ $step++ }}">Connect with us</h2>
                    <nav class="gi-connections" aria-label="Company connections">
                        @foreach ($connections as $connection)
                            <a class="gi-connection gi-reveal" style="--i: {{ $step + $loop->index }}; --n: {{ $loop->index }}" href="{{ $connection['link'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $connection['name'] }}" title="{{ $connection['name'] }}">
                                <img class="gi-connection-icon" src="{{ $connection['logo'] }}" alt="" loading="lazy">
                                <span class="gi-connection-name">{{ $connection['name'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                @endif

                @if ($contactList->isEmpty() && $emailList->isEmpty() && $locationList->isEmpty() && $connections->isEmpty())
                    <div class="gi-empty gi-reveal" style="--i: 1">
                        <i class="fa-regular fa-address-card" aria-hidden="true"></i>
                        This company hasn't shared any contact details yet.
                    </div>
                @endif
            </div>
        </main>
    </div>

    @push('js')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
        <script>
            $(document).ready(function () {
                const contacts = @json($contactList);
                const emails = @json($emailList);
                const locations = @json($locationList);
                const root = document.querySelector('.gi-root');

                /* ---------- Themed SweetAlert wrapper ---------- */
                function fire(options) {
                    return Swal.fire(Object.assign({
                        icon: 'info',
                        buttonsStyling: false,
                        showCloseButton: true,
                        focusConfirm: false,
                        customClass: {
                            container: 'guest-swal-container',
                            popup: 'guest-swal',
                            icon: 'guest-swal-icon',
                            confirmButton: 'guest-swal-btn',
                            closeButton: 'guest-swal-close'
                        },
                        showClass: { popup: 'guest-swal-in' },
                        hideClass: { popup: 'guest-swal-out' },
                        didOpen: function (popup) {
                            const styles = getComputedStyle(root);
                            ['--c1', '--c2', '--ink'].forEach(function (name) {
                                popup.style.setProperty(name, styles.getPropertyValue(name));
                            });
                            popup.style.setProperty('--btn', 'linear-gradient(135deg, var(--ink), color-mix(in srgb, var(--ink) 68%, var(--c2)))');
                        }
                    }, options));
                }

                function icon(className) {
                    const i = document.createElement('i');
                    i.className = className;
                    i.setAttribute('aria-hidden', 'true');
                    return i;
                }

                function avatar(className) {
                    const span = document.createElement('span');
                    span.className = 'guest-contact-avatar';
                    span.appendChild(icon(className));
                    return span;
                }

                function textBlock(nameText, valueText) {
                    const details = document.createElement('div');
                    details.className = 'guest-contact-details';
                    const name = document.createElement('span');
                    name.className = 'guest-contact-name';
                    name.textContent = nameText;
                    const value = document.createElement('span');
                    value.className = 'guest-contact-value';
                    value.textContent = valueText;
                    details.append(name);
                    if (valueText) details.append(value);
                    return details;
                }

                function emptyNote(text) {
                    const empty = document.createElement('p');
                    empty.className = 'guest-contact-empty';
                    empty.textContent = text;
                    return empty;
                }

                /* ---------- Business Contact ---------- */
                $('#businessContact').on('click', function () {
                    const list = document.createElement('div');
                    list.className = 'guest-contact-list';
                    if (!contacts.length) list.appendChild(emptyNote('No business contacts available.'));

                    contacts.forEach(function (contact, index) {
                        const item = document.createElement('div');
                        item.className = 'guest-contact-item';
                        item.style.setProperty('--i', index);
                        const number = (contact.contact || '').trim();
                        const contactName = (contact.contact_nane || '').trim();
                        item.append(avatar('fa-solid fa-phone'), textBlock(contactName || number || '—', contactName ? (number || '—') : ''));

                        const dialNumber = number.replace(/[\s().-]/g, '');
                        if (/^\+?[0-9*#]+$/.test(dialNumber) && /[0-9]/.test(dialNumber)) {
                            const call = document.createElement('a');
                            call.className = 'guest-contact-action';
                            call.href = 'tel:' + encodeURIComponent(dialNumber).replace('%2B', '+');
                            call.setAttribute('aria-label', 'Call ' + (contact.contact_nane || number));
                            call.title = 'Call ' + number;
                            call.appendChild(icon('fa-solid fa-phone'));
                            item.appendChild(call);
                        }
                        list.appendChild(item);
                    });

                    fire({
                        title: 'Business Contacts',
                        iconHtml: '<i class="fa-solid fa-phone"></i>',
                        html: list,
                        confirmButtonText: 'Close'
                    });
                });

                /* ---------- Business Email ---------- */
                $('#businessEmail').on('click', function () {
                    const list = document.createElement('div');
                    list.className = 'guest-contact-list';
                    if (!emails.length) list.appendChild(emptyNote('No business emails available.'));

                    emails.forEach(function (email, index) {
                        const item = document.createElement('div');
                        item.className = 'guest-contact-item';
                        item.style.setProperty('--i', index);
                        const address = (email.email || '').trim();
                        item.append(avatar('fa-solid fa-envelope'), textBlock(email.email_name || 'Business Email', address || '—'));

                        if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(address)) {
                            const mail = document.createElement('a');
                            mail.className = 'guest-contact-action';
                            mail.href = 'mailto:' + encodeURI(address);
                            mail.setAttribute('aria-label', 'Email ' + address);
                            mail.title = 'Send an email';
                            mail.appendChild(icon('fa-solid fa-paper-plane'));
                            item.appendChild(mail);
                        }
                        list.appendChild(item);
                    });

                    fire({
                        title: 'Business Emails',
                        iconHtml: '<i class="fa-solid fa-envelope"></i>',
                        html: list,
                        confirmButtonText: 'Close'
                    });
                });

                /* ---------- Business Location ---------- */
                const host = $('#businessLocation');

                let activeMap = null;

                function renderLocation(location) {
                    if (activeMap) { activeMap.remove(); activeMap = null; } // free the previous location's map
                    const lat = Number(location.latitude);
                    const lng = Number(location.longitude);
                    const hasCoords = Number.isFinite(lat) && Number.isFinite(lng) && location.latitude !== null && location.longitude !== null;
                    const canSwitch = locations.length > 1;
                    const delta = 0.01;

                    const card = $('<section class="gi-location gi-reveal"></section>').toggleClass('has-map', hasCoords);
                    const info = $('<div class="gi-location-info"></div>');
                    const head = $('<div class="gi-location-head"></div>').append(
                        '<span class="gi-row-icon" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></span>',
                        $('<p class="gi-location-address"></p>').text(location.address)
                    );
                    const actions = $('<div class="gi-location-actions"></div>');

                    if (hasCoords) {
                        actions.append(
                            $('<a class="gi-chip" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-location-arrow" aria-hidden="true"></i> Directions</a>')
                                .attr('href', 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(lat + ',' + lng))
                        );
                    }
                    if (canSwitch) {
                        actions.append(
                            $('<button type="button" class="gi-chip"><i class="fa-solid fa-repeat" aria-hidden="true"></i> Change location</button>').on('click', showLocationChoices)
                        );
                    }
                    info.append(head, actions);
                    card.append(info);

                    if (hasCoords) {
                        const googleMapUrl = 'https://maps.google.com/maps?output=embed&q=' + encodeURIComponent(lat + ',' + lng) + '&z=16';
                        const mapBox = $('<div class="gi-location-map"><div class="gi-leaflet"></div><span class="gi-map-skeleton" aria-hidden="true"></span></div>');
                        let leafletMap = null;
                        let mode = 'standard'; // 'standard' = Leaflet + OpenStreetMap, 'google' = Google embed
                        let lastSize = '';
                        let resizeTimer;

                        const toggle = $('<button type="button" class="gi-chip"><i class="fa-solid fa-map" aria-hidden="true"></i> <span>Google Maps view</span></button>');

                        const buildLeaflet = function () {
                            leafletMap = L.map(mapBox.find('.gi-leaflet')[0], {
                                center: [lat, lng], zoom: 16, scrollWheelZoom: false,
                                dragging: !L.Browser.mobile // on phones one finger scrolls the page; pinch to zoom
                            });
                            const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                maxZoom: 19,
                                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>'
                            }).addTo(leafletMap);
                            L.marker([lat, lng], {
                                title: location.address, keyboard: false,
                                icon: L.divIcon({ className: '', html: '<span class="gi-pin"><i class="fa-solid fa-location-dot"></i></span>', iconSize: [40, 40], iconAnchor: [20, 20] })
                            }).addTo(leafletMap);
                            activeMap = leafletMap;
                            tiles.once('load', function () { mapBox.addClass('is-ready'); });
                            setTimeout(function () { mapBox.addClass('is-ready'); }, 4000);
                            // the card is still animating in: re-measure once it has settled
                            setTimeout(function () { if (leafletMap) leafletMap.invalidateSize(); }, 800);
                        };

                        const showStandard = function () {
                            if (typeof L === 'undefined') { showGoogle(); return; } // Leaflet failed to load
                            mode = 'standard';
                            mapBox.removeClass('is-google').find('iframe').remove();
                            toggle.find('span').text('Google Maps view');
                            if (leafletMap) { leafletMap.invalidateSize(); mapBox.addClass('is-ready'); } else { buildLeaflet(); }
                        };

                        const showGoogle = function () {
                            mode = 'google';
                            mapBox.removeClass('is-ready').addClass('is-google').find('iframe').remove();
                            toggle.find('span').text('Standard map view');
                            const frame = $('<iframe referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>')
                                .attr('title', 'Map showing ' + location.address)
                                .on('load', function () { mapBox.addClass('is-ready'); })
                                .attr('src', googleMapUrl);
                            mapBox.prepend(frame);
                            lastSize = Math.round(mapBox.width()) + 'x' + Math.round(mapBox.height());
                        };

                        toggle.on('click', function () { if (mode === 'standard') showGoogle(); else showStandard(); });
                        actions.append(toggle);
                        card.append(mapBox);

                        // Start once the card is in the page and laid out
                        requestAnimationFrame(function () { requestAnimationFrame(showStandard); });

                        // Google's embed only draws correctly for the size it loaded at, so reload it if the box changes
                        $(window).off('resize.giMap orientationchange.giMap').on('resize.giMap orientationchange.giMap', function () {
                            clearTimeout(resizeTimer);
                            resizeTimer = setTimeout(function () {
                                if (mode !== 'google' || !document.body.contains(mapBox[0])) return;
                                const size = Math.round(mapBox.width()) + 'x' + Math.round(mapBox.height());
                                if (size !== lastSize) showGoogle();
                            }, 300);
                        });
                    }
                    host.empty().append(card);
                }

                function renderLocationPicker() {
                    host.html('<button type="button" class="gi-row gi-reveal" id="chooseBusinessLocation"><span class="gi-row-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><span class="gi-row-text"><span class="gi-row-label">Choose Business Location</span><span class="gi-row-value">' + locations.length + ' locations available</span></span><i class="fa-solid fa-chevron-right gi-row-chevron" aria-hidden="true"></i></button>');
                }

                function showLocationChoices() {
                    const list = document.createElement('div');
                    list.className = 'guest-contact-list';
                    locations.forEach(function (location, index) {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.className = 'guest-contact-item';
                        button.style.setProperty('--i', index);
                        const details = document.createElement('div');
                        details.className = 'guest-contact-details';
                        const name = document.createElement('span');
                        name.className = 'guest-contact-name';
                        name.textContent = location.address;
                        details.appendChild(name);
                        const chevron = icon('fa-solid fa-chevron-right guest-contact-chevron');
                        button.append(avatar('fa-solid fa-location-dot'), details, chevron);
                        button.addEventListener('click', function () {
                            Swal.close();
                            renderLocation(location);
                        });
                        list.appendChild(button);
                    });

                    fire({
                        title: 'Select Business Location',
                        iconHtml: '<i class="fa-solid fa-location-dot"></i>',
                        html: list,
                        showConfirmButton: false
                    });
                }

                host.on('click', function (event) {
                    if (event.target.closest('#chooseBusinessLocation')) showLocationChoices();
                });

                // One location: show it right away. Several: let the visitor pick.
                if (locations.length === 1) {
                    renderLocation(locations[0]);
                } else if (locations.length > 1) {
                    renderLocationPicker();
                }
            });
        </script>
    @endpush
</x-layout>
