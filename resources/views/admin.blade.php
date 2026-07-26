<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoneyBeing - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Login Screen -->
<div id="login-section" class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-dark text-white text-center">
                    <h4>Admin Login</h4>
                </div>
                <div class="card-body">
                    <div id="login-error" class="alert alert-danger d-none"></div>
                    <form id="loginForm">
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" id="email" class="form-control" value="admin@moneybeing.com" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" id="password" class="form-control" value="password123" required>
                        </div>
                        <button type="submit" class="btn btn-dark w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dashboard Screen (Hidden until logged in) -->
<div id="dashboard-section" class="container mt-4 d-none">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Admin Dashboard</h2>
        <button id="logoutBtn" class="btn btn-outline-danger">Logout</button>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white text-center py-3">
                <h5 class="card-title">Total Leads</h5>
                <h2 id="stat-total">-</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white text-center py-3">
                <h5 class="card-title">Eligible</h5>
                <h2 id="stat-eligible">-</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white text-center py-3">
                <h5 class="card-title">Rejected</h5>
                <h2 id="stat-rejected">-</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark text-center py-3">
                <h5 class="card-title">Avg Credit Score</h5>
                <h2 id="stat-avg-score">-</h2>
            </div>
        </div>
    </div>

    <!-- Leads Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Recent Leads</h5>
            <div class="d-flex gap-2">
                <select id="filterStatus" class="form-select form-select-sm" style="width: 150px;">
                    <option value="">All Statuses</option>
                    <option value="Eligible">Eligible</option>
                    <option value="Not Eligible">Not Eligible</option>
                </select>
                <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search name/mobile..." style="width: 200px;">
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Mobile</th>
                        <th>Loan Amount</th>
                        <th>Score</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="leadsTableBody">
                    <!-- Leads will be injected here via jQuery -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
let authToken = localStorage.getItem('admin_token');

$(document).ready(function() {
    
    // Check if already logged in
    if(authToken) {
        showDashboard();
    }

    // Handle Login
    $('#loginForm').submit(function(e) {
        e.preventDefault();
        $('#login-error').addClass('d-none');
        
        $.ajax({
            url: '/api/login',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                email: $('#email').val(),
                password: $('#password').val()
            }),
            success: function(response) {
                authToken = response.token;
                localStorage.setItem('admin_token', authToken);
                showDashboard();
            },
            error: function() {
                $('#login-error').text('Invalid credentials.').removeClass('d-none');
            }
        });
    });

    // Handle Logout
    $('#logoutBtn').click(function() {
        localStorage.removeItem('admin_token');
        authToken = null;
        $('#dashboard-section').addClass('d-none');
        $('#login-section').removeClass('d-none');
    });

    // Handle Search and Filter
    $('#searchInput, #filterStatus').on('change keyup', function() {
        fetchLeads();
    });

    function showDashboard() {
        $('#login-section').addClass('d-none');
        $('#dashboard-section').removeClass('d-none');
        fetchLeads();
    }

    function fetchLeads() {
        let queryParams = [];
        let search = $('#searchInput').val();
        let status = $('#filterStatus').val();

        if (search) queryParams.push(`search=${search}`);
        if (status) queryParams.push(`bre_status=${status}`);
        
        let url = '/api/leads' + (queryParams.length > 0 ? '?' + queryParams.join('&') : '');

        $.ajax({
            url: url,
            type: 'GET',
            headers: {
                'Authorization': `Bearer ${authToken}`
            },
            success: function(response) {
                let leads = response.data.data; // Pagination structure
                renderTable(leads);
                updateStats(leads);
            },
            error: function(xhr) {
                if(xhr.status === 401) $('#logoutBtn').click(); // Token expired
            }
        });
    }

    function renderTable(leads) {
        let html = '';
        if (leads.length === 0) {
            html = '<tr><td colspan="7" class="text-center py-4">No leads found.</td></tr>';
        } else {
            leads.forEach(lead => {
                let badgeClass = lead.bre_status === 'Eligible' ? 'bg-success' : 'bg-danger';
                html += `
                    <tr>
                        <td>#${lead.id}</td>
                        <td>${lead.full_name}</td>
                        <td>${lead.mobile_number}</td>
                        <td>₹${parseInt(lead.loan_amount_required).toLocaleString()}</td>
                        <td><strong>${lead.credit_score}</strong></td>
                        <td><span class="badge ${badgeClass}">${lead.bre_status}</span></td>
                        <td>${new Date(lead.created_at).toLocaleDateString()}</td>
                    </tr>
                `;
            });
        }
        $('#leadsTableBody').html(html);
    }

    function updateStats(leads) {
        // Calculate basic stats for the current page of leads
        let total = leads.length;
        let eligible = leads.filter(l => l.bre_status === 'Eligible').length;
        let rejected = leads.filter(l => l.bre_status === 'Not Eligible').length;
        let avgScore = total > 0 ? Math.round(leads.reduce((sum, l) => sum + l.credit_score, 0) / total) : 0;

        $('#stat-total').text(total);
        $('#stat-eligible').text(eligible);
        $('#stat-rejected').text(rejected);
        $('#stat-avg-score').text(avgScore);
    }
});
</script>

</body>
</html>