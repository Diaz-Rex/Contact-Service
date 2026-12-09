<x-layout bodyClass="company-guest-page">
    <style>
        .company-guest-page { min-height: 100vh; background: #f8f7f3; color: #0c3022; }
        .guest-page { min-height: 100vh; position: relative; overflow: hidden; isolation: isolate; padding: 5rem 2rem 8rem; }
        .guest-page::before, .guest-page::after { content: ''; position: absolute; z-index: -1; pointer-events: none; }
        .guest-page::before { top: 0; left: 0; width: min(31vw, 390px); height: 125px; background: linear-gradient(160deg, #0d4730 0 45%, #eda832 45% 57%, #e6eee1 57% 72%, transparent 72%); }
        .guest-page::after { bottom: 0; right: 0; width: min(49vw, 650px); height: 110px; background: linear-gradient(166deg, transparent 0 48%, #eaa735 48% 58%, #124d30 58%); }
        .guest-heading { text-align: center; margin: 1.1rem auto 3.5rem; }
        .guest-heading-icon { position: relative; display: inline-flex; align-items: center; justify-content: center; width: 68px; height: 68px; color: #073b28; font-size: 3.1rem; }
        .guest-heading-icon span { position: absolute; top: 26px; left: 26px; width: 6px; height: 6px; background: #dc901b; border-radius: 50%; box-shadow: 10px 0 #dc901b, 20px 0 #dc901b; }
        .guest-heading h1 { margin: .65rem 0 1rem; font-size: clamp(2.1rem, 4vw, 3.3rem); font-weight: 800; letter-spacing: -.045em; }
        .guest-heading h1::after { content: ''; display: block; width: 62px; height: 5px; margin: 1rem auto 0; border-radius: 5px; background: #df941c; }
        .guest-heading p { color: #35444a; font-size: clamp(1rem, 2vw, 1.35rem); margin: 0; }
        .guest-companies { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 1rem; max-width: 1500px; margin: 0 auto; }
        .guest-company { display: flex; flex-direction: column; align-items: center; justify-content: center; min-width: 0; min-height: 235px; padding: 1.5rem 1rem; background: #fff; border: 2px solid var(--company-color); border-radius: 18px; box-shadow: 0 6px 14px #18362710; text-align: center; text-decoration: none; transition: transform .18s, box-shadow .18s; }
        .guest-company:hover, .guest-company:focus-visible { transform: translateY(-3px); box-shadow: 0 10px 24px #18362725; }
        .guest-company-arrow { margin-top: 1rem; color: #164f35; }
        .guest-company-logo { width: 105px; height: 85px; max-width: 100%; object-fit: contain; margin-bottom: 1rem; }
        .guest-company-placeholder { display: grid; place-items: center; width: 76px; height: 76px; margin-bottom: 1rem; border-radius: 16px; background: #eef3ed; color: #285440; font-size: 1.6rem; }
        .guest-company h2 { max-width: 100%; margin: 0; color: #102d20; font-size: clamp(1rem, 1.5vw, 1.25rem); font-weight: 800; overflow-wrap: anywhere; }
        .guest-company p { max-width: 100%; margin: .45rem 0 0; color: #45514e; font-size: .88rem; overflow-wrap: anywhere; }
        .guest-empty { grid-column: 1 / -1; margin: 0; padding: 2rem; text-align: center; color: #596963; }
        @media (max-width: 1199px) { .guest-companies { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 767px) {
            .guest-page { padding: 5rem 1.1rem 7rem; }
            .guest-page::before { width: 190px; height: 90px; }
            .guest-page::after { width: 230px; height: 65px; }
            .guest-heading { margin: 0 auto 2rem; }
            .guest-heading-icon { width: 55px; height: 55px; font-size: 2.5rem; }
            .guest-heading-icon span { top: 21px; left: 20px; width: 5px; height: 5px; box-shadow: 8px 0 #dc901b, 16px 0 #dc901b; }
            .guest-heading h1 { font-size: 1.9rem; margin-top: .4rem; }
            .guest-heading h1::after { width: 40px; height: 4px; margin-top: .8rem; }
            .guest-companies { grid-template-columns: 1fr; max-width: 480px; gap: .7rem; }
            .guest-company { flex-direction: row; justify-content: flex-start; gap: 1rem; min-height: 92px; padding: .8rem 1rem; border-radius: 14px; text-align: left; }
            .guest-company-logo { flex: 0 0 70px; width: 70px; height: 62px; margin: 0; }
            .guest-company-placeholder { flex: 0 0 62px; width: 62px; height: 62px; margin: 0; }
            .guest-company h2 { font-size: 1.05rem; }
            .guest-company p { font-size: .8rem; margin-top: .2rem; }
            .guest-company-arrow { margin: 0 0 0 auto; }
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
                    $color = preg_match('/^#[0-9a-f]{6}$/iD', $company->color_scheme ?? '') ? $company->color_scheme : '#dce7dc';
                @endphp
                <a class="guest-company" style="--company-color: {{ $color }}" href="{{ route('guest.company', ['id' => Illuminate\Support\Facades\Crypt::encryptString((string) $company->id)]) }}">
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
                    <i class="fa-solid fa-chevron-right guest-company-arrow" aria-hidden="true"></i>
                </a>
            @empty
                <p class="guest-empty">No companies are available yet.</p>
            @endforelse
        </section>
    </main>
</x-layout>
