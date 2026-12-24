<?php

class MenuCartController
{
    private $conn;
    private $request;

    public function __construct()
    {
        $this->conn = new MenuCart();
        $this->request = new Request();
    }

    public function index()
    {
        $data['MenuCart'] = $this->conn->getAllMenuCart();

        View::load('admin/menu', $data);
    }

    public function create()
    {
        $data['categories'] = $this->conn->getAllCategories();
        View::load('admin/MenuCartAdd', $data);
    }

    public function edit($id)
    {
        $row = $this->conn->getMenuCart($id);
        $row = is_array($row) && isset($row[0]) && is_array($row[0]) ? $row[0] : $row;
        if (empty($row)) {
            $data['error'] = 'Menu cart ID not found';
        } else {
            $data['row'] = $row;
        }
        $data['categories'] = $this->conn->getAllCategories();
        View::load('admin/MenuCartEdit', $data);
    }

    public function get($id)
    {
        $row = $this->conn->getMenuCart($id);
        $row = is_array($row) && isset($row[0]) && is_array($row[0]) ? $row[0] : $row;

        if (empty($row)) {
            $data['error'] = 'Menu cart ID not found';
        } else {
            $data['row'] = $row;
        }
        View::load('admin/MenuCart', $data);
    }

    public function byCategory($categoryId)
    {
        $data['MenuCart'] = $this->conn->getMenuCartByCategory($categoryId);
        View::load('admin/MenuCart', $data);
    }

    public function store()
    {
        $data = [];

        if (!$this->request->isPost()) {
            $data['error'] = 'Invalid request';
            $data['MenuCart'] = $this->conn->getAllMenuCart();

            View::load('admin/MenuCart', $data);
            return;
        }

        $categoryId = trim((string) $this->request->post('itemCategory'));
        $name = trim((string) $this->request->post('ItemName'));
        $content = trim((string) $this->request->post('itemDescription'));
        $price = trim((string) $this->request->post('itemPrice'));

        // Validation
        if (
            $categoryId === '' ||
            $name === '' ||
            $price === '' ||
            !is_numeric($price) ||
            (float) $price < 0
        ) {
            $data['error'] = 'Category, name and valid price are required';

            $data['category_id'] = $categoryId;
            $data['name'] = $name;
            $data['content'] = $content;
            $data['price'] = $price;
            $data['MenuCart'] = $this->conn->getAllMenuCart();

            View::load('admin/sliders', $data);
            return;
        }


        // Image upload
        $imageName = null;

        if (
            isset($_FILES['itemImage']) &&
            $_FILES['itemImage']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            if ($_FILES['itemImage']['error'] !== UPLOAD_ERR_OK) {
                $data['error'] = 'Image upload failed';
                $data['categories'] = $this->conn->getAllCategories();

                View::load('admin/sliders', $data);
                return;
            }

            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            $fileType = mime_content_type($_FILES['itemImage']['tmp_name']);

            if (!in_array($fileType, $allowedTypes, true)) {
                $data['error'] = 'Only JPG, PNG and WEBP images are allowed';
                $data['categories'] = $this->conn->getAllMenuCart();

                View::load('admin/sliders', $data);
                return;
            }

            $imageName = uniqid('img_', true) . '.' .
                pathinfo($_FILES['itemImage']['name'], PATHINFO_EXTENSION);

            if (
                !move_uploaded_file(
                    $_FILES['itemImage']['tmp_name'],
                    UPLOADS . $imageName
                )
            ) {
                $data['error'] = 'Could not save image';
                $data['MenuCart'] = $this->conn->getAllMenuCart();

                View::load('admin/sliders', $data);
                return;
            }
        }

        // Insert data
        $dataInsert = [
            'category_id' => $categoryId,
            'name' => $name,
            'content' => $content,
            'price' => $price,
            'image' => $imageName
        ];

        if ($this->conn->insertMenuCart($dataInsert)) {
            $data['MenuCart'] = $this->conn->getAllMenuCart();
            View::load('admin/menu', $data);
            exit;

        } else {

            $data['error'] = 'Error adding menu item';
            $data['MenuCart'] = $this->conn->getAllMenuCart();

            View::load('admin/sliders', $data);
        }
    }

    public function update()
    {
        $data = [];

        if (!$this->request->isPost()) {
            redirect('admin/menuCart');
            return;
        }

        $id = $this->request->post('id');
        $row = $this->conn->getMenuCart($id);

        if (empty($row)) {
            $data['error'] = 'Menu cart ID not found';
            View::load('admin/MenuCartEdit', $data);
            return;
        }

        $row = is_array($row) && isset($row[0]) && is_array($row[0]) ? $row[0] : $row;
        $categoryId = trim((string) $this->request->post('category_id'));
        $title = trim((string) $this->request->post('title'));
        $content = trim((string) $this->request->post('content'));
        $price = trim((string) $this->request->post('price'));
        if ($categoryId === '' || $title === '' || $price === '') {
            $data['error'] = 'Category, title, and price are required';
            $data['row'] = $row;
            $data['categories'] = $this->conn->getAllCategories();
            View::load('admin/MenuCartEdit', $data);
            return;
        }
        if (!$this->conn->categoryExists($categoryId)) {
            $data['error'] = 'Selected category does not exist';
            $data['row'] = $row;
            $data['categories'] = $this->conn->getAllCategories();
            View::load('admin/MenuCartEdit', $data);
            return;
        }
        $dataUpdate = [
            'category_id' => $categoryId,
            'title' => $title,
            'content' => $content,
            'price' => $price
        ];

        if ($this->conn->updateMenuCart($id, $dataUpdate)) {
            $data['success'] = 'Menu item updated successfully';
        } else {
            $data['error'] = 'Error updating menu item';
        }

        $updatedRow = $this->conn->getMenuCart($id);
        $data['row'] = is_array($updatedRow) && isset($updatedRow[0]) && is_array($updatedRow[0])
            ? $updatedRow[0]
            : ($updatedRow ?: $row);
        View::load('admin/MenuCartEdit', $data);
    }

    public function delete($id)
    {
        $data = [];
        $row = $this->conn->getMenuCart($id);

        if (empty($row)) {
            $data['error'] = 'Menu cart ID not found';
            $data['MenuCart'] = $this->conn->getAllMenuCart();
            View::load('admin/MenuCart', $data);
            return;
        }

        if (!$this->conn->deleteMenuCart($id)) {
            $data['error'] = 'Error deleting menu item';
            $data['MenuCart'] = $this->conn->getAllMenuCart();
            View::load('admin/MenuCart', $data);
            return;
        }

        $data['success'] = 'Menu item deleted successfully';
        $data['MenuCart'] = $this->conn->getAllMenuCart();
        View::load('admin/MenuCart', $data);
    }
}
