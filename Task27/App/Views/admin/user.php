<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | Admin Dashboard</title>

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

        .btn-add {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 9px;
            font-weight: 600;
            font-size: 13px;
            transition: .2s;
        }

        .btn-add:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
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
            width: 250px;
        }

        .table-responsive {
            padding: 0 22px 15px;
        }

        .table {
            margin: 0;
            vertical-align: middle;
            min-width: 900px;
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
            padding: 15px 12px;
            border-bottom: 1px solid #f3f3f3;
            font-size: 12px;
            color: #555;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #fff0f1;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .user-name {
            font-weight: 700;
            color: #292d32;
            font-size: 13px;
        }

        .item-id {
            font-size: 10px;
            color: #999;
            margin-top: 4px;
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

        .action-btn.delete-btn:hover {
            border-color: #ffd5d9;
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

        @media(max-width: 991px) {
            .main-content {
                margin-left: 0;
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

            .search-box input {
                width: 100%;
            }

            .search-box {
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
                    <h2>Users</h2>
                    <p>Manage registered users and their information.</p>
                </div>

                <button class="btn-add" onclick="openAddModal()">
                    <i class="fa-solid fa-plus me-2"></i>
                    Add New User
                </button>
            </div>

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <h3 id="totalUsers">0</h3>
                        <p>Total Users</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <h3 id="totalEmails">0</h3>
                        <p>Registered Emails</p>
                    </div>
                </div>

            </div>

            <div class="content-card">

                <div class="table-toolbar">

                    <h5>
                        <i class="fa-solid fa-list me-2 text-danger"></i>
                        All Users
                    </h5>

                    <div class="search-box">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Search users..." oninput="renderItems()">
                    </div>

                </div>

                <div class="table-responsive">

                    <table class="table">

                        <thead>
                            <tr>
                                <th>USER</th>
                                <th>PHONE NUMBER</th>
                                <th>EMAIL</th>
                                <th>ADDRESS</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>

                        <tbody id="itemsTable">

                            <?php if (!empty($Users)): ?>

                                <?php foreach ($Users as $item): ?>

                                    <tr>
                                        <td>
                                            <div class="user-info">
                                                <div class="user-avatar">
                                                    <i class="fa-solid fa-user"></i>
                                                </div>

                                                <div>
                                                    <div class="user-name">
                                                        <?= htmlspecialchars($item['name'] ?? '') ?>
                                                    </div>

                                                    <div class="item-id">
                                                        ID: #<?= (int) $item['id'] ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td><?= htmlspecialchars($item['phone_number'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($item['email'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($item['address'] ?? '') ?></td>

                                        <td>
                                            <div class="d-flex gap-2">

                                                <button class="action-btn" title="Edit"
                                                    onclick="editItem(<?= (int) $item['id'] ?>)">
                                                    <i class="fa-solid fa-pen"></i>
                                                </button>

                                                <button class="action-btn delete-btn" title="Delete"
                                                    onclick="deleteItem(<?= (int) $item['id'] ?>)">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>

                                            </div>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="empty-state">
                                        No users found.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <div class="pagination-area">
                    <span id="itemsCount">Showing 0 users</span>
                    <span>Users Management</span>
                </div>

            </div>

        </main>

    </div>

    <!-- Add / Edit Modal -->

    <div class="modal fade" id="itemModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <form id="itemForm" action="<?= url('Users/store') ?>" method="POST">

                        <input type="hidden" id="itemId" name="id">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" id="userName" class="form-control"
                                placeholder="Enter full name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone_number" id="phoneNumber" class="form-control"
                                placeholder="Enter phone number" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="userEmail" class="form-control"
                                placeholder="Enter email address" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" id="userAddress" class="form-control" rows="3"
                                placeholder="Enter address" required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" id="userPassword" class="form-control"
                                placeholder="Enter password">
                            <small class="text-muted" id="passwordHint">
                                Password is required when adding a new user.
                            </small>
                        </div>

                        <div class="d-flex justify-content-end gap-2">

                            <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                                Cancel
                            </button>

                            <button type="submit" class="btn-save">
                                <i class="fa-solid fa-check me-1"></i>
                                Save User
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <!-- Delete Confirmation Modal -->

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-sm">

            <div class="modal-content">

                <div class="modal-body text-center p-4">

                    <div class="mb-3 text-danger" style="font-size:40px">
                        <i class="fa-solid fa-trash-can"></i>
                    </div>

                    <h5 class="fw-bold">Delete User?</h5>

                    <p class="text-muted small">
                        Are you sure you want to delete this user?
                    </p>

                    <form action="<?= url('Users/delete') ?>" method="POST">

                        <input type="hidden" id="deleteItemId" name="id">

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

        let users = <?= json_encode($Users ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

        let itemModal;
        let deleteModal;

        document.addEventListener("DOMContentLoaded", function () {

            itemModal = new bootstrap.Modal(document.getElementById("itemModal"));
            deleteModal = new bootstrap.Modal(document.getElementById("deleteModal"));

            renderItems();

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

        function renderItems() {

            const table = document.getElementById("itemsTable");
            const search = document.getElementById("searchInput").value.toLowerCase();

            const filteredItems = users.filter(item => {

                return String(item.name ?? "").toLowerCase().includes(search) ||
                    String(item.phone_number ?? "").toLowerCase().includes(search) ||
                    String(item.email ?? "").toLowerCase().includes(search) ||
                    String(item.address ?? "").toLowerCase().includes(search);

            });

            table.innerHTML = "";

            if (filteredItems.length === 0) {

                table.innerHTML = `
                <tr>
                    <td colspan="5" class="empty-state">
                        <i class="fa-solid fa-users d-block mb-3 fs-2"></i>
                        No users found.
                    </td>
                </tr>
            `;

            } else {

                filteredItems.forEach(item => {

                    table.innerHTML += `
                    <tr>

                        <td>
                            <div class="user-info">

                                <div class="user-avatar">
                                    <i class="fa-solid fa-user"></i>
                                </div>

                                <div>
                                    <div class="user-name">
                                        ${escapeHTML(item.name)}
                                    </div>

                                    <div class="item-id">
                                        ID: #${Number(item.id)}
                                    </div>
                                </div>

                            </div>
                        </td>

                        <td>${escapeHTML(item.phone_number)}</td>
                        <td>${escapeHTML(item.email)}</td>
                        <td>${escapeHTML(item.address)}</td>

                        <td>
                            <div class="d-flex gap-2">

                                <button class="action-btn"
                                    title="Edit"
                                    onclick="editItem(${Number(item.id)})">
                                    <i class="fa-solid fa-pen"></i>
                                </button>

                                <button class="action-btn delete-btn"
                                    title="Delete"
                                    onclick="deleteItem(${Number(item.id)})">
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
                `Showing ${filteredItems.length} of ${users.length} users`;

        }

        function updateStatistics() {

            document.getElementById("totalUsers").textContent = users.length;

            const emails = new Set(
                users.map(item => item.email).filter(Boolean)
            );

            document.getElementById("totalEmails").textContent = emails.size;

        }

        function openAddModal() {

            document.getElementById("itemForm").reset();

            document.getElementById("itemId").value = "";

            document.getElementById("modalTitle").textContent = "Add New User";

            document.getElementById("userPassword").required = true;

            document.getElementById("passwordHint").textContent =
                "Password is required when adding a new user.";

            document.getElementById("itemForm").action =
                "<?= url('Users/store') ?>";

            itemModal.show();

        }

        function editItem(id) {

            const item = users.find(item => Number(item.id) === Number(id));

            if (!item) return;

            document.getElementById("itemId").value = item.id;

            document.getElementById("userName").value = item.name ?? "";
            document.getElementById("phoneNumber").value = item.phone_number ?? "";
            document.getElementById("userEmail").value = item.email ?? "";
            document.getElementById("userAddress").value = item.address ?? "";

            document.getElementById("userPassword").value = "";
            document.getElementById("userPassword").required = false;

            document.getElementById("passwordHint").textContent =
                "Leave empty to keep the current password.";

            document.getElementById("modalTitle").textContent = "Edit User";

            document.getElementById("itemForm").action =
                "<?= url('Users/update') ?>";

            itemModal.show();

        }

        function deleteItem(id) {

            document.getElementById("deleteItemId").value = id;

            deleteModal.show();

        }

    </script>

</body>

</html>
```