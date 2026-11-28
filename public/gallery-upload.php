<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
Auth::requireRole('admin');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}

Csrf::requireValid(request_string($_POST, 'csrf_token'));

if (!isset($_FILES['photo']) || !is_array($_FILES['photo'])) {
    flash('Choose a photo to upload.');
    redirect(BASE_URL . '#home-gallery');
}

$upload = $_FILES['photo'];
if (!isset($upload['error']) || !is_int($upload['error'])) {
    http_response_code(400);
    exit('Invalid file upload.');
}

if ($upload['error'] !== UPLOAD_ERR_OK) {
    $uploadErrors = [
        UPLOAD_ERR_INI_SIZE => 'The photo is larger than the server allows.',
        UPLOAD_ERR_FORM_SIZE => 'The photo is too large.',
        UPLOAD_ERR_PARTIAL => 'The photo upload was incomplete. Please try again.',
        UPLOAD_ERR_NO_FILE => 'Choose a photo to upload.',
        UPLOAD_ERR_NO_TMP_DIR => 'The server cannot receive uploads right now.',
        UPLOAD_ERR_CANT_WRITE => 'The server could not save the photo.',
        UPLOAD_ERR_EXTENSION => 'The photo upload was stopped by the server.',
    ];
    if (in_array($upload['error'], [UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE], true)) {
        error_log('Homepage gallery upload failed with PHP upload error ' . $upload['error'] . '.');
    }
    flash($uploadErrors[$upload['error']] ?? 'The photo could not be uploaded.');
    redirect(BASE_URL . '#home-gallery');
}

if (!isset($upload['tmp_name'], $upload['name'], $upload['size'])
    || !is_string($upload['tmp_name'])
    || !is_string($upload['name'])
    || !is_int($upload['size'])
    || !is_uploaded_file($upload['tmp_name'])) {
    http_response_code(400);
    exit('Invalid file upload.');
}

if ($upload['size'] < 1 || $upload['size'] > 5 * 1024 * 1024) {
    flash('Choose an image smaller than 5 MB.');
    redirect(BASE_URL . '#home-gallery');
}

$image = getimagesize($upload['tmp_name']);
$mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
$allowedTypes = [
    'image/jpeg' => ['jpg', 'jpeg'],
    'image/png' => ['png'],
    'image/webp' => ['webp'],
];
$extension = strtolower(pathinfo($upload['name'], PATHINFO_EXTENSION));
if ($image === false
    || !is_string($mimeType)
    || !isset($allowedTypes[$mimeType])
    || !in_array($extension, $allowedTypes[$mimeType], true)
    || $image['mime'] !== $mimeType) {
    flash('Upload a valid JPG, PNG or WebP image.');
    redirect(BASE_URL . '#home-gallery');
}

$galleryDirectory = __DIR__ . '/assets/images/gallery';
if (!is_dir($galleryDirectory) && !mkdir($galleryDirectory, 0755, true) && !is_dir($galleryDirectory)) {
    throw new RuntimeException('Unable to create the homepage gallery directory.');
}

$filename = bin2hex(random_bytes(16)) . '.' . ($mimeType === 'image/jpeg' ? 'jpg' : $extension);
if (!move_uploaded_file($upload['tmp_name'], $galleryDirectory . '/' . $filename)) {
    throw new RuntimeException('Unable to save the homepage gallery photo.');
}

flash('The photo was added to the homepage gallery.');
redirect(BASE_URL . '#home-gallery');
