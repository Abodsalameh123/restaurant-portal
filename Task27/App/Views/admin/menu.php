<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Menu Items | Admin Dashboard</title>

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
            margin-left: 10px;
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

        .toolbar-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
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
            width: 220px;
        }

        .filter-select {
            padding: 9px 12px;
            border: 1px solid var(--border);
            border-radius: 7px;
            outline: none;
            font-size: 12px;
            color: #555;
            background: white;
        }

        .table-responsive {
            padding: 0 22px 15px;
        }

        .table {
            margin: 0;
            vertical-align: middle;
            min-width: 800px;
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

        .item-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .item-image {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 9px;
            background: #f5f5f5;
        }

        .item-name {
            font-weight: 700;
            color: #292d32;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .item-id {
            font-size: 10px;
            color: #999;
        }

        .category-badge {
            background: #fff0f1;
            color: var(--primary);
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .price {
            color: #25292e;
            font-weight: 700;
        }

        .description {
            max-width: 200px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            color: #999;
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

        .form-control,
        .form-select {
            font-size: 13px;
            padding: 11px 13px;
            border-radius: 8px;
            border-color: #e9e9e9;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(220, 53, 69, .08);
        }

        .image-upload {
            border: 2px dashed #e5e5e5;
            border-radius: 10px;
            padding: 18px;
            text-align: center;
            cursor: pointer;
            transition: .2s;
        }

        .image-upload:hover {
            border-color: var(--primary);
            background: #fffafa;
        }

        .image-upload i {
            color: var(--primary);
            font-size: 25px;
            margin-bottom: 8px;
        }

        .image-upload p {
            font-size: 11px;
            color: #999;
            margin: 0;
        }

        #imagePreview {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
            display: none;
            margin: 12px auto 0;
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

            .toolbar-actions {
                width: 100%;
            }

            .search-box {
                flex: 1;
            }

            .filter-select {
                flex: 1;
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
                    <h2>Menu Items</h2>
                    <p>Manage your restaurant menu items, prices and categories.</p>
                </div>

                <button class="btn-add" onclick="openAddModal()">
                    <i class="fa-solid fa-plus me-2"></i>
                    Add New Item
                </button>
            </div>

            <!-- Statistics -->
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-utensils"></i>
                    </div>
                    <div>
                        <h3 id="totalItems">0</h3>
                        <p>Total Menu Items</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <h3 id="totalCategories">0</h3>
                        <p>Total Categories</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-dollar-sign"></i>
                    </div>
                    <div>
                        <h3 id="averagePrice">$0</h3>
                        <p>Average Item Price</p>
                    </div>
                </div>

            </div>

            <!-- Table -->
            <div class="content-card">

                <div class="table-toolbar">

                    <h5>
                        <i class="fa-solid fa-list me-2 text-danger"></i>
                        All Menu Items
                    </h5>

                    <div class="toolbar-actions">

                        <div class="search-box">
                            <i class="fa-solid fa-search"></i>
                            <input type="text" id="searchInput" placeholder="Search menu items..."
                                oninput="renderItems()">
                        </div>

                        <select class="filter-select" id="categoryFilter" onchange="renderItems()">
                            <option value="">All Categories</option>
                            <option value="1">Burgers</option>
                            <option value="2">Pizza</option>
                            <option value="3">Pasta</option>
                            <option value="4">Drinks</option>
                        </select>

                    </div>

                </div>

                <div class="table-responsive">

                    <table class="table">

                        <thead>
                            <tr>
                                <th>ITEM</th>
                                <th>CATEGORY</th>
                                <th>DESCRIPTION</th>
                                <th>PRICE</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($MenuCart)): ?>

                                <?php foreach ($MenuCart as $item): ?>

                                    <tr>

                                        <!-- Item -->
                                        <td>
                                            <div class="item-info">

                                                <img src="<?= UPLOADS_URL . htmlspecialchars($item['image']) ?>"
                                                    class="item-image" alt="Item Image">

                                                <div>
                                                    <div class="item-name">
                                                        <?= htmlspecialchars($item['name']) ?>
                                                    </div>

                                                    <div class="item-id">
                                                        ID: #<?= (int) $item['id'] ?>
                                                    </div>
                                                </div>

                                            </div>
                                        </td>

                                        <!-- Category -->
                                        <td>
                                            <span class="category-badge">
                                                <?= htmlspecialchars($item['category_name'] ?? 'No Category') ?>
                                            </span>
                                        </td>

                                        <!-- Description -->
                                        <td>
                                            <div class="description">
                                                <?= htmlspecialchars($item['content']) ?>
                                            </div>
                                        </td>

                                        <!-- Price -->
                                        <td>
                                            <span class="price">
                                                $<?= number_format((float) $item['price'], 2) ?>
                                            </span>
                                        </td>

                                        <!-- Actions -->
                                        <td>
                                            <div class="d-flex gap-2">

                                                <button class="action-btn" title="Edit">
                                                    <i class="fa-solid fa-pen"></i>
                                                </button>

                                                <button class="action-btn delete-btn" title="Delete">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>

                                            </div>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="empty-state">
                                        No menu items found.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <div class="pagination-area">
                    <span id="itemsCount">Showing 0 items</span>
                    <span>Menu Management</span>
                </div>

            </div>

        </main>

    </div>

    <!-- Add / Edit Modal -->
    <div class="modal fade" id="itemModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add New Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <form id="itemForm" action="<?= url('MenuCart/store') ?>" method="POST"
                        enctype="multipart/form-data">

                        <input type="hidden" id="itemId">

                        <div class="mb-3">
                            <label class="form-label">Item Name</label>
                            <input type="text" name="ItemName" class="form-control" id="itemName"
                                placeholder="Enter item name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" id="itemCategory" name="itemCategory" required>
                                <option value="">Select Category</option>
                                <option value="1">Burgers</option>
                                <option value="2">Pizza</option>
                                <option value="3">Pasta</option>
                                <option value="4">Drinks</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Price ($)</label>
                            <input type="number" class="form-control" id="itemPrice" name="itemPrice" placeholder="0.00"
                                min="0" step="0.01" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" id="itemDescription" name="itemDescription" rows="3"
                                placeholder="Enter item description"></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Item Image</label>

                            <label class="image-upload d-block">

                                <i class="fa-solid fa-cloud-arrow-up d-block"></i>

                                <p>Click to upload an image</p>

                                <input type="file" id="itemImage" name="itemImage" accept="image/*" hidden>

                                <img id="imagePreview" alt="Preview">

                            </label>
                        </div>

                        <div class="d-flex justify-content-end gap-2">

                            <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                                Cancel
                            </button>

                            <button type="submit" class="btn-save">
                                <i class="fa-solid fa-check me-1"></i>
                                Save Item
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

                    <h5 class="fw-bold">Delete Item?</h5>

                    <p class="text-muted small">
                        Are you sure you want to delete this item?
                    </p>

                    <input type="hidden" id="deleteItemId">

                    <div class="d-flex justify-content-center gap-2 mt-4">

                        <button class="btn-cancel" data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button class="btn btn-danger btn-sm px-4" onclick="confirmDelete()">
                            Delete
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        // Demo Data
        let menuItems = [
            {
                id: 1,
                category_id: 1,
                name: "Classic Burger",
                content: "Juicy beef burger with fresh lettuce and cheese.",
                price: 8.50,
                image: "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=200"
            },
            {
                id: 2,
                category_id: 2,
                name: "Italian Pizza",
                content: "Traditional Italian pizza with mozzarella.",
                price: 12.00,
                image: "https://images.unsplash.com/photo-1579751626657-72bc17010498?w=200"
            },
            {
                id: 3,
                category_id: 3,
                name: "Creamy Pasta",
                content: "Creamy pasta with parmesan cheese.",
                price: 10.50,
                image: "https://images.unsplash.com/photo-1473093295043-cdd812d0e601?w=200"
            },
            {
                id: 4,
                category_id: 4,
                name: "Fresh Juice",
                content: "Freshly squeezed seasonal fruit juice.",
                price: 4.00,
                image: "https://images.unsplash.com/photo-1600271886742-f049cd451bba?w=200"
            }
        ];

        const categories = {
            1: "Burgers",
            2: "Pizza",
            3: "Pasta",
            4: "Drinks"
        };

        let itemModal;
        let deleteModal;
        let selectedImage = "";

        document.addEventListener("DOMContentLoaded", function () {

            itemModal = new bootstrap.Modal(document.getElementById("itemModal"));
            deleteModal = new bootstrap.Modal(document.getElementById("deleteModal"));

            renderItems();

        });

        // Render Items
        function renderItems() {

            const table = document.getElementById("itemsTable");

            const search = document.getElementById("searchInput").value.toLowerCase();

            const category = document.getElementById("categoryFilter").value;

            const filteredItems = menuItems.filter(item => {

                const matchesSearch =
                    item.name.toLowerCase().includes(search) ||
                    item.content.toLowerCase().includes(search);

                const matchesCategory =
                    category === "" || item.category_id == category;

                return matchesSearch && matchesCategory;

            });

            table.innerHTML = "";

            if (filteredItems.length === 0) {

                table.innerHTML = `
                <tr>
                    <td colspan="5" class="empty-state">
                        <i class="fa-solid fa-box-open d-block mb-3 fs-2"></i>
                        No menu items found.
                    </td>
                </tr>
            `;

            } else {

                filteredItems.forEach(item => {

                    table.innerHTML += `

                    <tr>

                        <td>
                            <div class="item-info">

                                <img
                                    src="${escapeHTML(item.image)}"
                                    class="item-image"
                                    alt="${escapeHTML(item.name)}"
                                >

                                <div>
                                    <div class="item-name">
                                        ${escapeHTML(item.name)}
                                    </div>

                                    <div class="item-id">
                                        ID: #${item.id}
                                    </div>
                                </div>

                            </div>
                        </td>

                        <td>
                            <span class="category-badge">
                                ${categories[item.category_id] || "Other"}
                            </span>
                        </td>

                        <td>
                            <div class="description">
                                ${escapeHTML(item.content)}
                            </div>
                        </td>

                        <td>
                            <span class="price">
                                $${Number(item.price).toFixed(2)}
                            </span>
                        </td>

                        <td>
                            <div class="d-flex gap-2">

                                <button
                                    class="action-btn"
                                    title="Edit"
                                    onclick="editItem(${item.id})"
                                >
                                    <i class="fa-solid fa-pen"></i>
                                </button>

                                <button
                                    class="action-btn delete-btn"
                                    title="Delete"
                                    onclick="deleteItem(${item.id})"
                                >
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
                `Showing ${filteredItems.length} of ${menuItems.length} items`;

        }

        // Prevent HTML injection in displayed text
        function escapeHTML(value) {
            return String(value ?? "").replace(/[&<>"']/g, char => ({
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;"
            })[char]);
        }

        // Update Statistics
        function updateStatistics() {

            const total = menuItems.length;

            const categoryCount = new Set(
                menuItems.map(item => item.category_id)
            ).size;

            const average = total
                ? menuItems.reduce((sum, item) => sum + Number(item.price), 0) / total
                : 0;

            document.getElementById("totalItems").textContent = total;

            document.getElementById("totalCategories").textContent = categoryCount;

            document.getElementById("averagePrice").textContent =
                "$" + average.toFixed(2);

        }

        // Open Add Modal
        function openAddModal() {

            document.getElementById("itemForm").reset();

            document.getElementById("itemId").value = "";

            document.getElementById("modalTitle").textContent = "Add New Item";

            document.getElementById("imagePreview").style.display = "none";

            selectedImage = "";

            itemModal.show();

        }

        // Image Preview
        document.getElementById("itemImage").addEventListener("change", function () {

            const file = this.files[0];

            if (!file) return;

            if (!file.type.startsWith("image/")) {
                alert("Please select a valid image.");
                this.value = "";
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {

                selectedImage = event.target.result;

                const preview = document.getElementById("imagePreview");

                preview.src = selectedImage;

                preview.style.display = "block";

            };

            reader.readAsDataURL(file);

        });

        // Add / Update Item
        document.getElementById("itemForm").addEventListener("submit", function (e) {



            const id = document.getElementById("itemId").value;

            const name = document.getElementById("itemName").value.trim();

            const category = document.getElementById("itemCategory").value;

            const price = document.getElementById("itemPrice").value;

            const description = document.getElementById("itemDescription").value.trim();

            if (!name || !category || price === "" || Number(price) < 0) {
                alert("Please fill in all required fields correctly.");
                return;
            }

            if (id) {

                const index = menuItems.findIndex(item => item.id == id);

                if (index !== -1) {

                    menuItems[index] = {
                        ...menuItems[index],
                        name: name,
                        category_id: Number(category),
                        price: Number(price),
                        content: description,
                        image: selectedImage || menuItems[index].image
                    };

                }

            } else {

                const newItem = {

                    id: menuItems.length
                        ? Math.max(...menuItems.map(item => item.id)) + 1
                        : 1,

                    category_id: Number(category),
                    name: name,
                    content: description,
                    price: Number(price),
                    image: selectedImage || "https://placehold.co/200x200?text=No+Image"

                };

                menuItems.push(newItem);

            }

            renderItems();

            itemModal.hide();

            this.reset();

            selectedImage = "";

        });

        // Edit Item
        function editItem(id) {

            const item = menuItems.find(item => item.id === id);

            if (!item) return;

            document.getElementById("itemId").value = item.id;

            document.getElementById("itemName").value = item.name;

            document.getElementById("itemCategory").value = item.category_id;

            document.getElementById("itemPrice").value = item.price;

            document.getElementById("itemDescription").value = item.content;

            document.getElementById("modalTitle").textContent = "Edit Menu Item";

            selectedImage = "";

            document.getElementById("itemImage").value = "";

            const preview = document.getElementById("imagePreview");

            preview.src = item.image;

            preview.style.display = "block";

            itemModal.show();

        }

        // Open Delete Modal
        function deleteItem(id) {

            document.getElementById("deleteItemId").value = id;

            deleteModal.show();

        }

        // Confirm Delete
        function confirmDelete() {

            const id = Number(document.getElementById("deleteItemId").value);

            menuItems = menuItems.filter(item => item.id !== id);

            renderItems();

            deleteModal.hide();

        }

    </script>

</body>

</html>