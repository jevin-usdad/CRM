$(function () {

    function authHeaders() {
        const token = localStorage.getItem('auth_token');
        return {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'Authorization': token ? 'Bearer ' + token : ''
        };
    }

    async function parseJSONSafe(res) {
        const contentType = res.headers.get('content-type') || '';
        if (contentType.includes('application/json')) {
            return await res.json();
        } else {
            console.error('Expected JSON but got:', await res.text());
            return null;
        }
    }

    const table = $('#leads-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '/leads/datatable',
            type: 'GET',
            headers: authHeaders(),
            error: function (xhr) {
                if (xhr.status === 401 || xhr.status === 419) {
                    alert('Session expired. Please login again.');
                    window.location.href = '/login';
                }
            }
        },
        columns: [
            { data: 'id' },
            { data: 'name' },
            { data: 'email' },
            { data: 'phone' },
            { data: 'status' },
            { data: 'actions', orderable: false, searchable: false }
        ]
    });

    let editMode = false;
    let editId = null;

    async function submitForm(formData) {
        try {
            const url = editMode ? `/api/leads/${editId}` : '/api/leads';
            const method = editMode ? 'PUT' : 'POST';

            const res = await fetch(url, {
                method: method,
                headers: authHeaders(),
                body: JSON.stringify(formData)
            });

            if (res.status === 401 || res.status === 419) {
                window.location.href = '/login';
                return;
            }

            const data = await parseJSONSafe(res);

            if (data && (!data.error)) {
                $('#createLeadModal').modal('hide');
                $('#createLeadForm')[0].reset();
                table.ajax.reload(null, false);
            } else {
                alert(data?.message || 'Error saving lead');
            }

        } catch (err) {
            console.error(err);
            alert('Network error');
        }
    }

    $('#createLeadForm').on('submit', function (e) {
        e.preventDefault();
        const formData = Object.fromEntries(new FormData(this));
        submitForm(formData);
    });

    window.editLead = async function (id) {
        try {
            const res = await fetch(`/api/leads/${id}`, {
                method: 'PUT',
                headers: authHeaders()
            });

            if (res.status === 401 || res.status === 419) {
                window.location.href = '/login';
                return;
            }

            const response = await parseJSONSafe(res);
            if (!response) return;

            const data = response.lead ?? response;
            const roles = response.roles ?? [];

            $('#createLeadForm [name="name"]').val(data.name);
            $('#createLeadForm [name="email"]').val(data.email);
            $('#createLeadForm [name="phone"]').val(data.phone);

            if (roles.includes('Sales')) {
                $('#createLeadForm [name="status"]').closest('.mb-3').hide();
            } else {
                $('#createLeadForm [name="status"]').val(data.status).closest('.mb-3').show();
            }

            editMode = true;
            editId = id;

            $('#createLeadModal .modal-title').text('Edit Lead');
            $('#createLeadModal button[type="submit"]').text('Update Lead');
            $('#createLeadModal').modal('show');

        } catch (err) {
            console.error(err);
            alert('Network error');
        }
    };


    $('#createLeadModal').on('hidden.bs.modal', function () {
        editMode = false;
        editId = null;

        $('#createLeadForm')[0].reset();
        $('#createLeadForm [name="status"]').closest('.mb-3').show();
        $('#createLeadForm input, #createLeadForm select').prop('disabled', false);

        $('#createLeadModal .modal-title').text('Create New Lead');
        $('#createLeadModal button[type="submit"]').text('Create Lead');
    });


    window.deleteLead = async function (id) {
        if (!confirm('Delete lead?')) return;
        try {
            const res = await fetch(`/api/leads/${id}`, {
                method: 'DELETE',
                headers: authHeaders()
            });
            if (res.status === 401 || res.status === 419) window.location.href = '/login';
            const data = await parseJSONSafe(res);
            if (!data?.error) table.ajax.reload(null, false);
            else alert(data?.message || 'Error deleting lead');
        } catch (err) {
            console.error(err);
            alert('Network error');
        }
    };


    window.openAssignModal = async function (leadId) {
        $('#assignLeadId').val(leadId);

        try {
            // Fetch users
            const usersRes = await fetch('/api/users', {
                method: 'GET',
                headers: authHeaders()
            });
            const users = await usersRes.json();

            const select = $('#assignUser');
            select.empty();
            select.append('<option value="">-- Select User --</option>');
            users.forEach(user => {
                select.append(`<option value="${user.id}">${user.name}</option>`);
            });

            // Fetch current assignment
            const leadRes = await fetch(`/api/leads/${leadId}`, { method: 'PUT', headers: authHeaders() });
            const lead = await leadRes.json();

            const assignedUser = lead.assignments?.find(a => a.is_active);
            if (assignedUser) {
                $('#currentAssigned').text(assignedUser.user.name);
                $('#assignUser').val(assignedUser.user_id); // pre-select in dropdown
            } else {
                $('#currentAssigned').text('None');
            }

            $('#assignLeadModal').modal('show');
        } catch (err) {
            console.error(err);
            alert('Failed to load assignment data');
        }
    }

    // Submit form
    $('#assignLeadForm').on('submit', function (e) {
        e.preventDefault();
        const leadId = $('#assignLeadId').val();
        const userId = $('#assignUser').val();
        if (!userId) return alert('Please select a user');

        assignLead(leadId, userId);
        $('#assignLeadModal').modal('hide');
    });



    window.assignLead = async function (id, userId) {
        try {
            const res = await fetch(`/api/leads/${id}/assign`, {
                method: 'POST',
                headers: authHeaders(),
                body: JSON.stringify({ user_id: userId })
            });
            if (res.status === 401 || res.status === 419) window.location.href = '/login';
            const data = await parseJSONSafe(res);
            if (!data?.error) table.ajax.reload(null, false);
            else alert(data?.message || 'Error assigning lead');
        } catch (err) {
            console.error(err);
            alert('Network error');
        }
    };

    window.showTimeline = async function (leadId) {
        try {
            const res = await fetch(`/api/leads/${leadId}/timeline`, {
                method: 'GET',
                headers: authHeaders()
            });

            if (res.status === 401 || res.status === 419) {
                window.location.href = '/login';
                return;
            }

            const logs = await res.json();
            const timelineList = $('#timelineList');
            timelineList.empty();

            if (logs.length === 0) {
                timelineList.append('<li class="list-group-item">No timeline records found.</li>');
            } else {
                logs.forEach(log => {
                    const performedBy = log.performer ? log.performer.name : 'System';
                    const createdAt = new Date(log.created_at).toLocaleString();
                    timelineList.append(`
                    <li class="list-group-item">
                        <strong>${log.action}</strong> by ${performedBy} <br>
                        <small>${log.description}</small><br>
                        <small class="text-muted">${createdAt}</small>
                    </li>
                `);
                });
            }

            $('#timelineModal').modal('show');
        } catch (err) {
            console.error(err);
            alert('Failed to load timeline');
        }
    }

    window.logout = async function () {
        try {
            await fetch('/api/logout', {
                method: 'POST',
                headers: authHeaders()
            });
        } catch (e) { }

        localStorage.removeItem('auth_token');
        window.location.href = '/login';
    };



});
