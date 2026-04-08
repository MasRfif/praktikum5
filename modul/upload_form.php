<!DOCTYPE html>
<html>
<head>
    <title>Upload File</title>
</head>
<body>

<h2>Upload Gambar</h2>

<form action="upload_process.php" method="POST" enctype="multipart/form-data">
    Pilih gambar:
    <input type="file" name="fileToUpload" accept="image/*">
    <br><br>
    <input type="submit" name="submit" value="Upload">
</form>

</body>
</html>