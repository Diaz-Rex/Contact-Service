<div class="modal fade" id="linkModal" tabindex="-1" aria-labelledby="linkModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content service-modal" id="linkForm">
            @csrf
            <input type="hidden" name="type" value="link">
            <div class="modal-header">
                <h2 class="modal-title h5" id="linkModalTitle">Add access link</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger d-none" id="linkError" role="alert"></div>
                <label class="form-label" for="linkName">Link name</label>
                <input class="form-control" id="linkName" name="linkName" maxlength="80" pattern="[a-z][a-z0-9_]*" required
                    aria-describedby="linkHint" placeholder="service_reports">
                <div class="form-text" id="linkHint">Start with a lowercase letter. Use lowercase letters, numbers, and underscores.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-service" id="saveLink">Add link</button>
            </div>
        </form>
    </div>
</div>
