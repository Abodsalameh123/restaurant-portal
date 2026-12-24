<?php
$Sliders = $Sliders ?? [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Sliders | Admin Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand: #dc3545;
            --brand-soft: #fef2f2;
            --text: #555;
            --text-dark: #1e1e1e;
            --border: #eee;
        }

        body {
            background-color: #f5f6fa;
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            color: var(--text-dark);
        }

        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            width: 100%;
            min-width: 0;
            padding: 28px 32px;
        }

        @media (max-width: 991.98px) {
            .main-content {
                padding: 70px 18px 24px;
            }
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-header h3 {
            color: var(--text-dark);
            letter-spacing: -0.5px;
        }

        .page-description {
            color: #888;
            font-size: 14px;
            margin: 0;
        }

        .count-badge {
            background: #fff;
            border: 1px solid var(--border);
            color: var(--text);
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }

        .count-badge i {
            color: var(--brand);
        }

        .table-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
        }

        .table-card .table {
            margin: 0;
        }

        .table-card .table thead th {
            background: #fafafa;
            border-bottom: 1px solid var(--border);
            color: #888;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 20px;
            white-space: nowrap;
        }

        .table-card .table tbody td {
            padding: 16px 20px;
            vertical-align: middle;
            border-bottom: 1px solid #f5f5f5;
            font-size: 14px;
            color: var(--text);
        }

        .table-card .table tbody tr:last-child td {
            border-bottom: none;
        }

        .table-card .table tbody tr {
            transition: background 0.15s ease;
        }

        .table-card .table tbody tr:hover {
            background: #fcfcfc;
        }

        .slide-thumb {
            width: 90px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border);
            display: block;
            background: #fafafa;
        }

        .slide-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--brand-soft);
            color: var(--brand);
            font-weight: 700;
            font-size: 13px;
        }

        .slide-title {
            font-weight: 600;
            color: var(--text-dark);
        }

        .btn-save {
            background: var(--brand);
            color: #fff;
            padding: 11px 24px;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(220, 53, 69, 0.25);
        }

        .btn-save:hover {
            background: #c92e3a;
            color: #fff;
            transform: translateY(-1px);
        }

        .modal-content {
            border: none;
            border-radius: 16px;
            overflow: hidden;
        }

        .modal-header {
            border-bottom: 1px solid var(--border);
            padding: 18px 24px;
        }

        .modal-title {
            font-weight: 700;
            font-size: 17px;
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            border-top: 1px solid var(--border);
            padding: 16px 24px;
        }

        .form-label {
            font-weight: 600;
            font-size: 13.5px;
            color: var(--text-dark);
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            font-size: 14px;
        }

        .form-control:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
        }

        .preview-img {
            width: 100%;
            height: 170px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--border);
            margin-bottom: 14px;
            background: #fafafa;
        }

        .btn-modal-cancel {
            background: #fff;
            border: 1px solid var(--border);
            color: var(--text);
            padding: 9px 18px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-modal-cancel:hover {
            background: #f7f7f7;
        }

        .btn-modal-save {
            background: var(--brand);
            border: none;
            color: #fff;
            padding: 9px 22px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-modal-save:hover {
            background: #c92e3a;
            color: #fff;
        }

        @media (max-width: 767.98px) {
            .table-card {
                overflow-x: auto;
            }

            .table-card .table {
                min-width: 720px;
            }
        }
    </style>
</head>

<body>

    <div class="app-wrapper">

        <!-- Sidebar -->
        <?php include VIEWS . "admin/navbar.php"; ?>

        <!-- Main Content -->
        <main class="main-content">

            <div class="container-fluid">

                <!-- Page Header -->
                <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div>
                        <h3 class="fw-bold mb-2">Manage Sliders</h3>

                        <p class="page-description">
                            Manage homepage slider images and titles.
                        </p>
                    </div>

                    <span class="count-badge">
                        <i class="fa-solid fa-images"></i>
                        <?= count($Sliders) ?> Slides
                    </span>

                </div>

                <!-- Table -->
                <div class="table-card">

                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead>
                                <tr>
                                    <th style="width: 70px;">#</th>
                                    <th style="width: 130px;">Image</th>
                                    <th>Title</th>
                                    <th style="width: 200px; white-space: nowrap;" class="text-end">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php
                                $uploadsBase = UPLOADS_URL;

                                foreach ($Sliders as $index => $slide):

                                    $slideNum = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                                    $imageUrl = $uploadsBase . $slide['image'];
                                    ?>

                                    <tr>

                                        <td>
                                            <span class="slide-num">
                                                <?= $slideNum ?>
                                            </span>
                                        </td>

                                        <td>
                                            <img src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>"
                                                class="slide-thumb" alt="Slide <?= $slideNum ?>">
                                        </td>

                                        <td>
                                            <div class="slide-title">
                                                <?= htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        </td>

                                        <td class="text-end">

                                            <div class="d-inline-flex gap-2 align-items-center">

                                                <!-- Edit Button -->
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1"
                                                    data-bs-toggle="modal" data-bs-target="#editModal"
                                                    data-slide="<?= $slideNum ?>" data-id="<?= (int) $slide['id'] ?>"
                                                    data-title="<?= htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?>"
                                                    data-image="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>">

                                                    <i class="fa-solid fa-pen"></i>
                                                    Edit

                                                </button>

                                                <!-- Delete Button -->
                                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                                    title="Delete" data-id="<?= (int) $slide['id'] ?>">

                                                    <i class="fa-solid fa-trash"></i>

                                                </button>

                                            </div>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                                <?php if (empty($Sliders)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4">
                                            No sliders found.
                                        </td>
                                    </tr>
                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </main>

    </div>


    <!-- ================= EDIT MODAL ================= -->

    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <!-- Update Form -->
                <form id="updateSliderForm" action="<?= URL ?>sliders/update" method="POST"
                    enctype="multipart/form-data">

                    <div class="modal-header">

                        <h5 class="modal-title">

                            <i class="fa-solid fa-pen me-2" style="color: #dc3545;"></i>

                            Edit Slide

                            <span id="modalSlideNum" class="text-muted"></span>

                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        </button>

                    </div>

                    <div class="modal-body">

                        <!-- Slide ID -->
                        <input type="hidden" name="id" id="modalSlideId">

                        <!-- Current Image Preview -->
                        <img id="modalPreview" src="" alt="Preview" class="preview-img">

                        <!-- Image Input -->
                        <div class="mb-3">

                            <label class="form-label">Slide Image</label>

                            <input type="file" class="form-control" name="image" id="modalImageInput"
                                accept="image/jpeg,image/png,image/webp">

                        </div>

                        <!-- Title Input -->
                        <div class="mb-3">

                            <label class="form-label">Slide Title</label>

                            <input type="text" class="form-control" name="title" id="modalTitle"
                                placeholder="Enter slide title" required>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">

                            Cancel

                        </button>

                        <button type="submit" class="btn-modal-save">

                            <i class="fa-solid fa-check me-1"></i>
                            Save

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    <!-- ================= JAVASCRIPT ================= -->

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            // Elements
            const editModal = document.getElementById('editModal');

            const modalPreview = document.getElementById('modalPreview');

            const modalTitle = document.getElementById('modalTitle');

            const modalSlideNum = document.getElementById('modalSlideNum');

            const modalImageInput = document.getElementById('modalImageInput');

            const modalSlideId = document.getElementById('modalSlideId');

            const updateSliderForm = document.getElementById('updateSliderForm');

            let activeObjectUrl = null;


            // Release previous object URL
            function releaseObjectUrl() {

                if (activeObjectUrl) {

                    URL.revokeObjectURL(activeObjectUrl);

                    activeObjectUrl = null;

                }

            }


            // Fill Modal Data
            editModal.addEventListener('show.bs.modal', function (event) {

                const btn = event.relatedTarget;

                if (!btn) {
                    return;
                }

                const slide = btn.getAttribute('data-slide') || '';

                const id = btn.getAttribute('data-id') || '';

                const title = btn.getAttribute('data-title') || '';

                const image = btn.getAttribute('data-image') || '';


                // Set ID
                modalSlideId.value = id;

                // Set slide number
                modalSlideNum.textContent = '#' + slide;

                // Set title
                modalTitle.value = title;

                // Clear previous selected image
                modalImageInput.value = '';

                // Release previous preview URL
                releaseObjectUrl();

                // Show current image
                modalPreview.src = image;

            });


            // Preview New Image
            modalImageInput.addEventListener('change', function () {

                const file = this.files && this.files[0];

                if (!file) {
                    return;
                }


                // Check image type
                if (!file.type.startsWith('image/')) {

                    alert('Please select a valid image.');

                    this.value = '';

                    return;
                }


                // Release old preview URL
                releaseObjectUrl();


                // Create new preview URL
                activeObjectUrl = URL.createObjectURL(file);


                // Show new image
                modalPreview.src = activeObjectUrl;

            });


            // Validate form before submitting
            updateSliderForm.addEventListener('submit', function (event) {

                if (!modalSlideId.value || !modalTitle.value.trim()) {

                    event.preventDefault();

                    alert('Please check the slider ID and title.');

                    return;
                }

                // Normal POST submission.
                // No AJAX and no API.

            });


            // Reset modal when closed
            editModal.addEventListener('hidden.bs.modal', function () {

                releaseObjectUrl();

                modalImageInput.value = '';

            });

        });

    </script>

</body>

</html>