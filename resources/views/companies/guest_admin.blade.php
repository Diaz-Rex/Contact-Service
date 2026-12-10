<x-layout bodyClass="g-sidenav-show  bg-gray-200">

    <x-navbars.sidebar activePage="guest-admin.index"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Guest Admin" section="Workspace"></x-navbars.navs.auth>

        <style>
            #itrtable tbody tr[tabindex] { cursor: pointer; }
            #itrtable .guest-company-view-cell { cursor: default; text-align: center; }
            .guest-company-view-icon { color: var(--sg-primary-dark); }
            .guest-company-logo { width: 56px; height: 44px; object-fit: contain; }
            @media (hover: hover) {
                #itrtable .guest-company-logo {
                    position: relative;
                    transition: transform .15s ease;
                }
                #itrtable .guest-company-logo:hover {
                    z-index: 2;
                    transform: scale(2.25);
                    background: #fff;
                    border-radius: 4px;
                    box-shadow: 0 3px 12px #0003;
                }
            }
            @media (prefers-reduced-motion: reduce) {
                #itrtable .guest-company-logo { transition: none; }
            }
            .guest-company-color { display: inline-flex; align-items: center; gap: .45rem; }
            .guest-company-swatch { width: 16px; height: 16px; border: 1px solid #d1d9d6; border-radius: 4px; }
            #companyForm .form-control-color { width: 3rem; }
            .guest-link-codes { display: grid; grid-template-columns: 1fr; gap: 1rem; max-width: 100%; }
            .guest-link-code-panel { padding: 1rem; border: 1px solid #e0e7df; border-radius: 12px; background: #fff; text-align: center; }
            .guest-link-code-panel svg { max-width: 100%; height: auto; }
            #guestLinkQr { display: flex; justify-content: center; margin: .5rem auto; }
            #guestLinkQr img { max-width: 220px; }
            @media (min-width: 768px) { .guest-link-codes { grid-template-columns: 1fr 1fr; } }
        </style>

        <div class="container-fluid py-4 service-content">
            <header class="service-page-heading">
                <div><h1>Guest Admin</h1></div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-service" id="showGuestLinkCodes"><i class="fa-solid fa-qrcode me-2" aria-hidden="true"></i>Guest Link QR / Barcode</button>
                    <button type="button" class="btn btn-service" id="addCompany"><i class="fa-solid fa-plus me-2" aria-hidden="true"></i>Add Company</button>
                </div>
            </header>

            <section class="service-panel" aria-labelledby="companyListTitle">
                <div class="service-panel-header">
                    <h2 id="companyListTitle">Companies</h2>
                </div>
                <div class="service-panel-body table-responsive">
                    <button type="button" id="proceed" hidden>Refresh</button>

                    <table class="table table-hover styled-table w-100" id="itrtable" aria-labelledby="companyListTitle">
                        <thead>
                            <tr>
                                <th scope="col"><span class="visually-hidden">View</span></th>
                                <th scope="col">Company Logo</th>
                                <th scope="col">Company Name</th>
                                <th scope="col">Category</th>
                                <th scope="col">Color Scheme</th>
                                <th scope="col">Created Date</th>
                                <th scope="col">Created By</th>
                            </tr>
                        </thead>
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
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                const endpoint = @json(route('guest-admin.index'));
                const guestUserLink = @json(config('services.guest_user_link'));
                let companyDialogOpen = false;

                function loadScript(src, id) {
                    return new Promise((resolve, reject) => {
                        if (window[id]) return resolve();
                        const existing = document.querySelector(`script[data-code-library="${id}"]`);
                        if (existing) { existing.addEventListener('load', resolve, { once: true }); existing.addEventListener('error', reject, { once: true }); return; }
                        const script = document.createElement('script');
                        script.src = src; script.dataset.codeLibrary = id; script.onload = resolve; script.onerror = reject;
                        document.head.appendChild(script);
                    });
                }

                $('#showGuestLinkCodes').on('click', async function () {
                    if (!guestUserLink) { await Swal.fire({ icon: 'error', title: 'Guest link is not configured', text: 'Set GUEST_USER_LINK in .env and clear the config cache.' }); return; }
                    const safeLink = $('<div>').text(guestUserLink).html();
                    await Swal.fire({
                        title: 'Guest User Link',
                        html: `<div id="guestLinkDownloadArea"><div class="guest-link-codes"><div class="guest-link-code-panel"><div id="guestQrImageArea"><strong>QR Code</strong><div id="guestLinkQr"></div></div><button type="button" class="btn btn-sm btn-service mt-2" id="downloadGuestQr">Download QR PNG</button></div><div class="guest-link-code-panel"><div id="guestBarcodeImageArea"><strong>Barcode</strong><svg id="guestLinkBarcode"></svg></div><button type="button" class="btn btn-sm btn-service mt-2" id="downloadGuestBarcode">Download Barcode PNG</button></div></div><a href="${safeLink}" target="_blank" rel="noopener noreferrer">${safeLink}</a></div>`,
                        confirmButtonText: 'Close', confirmButtonColor: '#087868', width: 720,
                        didOpen: async function () {
                            try {
                                await Promise.all([
                                    loadScript('https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js', 'QRCode'),
                                    loadScript('https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js', 'JsBarcode')
                                ]);
                                new QRCode(document.getElementById('guestLinkQr'), { text: guestUserLink, width: 220, height: 220, correctLevel: QRCode.CorrectLevel.M });
                                JsBarcode('#guestLinkBarcode', guestUserLink, { format: 'CODE128', width: 1.25, height: 90, margin: 8, displayValue: false, lineColor: '#102d20' });
                                const downloadPng = async (elementId, fileName) => {
                                    await loadScript('https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js', 'html2canvas');
                                    const canvas = await html2canvas(document.getElementById(elementId), { backgroundColor: '#ffffff', scale: 2, useCORS: true });
                                    const link = document.createElement('a'); link.download = fileName; link.href = canvas.toDataURL('image/png'); link.click();
                                };
                                document.getElementById('downloadGuestQr').addEventListener('click', () => downloadPng('guestQrImageArea', 'guest-user-link-qr.png').catch(() => Swal.showValidationMessage('Could not create the QR PNG. Please try again.')));
                                document.getElementById('downloadGuestBarcode').addEventListener('click', () => downloadPng('guestBarcodeImageArea', 'guest-user-link-barcode.png').catch(() => Swal.showValidationMessage('Could not create the barcode PNG. Please try again.')));
                            } catch (error) {
                                Swal.showValidationMessage('Could not load QR and barcode generators. Check the internet connection and try again.');
                            }
                        }
                    });
                });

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
                        order: [[5, 'desc']],
                        dom: 'frtip',
                        createdRow: function (row) {
                            $(row).attr('tabindex', '0');
                        },
                        ajax: {
                            url: endpoint,
                            type: 'POST',
                            data: { getting: 'guest_admin' },
                            error: function (xhr) {
                                Swal.fire({ icon: 'error', title: 'Could not load companies', text: xhr.responseJSON?.message });
                            }
                        },
                        columns: [
                            { data: 'view', name: 'view', className: 'guest-company-view-cell', orderable: false, searchable: false },
                            { data: 'logo', name: 'logo', orderable: false, searchable: false },
                            { data: 'company_name', name: 'companies.company_name' },
                            { data: 'category', name: 'companies.category', defaultContent: '—' },
                            { data: 'color_scheme', name: 'companies.color_scheme' },
                            { data: 'created_date', name: 'companies.created_when', searchable: false },
                            { data: 'creator_name', name: 'creator.name', defaultContent: '—' }
                        ]
                    });
                });

                async function openCompany(id) {
                    if (companyDialogOpen) return;
                    companyDialogOpen = true;

                    try {
                        const company = id == null ? null : await $.post(endpoint, { type: 'get_company', id: id });
                        const result = await Swal.fire({
                            title: company ? 'Edit Company' : 'Add Company',
                            html: `
                                <form id="companyForm" class="text-start" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label class="form-label" for="companyName">Company name</label>
                                        <input class="form-control" type="text" id="companyName" name="company_name" maxlength="255" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="companyCategory">Category</label>
                                        <input class="form-control" type="text" id="companyCategory" name="category" maxlength="255">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="companyColorOne">Color scheme</label>
                                        <div class="d-flex align-items-center gap-2">
                                            <input class="form-control form-control-color" type="color" id="companyColorOne" value="#d47da3" aria-label="First company color">
                                            <input class="form-control form-control-color" type="color" id="companyColorTwo" value="#3875f0" aria-label="Second company color">
                                            <output id="companyColorValue"></output>
                                            <input type="hidden" name="color_scheme" value="#d47da3, #3875f0">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="form-label" for="companyLogo">Company logo</label>
                                        <img id="currentCompanyLogo" class="guest-company-logo mb-2" alt="Current company logo" hidden>
                                        <input class="form-control" type="file" id="companyLogo" name="logo"
                                            accept="image/jpeg,image/png,image/webp,image/gif" aria-describedby="companyLogoHint">
                                        <div id="companyLogoHint" class="form-text">JPG, PNG, WebP, or GIF. Up to 5 MB.</div>
                                    </div>
                                </form>`,
                            showCancelButton: true,
                            confirmButtonText: 'Save Company',
                            confirmButtonColor: '#087868',
                            showLoaderOnConfirm: true,
                            allowOutsideClick: () => !Swal.isLoading(),
                            allowEscapeKey: () => !Swal.isLoading(),
                            didOpen: function (popup) {
                                const form = popup.querySelector('#companyForm');
                                const colorOne = popup.querySelector('#companyColorOne');
                                const colorTwo = popup.querySelector('#companyColorTwo');
                                const colorScheme = form.elements.color_scheme;

                                form.elements.company_name.value = company?.company_name ?? '';
                                form.elements.category.value = company?.category ?? '';

                                const savedColors = (company?.color_scheme ?? '').split(',').map(color => color.trim());
                                if (savedColors.length === 2 && savedColors.every(color => /^#[0-9a-f]{6}$/i.test(color))) {
                                    colorOne.value = savedColors[0];
                                    colorTwo.value = savedColors[1];
                                }

                                const value = popup.querySelector('#companyColorValue');
                                const updateColors = function () {
                                    colorScheme.value = `${colorOne.value}, ${colorTwo.value}`;
                                    value.textContent = colorScheme.value;
                                };
                                updateColors();
                                colorOne.addEventListener('input', updateColors);
                                colorTwo.addEventListener('input', updateColors);

                                if (company?.logo_url) {
                                    const currentLogo = popup.querySelector('#currentCompanyLogo');
                                    currentLogo.src = company.logo_url;
                                    currentLogo.hidden = false;
                                    popup.querySelector('#companyLogoHint').textContent += ' Leave empty to keep the current logo.';
                                }

                                form.addEventListener('submit', function (event) {
                                    event.preventDefault();
                                    if (!Swal.isLoading()) Swal.clickConfirm();
                                });
                            },
                            preConfirm: async function () {
                                const form = Swal.getPopup().querySelector('#companyForm');
                                if (!form.reportValidity()) return false;

                                const data = new FormData(form);
                                data.set('type', company ? 'edit_company' : 'add_company');
                                if (company) data.set('id', company.id);
                                if (!form.elements.logo.files.length) data.delete('logo');

                                try {
                                    return await $.ajax({
                                        url: endpoint,
                                        type: 'POST',
                                        data: data,
                                        processData: false,
                                        contentType: false,
                                        dataType: 'json'
                                    });
                                } catch (xhr) {
                                    const errors = Object.values(xhr.responseJSON?.errors || {}).flat();
                                    const message = errors.join(' ') || xhr.responseJSON?.message || 'Could not save the company.';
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
                        await Swal.fire({ icon: 'error', title: 'Could not load company', text: xhr.responseJSON?.message });
                    } finally {
                        companyDialogOpen = false;
                    }
                }

                $('#addCompany').click(function () { openCompany(null); });

                $('#itrtable').on('click keydown', 'tbody tr[tabindex]', function (event) {
                    if ($(event.target).closest('.guest-company-view-cell').length) return;

                    if (event.type === 'keydown') {
                        if (event.target !== this || !['Enter', ' '].includes(event.key)) return;
                        event.preventDefault();
                    }

                    const row = $('#itrtable').DataTable().row(this).data();
                    if (row) openCompany(row.id);
                });

                $('#proceed').click();
            });
        </script>
    @endpush
</x-layout>
