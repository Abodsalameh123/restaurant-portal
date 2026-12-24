<?php



class slidersController
{
    private $conn;
    private $request;
    public function __construct()
    {
        $this->conn = new Sliders();
        $this->request = new Request();
    }


    public function index()
    {
        $data['Sliders'] = $this->conn->getAllsliders();
        View::load('admin/Sliders', $data);
    }

    public function create()
    {
        View::load('admin/SlidersAdd');
    }

    public function edit($id)
    {
        $row = $this->conn->getSliders($id);

        if (empty($row)) {
            $data['error'] = 'Slider ID Not Found';
        } else {
            $row = is_array($row) && isset($row[0]) && is_array($row[0]) ? $row[0] : $row;
            $data['row'] = $row;
        }

        View::load('admin/SlidersEdit', $data);
    }

    public function store()
    {
        $data = [];

        if (!$this->request->isPost()) {
            $data['error'] = 'Invalid request';
            View::load('admin/SlidersAdd', $data);
            return;
        }

        $title = trim((string) $this->request->post('title'));
        $imageName = uploadImage($this->request->file('img'));

        if ($title === '') {
            $data['error'] = 'Slider title is required';
            View::load('admin/SlidersAdd', $data);
            return;
        }

        if ($imageName === false) {
            $data['error'] = 'Please select a valid JPG, PNG, WEBP, or GIF image';
            View::load('admin/SlidersAdd', $data);
            return;
        }

        $dataInsert = [
            'title' => $title,
            'img' => $imageName
        ];

        if ($this->conn->insertsliders($dataInsert)) {
            $data['s'] = 'succses';
            View::load('admin/SlidersAdd', $data);
            exit;
        }

        $imagePath = UPLOADS . basename($imageName);
        if (is_file($imagePath) && !unlink($imagePath)) {
            $data['error'] = 'Slider could not be saved and its uploaded image could not be removed';
        } else {
            $data['error'] = 'Error adding slider';
        }

        View::load('admin/SlidersAdd', $data);
    }








    public function update()
    {
        if (!$this->request->isPost()) {
            redirect('admin/Sliders');
            return;
        }

        // Get text data
        $id = $this->request->post('id');
        $title = trim((string) $this->request->post('title'));

        // Get image
        $img = $this->request->file('img');

        //

        // Get old data
        $row = $this->conn->getSliders($id);

        if (empty($row)) {
            $data['error'] = "Slider ID Not Found";
            View::load('admin/Sliders', $data);
            return;
        }

        $row = is_array($row) && isset($row[0]) && is_array($row[0]) ? $row[0] : $row;
        $oldImage = $row['img'] ?? '';

        if ($title === '') {
            $data['error'] = 'Slider title is required';
            $data['row'] = $row;
            View::load('admin/Sliders', $data);
            return;
        }

        // Check if user selected new image
        if ($this->request->hasFile('img')) {

            $imgNameStoreDB = uploadImage($img);

            if ($imgNameStoreDB === false) {
                $data['error'] = "Image Upload Failed";
                $data['row'] = $row;
                View::load('admin/Sliders', $data);
                return;
            }

        } else {
            $imgNameStoreDB = $oldImage;
        }

        // Update data
        $dataUpdate = [
            "title" => $title,
            "image" => $imgNameStoreDB
        ];

        if ($this->conn->updateSliders($id, $dataUpdate)) {

            // Delete old image if new image uploaded
            if ($imgNameStoreDB !== $oldImage) {
                if (file_exists(UPLOADS . $oldImage)) {
                    unlink(UPLOADS . $oldImage);
                }
            }

            $data['success'] = "Updated Successfully";

        } else {

            // Delete new image if update failed
            if ($imgNameStoreDB !== $oldImage) {
                if (file_exists(UPLOADS . $imgNameStoreDB)) {
                    unlink(UPLOADS . $imgNameStoreDB);
                }
            }

            $data['error'] = "Error Updating Slider";
        }

        $updatedRow = $this->conn->getSliders($id);
        $data['Sliders'] = is_array($updatedRow) && isset($updatedRow[0]) && is_array($updatedRow[0])
            ? $updatedRow[0]
            : ($updatedRow ?: $row);

        View::load('admin/Sliders', $data);
        return;
    }

    public function delete($id)
    {
        $row = $this->conn->getSliders($id);

        // Check if ID exists
        if (empty($row)) {
            $data['error'] = "Slider ID Not Found";
            $data['Sliders'] = $this->conn->getAllsliders();
            View::load('admin/Sliders', $data);
            return;
        }

        // Get image name
        $oldImage = $row['img'] ?? '';

        // Delete slider from database
        if ($this->conn->deleteSliders($id)) {

            // Delete image from uploads folder
            $imagePath = UPLOADS . basename($oldImage);

            if ($oldImage !== '' && is_file($imagePath) && !unlink($imagePath)) {
                $data['error'] = "Slider deleted, but its image could not be deleted";
            } else {
                $data['success'] = "Slider Has Been Deleted";
            }

        } else {

            $data['error'] = "Error Deleting Slider";
        }

        View::load('admin/Sliders', $data);
        return;
    }
}