<x-layout bodyClass="company-guest-page">
    <style>
        .company-guest-page { min-height: 100vh; background: #f8f7f3; color: #0c3022; }

        /* ---------- Page + background ---------- */
        .guest-page {
            min-height: 100vh; position: relative; overflow: hidden; isolation: isolate;
            padding: 5rem 2rem 8rem;
            background:
                radial-gradient(60% 45% at 92% 8%, #d6f1f4 0%, transparent 70%),
                radial-gradient(55% 45% at 6% 96%, #ecdff8 0%, transparent 70%),
                #f8f7f3;
        }
        .guest-page::before, .guest-page::after { content: ''; position: absolute; z-index: -1; pointer-events: none; }
        .guest-page::before {
            top: 0; left: 0; width: min(31vw, 390px); height: 125px;
            background: linear-gradient(160deg, #0a5a3c 0 42%, #6fd12a 42% 56%, #dcecd2 56% 72%, transparent 72%);
            animation: guest-shape-in .9s cubic-bezier(.2,.8,.2,1) both;
        }
        .guest-page::after {
            bottom: 0; right: 0; width: min(49vw, 650px); height: 110px;
            background: linear-gradient(166deg, transparent 0 42%, #cfe3ef 42% 52%, #18b6cf 52% 60%, #12455f 60%);
            animation: guest-shape-in .9s .1s cubic-bezier(.2,.8,.2,1) both;
        }

        /* ---------- Heading ---------- */
        .guest-heading { text-align: center; margin: 1.1rem auto 3.5rem; }
        .guest-heading-icon {
            position: relative; display: inline-flex; align-items: center; justify-content: center;
            width: 68px; height: 68px; color: #073b28; font-size: 3.1rem;
            animation: guest-float 4.5s ease-in-out infinite;
        }
        .guest-heading-icon::before {
            content: ''; position: absolute; inset: 4px; border-radius: 50%;
            border: 2px solid #df941c; opacity: 0;
            animation: guest-ping 3.2s ease-out infinite;
        }
        .guest-heading-icon span { position: absolute; top: 26px; left: 26px; width: 6px; height: 6px; background: #dc901b; border-radius: 50%; box-shadow: 10px 0 #dc901b, 20px 0 #dc901b; }
        .guest-heading h1 { margin: .65rem 0 1rem; font-size: clamp(2.1rem, 4vw, 3.3rem); font-weight: 800; letter-spacing: -.045em; color: #0b3a35; }
        .guest-heading h1::after {
            content: ''; display: block; width: 62px; height: 5px; margin: 1rem auto 0; border-radius: 5px;
            background: linear-gradient(90deg, #8a3fd1, #18b6cf);
            transform-origin: center; animation: guest-bar .8s .35s cubic-bezier(.2,.8,.2,1) both;
        }
        .guest-heading p { color: #35444a; font-size: clamp(1rem, 2vw, 1.35rem); margin: 0; }

        /* ---------- Cards grid: 5 per row on desktop, last row centered ---------- */
        .guest-companies { display: flex; flex-wrap: wrap; justify-content: center; gap: 1.1rem; max-width: 1500px; margin: 0 auto; }

        .guest-company {
            --c1: var(--company-color, #dce7dc);
            --c2: var(--company-color-secondary, var(--c1));
            --mx: 50%; --my: 50%;
            position: relative; overflow: hidden; isolation: isolate;
            flex: 0 0 calc((100% - 4.4rem) / 5);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            min-width: 0; min-height: 250px; padding: 1.6rem 1rem 3.4rem;
            background:
                linear-gradient(160deg, color-mix(in srgb, var(--c1) 9%, #fff), color-mix(in srgb, var(--c2) 13%, #fff)) padding-box,
                linear-gradient(135deg, var(--c1), var(--c2)) border-box;
            border: 2px solid transparent; border-radius: 18px;
            box-shadow: 0 6px 14px color-mix(in srgb, var(--c1) 18%, transparent);
            text-align: center; text-decoration: none;
            transition: transform .35s cubic-bezier(.2,.8,.2,1), box-shadow .35s;
            animation: guest-card-in .7s calc(.25s + var(--i, 0) * 90ms) cubic-bezier(.2,.8,.2,1) both;
        }
        /* pointer spotlight */
        .guest-company::before {
            content: ''; position: absolute; inset: 0; z-index: -1; opacity: 0; transition: opacity .3s;
            background: radial-gradient(260px circle at var(--mx) var(--my), color-mix(in srgb, var(--c1) 24%, transparent), transparent 65%);
        }
        /* light sheen sweep */
        .guest-company::after {
            content: ''; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%; z-index: -1;
            background: linear-gradient(100deg, transparent, rgba(255,255,255,.75), transparent);
            transform: skewX(-18deg); opacity: 0;
        }
        .guest-company:hover, .guest-company:focus-visible {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 22px 36px -12px color-mix(in srgb, var(--c1) 55%, transparent), 0 0 0 4px color-mix(in srgb, var(--c1) 14%, transparent);
        }
        .guest-company:focus-visible { outline: 3px solid color-mix(in srgb, var(--c2) 70%, #000); outline-offset: 3px; }
        .guest-company:hover::before, .guest-company:focus-visible::before { opacity: 1; }
        .guest-company:hover::after, .guest-company:focus-visible::after { opacity: 1; animation: guest-sheen .9s ease; }
        .guest-company:active { transform: translateY(-3px) scale(.99); }

        .guest-company-logo { width: 110px; height: 85px; max-width: 100%; object-fit: contain; margin-bottom: 1rem; transition: transform .35s cubic-bezier(.2,.8,.2,1); }
        .guest-company-placeholder {
            display: grid; place-items: center; width: 76px; height: 76px; margin-bottom: 1rem; border-radius: 16px;
            background: linear-gradient(135deg, color-mix(in srgb, var(--c1) 18%, #fff), color-mix(in srgb, var(--c2) 22%, #fff));
            color: color-mix(in srgb, var(--c1) 80%, #000); font-size: 1.6rem;
            transition: transform .35s cubic-bezier(.2,.8,.2,1);
        }
        .guest-company:hover .guest-company-logo, .guest-company:hover .guest-company-placeholder,
        .guest-company:focus-visible .guest-company-logo, .guest-company:focus-visible .guest-company-placeholder { transform: scale(1.1) translateY(-2px); }

        .guest-company h2 { max-width: 100%; margin: 0; color: #102d20; font-size: clamp(1rem, 1.5vw, 1.25rem); font-weight: 800; overflow-wrap: anywhere; }
        .guest-company p { max-width: 100%; margin: .45rem 0 0; color: #45514e; font-size: .88rem; overflow-wrap: anywhere; }

        /* round arrow button in company colors */
        .guest-company-arrow {
            position: absolute; right: .9rem; bottom: .9rem;
            display: grid; place-items: center; width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, var(--c1), var(--c2)); color: #fff; font-size: .85rem;
            box-shadow: 0 4px 10px color-mix(in srgb, var(--c1) 45%, transparent);
            transition: transform .35s cubic-bezier(.2,.8,.2,1), box-shadow .35s;
        }
        .guest-company-arrow i { transition: transform .35s cubic-bezier(.2,.8,.2,1); }
        .guest-company:hover .guest-company-arrow, .guest-company:focus-visible .guest-company-arrow {
            transform: scale(1.18); box-shadow: 0 0 0 6px color-mix(in srgb, var(--c1) 20%, transparent), 0 8px 16px color-mix(in srgb, var(--c1) 50%, transparent);
        }
        .guest-company:hover .guest-company-arrow i, .guest-company:focus-visible .guest-company-arrow i { transform: translateX(3px); }

        .guest-empty { flex: 1 1 100%; margin: 0; padding: 2rem; text-align: center; color: #596963; }

        /* ---------- Keyframes ---------- */
        @keyframes guest-card-in { from { opacity: 0; transform: translateY(26px) scale(.96); } to { opacity: 1; transform: none; } }
        @keyframes guest-shape-in { from { opacity: 0; transform: translate(-30px, -20px); } to { opacity: 1; transform: none; } }
        @keyframes guest-bar { from { transform: scaleX(0); } to { transform: scaleX(1); } }
        @keyframes guest-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }
        @keyframes guest-ping { 0% { transform: scale(.8); opacity: .6; } 70%, 100% { transform: scale(1.7); opacity: 0; } }
        @keyframes guest-sheen { from { left: -60%; } to { left: 130%; } }

        /* ---------- Responsive ---------- */
        @media (max-width: 1199px) {
            .guest-company { flex-basis: calc((100% - 2.2rem) / 3); }
        }
        @media (max-width: 767px) {
            .guest-page { padding: 5rem 1.1rem 7rem; }
            .guest-page::before { width: 190px; height: 90px; }
            .guest-page::after { width: 230px; height: 65px; }
            .guest-heading { margin: 0 auto 2rem; }
            .guest-heading-icon { width: 55px; height: 55px; font-size: 2.5rem; }
            .guest-heading-icon span { top: 21px; left: 20px; width: 5px; height: 5px; box-shadow: 8px 0 #dc901b, 16px 0 #dc901b; }
            .guest-heading h1 { font-size: 1.9rem; margin-top: .4rem; }
            .guest-heading h1::after { width: 40px; height: 4px; margin-top: .8rem; }
            .guest-companies { flex-direction: column; flex-wrap: nowrap; align-items: stretch; max-width: 480px; gap: .7rem; }
            .guest-company { flex: 0 0 auto; flex-direction: row; justify-content: flex-start; gap: 1rem; min-height: 92px; padding: .8rem 4rem .8rem 1rem; border-radius: 14px; text-align: left; }
            .guest-company:hover, .guest-company:focus-visible { transform: translateY(-3px); }
            .guest-company-logo { flex: 0 0 70px; width: 70px; height: 62px; margin: 0; }
            .guest-company-placeholder { flex: 0 0 62px; width: 62px; height: 62px; margin: 0; }
            .guest-company h2 { font-size: 1.05rem; }
            .guest-company p { font-size: .8rem; margin-top: .2rem; }
            .guest-company-arrow { top: 50%; bottom: auto; right: .9rem; margin-top: -17px; }
        }

        /* Phone / touch: no hover, so the cards move on their own (subtle, staggered) */
        @keyframes guest-card-in-x { from { opacity: 0; transform: translateX(-28px); } to { opacity: 1; transform: none; } }
        @keyframes guest-drift { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-4px); } }
        @keyframes guest-nudge { 0%, 55%, 100% { transform: translateX(0); } 70% { transform: translateX(5px); } 85% { transform: translateX(0); } }
        @keyframes guest-sheen-loop { 0% { left: -60%; opacity: 1; } 35%, 100% { left: 130%; opacity: 1; } }
        @keyframes guest-pulse-ring { 0%, 60% { box-shadow: 0 0 0 0 color-mix(in srgb, var(--c1) 40%, transparent); } 100% { box-shadow: 0 0 0 10px transparent; } }

        @media (max-width: 767px), (hover: none) {
            .guest-company {
                animation:
                    guest-card-in-x .6s calc(.2s + var(--i, 0) * 100ms) cubic-bezier(.2,.8,.2,1) both,
                    guest-drift 4.5s calc(1.2s + var(--i, 0) * .45s) ease-in-out infinite;
            }
            .guest-company::after {
                opacity: 1; left: -60%;
                animation: guest-sheen-loop 6s calc(1.5s + var(--i, 0) * .8s) ease-in-out infinite;
            }
            .guest-company-arrow { animation: guest-pulse-ring 3s calc(var(--i, 0) * .5s) ease-out infinite; }
            .guest-company-arrow i { animation: guest-nudge 2.8s calc(var(--i, 0) * .4s) ease-in-out infinite; }
            /* tap feedback */
            .guest-company:active { transform: scale(.97); box-shadow: 0 2px 6px color-mix(in srgb, var(--c1) 30%, transparent); }
        }

        @media (prefers-reduced-motion: reduce) {
            .guest-page::before, .guest-page::after, .guest-heading-icon, .guest-heading-icon::before,
            .guest-heading h1::after, .guest-company, .guest-company::after,
            .guest-company-arrow, .guest-company-arrow i { animation: none !important; }
            .guest-company, .guest-company *, .guest-company-arrow { transition: none !important; }
            .guest-company::after { opacity: 0 !important; }
        }
    </style>

    <main class="guest-page">
        <header class="guest-heading">
            <div class="guest-heading-icon" aria-hidden="true"><i class="fa-solid fa-headset"></i><span></span></div>
            <h1>How can we help?</h1>
            <p>Choose a company to contact</p>
        </header>

        <section class="guest-companies" aria-label="Companies">
            @forelse ($companies as $company)
                @php
                    /*
                     * color_scheme accepts ONE or TWO hex colors, e.g.
                     *   "#2e7d32"            -> single color (used for border, glow and arrow)
                     *   "#2e7d32, #8bc34a"   -> two colors (gradient border, glow and arrow)
                     * Supports #rgb and #rrggbb. Invalid values fall back to a neutral tone.
                     */
                    $colors = collect(explode(',', $company->color_scheme ?? ''))
                        ->map(fn ($c) => trim($c))
                        ->filter(fn ($c) => preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/iD', $c))
                        ->values();
                    $color = $colors->get(0, '#9bb8a5');
                    $secondaryColor = $colors->get(1, $color);
                @endphp
                <a class="guest-company" style="--company-color: {{ $color }}; --company-color-secondary: {{ $secondaryColor }}; --i: {{ $loop->index }}" href="{{ route('guest.company', ['id' => Illuminate\Support\Facades\Crypt::encryptString((string) $company->id)]) }}">
                    @if ($company->logo_path)
                        <img class="guest-company-logo" src="{{ asset($company->logo_path) }}" alt="" loading="lazy">
                    @else
                        <div class="guest-company-placeholder" aria-hidden="true"><i class="fa-solid fa-building"></i></div>
                    @endif
                    <div>
                        <h2>{{ $company->company_name }}</h2>
                        @if ($company->category)
                            <p>{{ $company->category }}</p>
                        @endif
                    </div>
                    <span class="guest-company-arrow" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
            @empty
                <p class="guest-empty">No companies are available yet.</p>
            @endforelse
        </section>
    </main>

    <script>
        // Pointer-follow spotlight on each card (desktop / hover devices only)
        if (window.matchMedia('(hover: hover)').matches) {
            document.querySelectorAll('.guest-company').forEach(function (card) {
                card.addEventListener('pointermove', function (e) {
                    var r = card.getBoundingClientRect();
                    card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                    card.style.setProperty('--my', (e.clientY - r.top) + 'px');
                });
            });
        }
    </script>
</x-layout>