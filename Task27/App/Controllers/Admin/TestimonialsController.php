<?php

class TestimonialsController
{
    private $conn;
    private $request;

    public function __construct()
    {
        $this->conn = new Testimonials();
        $this->request = new Request();
    }

    public function index()
    {
        $data['Testimonials'] = $this->conn->getAll();
        View::load('admin/Testimonials', $data);
    }

    public function create()
    {
        View::load('admin/UnderSlidersAdd');
    }

    public function edit($id)
    {
        $row = $this->conn->getUnderSlider($id);

        if (empty($row)) {
            $data['error'] = 'Under slider ID not found';
        } else {
            $row = is_array($row) && isset($row[0]) && is_array($row[0]) ? $row[0] : $row;
            $data['row'] = $row;
        }

        View::load('admin/UnderSlidersEdit', $data);
    }

    public function get($id)
    {
        $row = $this->conn->getUnderSlider($id);

        if (empty($row)) {
            $data['error'] = 'Under slider ID not found';
        } else {
            $data['row'] = $row;
        }

        View::load('admin/dashboard', $data);
    }


    public function store()
    {
        $data = [];

        if (!$this->request->isPost()) {
            $data['error'] = 'Invalid request';
            View::load('admin/Testimonials', $data);
            return;
        }

        $customer_name = trim((string) $this->request->post('customer_name'));
        $description = trim((string) $this->request->post('description'));

        $imageName = uploadImage($this->request->file('customer_image'));

        if ($customer_name === '') {
            $data['error'] = 'Customer name is required';
            View::load('admin/Testimonials', $data);
            return;
        }

        if ($description === '') {
            $data['error'] = 'Description is required';
            View::load('admin/Testimonials', $data);
            return;
        }

        if ($imageName === false) {
            $data['error'] = 'Please select a valid JPG, PNG, WEBP, or GIF image';
            View::load('admin/Testimonials', $data);
            return;
        }

        $dataInsert = [
            'customer_name' => $customer_name,
            'customer_image' => $imageName,
            'description' => $description
        ];

        if ($this->conn->insert($dataInsert)) {
            $data['Testimonials'] = $this->conn->getAll();
            View::load('admin/Testimonials', $data);
            exit;

        } else {

            $imagePath = UPLOADS . basename($imageName);

            if (is_file($imagePath)) {
                unlink($imagePath);
            }

            $data['error'] = 'Error adding testimonial';
        }

        View::load('admin/Testimonials', $data);
    }

    public function update()
    {
        $data = [];

        if (!$this->request->isPost()) {
            redirect('admin/underSliders');
            return;
        }

        $id = $this->request->post('id');
        $row = $this->conn->getUnderSlider($id);
        if (empty($row)) {
            $data['error'] = 'Under slider ID not found';
            View::load('admin/UnderSlidersEdit', $data);
            return;
        }

        $row = is_array($row) && isset($row[0]) && is_array($row[0]) ? $row[0] : $row;
        $oldImage = $row['img'] ?? '';
        $imageName = $oldImage;
        $title = trim((string) $this->request->post('title'));
        $subtitle = trim((string) $this->request->post('subtitle'));

        if ($title === '') {
            $data['error'] = 'Under slider title is required';
            $data['row'] = $row;
            View::load('admin/UnderSlidersEdit', $data);
            return;
        }

        if ($subtitle === '') {
            $data['error'] = 'Under slider subtitle is required';
            $data['row'] = $row;
            View::load('admin/UnderSlidersEdit', $data);
            return;
        }

        if ($this->request->hasFile('img')) {
            $imageName = uploadImage($this->request->file('img'));
            if ($imageName === false) {
                $data['error'] = 'Image upload failed';
                $data['row'] = $row;
                View::load('admin/UnderSlidersEdit', $data);
                return;
            }
        }

        $dataUpdate = [
            'title' => $title,
            'subtitle' => $subtitle,
            'img' => $imageName
        ];

        if ($this->conn->updateUnderSlider($id, $dataUpdate)) {
            if ($imageName !== $oldImage && $oldImage !== '') {
                $oldImagePath = UPLOADS . basename($oldImage);
                if (is_file($oldImagePath) && !unlink($oldImagePath)) {
                    $data['error'] = 'Under slider updated, but its old image could not be deleted';
                    $data['row'] = $row;
                    View::load('admin/UnderSlidersEdit', $data);
                    return;
                }
            }
            $data['success'] = 'Under slider updated successfully';
        } else {
            if ($imageName !== $oldImage) {
                $newImagePath = UPLOADS . basename($imageName);
                if (is_file($newImagePath) && !unlink($newImagePath)) {
                    $data['error'] = 'Error updating under slider; uploaded image could not be removed';
                    $data['row'] = $row;
                    View::load('admin/UnderSlidersEdit', $data);
                    return;
                }
            }
            $data['error'] = 'Error updating under slider';
        }

        $updatedRow = $this->conn->getUnderSlider($id);
        $data['row'] = is_array($updatedRow) && isset($updatedRow[0]) && is_array($updatedRow[0])
            ? $updatedRow[0]
            : ($updatedRow ?: $row);

        View::load('admin/UnderSlidersEdit', $data);
    }

    public function delete($id)
    {
        $data = [];
        $row = $this->conn->getUnderSlider($id);

        if (empty($row)) {
            $data['error'] = 'Under slider ID not found';
            $data['UnderSliders'] = $this->conn->getAllUnderSliders();
            View::load('admin/UnderSliders', $data);
            return;
        }

        $row = is_array($row) && isset($row[0]) && is_array($row[0]) ? $row[0] : $row;
        $oldImage = $row['img'] ?? '';

        if (!$this->conn->deleteUnderSlider($id)) {
            $data['error'] = 'Error deleting under slider';
            $data['UnderSliders'] = $this->conn->getAllUnderSliders();
            View::load('admin/UnderSliders', $data);
            return;
        }

        if ($oldImage !== '') {
            $imagePath = UPLOADS . basename($oldImage);
            if (is_file($imagePath) && !unlink($imagePath)) {
                $data['error'] = 'Under slider deleted, but its image could not be deleted';
                $data['UnderSliders'] = $this->conn->getAllUnderSliders();
                View::load('admin/UnderSliders', $data);
                return;
            }
        }

        $data['success'] = 'Under slider deleted successfully';
        $data['UnderSliders'] = $this->conn->getAllUnderSliders();
        View::load('admin/UnderSliders', $data);
    }
}
