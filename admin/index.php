<?php
// Mockup of the Admin Dashboard
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | FRESHFOLD LAUNDRY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-white border-end p-3 vh-100" style="width: 250px;">
        <h4 class="text-primary fw-bold mb-4 mt-2">FRESHFOLD<br><small class="text-dark fs-6">Admin Panel</small></h4>
        <div class="list-group list-group-flush">
            <a href="#" class="list-group-item list-group-item-action active text-dark rounded" style="background-color: var(--primary-color); border:none;">Dashboard</a>
            <a href="#" class="list-group-item list-group-item-action">Orders</a>
            <a href="#" class="list-group-item list-group-item-action">Customers</a>
            <a href="#" class="list-group-item list-group-item-action">Services</a>
            <a href="#" class="list-group-item list-group-item-action">Payments</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-5">
        <h2 class="mb-4 fw-bold">Dashboard Overview</h2>
        
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card p-4 text-center">
                    <h5 class="text-muted">Total Orders</h5>
                    <h2 class="fw-bold m-0">1,245</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 text-center">
                    <h5 class="text-muted">Pending Orders</h5>
                    <h2 class="fw-bold m-0 text-warning">42</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 text-center">
                    <h5 class="text-muted">Ready for Delivery</h5>
                    <h2 class="fw-bold m-0 text-success">18</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 text-center">
                    <h5 class="text-muted">Total Revenue</h5>
                    <h2 class="fw-bold m-0 text-primary">$15,420</h2>
                </div>
            </div>
        </div>

        <h4 class="mb-3 fw-bold">Recent Orders</h4>
        <div class="card p-0 overflow-hidden">
            <table class="table table-hover m-0">
                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#ORD-001</td>
                        <td>Jane Doe</td>
                        <td>Wash & Fold</td>
                        <td><span class="badge-status status-washing">Washing</span></td>
                        <td>$25.00</td>
                        <td><button class="btn btn-sm btn-outline-dark">View</button></td>
                    </tr>
                    <tr>
                        <td>#ORD-002</td>
                        <td>John Smith</td>
                        <td>Dry Cleaning</td>
                        <td><span class="badge-status status-ready">Ready</span></td>
                        <td>$45.00</td>
                        <td><button class="btn btn-sm btn-outline-dark">View</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>