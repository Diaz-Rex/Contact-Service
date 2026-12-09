<section class="service-panel" aria-labelledby="recentUsersTitle">
    <div class="service-panel-header">
        <h2 id="recentUsersTitle">Recent users</h2>
        <button type="button" class="btn btn-service-outline" id="refreshUsers"><i class="fa-solid fa-rotate me-2" aria-hidden="true"></i>Refresh</button>
    </div>
    <div class="service-panel-body table-responsive">
        <button type="button" id="proceed" hidden>Refresh</button>
        <table class="table table-hover styled-table w-100" id="itrtable" aria-labelledby="recentUsersTitle">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Status</th>
                    <th scope="col">Created</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</section>
