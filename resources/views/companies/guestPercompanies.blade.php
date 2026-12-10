<x-layout bodyClass="g-sidenav-show  bg-gray-200">
    <x-navbars.sidebar activePage="guest-admin.index"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Company Contacts" section="Guest Admin"></x-navbars.navs.auth>

        <style>
            #itrtable tbody tr[tabindex], #itrtable_email tbody tr[tabindex] {
                cursor: pointer;
            }
            .connection-logo { display: block; width: 32px; height: 32px; object-fit: contain; }
        </style>

        <div class="container-fluid py-4 service-content">
            <header class="service-page-heading">
                <div>
                    <a href="{{ route('guest-admin.index') }}">&larr; Companies</a>
                    <h1>{{ $company->company_name }}</h1>
                </div>
                <button type="button" class="btn btn-service" id="addContact"><i class="fa-solid fa-plus me-2"
                        aria-hidden="true"></i>Add Contact</button>
            </header>

            <section class="service-panel" aria-labelledby="contactsTitle">
                <div class="service-panel-header">
                    <h2 id="contactsTitle">Contacts</h2>
                </div>
                <div class="service-panel-body table-responsive">
                    <button type="button" id="proceed" hidden>Refresh</button>
                    <table class="table table-hover styled-table w-100" id="itrtable" aria-labelledby="contactsTitle">
                        <thead>
                            <tr>
                                <th scope="col">Contact Name</th>
                                <th scope="col">Contact</th>
                                <th scope="col">Created Date</th>
                                <th scope="col">Created By</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </section>
            <section class="service-panel mt-4" aria-labelledby="emailsTitle">
                <div class="service-panel-header">
                    <h2 id="emailsTitle">Emails</h2>
                    <button type="button" class="btn btn-service" id="addEmail"><i class="fa-solid fa-plus me-2" aria-hidden="true"></i>Add Email</button>
                </div>
                <div class="service-panel-body table-responsive">
                    <button type="button" id="proceed_email" hidden>Refresh</button>
                    <table class="table table-hover styled-table w-100" id="itrtable_email" aria-labelledby="emailsTitle">
                        <thead><tr><th scope="col">Email Name</th><th scope="col">Email</th><th scope="col">Created Date</th><th scope="col">Created By</th></tr></thead>
                        <tbody></tbody>
                    </table>
                </div>
            </section>
            <section class="service-panel mt-4" aria-labelledby="locationsTitle">
                <div class="service-panel-header">
                    <h2 id="locationsTitle">Business Locations</h2>
                    <button type="button" class="btn btn-service" id="addLocation"><i class="fa-solid fa-plus me-2" aria-hidden="true"></i>Add Location</button>
                </div>
                <div class="service-panel-body table-responsive">
                    <button type="button" id="proceed_location" hidden>Refresh</button>
                    <table class="table table-hover styled-table w-100" id="itrtable_location" aria-labelledby="locationsTitle">
                        <thead><tr><th>Address</th><th>Latitude</th><th>Longitude</th><th>Created Date</th><th>Created By</th><th>Map</th></tr></thead>
                        <tbody></tbody>
                    </table>
                </div>
            </section>
            <section class="service-panel mt-4" aria-labelledby="connectionsTitle">
                <div class="service-panel-header">
                    <h2 id="connectionsTitle">Connections</h2>
                    <button type="button" class="btn btn-service" id="addConnection"><i class="fa-solid fa-plus me-2" aria-hidden="true"></i>Add Connection</button>
                </div>
                <div class="service-panel-body table-responsive">
                    <button type="button" id="proceed_connection" hidden>Refresh</button>
                    <table class="table table-hover styled-table w-100" id="itrtable_connection" aria-labelledby="connectionsTitle">
                        <thead><tr><th>Logo</th><th>Type</th><th>Link</th><th>Created Date</th><th>Created By</th></tr></thead>
                        <tbody></tbody>
                    </table>
                </div>
            </section>
            <x-footers.auth></x-footers.auth>
        </div>
    </main>
    <x-plugins></x-plugins>

    @push('js')
        <script>
            $(document).ready(function () {
                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });

                const endpoint = @json(route('guest-admin.company', ['id' => $id]));
                const mapsKey = @json(config('services.google_maps.api_key'));
                let contactDialogOpen = false;

                $('#proceed').click(function () {
                    if ($.fn.DataTable.isDataTable('#itrtable')) {
                        var table = $('#itrtable').DataTable();
                        table.destroy();
                    }

                    $('#itrtable').DataTable({
                        processing: true,
                        serverSide: true,
                        deferRender: true,
                        searchDelay: 500,
                        autoWidth: false,
                        pageLength: 25,
                        order: [[2, 'desc']],
                        dom: 'frtip',
                        createdRow: function (row) { $(row).attr('tabindex', '0'); },
                        ajax: {
                            url: endpoint,
                            type: 'POST',
                            data: { getting: 'contacts' },
                            error: function (xhr) {
                                Swal.fire({ icon: 'error', title: 'Could not load contacts', text: xhr.responseJSON?.message });
                            }
                        },
                        columns: [
                            { data: 'contact_nane', name: 'contacts.contact_nane', defaultContent: '—' },
                            { data: 'contact', name: 'contacts.contact', defaultContent: '—' },
                            { data: 'created_date', name: 'contacts.created_when', searchable: false },
                            { data: 'creator_name', name: 'creator.name', defaultContent: '—' }
                        ]
                    });
                });

                $('#proceed_email').click(function () {
                    if ($.fn.DataTable.isDataTable('#itrtable_email')) {
                        var table = $('#itrtable_email').DataTable();
                        table.destroy();
                    }

                    $('#itrtable_email').DataTable({
                        processing: true,
                        serverSide: true,
                        deferRender: true,
                        searchDelay: 500,
                        autoWidth: false,
                        pageLength: 25,
                        order: [[2, 'desc']],
                        dom: 'frtip',
                        createdRow: function (row) { $(row).attr('tabindex', '0'); },
                        ajax: {
                            url: endpoint,
                            type: 'POST',
                            data: { getting: 'emails' },
                            error: function (xhr) {
                                Swal.fire({ icon: 'error', title: 'Could not load emails', text: xhr.responseJSON?.message });
                            }
                        },
                        columns: [
                            { data: 'email_name', name: 'emails.email_name' },
                            { data: 'email', name: 'emails.email' },
                            { data: 'created_date', name: 'emails.created_when', searchable: false },
                            { data: 'creator_name', name: 'creator.name', defaultContent: '—' }
                        ]
                    });
                });

                let emailDialogOpen = false;

                async function openEmail(id) {
                    if (emailDialogOpen) return;
                    emailDialogOpen = true;
                    try {
                        const email = id == null ? null : await $.post(endpoint, { type: 'get_email', id: id });
                        const result = await Swal.fire({
                            title: email ? 'Edit Email' : 'Add Email',
                            html: `<form id="emailForm" class="text-start">
                                <div class="mb-3"><label class="form-label" for="emailName">Email Name</label><input class="form-control" type="text" name="email_name" id="emailName" maxlength="255" required></div>
                                <div><label class="form-label" for="emailValue">Email</label><input class="form-control" type="email" name="email" id="emailValue" maxlength="255" required></div>
                            </form>`,
                            showCancelButton: true,
                            confirmButtonText: 'Save Email',
                            confirmButtonColor: '#087868',
                            showLoaderOnConfirm: true,
                            allowOutsideClick: () => !Swal.isLoading(),
                            allowEscapeKey: () => !Swal.isLoading(),
                            didOpen: function (popup) {
                                const form = popup.querySelector('#emailForm');
                                form.elements.email_name.value = email?.email_name ?? '';
                                form.elements.email.value = email?.email ?? '';
                                form.addEventListener('submit', function (event) {
                                    event.preventDefault();
                                    if (!Swal.isLoading()) Swal.clickConfirm();
                                });
                            },
                            preConfirm: async function () {
                                const form = Swal.getPopup().querySelector('#emailForm');
                                if (!form.reportValidity()) return false;
                                try {
                                    return await $.post(endpoint, {
                                        type: email ? 'edit_email' : 'add_email',
                                        id: email?.id,
                                        email_name: form.elements.email_name.value,
                                        email: form.elements.email.value
                                    });
                                } catch (xhr) {
                                    const errors = Object.values(xhr.responseJSON?.errors || {}).flat();
                                    const message = errors.join(' ') || xhr.responseJSON?.message || 'Could not save the email.';
                                    Swal.showValidationMessage($('<div>').text(message).html());
                                    return false;
                                }
                            }
                        });
                        if (result.isConfirmed) {
                            $('#proceed_email').click();
                            await Swal.fire({ icon: 'success', titleText: result.value.message });
                        }
                    } catch (xhr) {
                        await Swal.fire({ icon: 'error', title: 'Could not load email', text: xhr.responseJSON?.message });
                    } finally {
                        emailDialogOpen = false;
                    }
                }

                $('#addEmail').click(function () { openEmail(null); });
                $('#itrtable_email').on('click keydown', 'tbody tr[tabindex]', function (event) {
                    if (event.type === 'keydown') {
                        if (event.target !== this || !['Enter', ' '].includes(event.key)) return;
                        event.preventDefault();
                    }
                    const row = $('#itrtable_email').DataTable().row(this).data();
                    if (row) openEmail(row.id);
                });

                async function openContact(id) {
                    if (contactDialogOpen) return;
                    contactDialogOpen = true;

                    try {
                        const contact = id == null ? null : await $.post(endpoint, { type: 'get_contact', id: id });
                        const result = await Swal.fire({
                            title: contact ? 'Edit Contact' : 'Add Contact',
                            html: `
                                    <form id="contactForm" class="text-start">
                                        <div class="mb-3">
                                            <label class="form-label" for="contactName">Contact Name</label>
                                            <input class="form-control" type="text" name="contact_nane" id="contactName" maxlength="255" required>
                                        </div>
                                        <div>
                                            <label class="form-label" for="contactValue">Contact</label>
                                            <input class="form-control" type="text" name="contact" id="contactValue" maxlength="255" required>
                                        </div>
                                    </form>`,
                            showCancelButton: true,
                            confirmButtonText: 'Save Contact',
                            confirmButtonColor: '#087868',
                            showLoaderOnConfirm: true,
                            allowOutsideClick: () => !Swal.isLoading(),
                            allowEscapeKey: () => !Swal.isLoading(),
                            didOpen: function (popup) {
                                const form = popup.querySelector('#contactForm');
                                form.elements.contact_nane.value = contact?.contact_nane ?? '';
                                form.elements.contact.value = contact?.contact ?? '';
                                form.addEventListener('submit', function (event) {
                                    event.preventDefault();
                                    if (!Swal.isLoading()) Swal.clickConfirm();
                                });
                            },
                            preConfirm: async function () {
                                const form = Swal.getPopup().querySelector('#contactForm');
                                if (!form.reportValidity()) return false;

                                try {
                                    return await $.post(endpoint, {
                                        type: contact ? 'edit_contact' : 'add_contact',
                                        id: contact?.id,
                                        contact_nane: form.elements.contact_nane.value,
                                        contact: form.elements.contact.value
                                    });
                                } catch (xhr) {
                                    const errors = Object.values(xhr.responseJSON?.errors || {}).flat();
                                    const message = errors.join(' ') || xhr.responseJSON?.message || 'Could not save the contact.';
                                    Swal.showValidationMessage($('<div>').text(message).html());
                                    return false;
                                }
                            }
                        });

                        if (result.isConfirmed) {
                            $('#proceed').click();
                            await Swal.fire({ icon: 'success', titleText: result.value.message });
                        }
                    } catch (xhr) {
                        await Swal.fire({ icon: 'error', title: 'Could not load contact', text: xhr.responseJSON?.message });
                    } finally {
                        contactDialogOpen = false;
                    }
                }

                $('#addContact').click(function () { openContact(null); });
                $('#itrtable').on('click keydown', 'tbody tr[tabindex]', function (event) {
                    if (event.type === 'keydown') {
                        if (event.target !== this || !['Enter', ' '].includes(event.key)) return;
                        event.preventDefault();
                    }
                    const row = $('#itrtable').DataTable().row(this).data();
                    if (row) openContact(row.id);
                });

                $('#proceed').click();
                $('#proceed_email').click();

                $('#proceed_location').on('click', function () {
                    if ($.fn.DataTable.isDataTable('#itrtable_location')) $('#itrtable_location').DataTable().destroy();
                    $('#itrtable_location').DataTable({
                        processing: true, serverSide: true, deferRender: true, searchDelay: 500,
                        ajax: { url: endpoint, type: 'POST', data: { getting: 'locations' } },
                        columns: [
                            { data: 'address', name: 'google_records.address' },
                            { data: 'latitude', name: 'google_records.latitude', searchable: false },
                            { data: 'longitude', name: 'google_records.longitude', searchable: false },
                            { data: 'created_date', name: 'google_records.created_when', searchable: false },
                            { data: 'creator_name', name: 'creator.name' },
                            { data: null, orderable: false, searchable: false, render: row => `<button class="btn btn-sm btn-outline-primary showLocation" data-lat="${row.latitude}" data-lng="${row.longitude}" data-address="${$('<div>').text(row.address || '').html()}">View map</button> <button class="btn btn-sm btn-outline-secondary editLocation" data-id="${row.id}">Edit</button> <button class="btn btn-sm btn-outline-danger deleteLocation" data-id="${row.id}">Delete</button>` }
                        ]
                    });
                });

                async function openLocation(id = null) {
                    let location = id ? await $.post(endpoint, { type: 'get_location', id }) : null;
                    const result = await Swal.fire({
                        title: location ? 'Edit Business Location' : 'Add Business Location',
                        html: `<form id="locationForm" class="text-start"><label class="form-label" for="locationSearch">Search address or business</label><input id="locationSearch" class="form-control mb-2" placeholder="Search a place" autocomplete="off"><div id="locationMap" style="height:360px;width:100%;border-radius:10px"></div><div id="osmAddressWrap" class="mt-2" hidden><label class="form-label" for="osmAddress">Selected address</label><input id="osmAddress" class="form-control" maxlength="255" placeholder="Enter the business address"></div><button type="button" id="useOsmMap" class="btn btn-link px-0">Google Map not working? Use OpenStreetMap</button><input type="hidden" name="address"><input type="hidden" name="latitude"><input type="hidden" name="longitude"><input type="hidden" name="google_place_id"></form>`,
                        showCancelButton: true, confirmButtonText: 'Save Location', confirmButtonColor: '#087868', showLoaderOnConfirm: true,
                        didOpen: async popup => {
                            const form = popup.querySelector('#locationForm');
                            const center = { lat: Number(location?.latitude || 14.5995), lng: Number(location?.longitude || 120.9842) };
                            const setPlace = (pos, address, placeId = '') => { marker.position = pos; form.elements.latitude.value = pos.lat; form.elements.longitude.value = pos.lng; form.elements.address.value = address; form.elements.google_place_id.value = placeId; };
                            let marker;
                            const initOsm = async () => {
                                popup.querySelector('#osmAddressWrap').hidden = false;
                                popup.querySelector('#osmAddress').value = location?.address || '';
                                popup.querySelector('#locationSearch').disabled = true;
                                popup.querySelector('#useOsmMap').textContent = 'Using OpenStreetMap';
                                if (!window.L) {
                                    await new Promise((resolve, reject) => {
                                        if (!document.querySelector('#leafletCss')) { const css = document.createElement('link'); css.id = 'leafletCss'; css.rel = 'stylesheet'; css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css'; document.head.appendChild(css); }
                                        const script = document.createElement('script'); script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js'; script.onload = resolve; script.onerror = reject; document.head.appendChild(script);
                                    });
                                }
                                const map = L.map(popup.querySelector('#locationMap')).setView([center.lat, center.lng], location ? 16 : 12);
                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
                                marker = L.marker([center.lat, center.lng], { draggable: true }).addTo(map);
                                const update = point => { const pos = { lat: point.lat, lng: point.lng }; marker.setLatLng([pos.lat, pos.lng]); setPlace(pos, popup.querySelector('#osmAddress').value); };
                                map.on('click', event => update(event.latlng));
                                marker.on('dragend', event => update(event.target.getLatLng()));
                                popup.querySelector('#osmAddress').addEventListener('input', event => { form.elements.address.value = event.target.value; });
                                update(center);
                                setTimeout(() => map.invalidateSize(), 100);
                            };
                            popup.querySelector('#useOsmMap').addEventListener('click', () => initOsm().catch(() => Swal.showValidationMessage('Could not load OpenStreetMap. Check your internet connection and try again.')));
                            try {
                                if (!mapsKey) throw new Error('Google Maps API key is not configured.');
                                if (!window.google?.maps?.importLibrary) await new Promise((resolve, reject) => { const timer = setTimeout(() => reject(new Error('Google Maps timed out.')), 8000); const check = setInterval(() => { if (window.google?.maps?.importLibrary) { clearInterval(check); clearTimeout(timer); resolve(); } }, 100); });
                                const { Map } = await google.maps.importLibrary('maps');
                                const { AdvancedMarkerElement } = await google.maps.importLibrary('marker');
                                const map = new Map(popup.querySelector('#locationMap'), { center, zoom: location ? 16 : 12, mapId: 'DEMO_MAP_ID' });
                                marker = new AdvancedMarkerElement({ map, position: center, gmpDraggable: true });
                                setPlace(center, location?.address || '', location?.google_place_id || '');
                                marker.addListener('dragend', async () => { const pos = marker.position; const lat = Number(pos.lat), lng = Number(pos.lng); const { Geocoder } = await google.maps.importLibrary('geocoding'); const [res] = await new Geocoder().geocode({ location: { lat, lng } }); setPlace({ lat, lng }, res?.formatted_address || `${lat}, ${lng}`, ''); });
                                const { PlaceAutocompleteElement } = await google.maps.importLibrary('places');
                                const autocomplete = new PlaceAutocompleteElement(); popup.querySelector('#locationSearch').replaceWith(autocomplete);
                                autocomplete.addEventListener('gmp-select', async event => { const place = event.placePrediction.toPlace(); await place.fetchFields({ fields: ['location', 'formattedAddress', 'id'] }); if (place.location) { const pos = { lat: place.location.lat(), lng: place.location.lng() }; map.setCenter(pos); map.setZoom(16); setPlace(pos, place.formattedAddress || '', place.id || ''); } });
                            } catch (error) {
                                await initOsm();
                            }
                        },
                        preConfirm: async () => {
                            const form = Swal.getPopup().querySelector('#locationForm');
                            if (!form.elements.address.value || !form.elements.latitude.value || !form.elements.longitude.value) { Swal.showValidationMessage('Choose a place or drag the marker, then wait for its address.'); return false; }
                            try { return await $.post(endpoint, { type: location ? 'edit_location' : 'add_location', id: location?.id, address: form.elements.address.value, latitude: form.elements.latitude.value, longitude: form.elements.longitude.value, google_place_id: form.elements.google_place_id.value }); }
                            catch (xhr) { Swal.showValidationMessage(xhr.responseJSON?.message || 'Could not save location.'); return false; }
                        }
                    });
                    if (result.isConfirmed) { $('#proceed_location').click(); await Swal.fire({ icon: 'success', titleText: result.value.message }); }
                }
                $('#addLocation').on('click', () => openLocation());
                $('#itrtable_location').on('click', '.editLocation', function () { openLocation($(this).data('id')); });
                $('#itrtable_location').on('click', '.showLocation', function () { const row = $(this).data(); Swal.fire({ title: row.address, html: `<iframe width="100%" height="400" style="border:0" loading="lazy" src="https://www.google.com/maps?q=${row.lat},${row.lng}&output=embed"></iframe>` }); });
                $('#itrtable_location').on('click', '.deleteLocation', async function () { const id = $(this).data('id'); const confirm = await Swal.fire({ icon: 'warning', title: 'Delete this location?', showCancelButton: true, confirmButtonText: 'Delete' }); if (!confirm.isConfirmed) return; try { const res = await $.post(endpoint, { type: 'delete_location', id }); $('#proceed_location').click(); await Swal.fire({ icon: 'success', titleText: res.message }); } catch (xhr) { await Swal.fire({ icon: 'error', title: 'Could not delete location', text: xhr.responseJSON?.message }); } });
                $('#proceed_location').click();

                const connectionTypes = ['Website', 'Facebook', 'YouTube', 'Instagram', 'TikTok', 'LinkedIn', 'X (Twitter)', 'Pinterest', 'WhatsApp', 'Telegram', 'Messenger', 'Snapchat', 'Reddit', 'Threads', 'Discord', 'Twitch', 'Vimeo', 'WeChat', 'LINE', 'Viber'];
                $('#proceed_connection').on('click', function () {
                    if ($.fn.DataTable.isDataTable('#itrtable_connection')) $('#itrtable_connection').DataTable().destroy();
                    $('#itrtable_connection').DataTable({
                        processing: true, serverSide: true, deferRender: true, searchDelay: 500,
                        ajax: { url: endpoint, type: 'POST', data: { getting: 'connections' } },
                        columns: [
                            { data: 'logo', name: 'connect_companies.type', orderable: false, searchable: false },
                            { data: 'type', name: 'connect_companies.type' },
                            { data: 'link', name: 'connect_companies.link', render: $.fn.dataTable.render.text() },
                            { data: 'created_date', name: 'connect_companies.created_when', searchable: false },
                            { data: 'creator_name', name: 'creator.name' }
                        ],
                        createdRow: function (row, data) { $(row).attr('tabindex', '0').data('connectionId', data.id); }
                    });
                });

                async function openConnection(id = null) {
                    const connection = id ? await $.post(endpoint, { type: 'get_connection', id }) : null;
                    const options = connectionTypes.map((label, value) => `<option value="${value}">${label}</option>`).join('');
                    const result = await Swal.fire({
                        title: connection ? 'Edit Connection' : 'Add Connection',
                        html: `<form id="connectionForm" class="text-start"><label class="form-label" for="connectionType">Connection Type</label><select id="connectionType" name="connection_type" class="form-select mb-3" required>${options}</select><label class="form-label" for="connectionLink">Link</label><input id="connectionLink" name="link" type="url" class="form-control" maxlength="2048" placeholder="https://" required></form>`,
                        showCancelButton: true, confirmButtonText: 'Save Connection', confirmButtonColor: '#087868', showLoaderOnConfirm: true,
                        didOpen: popup => { popup.querySelector('#connectionType').value = connection?.type ?? '0'; popup.querySelector('#connectionLink').value = connection?.link ?? ''; },
                        preConfirm: async () => {
                            const form = Swal.getPopup().querySelector('#connectionForm');
                            if (!form.reportValidity()) return false;
                            try { return await $.post(endpoint, { type: connection ? 'edit_connection' : 'add_connection', id: connection?.id, connection_type: form.elements.connection_type.value, link: form.elements.link.value }); }
                            catch (xhr) { const errors = Object.values(xhr.responseJSON?.errors || {}).flat(); Swal.showValidationMessage(errors.join(' ') || xhr.responseJSON?.message || 'Could not save connection.'); return false; }
                        }
                    });
                    if (result.isConfirmed) { $('#proceed_connection').click(); await Swal.fire({ icon: 'success', titleText: result.value.message }); }
                }
                $('#addConnection').on('click', () => openConnection());
                $('#itrtable_connection').on('click keydown', 'tbody tr[tabindex]', function (event) {
                    if (event.type === 'keydown') { if (event.target !== this || !['Enter', ' '].includes(event.key)) return; event.preventDefault(); }
                    const row = $('#itrtable_connection').DataTable().row(this).data(); if (row) openConnection(row.id);
                });
                $('#proceed_connection').click();
            });
        </script>
        @if(config('services.google_maps.api_key'))
            <script async src="https://maps.googleapis.com/maps/api/js?key={{ urlencode(config('services.google_maps.api_key')) }}&v=weekly&loading=async"></script>
        @endif
    @endpush
</x-layout>
