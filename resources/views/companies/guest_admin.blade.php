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
        </style>

        <div class="container-fluid py-4 service-content">
            <header class="service-page-heading">
                <div><h1>Guest Admin</h1></div>
                <button type="button" class="btn btn-service" id="addCompany">
                    <i class="fa-solid fa-plus me-2" aria-hidden="true"></i>Add Company
                </button>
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
                let companyDialogOpen = false;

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
                                        <label class="form-label" for="companyColor">Color scheme</label>
                                        <div class="d-flex align-items-center gap-2">
                                            <input class="form-control form-control-color" type="color" id="companyColor" name="color_scheme" value="#843054">
                                            <output for="companyColor" id="companyColorValue"></output>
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
                                const color = form.elements.color_scheme;

                                form.elements.company_name.value = company?.company_name ?? '';
                                form.elements.category.value = company?.category ?? '';

                                if (/^#[0-9a-f]{6}$/i.test(company?.color_scheme ?? '')) {
                                    color.value = company.color_scheme;
                                }

                                const value = popup.querySelector('#companyColorValue');
                                value.textContent = color.value;
                                color.addEventListener('input', function () { value.textContent = color.value; });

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
