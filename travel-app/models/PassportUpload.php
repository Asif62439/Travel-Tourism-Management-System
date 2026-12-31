<?php
// Use Apache's document root, not the depth of the MVC module.
// This works both in htdocs/travel-app and htdocs/<team-project>/travel-app.
function passportUploadFolder() {
    $documentRoot = $_SERVER["DOCUMENT_ROOT"] ?? "";
    if ($documentRoot === "") { return false; }

    $root = realpath($documentRoot);
    if ($root === false || !is_dir($root)) { return false; }
    $parent = dirname($root);
    if ($parent === $root) { return false; }

    // The private folder must already exist beside htdocs.
    $expected = $parent . DIRECTORY_SEPARATOR . "travel-app-uploads";
    $folder = realpath($expected);
    // Refuse missing folders and symlinks that resolve to a different location.
    if ($folder === false || $folder !== $expected || !is_dir($folder)) {
        return false;
    }
    return $folder . DIRECTORY_SEPARATOR;
}

// The caller has already checked the extension, size and image content.
function storePassportImage($document) {
    $folder = passportUploadFolder();
    if ($folder === false || !is_writable($folder)) { return false; }
    $name = uniqid("passport_") . "." . $document["extension"];
    if (file_exists($folder . $name)) { return false; }
    if (!@move_uploaded_file($document["tmp_name"], $folder . $name)) {
        return false;
    }
    return $name;
}

// Only automatically generated filenames can be removed.
function isPassportFilename($name) {
    return is_string($name) && preg_match('/^passport_[a-f0-9]{13}[.](jpg|jpeg|png)$/D', $name);
}

// Only a supported attachment with a readable picture can be retained.
function hasStoredPassportImage($booking) {
    if (($booking["document_type"] ?? "") !== "passport" ||
        ($booking["issuing_country"] ?? "") !== "BD") { return false; }
    $name = $booking["file_name"] ?? "";
    if ($name === "") { return !empty($booking["has_legacy_image"]); }
    if (!isPassportFilename($name)) { return false; }
    $folder = passportUploadFolder();
    if ($folder === false) { return false; }
    $path = $folder . $name;
    return is_file($path) && is_readable($path) && @filesize($path) > 0;
}

function removePassportImage($name) {
    if ($name === "") { return true; }
    if (!isPassportFilename($name)) {
        return false;
    }
    $folder = passportUploadFolder();
    if ($folder === false) { return false; }
    $path = $folder . $name;
    return !is_file($path) || @unlink($path);
}

// Optional demo document; validate the upload on the server, not its filename.
function validateDocument($type, $editing, &$errors) {
    $file = $_FILES["document_image"] ?? null;
    if (!in_array($type, ["", "passport"], true)) {
        $errors["document_type"] = "Select Bangladesh Passport or None.";
        return null;
    }
    if ($file !== null && (!is_array($file) || !is_int($file["error"] ?? null))) {
        $errors["document_image"] = "Upload failed. Choose one JPG or PNG image.";
        return null;
    }
    if ($file === null || $file["error"] === UPLOAD_ERR_NO_FILE) {
        if ($type === "passport" && !hasStoredPassportImage($editing)) {
            $errors["document_image"] = "Choose the document image.";
        }
        return null;
    }
    if ($type === "") {
        $errors["document_type"] = "Select Bangladesh Passport before uploading.";
        return null;
    }
    if (($file["error"] ?? null) !== UPLOAD_ERR_OK ||
        !is_string($file["tmp_name"] ?? null) ||
        !is_uploaded_file($file["tmp_name"])) {
        $errors["document_image"] = "Upload failed. Choose a JPG or PNG up to 2 MB.";
        return null;
    }
    // Same approach as the lab: extension, size and getimagesize().
    $name = $file["name"] ?? "";
    $extension = is_string($name) ? strtolower(pathinfo($name, PATHINFO_EXTENSION)) : "";
    $allowed = ["jpg" => "image/jpeg", "jpeg" => "image/jpeg", "png" => "image/png"];
    if (!isset($allowed[$extension])) {
        $errors["document_image"] = "Only JPG, JPEG and PNG files are allowed.";
        return null;
    }
    $path = $file["tmp_name"];
    $size = @filesize($path);
    if ($size === false || $size < 1 || $size > 2 * 1024 * 1024) {
        $errors["document_image"] = "Image size must be 2 MB or less.";
        return null;
    }
    $imageInfo = @getimagesize($path);
    if (!$imageInfo || $imageInfo["mime"] !== $allowed[$extension]) {
        $errors["document_image"] = "Choose a real JPG or PNG image.";
        return null;
    }
    return ["type" => $type, "mime" => $allowed[$extension],
        "extension" => $extension, "tmp_name" => $path];
}

