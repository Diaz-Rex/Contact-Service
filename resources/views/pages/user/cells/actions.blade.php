<div class="table-actions">
    @if (! $row->is_superadmin || $canManageAdmins || $row->id === $currentUserId)
        <button type="button" class="btn btn-service-outline edit-user" data-id="{{ $row->id }}">
            <i class="fa-solid fa-pen me-1" aria-hidden="true"></i> Edit
        </button>
    @endif
    @if (! $row->active || ! $row->is_superadmin)
        <button type="button" class="btn {{ $row->active ? 'btn-outline-danger' : 'btn-outline-success' }} toggle-user"
            data-id="{{ $row->id }}" data-type="{{ $row->active ? 'disable' : 'enable' }}" data-name="{{ $row->name }}">
            {{ $row->active ? 'Deactivate' : 'Activate' }}
        </button>
    @endif
</div>
