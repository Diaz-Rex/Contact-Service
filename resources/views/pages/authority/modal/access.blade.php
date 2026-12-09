<div class="modal fade" id="accessModal" tabindex="-1" aria-labelledby="accessModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content service-modal" id="accessForm">
            @csrf
            <input type="hidden" name="type" value="sync_access">
            <input type="hidden" name="id">
            <div class="modal-header">
                <h2 class="modal-title h5" id="accessModalTitle">Edit access</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger d-none" id="accessError" role="alert"></div>
                <div class="d-flex justify-content-between align-items-center gap-3 mb-3 flex-wrap">
                    <strong id="accessUser"></strong>
                    <label for="accessSearch" class="visually-hidden">Find an access link</label>
                    <input class="form-control access-search" id="accessSearch" type="search" placeholder="Find an access link">
                </div>
                <div class="access-list" id="accessOptions"></div>
                <p class="service-empty mt-3 mb-0" id="accessEmpty" hidden>No matching access links.</p>
                <p class="form-text mt-3 mb-0" id="ownAdminHint" hidden>Your Super Admin and Authority links stay enabled.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-service" id="saveAccess">Save access</button>
            </div>
        </form>
    </div>
</div>
