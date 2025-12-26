<!DOCTYPE html>
<html>

<head>
    <title>Leads</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap & DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">
    <div class="container-fluid py-4">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
            <h2 class="mb-3 mb-md-0">Leads</h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createLeadModal">
                Create Lead
            </button>
            <button type="button" class="btn btn-outline-danger" onclick="logout()">
            Logout
        </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="leads-table" class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

        <!-- Create Lead Modal -->
        <div class="modal fade" id="createLeadModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Create New Lead</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="createLeadForm">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="open">Open</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="closed">Closed</option>
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" form="createLeadForm" class="btn btn-primary">Create Lead</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assign Lead Modal -->
        <div class="modal fade" id="assignLeadModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Assign Lead</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Currently Assigned:</strong> <span id="currentAssigned">None</span></p>
                        <form id="assignLeadForm">
                            <input type="hidden" name="lead_id" id="assignLeadId">
                            <div class="mb-3">
                                <label for="assignUser" class="form-label">Select User</label>
                                <select class="form-select" name="user_id" id="assignUser" required>
                                    <option value="">-- Select User --</option>
                                    <!-- Users will be populated dynamically in JS -->
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" form="assignLeadForm" class="btn btn-primary">Assign Lead</button>
                    </div>
                </div>
            </div>
        </div>


        <!-- Timeline Modal -->
        <div class="modal fade" id="timelineModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Lead Timeline</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <ul class="list-group" id="timelineList">
                            <!-- Timeline items will be inserted here -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>


    </div>

    <script src="{{ asset('js/leads.js') }}"></script>
</body>

</html>
