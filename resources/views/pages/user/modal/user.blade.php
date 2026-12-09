<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content service-modal" id="userForm">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5" id="userModalTitle">Add user</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="type" value="create_user">
                <input type="hidden" name="id">
                <div class="alert alert-danger d-none" role="alert" id="userFormError"></div>
                <div class="mb-3">
                    <label for="userName" class="form-label">Name</label>
                    <input type="text" name="name" id="userName" class="form-control" maxlength="255" required>
                </div>
                <div class="mb-3">
                    <label for="userEmail" class="form-label">Email address</label>
                    <input type="email" name="email" id="userEmail" class="form-control" maxlength="255" required>
                </div>
                <div class="mb-3">
                    <label for="userPassword" class="form-label">Password</label>
                    <input type="password" name="password" id="userPassword" class="form-control" autocomplete="new-password"
                        minlength="8" maxlength="72" aria-describedby="passwordHint" required>
                    <div class="form-text" id="passwordHint">Use at least 8 characters.</div>
                </div>
                <div>
                    <label for="userPasswordConfirmation" class="form-label">Confirm password</label>
                    <input type="password" name="password_confirmation" id="userPasswordConfirmation" class="form-control"
                        autocomplete="new-password" maxlength="72" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-service" id="saveUser">Save user</button>
            </div>
        </form>
    </div>
</div>
