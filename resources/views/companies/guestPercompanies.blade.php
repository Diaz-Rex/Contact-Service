<x-layout bodyClass="g-sidenav-show  bg-gray-200">
    <x-navbars.sidebar activePage="guest-admin.index"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Company Contacts" section="Guest Admin"></x-navbars.navs.auth>

        <style>
            #itrtable tbody tr[tabindex] {
                cursor: pointer;
            }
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
            });
        </script>
    @endpush
</x-layout>