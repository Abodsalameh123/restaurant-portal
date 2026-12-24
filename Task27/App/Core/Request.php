<?php

class Request
{
    // Get POST data
    public function post($key = null)
    {
        if ($key === null) {
            return $_POST;
        }

        return $_POST[$key] ?? null;
    }

    // Get GET data
    public function get($key = null)
    {
        if ($key === null) {
            return $_GET;
        }

        return $_GET[$key] ?? null;
    }

    // Get uploaded files
    public function file($key)
    {
        return $_FILES[$key] ?? null;
    }

    // Get all request data
    public function all()
    {
        return array_merge($_GET, $_POST);
    }

    // Check request method
    public function method()
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    // Check if request is POST
    public function isPost()
    {
        return $this->method() === 'POST';
    }

    // Check if request is GET
    public function isGet()
    {
        return $this->method() === 'GET';
    }

    // Check if file exists
    public function hasFile($key)
    {
        return isset($_FILES[$key]) &&
            $_FILES[$key]['error'] !== UPLOAD_ERR_NO_FILE;
    }
}
