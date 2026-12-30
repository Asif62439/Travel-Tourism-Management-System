<?php
require_once __DIR__ . "/../models/Package.php";

function adminPackageById($value) {
    $id = filter_var($value, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    $package = $id ? getAdminPackage($id) : null;
    if (!$package) {
        http_response_code(404);
        exit("Package not found.");
    }
    return $package;
}

function adminDashboard($editor = false, $editing = null, $old = [], $error = "") {
    requireTourAdmin();
    $packages = getAdminPackages();
    $notice = $_SESSION["TourAdminNotice"] ?? "";
    unset($_SESSION["TourAdminNotice"]);
    require __DIR__ . "/../views/admin-packages.php";
}

// Simple validation and move_uploaded_file(), as in the teacher's project.
function uploadPackagePicture($file, &$error) {
    if (!is_array($file) || !isset($file["error"]) || $file["error"] !== UPLOAD_ERR_OK ||
        !isset($file["tmp_name"], $file["size"], $file["name"]) ||
        !is_string($file["tmp_name"]) || !is_string($file["name"]) ||
        !is_uploaded_file($file["tmp_name"]) || $file["size"] < 1 || $file["size"] > 2 * 1024 * 1024) {
        $error = "Choose a JPG or PNG image up to 2 MB.";
        return "";
    }
    $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $types = ["jpg" => "image/jpeg", "jpeg" => "image/jpeg", "png" => "image/png"];
    $info = @getimagesize($file["tmp_name"]);
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file["tmp_name"]);
    if (!isset($types[$extension]) || !$info || $info["mime"] !== $types[$extension] ||
        $mime !== $types[$extension] ||
        $info[0] < 1 || $info[1] < 1 || $info[0] > 8000 || $info[1] > 8000) {
        $error = "Invalid JPG or PNG picture.";
        return "";
    }
    $ext = $extension === "jpeg" ? "jpg" : $extension;
    $name = "uploads/" . bin2hex(random_bytes(16)) . "." . $ext;
    $destination = __DIR__ . "/../assets/images/" . $name;
    if (!@move_uploaded_file($file["tmp_name"], $destination)) {
        $error = "Cannot save image. Check the package image folder permissions.";
        return "";
    }
    @chmod($destination, 0644);
    return $name;
}

function saveAdminPackage() {
    requireTourAdmin();
    postOnly();
    $id = textInput($_POST, "id");
    $editing = $id === "" ? null : adminPackageById($id);
    $data = [];
    foreach (["name", "region", "duration", "price", "title", "included", "itinerary", "image_alt"] as $field) {
        $data[$field] = textInput($_POST, $field);
    }
    // If no description is supplied, use the destination name as alt text.
    if ($data["image_alt"] === "") { $data["image_alt"] = $data["name"]; }
    $error = "";
    foreach (["name" => 100, "duration" => 80, "title" => 150,
        "included" => 255, "itinerary" => 5000, "image_alt" => 150] as $field => $length) {
        if ($data[$field] === "" || !preg_match('/^.{1,' . $length . '}$/usD', $data[$field])) {
            $error = "Complete " . str_replace("_", " ", $field) . " (maximum " . $length . " characters).";
            break;
        }
    }
    if (!in_array($data["region"], ["bangladesh", "international"], true)) {
        $error = "Choose a valid region.";
    }
    if (!preg_match('/^[0-9]{1,8}$/D', $data["price"]) || (int) $data["price"] < 1 ||
        (int) $data["price"] > 10000000) {
        $error = "Enter a whole-number price from BDT 1 to 10,000,000.";
    }
    $data["price"] = (int) $data["price"];
    $data["itinerary"] = str_replace(["\r\n", "\r"], "\n", $data["itinerary"]);
    if ($error !== "") {
        adminDashboard(true, $editing, $data, $error);
        return;
    }

    $file = $_FILES["image"] ?? [];
    $uploaded = "";
    if ($editing && ($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        $data["image"] = $editing["image"];
    } else {
        $uploaded = uploadPackagePicture($file, $error);
        $data["image"] = $uploaded;
    }
    if ($error !== "") {
        adminDashboard(true, $editing, $data, $error);
        return;
    }
    $ok = $editing ? editTourPackage((int) $editing["id"], $data) : addTourPackage($data);
    if (!$ok) {
        // Clean up only the new file if saving the package fails.
        if ($uploaded !== "") { @unlink(__DIR__ . "/../assets/images/" . $uploaded); }
        adminDashboard(true, $editing, $data, "Could not save the package. Try again.");
        return;
    }

    $_SESSION["TourAdminNotice"] = $editing ? "Package updated." : "New package added.";
    adminHome();
}

function changeAdminPackageStatus() {
    requireTourAdmin();
    postOnly();
    $package = adminPackageById(textInput($_POST, "id"));
    $active = textInput($_POST, "active") === "1" ? 1 : 0;
    if (!setTourPackageActive((int) $package["id"], $active)) { databaseError(); }
    $_SESSION["TourAdminNotice"] = $active ? "Package restored." : "Package removed from the public list. Existing bookings are safe.";
    adminHome();
}
