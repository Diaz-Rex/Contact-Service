<x-layout bodyClass="guest-info-page">
    <style>
        .guest-info-page { min-height: 100vh; background: #f3f3ef; color: #123326; }
        .guest-info-shell { max-width: 680px; min-height: 100vh; margin: 0 auto; background: #f8f7f4; box-shadow: 0 10px 40px #103a281a; }
        .guest-info-header { position: relative; overflow: hidden; padding: 2rem 1.5rem 3rem; background: #0d3928; color: #fff; text-align: center; }
        .guest-info-header::after { content: ''; position: absolute; bottom: -1px; left: 0; width: 100%; height: 24px; background: linear-gradient(172deg, transparent 48%, #e5a132 49% 65%, #f8f7f4 66%); }
        .guest-info-back { display: inline-flex; align-items: center; gap: .5rem; position: absolute; top: 1rem; left: 1rem; color: #fff; text-decoration: none; font-weight: 600; }
        .guest-info-logo { width: 140px; height: 100px; margin-top: 1.5rem; object-fit: contain; }
        .guest-info-placeholder { display: grid; place-items: center; width: 85px; height: 85px; margin: 1.5rem auto .8rem; border-radius: 18px; background: #ffffff20; font-size: 2rem; }
        .guest-info-header h1 { margin: .8rem auto .4rem; max-width: 500px; font-size: clamp(1.5rem, 5vw, 2rem); font-weight: 800; overflow-wrap: anywhere; }
        .guest-info-header p { margin: 0; color: #e0eee6; overflow-wrap: anywhere; }
        .guest-info-content { padding: 1.25rem; }
        .business-contact { display: flex; align-items: center; gap: .9rem; width: 100%; padding: 1rem; border: 1px solid #e0e7df; border-radius: 14px; background: white; color: #122d22; box-shadow: 0 3px 10px #1638240d; text-align: left; }
        .business-contact:hover, .business-contact:focus-visible { border-color: #69a97b; }
        .business-contact + .business-contact { margin-top: .75rem; }
        .business-contact-icon { display: grid; flex: 0 0 45px; height: 45px; place-items: center; border-radius: 10px; background: #e8f2e9; color: #145034; font-size: 1.15rem; }
        .business-contact-label { flex: 1; font-size: 1rem; font-weight: 700; }
        .guest-contact-list { display: grid; gap: .65rem; text-align: left; }
        .guest-contact-item { padding: .8rem; border: 1px solid #e0e7df; border-radius: 10px; overflow-wrap: anywhere; }
        .guest-contact-name { display: block; color: #173d2d; font-weight: 700; }
        .guest-contact-value { display: block; margin-top: .2rem; color: #48544e; }
        .guest-contact-empty { margin: 0; color: #596963; }
    </style>

    <main class="guest-info-shell">
        <header class="guest-info-header">
            <a class="guest-info-back" href="{{ route('guest') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back</a>
            @if ($company->logo_path)
                <img class="guest-info-logo" src="{{ asset($company->logo_path) }}" alt="">
            @else
                <div class="guest-info-placeholder" aria-hidden="true"><i class="fa-solid fa-building"></i></div>
            @endif
            <h1>{{ $company->company_name }}</h1>
            @if ($company->category)<p>{{ $company->category }}</p>@endif
        </header>

        <div class="guest-info-content">
            <button type="button" class="business-contact" id="businessContact">
                <span class="business-contact-icon"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                <span class="business-contact-label">Business Contact</span>
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
            </button>
            <button type="button" class="business-contact" id="businessEmail">
                <span class="business-contact-icon"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                <span class="business-contact-label">Business Email</span>
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    </main>

    @push('js')
        <script>
            $(document).ready(function () {
                const contacts = @json($contacts);
                const emails = @json($emails);

                $('#businessEmail').click(function () {
                    const list = document.createElement('div');
                    list.className = 'guest-contact-list';

                    if (!emails.length) {
                        const empty = document.createElement('p');
                        empty.className = 'guest-contact-empty';
                        empty.textContent = 'No business emails available.';
                        list.appendChild(empty);
                    }

                    emails.forEach(function (email) {
                        const item = document.createElement('div');
                        item.className = 'guest-contact-item';
                        const name = document.createElement('span');
                        name.className = 'guest-contact-name';
                        name.textContent = email.email_name;
                        const value = document.createElement('span');
                        value.className = 'guest-contact-value';
                        value.textContent = email.email;
                        item.append(name, value);
                        list.appendChild(item);
                    });

                    Swal.fire({ title: 'Business Emails', html: list, confirmButtonText: 'Close', confirmButtonColor: '#0d5035' });
                });

                $('#businessContact').click(function () {
                    const list = document.createElement('div');
                    list.className = 'guest-contact-list';

                    if (!contacts.length) {
                        const empty = document.createElement('p');
                        empty.className = 'guest-contact-empty';
                        empty.textContent = 'No business contacts available.';
                        list.appendChild(empty);
                    }

                    contacts.forEach(function (contact) {
                        const item = document.createElement('div');
                        item.className = 'guest-contact-item';
                        const name = document.createElement('span');
                        name.className = 'guest-contact-name';
                        name.textContent = contact.contact_nane || 'Business Contact';
                        const value = document.createElement('span');
                        value.className = 'guest-contact-value';
                        value.textContent = contact.contact || '—';
                        item.append(name, value);
                        list.appendChild(item);
                    });

                    Swal.fire({ title: 'Business Contacts', html: list, confirmButtonText: 'Close', confirmButtonColor: '#0d5035' });
                });
            });
        </script>
    @endpush
</x-layout>
