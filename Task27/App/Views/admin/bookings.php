<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings | Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #dc3545;
            --primary-dark: #bb2d3b;
            --dark: #212529;
            --muted: #8b929a;
            --border: #eeeeee;
            --bg: #f7f8fa;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--dark);
        }

        .app-wrapper {
            min-height: 100vh;
        }

        .main-content {
            width: 100%;
            padding: 35px;
            transition: .3s;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .page-header h2 {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .page-header p {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border: 1px solid var(--border);
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #fff0f1;
            color: var(--primary);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 19px;
        }

        .stat-card h3 {
            font-size: 23px;
            font-weight: 800;
            margin: 0 0 4px;
        }

        .stat-card p {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .table-toolbar {
            padding: 20px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
        }

        .table-toolbar h5 {
            font-size: 15px;
            font-weight: 700;
            margin: 0;
        }

        .search-box {
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 13px;
        }

        .search-box input {
            padding: 9px 12px 9px 35px;
            border: 1px solid var(--border);
            border-radius: 7px;
            outline: none;
            font-size: 12px;
            width: 270px;
        }

        .table-responsive {
            padding: 0 22px 15px;
        }

        .table {
            margin: 0;
            vertical-align: middle;
            min-width: 1050px;
        }

        .table thead th {
            color: #9299a1;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 17px 12px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .table tbody td {
            padding: 16px 12px;
            border-bottom: 1px solid #f3f3f3;
            font-size: 12px;
            color: #555;
            white-space: nowrap;
        }

        .customer-name {
            font-weight: 700;
            color: #292d32;
            font-size: 13px;
        }

        .customer-id {
            font-size: 10px;
            color: #999;
            margin-top: 4px;
        }

        .booking-number {
            color: var(--primary);
            font-weight: 700;
        }

        .guests-badge {
            background: #fff0f1;
            color: var(--primary);
            padding: 6px 10px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 11px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: white;
            color: #777;
            font-size: 12px;
            transition: .2s;
        }

        .action-btn:hover {
            background: #fff0f1;
            color: var(--primary);
            border-color: #ffd5d9;
        }

        .delete-btn:hover {
            background: #fff0f0;
            color: #dc3545;
        }

        .empty-state {
            padding: 50px 20px !important;
            text-align: center;
            color: #999 !important;
        }

        .pagination-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 22px;
            border-top: 1px solid var(--border);
            font-size: 11px;
            color: #999;
        }

        .modal-content {
            border: none;
            border-radius: 14px;
            overflow: hidden;
        }

        .modal-header {
            padding: 20px 25px;
            border-bottom: 1px solid var(--border);
        }

        .modal-title {
            font-size: 17px;
            font-weight: 800;
        }

        .modal-body {
            padding: 25px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #555;
        }

        .form-control {
            font-size: 13px;
            padding: 11px 13px;
            border-radius: 8px;
            border-color: #e9e9e9;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(220, 53, 69, .08);
        }

        .btn-save {
            background: var(--primary);
            color: white;
            border: none;
            padding: 11px 22px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-save:hover {
            background: var(--primary-dark);
            color: white;
        }

        .btn-cancel {
            background: #f1f2f4;
            color: #666;
            border: none;
            padding: 11px 22px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .detail-item {
            padding: 13px 0;
            border-bottom: 1px solid #f1f1f1;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #999;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .detail-value {
            color: #292d32;
            font-size: 13px;
            font-weight: 600;
        }

        @media(max-width: 991px) {
            .main-content {
                padding: 25px 15px;
            }
        }

        @media(max-width: 600px) {
            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .search-box,
            .search-box input {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="app-wrapper">

        <?php include VIEWS . "admin/navbar.php"; ?>

        <main class="main-content">

            <div class="page-header">
                <div>
                    <h2>Bookings</h2>
                    <p>Manage customer reservations and booking information.</p>
                </div>
            </div>

            <!-- Statistics -->
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div>
                        <h3 id="totalBookings">0</h3>
                        <p>Total Bookings</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <h3 id="totalCustomers">0</h3>
                        <p>Total Customers</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-user-group"></i>
                    </div>
                    <div>
                        <h3 id="totalGuests">0</h3>
                        <p>Total Guests</p>
                    </div>
                </div>

            </div>

            <!-- Bookings Table -->
            <div class="content-card">

                <div class="table-toolbar">

                    <h5>
                        <i class="fa-solid fa-list me-2 text-danger"></i>
                        All Bookings
                    </h5>

                    <div class="search-box">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Search by name, email or phone..."
                            oninput="renderBookings()">
                    </div>

                </div>

                <div class="table-responsive">

                    <table class="table">

                        <thead>
                            <tr>
                                <th>BOOKING ID</th>
                                <th>CUSTOMER</th>
                                <th>EMAIL</th>
                                <th>PHONE</th>
                                <th>GUESTS</th>
                                <th>DATE & TIME</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>

                        <tbody id="bookingsTable"></tbody>

                    </table>

                </div>

                <div class="pagination-area">
                    <span id="itemsCount">Showing 0 bookings</span>
                    <span>Bookings Management</span>
                </div>

            </div>

        </main>

    </div>

    <!-- Edit Booking Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <form action="<?= url('Bookings/update') ?>" method="POST">

                        <input type="hidden" name="id" id="editId">

                        <div class="mb-3">
                            <label class="form-label">Customer Name</label>
                            <input type="text" name="full_name" id="editName" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" id="editEmail" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone_number" id="editPhone" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Number of Guests</label>
                            <input type="number" name="number_of_persons" id="editGuests" class="form-control" min="1"
                                required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Booking Date & Time</label>
                            <input type="datetime-local" name="booking_datetime" id="editDate" class="form-control"
                                required>
                        </div>

                        <div class="d-flex justify-content-end gap-2">

                            <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                                Cancel
                            </button>

                            <button type="submit" class="btn-save">
                                <i class="fa-solid fa-check me-1"></i>
                                Save Changes
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <!-- Booking Details Modal -->
    <div class="modal fade" id="detailsModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Booking Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="detail-item">
                        <div class="detail-label">Booking ID</div>
                        <div class="detail-value" id="detailId"></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Customer Name</div>
                        <div class="detail-value" id="detailName"></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Email Address</div>
                        <div class="detail-value" id="detailEmail"></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Phone Number</div>
                        <div class="detail-value" id="detailPhone"></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Number of Guests</div>
                        <div class="detail-value" id="detailGuests"></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Booking Date & Time</div>
                        <div class="detail-value" id="detailDate"></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">User ID</div>
                        <div class="detail-value" id="detailUserId"></div>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered modal-sm">

            <div class="modal-content">

                <div class="modal-body text-center p-4">

                    <div class="mb-3 text-danger" style="font-size:40px">
                        <i class="fa-solid fa-trash-can"></i>
                    </div>

                    <h5 class="fw-bold">Delete Booking?</h5>

                    <p class="text-muted small">
                        Are you sure you want to delete this booking?
                    </p>

                    <form action="<?= url('Bookings/delete') ?>" method="POST">

                        <input type="hidden" name="id" id="deleteId">

                        <div class="d-flex justify-content-center gap-2 mt-4">

                            <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                                Cancel
                            </button>

                            <button type="submit" class="btn btn-danger btn-sm px-4">
                                Delete
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        const bookings = <?= json_encode($Bookings ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

        let editModal;
        let detailsModal;
        let deleteModal;

        document.addEventListener("DOMContentLoaded", function () {

            editModal = new bootstrap.Modal(document.getElementById("editModal"));
            detailsModal = new bootstrap.Modal(document.getElementById("detailsModal"));
            deleteModal = new bootstrap.Modal(document.getElementById("deleteModal"));

            renderBookings();

        });

        function escapeHTML(value) {
            return String(value ?? "").replace(/[&<>"']/g, char => ({
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;"
            })[char]);
        }

        function renderBookings() {

            const table = document.getElementById("bookingsTable");

            const search = document.getElementById("searchInput").value.toLowerCase();

            const filtered = bookings.filter(item => {

                return String(item.full_name ?? "").toLowerCase().includes(search) ||
                    String(item.email ?? "").toLowerCase().includes(search) ||
                    String(item.phone_number ?? "").toLowerCase().includes(search);

            });

            table.innerHTML = "";

            if (filtered.length === 0) {

                table.innerHTML = `
                    <tr>
                        <td colspan="7" class="empty-state">
                            <i class="fa-solid fa-calendar-xmark d-block mb-3 fs-2"></i>
                            No bookings found.
                        </td>
                    </tr>
                `;

            } else {

                filtered.forEach(item => {

                    table.innerHTML += `
                        <tr>

                            <td>
                                <span class="booking-number">
                                    #${Number(item.id)}
                                </span>
                            </td>

                            <td>
                                <div class="customer-name">
                                    ${escapeHTML(item.full_name)}
                                </div>
                                <div class="customer-id">
                                    User ID: ${Number(item.user_id) || '-'}
                                </div>
                            </td>

                            <td>${escapeHTML(item.email)}</td>

                            <td>${escapeHTML(item.phone_number)}</td>

                            <td>
                                <span class="guests-badge">
                                    ${Number(item.number_of_persons)} Guests
                                </span>
                            </td>

                            <td>${escapeHTML(item.booking_datetime)}</td>

                            <td>
                                <div class="d-flex gap-2">

                                    <button class="action-btn"
                                        title="View Details"
                                        onclick="viewBooking(${Number(item.id)})">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>

                                    <button class="action-btn"
                                        title="Edit"
                                        onclick="editBooking(${Number(item.id)})">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>

                                    <button class="action-btn delete-btn"
                                        title="Delete"
                                        onclick="deleteBooking(${Number(item.id)})">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>

                                </div>
                            </td>

                        </tr>
                    `;

                });

            }

            updateStatistics();

            document.getElementById("itemsCount").textContent =
                `Showing ${filtered.length} of ${bookings.length} bookings`;

        }

        function updateStatistics() {

            document.getElementById("totalBookings").textContent =
                bookings.length;

            const customers = new Set(
                bookings.map(item => item.email)
            );

            document.getElementById("totalCustomers").textContent =
                customers.size;

            const guests = bookings.reduce((total, item) => {
                return total + (Number(item.number_of_persons) || 0);
            }, 0);

            document.getElementById("totalGuests").textContent = guests;

        }

        function viewBooking(id) {

            const item = bookings.find(item => Number(item.id) === Number(id));

            if (!item) return;

            document.getElementById("detailId").textContent = "#" + item.id;
            document.getElementById("detailName").textContent = item.full_name;
            document.getElementById("detailEmail").textContent = item.email;
            document.getElementById("detailPhone").textContent = item.phone_number;
            document.getElementById("detailGuests").textContent =
                item.number_of_persons + " Guests";
            document.getElementById("detailDate").textContent = item.booking_datetime;
            document.getElementById("detailUserId").textContent = item.user_id;

            detailsModal.show();

        }

        function editBooking(id) {

            const item = bookings.find(item => Number(item.id) === Number(id));

            if (!item) return;

            document.getElementById("editId").value = item.id;
            document.getElementById("editName").value = item.full_name;
            document.getElementById("editEmail").value = item.email;
            document.getElementById("editPhone").value = item.phone_number;
            document.getElementById("editGuests").value = item.number_of_persons;

            document.getElementById("editDate").value =
                String(item.booking_datetime ?? "").replace(" ", "T").slice(0, 16);

            editModal.show();

        }

        function deleteBooking(id) {

            document.getElementById("deleteId").value = id;

            deleteModal.show();

        }

    </script>

</body>

</html>