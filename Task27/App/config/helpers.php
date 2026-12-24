<?php

// define routes 
function url($url = '')
{
    echo BURL . $url;
}

// redirect
function redirect($url)
{
    return BURL . $url;
}
function uploadImage($file)
{
    $folder = UPLOADS;

    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp',
        'image/gif'
    ];

    $imageInfo = getimagesize($file['tmp_name']);

    if ($imageInfo === false || !in_array($imageInfo['mime'], $allowedTypes, true)) {
        return false;
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return false;
    }

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $extension = image_type_to_extension($imageInfo[2], false);

    $fileName = uniqid('img_', true) . '.' . $extension;

    $destination = $folder . $fileName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $fileName;
    }

    return false;
}