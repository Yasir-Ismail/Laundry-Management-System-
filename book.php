<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Service | FRESHFOLD LAUNDRY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-light py-3 bg-white">
    <div class="container">
        <a class="navbar-brand" href="index.php">FRESHFOLD LAUNDRY</a>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-5">
                <h2 class="fw-bold mb-4">Book a Laundry Service</h2>
                <form action="process_booking.php" method="POST">
                    
                    <h5 class="mb-3">Customer Information</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <input type="text" class="form-control" name="name" placeholder="Full Name" required>
                        </div>
                        <div class="col-md-6">
                            <input type="tel" class="form-control" name="phone" placeholder="Phone Number" required>
                        </div>
                        <div class="col-12">
                            <textarea class="form-control" name="address" rows="2" placeholder="Pickup/Delivery Address" required></textarea>
                        </div>
                    </div>

                    <h5 class="mb-3">Order Details</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <select class="form-select" name="service_type" required>
                                <option value="" disabled selected>Select Service...</option>
                                <option value="wash_fold">Wash & Fold</option>
                                <option value="dry_clean">Dry Cleaning</option>
                                <option value="ironing">Ironing Only</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <select class="form-select" name="delivery_type" required>
                                <option value="pickup">Self Pickup</option>
                                <option value="home_delivery">Home Delivery</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small">Clothing Items (e.g. 5 Shirts, 2 Trousers)</label>
                            <textarea class="form-control" name="items" rows="2" placeholder="Describe the items..." required></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 mt-3 rounded-pill fw-bold">Submit Order</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>