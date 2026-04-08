<?php

$target_dir = "uploads/";
$file_name = basename($_FILES["fileToUpload"]["name"]);
$target_file = $target_dir . $file_name;

$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
if (isset($_POST["submit"])) {

    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if ($check !== false) {
        if ($imageFileType == "jpg" || $imageFileType == "png" || $imageFileType == "jpeg") {

            $new_name = time() . "." . $imageFileType;
            $target_file = $target_dir . $new_name;

            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                echo "File berhasil diupload.";
            } else {
                echo "Gagal upload file.";
            }

        } else {
            echo "Hanya file JPG, JPEG, PNG yang diperbolehkan.";
        }

    } else {
        echo "File bukan gambar.";
    }
}
?>